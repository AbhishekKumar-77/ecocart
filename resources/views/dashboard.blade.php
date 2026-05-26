@extends('layouts.app')

@section('title', 'My Eco Dashboard - EcoCart')

@section('content')
<div class="section-title scroll-3d">
    <i class="fa-solid fa-gauge-high text-primary"></i> Customer Eco Center
</div>

<div class="dashboard-grid">
    <!-- Left Column: Gamified Stats Profile -->
    <div class="glass-panel stats-card tilt-card glow-track scroll-3d">
        <div class="tilt-shine"></div>
        <div class="avatar-shield">
            @if($user->level <= 2)
                🌱
            @elseif($user->level <= 5)
                🌿
            @elseif($user->level <= 9)
                🌳
            @else
                ⚡
            @endif
        </div>
        
        <div class="user-name">{{ $user->name }}</div>
        <div class="user-badge">{{ $user->badge }}</div>
        
        <div style="width: 100%; margin-top: 1rem;">
            <div class="level-indicator">
                Eco Level {{ $user->level }}
            </div>
            
            <div class="progress-container">
                <div class="progress-bar" style="width: {{ $user->exp_in_current_level }}%;"></div>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; width: 100%; padding: 0 0.25rem;">
                <span class="exp-values">{{ $user->exp_in_current_level }} / 100 EXP</span>
                <span class="exp-values" style="color: var(--accent); font-weight: 500;">Next Level: {{ 100 - $user->exp_in_current_level }} EXP needed</span>
            </div>
        </div>

        <div class="stat-metric-container">
            <div class="metric-box" style="border-right: 1px solid var(--border-color);">
                <div class="metric-title">Total EXP Earned</div>
                <div class="metric-value counter-animate" data-target="{{ $user->exp }}">0</div>
                <div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.25rem;">Includes spent points</div>
            </div>
            
            <div class="metric-box">
                <div class="metric-title">Carbon Saved</div>
                <div class="metric-value counter-animate" data-target="{{ round($user->total_carbon_saved) }}" style="color: var(--accent);">
                    0
                </div>
                <div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.25rem;">kg CO₂e saved</div>
            </div>
        </div>
    </div>

    <!-- Right Column: Coupons & Active Rewards -->
    <div class="glass-panel dashboard-panel scroll-3d">
        <h3 style="font-family: var(--font-outfit); font-size: 1.3rem; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-ticket text-primary"></i> My Reward Coupons
        </h3>
        
        @if($coupons->isEmpty())
            <div style="padding: 2rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">
                <i class="fa-solid fa-circle-exclamation" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <p>No milestone discount coupons earned yet.</p>
                <p style="font-size: 0.75rem; margin-top: 0.25rem;">Level up by purchasing sustainable items to automatically unlock 10% - 25% discount coupons!</p>
            </div>
        @else
            <p style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 1rem;">
                Click on any active coupon code to select or copy it for your next eco checkout!
            </p>
            <div class="coupons-container">
                @foreach($coupons as $coupon)
                    <div class="coupon-card {{ $coupon->is_used ? 'used' : '' }} glass-panel tilt-card glow-track">
                        <div class="tilt-shine"></div>
                        <div>
                            <div class="coupon-value">{{ $coupon->discount_percent }}% OFF</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); font-weight: 500;">
                                @if($coupon->is_used)
                                    🔴 ALREADY APPLIED
                                @else
                                    🟢 ACTIVE & VALID
                                @endif
                            </div>
                        </div>
                        
                        <div class="coupon-code" onclick="navigator.clipboard.writeText('{{ $coupon->code }}'); alert('Coupon code copied to clipboard!')" title="Click to copy coupon code">
                            {{ $coupon->code }}
                        </div>
                        
                        <div class="coupon-expires">
                            @if($coupon->is_used)
                                Claimed on checkout
                            @else
                                Expires: {{ $coupon->expires_at->format('M d, Y') }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- Recommended Eco Products -->
<section style="margin-bottom: 3rem;">
    <div class="section-title scroll-3d">
        <i class="fa-solid fa-star text-primary text-pulse"></i> Recommended Sustainable Choices
    </div>
    
    @if($recommendations->isEmpty())
        <div class="glass-panel" style="padding: 2rem; text-align: center; color: var(--text-muted); font-size: 0.9rem;">
            <p>Our green recommendations are currently updated. Check back later!</p>
        </div>
    @else
        <div class="products-grid">
            @foreach($recommendations as $rec)
                <div class="product-card glass-panel tilt-card glow-track scroll-3d">
                    <div class="tilt-shine"></div>
                    <div class="product-image-container">
                        @if($rec->image_path)
                            <img src="{{ asset($rec->image_path) }}" alt="{{ $rec->name }}">
                        @else
                            <i class="fa-solid fa-image no-image"></i>
                        @endif
                    </div>
                    
                    <div class="product-details">
                        <a href="{{ route('product.show', $rec->id) }}" class="product-title">{{ $rec->name }}</a>
                        <div class="product-price">${{ number_format($rec->price, 2) }}</div>
                        
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                            <span class="carbon-badge carbon-low" style="margin-bottom: 0;">
                                <i class="fa-solid fa-seedling"></i> Low Impact
                            </span>
                            <span class="exp-tag">
                                +30 EXP
                            </span>
                        </div>

                        <div class="card-footer">
                            <a href="{{ route('product.show', $rec->id) }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem; width: 100%; text-align: center;">
                                View Product Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Recent Order History -->
<section>
    <div class="section-title scroll-3d">
        <i class="fa-solid fa-history text-primary"></i> Recent Order History
    </div>

    @if($orders->isEmpty())
        <div class="glass-panel scroll-3d" style="padding: 3rem; text-align: center; color: var(--text-muted);">
            <i class="fa-solid fa-box-open" style="font-size: 2.5rem; margin-bottom: 0.5rem;"></i>
            <p>You haven't placed any orders yet.</p>
            <a href="{{ route('catalog') }}" class="btn btn-primary" style="margin-top: 1rem;">Start Shopping Now</a>
        </div>
    @else
        <div class="table-container scroll-3d">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Net Price</th>
                        <th>EXP Earned</th>
                        <th>Carbon Saved</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td style="font-weight: bold; font-family: monospace;">#EC-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                            <td style="font-weight: bold; color: var(--accent);">${{ number_format($order->net_price, 2) }}</td>
                            <td><strong style="color: var(--primary);">+{{ $order->exp_gained }} EXP</strong></td>
                            <td style="color: var(--accent); font-weight: 500;">{{ number_format($order->carbon_saved, 2) }} kg CO<sub>2</sub>e</td>
                            <td>
                                <span style="display: inline-block; padding: 0.25rem 0.6rem; border-radius: 4px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase;
                                    @if($order->status === 'delivered') background: rgba(16,185,129,0.15); color: #a7f3d0;
                                    @elseif($order->status === 'cancelled') background: rgba(239,68,68,0.15); color: #fca5a5;
                                    @else background: rgba(245,158,11,0.15); color: #fde68a;
                                    @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary" style="padding: 0.3rem 0.75rem; font-size: 0.8rem;">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
