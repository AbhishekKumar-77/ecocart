@extends('layouts.app')

@section('title', 'Manage Products - Seller Center')

@section('content')
<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
    <a href="{{ route('seller.dashboard') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
        <i class="fa-solid fa-arrow-left"></i> Back to Seller Panel
    </a>
    
    <a href="{{ route('seller.products.create') }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
        <i class="fa-solid fa-circle-plus"></i> Upload New Product
    </a>
</div>

<div class="section-title">
    <i class="fa-solid fa-boxes-packing text-primary"></i> My Active Product Listings
</div>

@if($products->isEmpty())
    <div class="glass-panel" style="padding: 5rem 2rem; text-align: center;">
        <i class="fa-solid fa-boxes-stacked" style="font-size: 3.5rem; color: var(--text-muted); margin-bottom: 1.5rem;"></i>
        <h2 style="font-family: var(--font-outfit); font-weight: 700; margin-bottom: 0.5rem;">You haven't uploaded any products yet!</h2>
        <p style="color: var(--text-gray); margin-bottom: 2rem; max-width: 500px; margin-left: auto; margin-right: auto;">
            Register carbon ratings, enter carbon values, and start offering eco-conscious options to our green shopper community!
        </p>
        <a href="{{ route('seller.products.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-circle-plus"></i> Upload First Product
        </a>
    </div>
@else
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Carbon Level</th>
                    <th>Carbon Value</th>
                    <th>Inventory Stock</th>
                    <th style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>
                            <div style="height: 50px; width: 50px; border-radius: 6px; overflow: hidden; background: rgba(255,255,255,0.02); display: flex; align-items: center; justify-content: center; border: 1px solid var(--border-color);">
                                @if($product->image_path)
                                    <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" style="max-height: 100%; max-width: 100%; object-fit: cover;">
                                @else
                                    <i class="fa-solid fa-image no-image" style="font-size: 1.25rem;"></i>
                                @endif
                            </div>
                        </td>
                        <td style="font-weight: 600;">{{ $product->name }}</td>
                        <td style="font-weight: bold; color: var(--accent);">${{ number_format($product->price, 2) }}</td>
                        <td>
                            <span class="carbon-badge carbon-{{ $product->carbon_level }}" style="margin-bottom: 0; padding: 0.2rem 0.5rem; font-size: 0.65rem;">
                                {{ $product->carbon_level }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ number_format($product->carbon_value, 2) }} kg CO<sub>2</sub>e</strong>
                        </td>
                        <td>
                            @if($product->stock > 0)
                                <span style="color: var(--accent); font-weight: bold;">{{ $product->stock }} units</span>
                            @else
                                <span style="color: #ef4444; font-weight: bold;">Out of Stock</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem; justify-content: center; align-items: center;">
                                <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.8rem;">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>
                                
                                <form action="{{ route('seller.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you absolutely sure you want to delete this product listing?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 0.35rem 0.75rem; font-size: 0.8rem;">
                                        <i class="fa-solid fa-trash-can"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="display: flex; justify-content: center; margin-top: 2rem;">
        {{ $products->links() }}
    </div>
@endif
@endsection
