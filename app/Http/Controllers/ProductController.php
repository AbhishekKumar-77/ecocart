<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'carbon_level', 'min_price', 'max_price']);
        
        $products = Product::where('stock', '>', 0)
            ->filter($filters)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('welcome', compact('products', 'filters'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        // Load user's coupons and recent orders
        $coupons = $user->coupons()->latest()->get();
        $orders = $user->orders()->latest()->take(5)->get();

        // Get highly eco-friendly recommendations (low carbon level)
        $recommendations = Product::where('carbon_level', 'low')
            ->where('stock', '>', 0)
            ->where('seller_id', '!=', $user->id)
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard', compact('user', 'coupons', 'orders', 'recommendations'));
    }
}
