<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerDashboardController extends Controller
{
    public function index()
    {
        $seller = Auth::user();

        // Stats
        $productsCount = $seller->products()->count();
        
        // Orders containing this seller's products
        $sellerProductIds = $seller->products()->pluck('id');
        
        $orderItems = OrderItem::whereIn('product_id', $sellerProductIds)->get();
        $totalSales = $orderItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $totalItemsSold = $orderItems->sum('quantity');

        // Recent orders
        $recentOrders = Order::whereHas('items', function ($query) use ($sellerProductIds) {
            $query->whereIn('product_id', $sellerProductIds);
        })
        ->latest()
        ->take(5)
        ->get();

        return view('seller.dashboard', compact('productsCount', 'totalSales', 'totalItemsSold', 'recentOrders'));
    }

    public function orders()
    {
        $seller = Auth::user();
        $sellerProductIds = $seller->products()->pluck('id');

        $orders = Order::whereHas('items', function ($query) use ($sellerProductIds) {
            $query->whereIn('product_id', $sellerProductIds);
        })
        ->latest()
        ->paginate(10);

        return view('seller.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,processing,shipped,delivered,cancelled',
        ]);

        // Ensure order has items belonging to this seller
        $sellerProductIds = Auth::user()->products()->pluck('id');
        $hasItems = $order->items()->whereIn('product_id', $sellerProductIds)->exists();

        if (!$hasItems) {
            abort(403, 'Unauthorized order modification.');
        }

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order status updated to ' . ucfirst($request->status) . ' successfully.');
    }
}
