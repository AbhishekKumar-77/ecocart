<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        $totalPrice = 0;
        $totalExpGained = 0;
        $totalCarbonValue = 0;

        foreach ($cart as $id => $details) {
            $totalPrice += $details['price'] * $details['quantity'];
            
            // EXP gain based on Carbon Level: Low = 30, Medium = 15, High = 5
            $expPerItem = 15;
            if (strtolower($details['carbon_level']) === 'low') $expPerItem = 30;
            elseif (strtolower($details['carbon_level']) === 'high') $expPerItem = 5;
            
            $totalExpGained += $expPerItem * $details['quantity'];
            $totalCarbonValue += $details['carbon_value'] * $details['quantity'];
        }

        return view('cart.index', compact('cart', 'totalPrice', 'totalExpGained', 'totalCarbonValue'));
    }

    public function add(Request $request, Product $product)
    {
        $quantity = $request->integer('quantity', 1);
        if ($quantity <= 0) $quantity = 1;

        if ($product->stock < $quantity) {
            return back()->with('error', 'Insufficient stock available. Only ' . $product->stock . ' units left.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['quantity'] + $quantity;
            if ($product->stock < $newQty) {
                return back()->with('error', 'Cannot add more. Insufficient stock (max ' . $product->stock . ' units).');
            }
            $cart[$product->id]['quantity'] = $newQty;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'carbon_level' => $product->carbon_level,
                'carbon_value' => $product->carbon_value,
                'image_path' => $product->image_path,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', $product->name . ' added to cart successfully!');
    }

    public function update(Request $request, Product $product)
    {
        $quantity = $request->integer('quantity', 1);
        if ($quantity <= 0) {
            return $this->remove($product);
        }

        if ($product->stock < $quantity) {
            return back()->with('error', 'Requested quantity exceeds available stock (max ' . $product->stock . ' units).');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = $quantity;
            session()->put('cart', $cart);
            return back()->with('success', 'Cart updated successfully.');
        }

        return back()->with('error', 'Product not found in cart.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            unset($cart[$product->id]);
            session()->put('cart', $cart);
            return back()->with('success', 'Item removed from cart.');
        }

        return back()->with('error', 'Product not found in cart.');
    }
}
