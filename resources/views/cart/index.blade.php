@extends('layouts.app')

@section('title', 'Shopping Cart - EcoCart')

@section('content')
<div class="section-title">
    <i class="fa-solid fa-cart-shopping text-primary"></i> Your Sustainable Shopping Cart
</div>

@if(empty($cart))
    <div class="glass-panel" style="padding: 5rem 2rem; text-align: center;">
        <i class="fa-solid fa-cart-arrow-down" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1.5rem;"></i>
        <h2 style="font-family: var(--font-outfit); font-weight: 700; margin-bottom: 0.5rem;">Your cart is currently empty!</h2>
        <p style="color: var(--text-gray); margin-bottom: 2rem; max-width: 500px; margin-left: auto; margin-right: auto;">
            Choose environmentally friendly items with low carbon ratings to build your eco experience points and unlock valuable discount coupons!
        </p>
        <a href="{{ route('catalog') }}" class="btn btn-primary">
            <i class="fa-solid fa-leaf"></i> Browse Eco Catalog
        </a>
    </div>
@else
    <div class="cart-grid">
        <!-- Cart Items List -->
        <div class="cart-items">
            @foreach($cart as $productId => $details)
                @php $product = \App\Models\Product::find($productId) @endphp
                <div class="cart-item glass-panel">
                    <!-- Image -->
                    <div class="cart-item-img">
                        @if($details['image_path'])
                            <img src="{{ asset($details['image_path']) }}" alt="{{ $details['name'] }}">
                        @else
                            <i class="fa-solid fa-image no-image" style="font-size: 2rem;"></i>
                        @endif
                    </div>
                    
                    <!-- Title & Carbon metrics -->
                    <div>
                        <a href="{{ route('product.show', $productId) }}" class="cart-item-title">{{ $details['name'] }}</a>
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.5rem;">
                            <span class="carbon-badge carbon-{{ $details['carbon_level'] }}" style="margin-bottom: 0; padding: 0.2rem 0.5rem; font-size: 0.65rem;">
                                {{ $details['carbon_level'] }}
                            </span>
                            <span style="font-size: 0.75rem; color: var(--text-muted);">
                                {{ $details['carbon_value'] }} kg CO<sub>2</sub>e
                            </span>
                        </div>
                    </div>
                    
                    <!-- Quantity update -->
                    <div>
                        <form action="{{ route('cart.update', $productId) }}" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                            @csrf
                            <input type="number" name="quantity" value="{{ $details['quantity'] }}" min="1" max="{{ $product ? $product->stock : 100 }}" class="form-control" style="width: 65px; height: 38px; text-align: center; padding: 0.5rem;">
                            <button type="submit" class="btn btn-secondary" style="padding: 0.5rem; height: 38px;" title="Update Quantity">
                                <i class="fa-solid fa-rotate"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Pricing & Delete -->
                    <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.5rem;">
                        <span style="font-weight: 700; color: var(--accent); font-size: 1.1rem;">
                            ${{ number_format($details['price'] * $details['quantity'], 2) }}
                        </span>
                        
                        <form action="{{ route('cart.remove', $productId) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                <i class="fa-solid fa-trash-can"></i> Remove
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Cart Summary & Gamification Forecast -->
        <div class="cart-summary glass-panel">
            <h3 style="font-family: var(--font-outfit); font-size: 1.3rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
                Order Summary
            </h3>
            
            <div class="summary-row">
                <span>Items Count</span>
                <span>{{ array_sum(array_column($cart, 'quantity')) }} units</span>
            </div>

            <div class="summary-row">
                <span>Subtotal</span>
                <span>${{ number_format($totalPrice, 2) }}</span>
            </div>

            <!-- Gamification Forecast Box -->
            <div class="glass-panel" style="padding: 1.25rem; margin-bottom: 1.5rem; border-color: rgba(16, 185, 129, 0.2); background: rgba(16, 185, 129, 0.02);">
                <h4 style="font-family: var(--font-outfit); font-size: 0.95rem; color: var(--accent); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.4rem;">
                    <i class="fa-solid fa-circle-nodes"></i> Anticipated Eco Earnings
                </h4>
                
                <div class="summary-row" style="margin-bottom: 0.5rem; font-size: 0.85rem;">
                    <span>EXP Points Gained</span>
                    <strong style="color: var(--text-white);">+{{ $totalExpGained }} EXP</strong>
                </div>

                <div class="summary-row" style="margin-bottom: 0; font-size: 0.85rem;">
                    <span>Total Carbon Footprint</span>
                    <strong style="color: var(--text-white);">{{ number_format($totalCarbonValue, 2) }} kg CO<sub>2</sub>e</strong>
                </div>
            </div>

            <div class="summary-row total">
                <span>Total Due</span>
                <span>${{ number_format($totalPrice, 2) }}</span>
            </div>

            <a href="{{ route('checkout.index') }}" class="btn btn-primary" style="width: 100%; margin-top: 1rem; height: 46px;">
                Proceed to Eco Checkout <i class="fa-solid fa-arrow-right"></i>
            </a>
            
            <a href="{{ route('catalog') }}" class="btn btn-secondary" style="width: 100%; margin-top: 0.5rem; text-align: center;">
                Continue Shopping
            </a>
        </div>
    </div>
@endif
@endsection
