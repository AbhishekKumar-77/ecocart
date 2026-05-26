@extends('layouts.app')

@section('title', $product->name . ' - EcoCart Details')

@section('content')
<div style="margin-bottom: 2rem;" class="scroll-3d visible">
    <a href="{{ route('catalog') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
        <i class="fa-solid fa-arrow-left"></i> Back to Shop Catalog
    </a>
</div>

<div class="scroll-detail-container">
    <!-- Left: Sticky 3D Showcase Panel -->
    <div class="detail-sticky-showcase">
        <div class="showcase-visual-wrapper">
            <!-- Pulsing 3D Eco Orbit Ring -->
            <div class="eco-orbit-ring"></div>
            <div class="eco-orbit-ring inner"></div>
            
            <!-- Neon glow light behind the image -->
            <div class="showcase-glow-orb"></div>
            
            <!-- Immersive Product Image Container -->
            <div class="immersive-product-img-container">
                @if($product->image_path)
                    <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="immersive-product-img">
                @else
                    <i class="fa-solid fa-image no-image immersive-product-img" style="font-size: 8rem; display: flex; align-items: center; justify-content: center;"></i>
                @endif
            </div>

            <!-- Floater Carbon level badge -->
            <div class="showcase-floating-badge-container">
                <span class="carbon-badge carbon-{{ $product->carbon_level }} showcase-badge-pulse">
                    @if($product->carbon_level === 'low')
                        <i class="fa-solid fa-seedling"></i> Low Carbon Rating
                    @elseif($product->carbon_level === 'medium')
                        <i class="fa-solid fa-tree"></i> Med Carbon Rating
                    @else
                        <i class="fa-solid fa-industry"></i> High Carbon Rating
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- Right: Scrolling Product Info Dossier -->
    <div class="detail-scroll-info">
        <!-- Section 1: Overview Specifications -->
        <div class="scroll-card glass-panel glow-track scroll-3d visible" id="spec-card">
            <div class="tilt-shine"></div>
            <div class="card-eco-header">
                <span class="seller-tag"><i class="fa-solid fa-store"></i> Sold by GreenLife EcoStore</span>
                <span class="stock-badge @if($product->stock > 0) in-stock @else out-of-stock @endif">
                    @if($product->stock > 0)
                        <i class="fa-solid fa-check-circle"></i> In Stock ({{ $product->stock }})
                    @else
                        <i class="fa-solid fa-times-circle"></i> Out of Stock
                    @endif
                </span>
            </div>
            
            <h1 class="scroll-card-title">{{ $product->name }}</h1>
            
            <div class="price-container">
                <span class="currency-symbol">$</span>
                <span class="numeric-price">{{ number_format($product->price, 2) }}</span>
            </div>

            <p class="scroll-card-description">
                {{ $product->description }}
            </p>
            
            <!-- Specs Quick Grid -->
            <div class="quick-specs-grid">
                <div class="spec-cell">
                    <div class="cell-label">Product Type</div>
                    <div class="cell-val">Ecological Specimen</div>
                </div>
                <div class="spec-cell">
                    <div class="cell-label">Material Base</div>
                    <div class="cell-val">
                        @if($product->carbon_level === 'low')
                            Organic & Degradable
                        @elseif($product->carbon_level === 'medium')
                            Recycled & Eco-Alloy
                        @else
                            Heavy Alloy / Polymer
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Ecological Footprint Impact Assessment -->
        <div class="scroll-card glass-panel glow-track scroll-3d visible" id="impact-card">
            <div class="tilt-shine"></div>
            <h3 class="card-section-title">
                <i class="fa-solid fa-leaf text-primary"></i> Carbon Audit & Impact Score
            </h3>
            <p style="font-size: 0.9rem; color: var(--text-gray); margin-bottom: 1.5rem; line-height: 1.5;">
                Every EcoCart product undergoes an environmental lifecycle assessment to measure greenhouse gas emissions.
            </p>

            <div class="impact-metrics-row">
                <!-- Numerical Carbon Value -->
                <div class="impact-metric-panel">
                    <div class="metric-icon-circle low">
                        <i class="fa-solid fa-cloud"></i>
                    </div>
                    <div class="metric-stats">
                        <div class="metric-label">Product Carbon Footprint</div>
                        <div class="metric-value">{{ number_format($product->carbon_value, 2) }} <span style="font-size: 0.8rem; font-weight: normal; color: var(--text-muted);">kg CO₂e</span></div>
                    </div>
                </div>

                <!-- Green Rating comparison -->
                <div class="impact-metric-panel">
                    <div class="metric-icon-circle medium">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <div class="metric-stats">
                        <div class="metric-label">Emission Category</div>
                        <div class="metric-value" style="color: 
                            @if($product->carbon_level === 'low') #34d399
                            @elseif($product->carbon_level === 'medium') #fbbf24
                            @else #f87171
                            @endif; text-transform: capitalize;">
                            {{ $product->carbon_level }} Impact
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dynamic Comparison Bar -->
            <div class="impact-comparison-box">
                <div style="display: flex; justify-content: space-between; font-size: 0.8rem; color: var(--text-gray); margin-bottom: 0.5rem;">
                    <span>EcoCart Footprint: <strong>{{ $product->carbon_value }}kg</strong></span>
                    <span>Standard Equivalent: <strong>{{ number_format($product->carbon_value * 3.5, 1) }}kg</strong></span>
                </div>
                <div class="comparison-bar-track">
                    <div class="comparison-bar-fill green-glow" style="width: {{ max(10, min(100, (1 / 3.5) * 100)) }}%;"></div>
                </div>
                <div style="font-size: 0.8rem; text-align: center; color: var(--accent); margin-top: 0.75rem; font-weight: 500;">
                    🌿 Saving approximately {{ number_format($product->carbon_value * 2.5, 2) }}kg CO₂e compared to standard retail!
                </div>
            </div>
        </div>

        <!-- Section 3: Gamified Rewards & Progression Details -->
        <div class="scroll-card glass-panel glow-track scroll-3d visible" id="rewards-card">
            <div class="tilt-shine"></div>
            <h3 class="card-section-title">
                <i class="fa-solid fa-trophy text-primary"></i> Eco Rewards & Level Progress
            </h3>
            <p style="font-size: 0.9rem; color: var(--text-gray); margin-bottom: 1.5rem; line-height: 1.5;">
                Advance your sustainable customer profile and unlock coupons for choosing carbon-conscious items.
            </p>

            <div class="reward-points-badge">
                <div class="points-circle">
                    <span class="points-number">+{{ $product->exp_reward }}</span>
                    <span class="points-lbl">EXP</span>
                </div>
                <div class="points-explain">
                    <div class="explain-title">Carbon Friendly Shopping Quest</div>
                    <div class="explain-body">
                        Purchase this product to earn <strong>{{ $product->exp_reward }} Eco Experience Points</strong>, directly contributing to your customer rank!
                    </div>
                </div>
            </div>

            @auth
                @if(auth()->user()->isCustomer())
                    <div class="dashboard-progress-holder">
                        <div class="progress-details-text">
                            <span>Your Level: <strong>Lvl {{ auth()->user()->level }}</strong></span>
                            <span>{{ auth()->user()->exp }}/100 EXP</span>
                        </div>
                        <div class="progress-container">
                            <div class="progress-bar" style="width: {{ auth()->user()->exp }}%"></div>
                        </div>
                        @php $potentialExp = auth()->user()->exp + $product->exp_reward; @endphp
                        @if($potentialExp >= 100)
                            <div style="font-size: 0.8rem; color: #a7f3d0; margin-top: 0.5rem; display: flex; align-items: center; gap: 0.25rem;">
                                <i class="fa-solid fa-angles-up"></i> <strong>Level Up Triggered!</strong> Purchasing this will unlock a discount coupon!
                            </div>
                        @else
                            <div style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem;">
                                Purchase shifts you to <strong>{{ $potentialExp }} EXP</strong> ({{ 100 - $potentialExp }} EXP to next level up).
                            </div>
                        @endif
                    </div>
                @endif
            @endauth
        </div>

        <!-- Section 4: Checkout Actions -->
        <div class="scroll-card glass-panel glow-track scroll-3d visible" id="purchase-card">
            <div class="tilt-shine"></div>
            <h3 class="card-section-title">
                <i class="fa-solid fa-cart-shopping text-primary"></i> Purchase Sustainable Item
            </h3>

            @auth
                @if(auth()->user()->isCustomer())
                    @if($product->stock > 0)
                        <form action="{{ route('cart.add', $product) }}" method="POST" class="checkout-actions-form">
                            @csrf
                            <div class="qty-selection-box">
                                <label for="quantity" class="qty-label">Quantity</label>
                                <div class="qty-picker">
                                    <button type="button" class="qty-btn minus-btn" onclick="adjustQty(-1)"><i class="fa-solid fa-minus"></i></button>
                                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control qty-input">
                                    <button type="button" class="qty-btn plus-btn" onclick="adjustQty(1)"><i class="fa-solid fa-plus"></i></button>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-3d checkout-submit-btn">
                                <i class="fa-solid fa-cart-plus"></i> Add Sustainable Product to Cart
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary" disabled style="width: 100%; cursor: not-allowed; opacity: 0.6; height: 50px;">
                            <i class="fa-solid fa-circle-xmark"></i> Out of Stock - Check back later
                        </button>
                    @endif
                @else
                    <div class="glass-panel" style="padding: 1.5rem; text-align: center; font-size: 0.95rem; color: var(--text-gray); border-color: rgba(255,255,255,0.04);">
                        <i class="fa-solid fa-store" style="font-size: 1.5rem; color: var(--accent); margin-bottom: 0.5rem; display: block;"></i>
                        Sellers and Admins are excluded from purchase interactions.
                    </div>
                @endif
            @else
                <div style="text-align: center;">
                    <p style="font-size: 0.9rem; color: var(--text-gray); margin-bottom: 1.25rem;">
                        Join the eco-shopping revolution, accumulate points, and unlock visual milestones!
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-primary btn-3d" style="width: 100%; height: 50px;">
                        <i class="fa-solid fa-right-to-bracket"></i> Sign In to Purchase and Earn EXP
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>

<script>
    function adjustQty(amount) {
        const input = document.getElementById('quantity');
        if (!input) return;
        
        let val = parseInt(input.value) || 1;
        val += amount;
        
        const min = parseInt(input.min) || 1;
        const max = parseInt(input.max) || 99;
        
        if (val >= min && val <= max) {
            input.value = val;
        }
    }
</script>
@endsection
