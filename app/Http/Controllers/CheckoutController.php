<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $user = Auth::user();
        $totalPrice = 0;
        $totalExpGained = 0;

        foreach ($cart as $id => $details) {
            $totalPrice += $details['price'] * $details['quantity'];
            
            $expPerItem = 15;
            if (strtolower($details['carbon_level']) === 'low') $expPerItem = 30;
            elseif (strtolower($details['carbon_level']) === 'high') $expPerItem = 5;

            $totalExpGained += $expPerItem * $details['quantity'];
        }

        $activeCouponCode = session()->get('active_coupon_code');
        $discount = 0;
        $coupon = null;

        if ($activeCouponCode) {
            $coupon = Coupon::where('code', $activeCouponCode)
                ->where('user_id', $user->id)
                ->where('is_used', false)
                ->first();

            if ($coupon && $coupon->isValid()) {
                $discount = ($totalPrice * $coupon->discount_percent) / 100;
            } else {
                session()->forget('active_coupon_code');
            }
        }

        $netPrice = max(0, $totalPrice - $discount);
        
        // Fetch valid coupons for dropdown
        $availableCoupons = $user->coupons()->where('is_used', false)->get();

        return view('checkout.index', compact('cart', 'user', 'totalPrice', 'discount', 'netPrice', 'totalExpGained', 'coupon', 'availableCoupons'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        $user = Auth::user();
        $coupon = Coupon::where('code', $request->coupon_code)
            ->where('user_id', $user->id)
            ->first();

        if (!$coupon) {
            return back()->with('error', 'Invalid coupon code or does not belong to your account.');
        }

        if (!$coupon->isValid()) {
            return back()->with('error', 'This coupon is either already used or has expired.');
        }

        session()->put('active_coupon_code', $coupon->code);

        return back()->with('success', 'Coupon applied! ' . $coupon->discount_percent . '% off your purchase.');
    }

    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $user = Auth::user();
        
        // Recalculate everything inside transaction for absolute safety
        return DB::transaction(function () use ($cart, $user) {
            $totalPrice = 0;
            $totalExpGained = 0;
            $totalCarbonSaved = 0.00;
            $itemsData = [];

            // Standard baseline of 10.0kg CO2e for average product carbon footprint
            $baselineCarbon = 10.00;

            foreach ($cart as $productId => $details) {
                $product = Product::find($productId);
                
                if (!$product) {
                    return redirect()->route('cart.index')->with('error', 'Some products in your cart are no longer available.');
                }

                if ($product->stock < $details['quantity']) {
                    return redirect()->route('cart.index')->with('error', 'Product ' . $product->name . ' is out of stock.');
                }

                // Deduct stock
                $product->decrement('stock', $details['quantity']);

                $itemSubtotal = $details['price'] * $details['quantity'];
                $totalPrice += $itemSubtotal;

                // Calculate EXP
                $expPerItem = 15;
                if (strtolower($details['carbon_level']) === 'low') $expPerItem = 30;
                elseif (strtolower($details['carbon_level']) === 'high') $expPerItem = 5;

                $totalExpGained += $expPerItem * $details['quantity'];

                // Calculate carbon saved compared to standard baseline (10kg CO2e)
                // If carbon value is low (e.g. 1kg), we saved 9kg. If it's high (e.g. 12kg), saved is 0.
                $savedPerItem = max(0, $baselineCarbon - $details['carbon_value']);
                $totalCarbonSaved += $savedPerItem * $details['quantity'];

                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                    'carbon_level' => $details['carbon_level'],
                    'carbon_value' => $details['carbon_value'],
                ];
            }

            // Apply coupon
            $activeCouponCode = session()->get('active_coupon_code');
            $discount = 0;
            $appliedCoupon = null;

            if ($activeCouponCode) {
                $appliedCoupon = Coupon::where('code', $activeCouponCode)
                    ->where('user_id', $user->id)
                    ->where('is_used', false)
                    ->first();

                if ($appliedCoupon && $appliedCoupon->isValid()) {
                    $discount = ($totalPrice * $appliedCoupon->discount_percent) / 100;
                    
                    // Mark as used
                    $appliedCoupon->update(['is_used' => true]);
                }
            }

            $netPrice = max(0, $totalPrice - $discount);

            // Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'total_price' => $totalPrice,
                'discount_applied' => $discount,
                'net_price' => $netPrice,
                'status' => 'pending',
                'exp_gained' => $totalExpGained,
                'carbon_saved' => $totalCarbonSaved,
            ]);

            // Save order items
            foreach ($itemsData as $item) {
                $order->items()->create($item);
            }

            // Award EXP and check level-up
            $rewardCoupon = $user->addExp($totalExpGained);

            // Clean up session
            session()->forget('cart');
            session()->forget('active_coupon_code');

            if ($rewardCoupon) {
                // Flash level up notification
                session()->flash('level_up', [
                    'new_level' => $user->level,
                    'coupon_code' => $rewardCoupon->code,
                    'discount' => $rewardCoupon->discount_percent,
                ]);
            }

            return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully! You earned +' . $totalExpGained . ' EXP for sustainable shopping!');
        });
    }

    public function orders()
    {
        $user = Auth::user();
        $orders = $user->orders()->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function orderShow(Order $order)
    {
        // Ensure user can only see their own order
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to order.');
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }
}
