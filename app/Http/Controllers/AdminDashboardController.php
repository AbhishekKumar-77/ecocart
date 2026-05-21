<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = User::where('role', 'customer')->count();
        $totalSellers = User::where('role', 'seller')->count();
        $totalProducts = Product::count();
        
        // Sum of all carbon saved from placed orders
        $totalCarbonSaved = Order::where('status', '!=', 'cancelled')->sum('carbon_saved');
        
        // List all products for monitoring
        $products = Product::with('seller')->latest()->paginate(10);
        
        // List users and sellers
        $users = User::latest()->paginate(10, ['*'], 'users_page');

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalSellers',
            'totalProducts',
            'totalCarbonSaved',
            'products',
            'users'
        ));
    }

    public function toggleProductStatus(Request $request, Product $product)
    {
        // Simple admin action: delete the product if it contains misleading carbon info
        if ($product->image_path && File::exists(public_path($product->image_path))) {
            File::delete(public_path($product->image_path));
        }
        
        $productName = $product->name;
        $product->delete();

        return back()->with('success', 'Misleading product "' . $productName . '" has been removed successfully by admin monitoring.');
    }
}
