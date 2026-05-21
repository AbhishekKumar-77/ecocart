@extends('layouts.app')

@section('title', $product->name . ' - EcoCart Details')

@section('content')
<div style="margin-bottom: 2rem;" class="scroll-3d">
    <a href="{{ route('home') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
        <i class="fa-solid fa-arrow-left"></i> Back to Shop Catalog
    </a>
</div>

<div class="details-grid">
    <!-- Image Panel -->
    <div class="details-image-panel glass-panel tilt-card glow-track scroll-3d">
        <div class="tilt-shine"></div>
        @if($product->image_path)
            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
        @else
            <i class="fa-solid fa-image no-image" style="font-size: 6rem;"></i>
        @endif
    </div>

    <!-- Info Panel -->
    <div class="details-info scroll-3d">
        <h1 style="font-family: var(--font-outfit); font-weight: 800;">{{ $product->name }}</h1>
        
        <div style="display: flex; align-items: center; gap: 1rem; margin-top: 0.5rem; margin-bottom: 1.5rem;">
            <div class="details-price">${{ number_format($product->price, 2) }}</div>
            
            @if($product->stock > 0)
                <span style="font-size: 0.85rem; padding: 0.3rem 0.6rem; border-radius: 4px; background: rgba(16,185,129,0.1); color: var(--accent); border: 1px solid rgba(16,185,129,0.2);">
                    <i class="fa-solid fa-square-check"></i> In Stock ({{ $product->stock }} units)
                </span>
            @else
                <span style="font-size: 0.85rem; padding: 0.3rem 0.6rem; border-radius: 4px; background: rgba(239,68,68,0.1); color: #fca5a5; border: 1px solid rgba(239,68,68,0.2);">
                    <i class="fa-solid fa-square-xmark"></i> Out of Stock
                </span>
            @endif
        </div>

        <p class="details-desc">
            {{ $product->description }}
        </p>

        <!-- Environmental Impact Details Card -->
        <div class="details-impact-panel glass-panel tilt-card glow-track">
            <div class="tilt-shine"></div>
            <h3 style="font-family: var(--font-outfit); font-size: 1.15rem; margin-bottom: 1rem; color: var(--text-white); display: flex; align-items: center; gap: 0.5rem;">
                <i class="fa-solid fa-circle-info text-primary"></i> Environmental Impact Analysis
            </h3>
            
            <div class="impact-grid">
                <!-- Carbon Level Badge -->
                <div class="glass-panel" style="padding: 1rem; background: rgba(255,255,255,0.02); display: flex; align-items: center; gap: 0.75rem;">
                    <div style="font-size: 1.75rem;">
                        @if($product->carbon_level === 'low')
                            🟢
                        @elseif($product->carbon_level === 'medium')
                            🟡
                        @else
                            🔴
                        @endif
                    </div>
                    <div>
                        <div class="impact-label">Carbon Footprint Rating</div>
                        <div class="impact-value" style="color: 
                            @if($product->carbon_level === 'low') #a7f3d0
                            @elseif($product->carbon_level === 'medium') #fde68a
                            @else #fecaca
                            @endif; text-transform: capitalize;">
                            {{ $product->carbon_level }} Carbon
                        </div>
                    </div>
                </div>

                <!-- Carbon Numerical Emission Value -->
                <div class="glass-panel" style="padding: 1rem; background: rgba(255,255,255,0.02); display: flex; align-items: center; gap: 0.75rem;">
                    <div style="font-size: 1.75rem; color: var(--accent);">
                        <i class="fa-solid fa-cloud"></i>
                    </div>
                    <div>
                        <div class="impact-label">Carbon Emission Value</div>
                        <div class="impact-value">{{ number_format($product->carbon_value, 2) }} kg CO<sub>2</sub>e</div>
                    </div>
                </div>

                <!-- User Reward details -->
                <div class="glass-panel" style="padding: 1rem; background: rgba(255,255,255,0.02); display: flex; align-items: center; gap: 0.75rem; grid-column: span 2;">
                    <div style="font-size: 1.75rem; color: var(--accent);">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div>
                        <div class="impact-label">Gamification Reward Details</div>
                        <div class="impact-value" style="font-size: 1.05rem; color: var(--text-white);">
                            Purchase this product to earn <strong style="color: var(--accent);">+{{ $product->exp_reward }} EXP</strong> and advance your Eco Level!
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checkout Actions -->
        @auth
            @if(auth()->user()->isCustomer())
                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" style="display: flex; gap: 1rem; align-items: center;">
                        @csrf
                        <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                            <label for="quantity" style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); font-weight: bold;">QTY</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control" style="width: 80px; text-align: center; height: 46px;">
                        </div>
                        
                        <div style="flex: 1; display: flex; flex-direction: column; gap: 0.25rem;">
                            <span style="font-size: 0.75rem; text-transform: uppercase; visibility: hidden;">ACTION</span>
                            <button type="submit" class="btn btn-primary btn-3d" style="height: 46px; width: 100%;">
                                <i class="fa-solid fa-cart-plus"></i> Add Sustainable Product to Cart
                            </button>
                        </div>
                    </form>
                @else
                    <button class="btn btn-secondary" disabled style="width: 100%; cursor: not-allowed; opacity: 0.6;">
                        <i class="fa-solid fa-circle-xmark"></i> Out of Stock - Check back later
                    </button>
                @endif
            @else
                <div class="glass-panel" style="padding: 1rem; text-align: center; font-size: 0.9rem; color: var(--text-gray);">
                    <i class="fa-solid fa-store"></i> Sellers and Admins cannot add products to carts.
                </div>
            @endif
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-3d" style="width: 100%;">
                <i class="fa-solid fa-right-to-bracket"></i> Sign In to Purchase and Earn EXP
            </a>
        @endauth
    </div>
</div>
@endsection
