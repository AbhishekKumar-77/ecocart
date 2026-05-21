@extends('layouts.app')

@section('title', 'Secure Checkout - EcoCart')

@section('content')
<div class="section-title">
    <i class="fa-solid fa-credit-card text-primary"></i> Eco Checkout
</div>

<div class="cart-grid">
    <!-- Left Column: Checkout details -->
    <div>
        <!-- Order Items Review -->
        <div class="glass-panel" style="padding: 2rem; margin-bottom: 2rem;">
            <h3 style="font-family: var(--font-outfit); font-size: 1.25rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fa-solid fa-list-check text-primary"></i> Review Order Items
            </h3>
            
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @foreach($cart as $productId => $details)
                    <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 0.75rem; border-bottom: 1px solid rgba(255,255,255,0.03);">
                        <div>
                            <span style="font-weight: 600;">{{ $details['name'] }}</span>
                            <span style="color: var(--text-muted); font-size: 0.85rem; margin-left: 0.5rem;">x {{ $details['quantity'] }}</span>
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">
                                Carbon: <span class="carbon-badge carbon-{{ $details['carbon_level'] }}" style="padding: 0.1rem 0.4rem; font-size: 0.6rem; margin-bottom: 0;">{{ $details['carbon_level'] }}</span> 
                                ({{ $details['carbon_value'] }} kg CO<sub>2</sub>e per unit)
                            </div>
                        </div>
                        <span style="font-weight: bold; color: var(--text-white);">${{ number_format($details['price'] * $details['quantity'], 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Coupon Application Section -->
        <div class="glass-panel" style="padding: 2rem;">
            <h3 style="font-family: var(--font-outfit); font-size: 1.25rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fa-solid fa-ticket text-primary"></i> Apply Eco Coupon Discount
            </h3>

            <!-- Standard Coupon Form -->
            <form action="{{ route('checkout.coupon') }}" method="POST" style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
                @csrf
                <div style="flex: 1;">
                    <input type="text" name="coupon_code" id="coupon_code" value="{{ $coupon ? $coupon->code : '' }}" placeholder="Enter Coupon Code (e.g. ECOLEVEL3-XYZ)" class="form-control" style="height: 44px;">
                </div>
                <button type="submit" class="btn btn-secondary" style="height: 44px; padding: 0 1.5rem;">
                    Apply Coupon
                </button>
            </form>

            <!-- Available Coupons Dropdown selection (Luxurious Feature!) -->
            @if($availableCoupons->isEmpty())
                <p style="font-size: 0.85rem; color: var(--text-muted); text-align: center;">
                    You don't have any available milestone coupons yet. Complete orders of eco products to earn EXP, level up, and unlock coupons!
                </p>
            @else
                <div style="border-top: 1px dashed var(--border-color); padding-top: 1.25rem;">
                    <label style="display: block; font-size: 0.85rem; color: var(--text-gray); margin-bottom: 0.5rem; font-weight: 500;">
                        Or select one of your earned coupons:
                    </label>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 0.75rem;">
                        @foreach($availableCoupons as $availCoupon)
                            <form action="{{ route('checkout.coupon') }}" method="POST">
                                @csrf
                                <input type="hidden" name="coupon_code" value="{{ $availCoupon->code }}">
                                <button type="submit" class="glass-panel" style="width: 100%; text-align: left; padding: 0.75rem 1rem; cursor: pointer; color: var(--text-white); border-color: {{ ($coupon && $coupon->code === $availCoupon->code) ? 'var(--primary)' : 'var(--border-color)' }}; background: {{ ($coupon && $coupon->code === $availCoupon->code) ? 'rgba(16,185,129,0.06)' : 'rgba(255,255,255,0.01)' }}; transition: all 0.3s ease;">
                                    <div style="font-family: var(--font-outfit); font-weight: bold; color: var(--accent);">{{ $availCoupon->discount_percent }}% Discount</div>
                                    <div style="font-family: monospace; font-size: 0.8rem; margin: 0.25rem 0;">{{ $availCoupon->code }}</div>
                                    <div style="font-size: 0.7rem; color: var(--text-muted);">Exp: {{ $availCoupon->expires_at->format('M d, Y') }}</div>
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Totals & Place Order -->
    <div class="cart-summary glass-panel">
        <h3 style="font-family: var(--font-outfit); font-size: 1.3rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.75rem;">
            Order Totals
        </h3>

        <div class="summary-row">
            <span>Subtotal</span>
            <span>${{ number_format($totalPrice, 2) }}</span>
        </div>

        @if($coupon)
            <div class="summary-row" style="color: var(--accent);">
                <span>Discount ({{ $coupon->discount_percent }}%)</span>
                <span>-${{ number_format($discount, 2) }}</span>
            </div>
            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: -1rem; margin-bottom: 1.25rem; text-align: right;">
                Coupon <strong style="color: var(--accent);">{{ $coupon->code }}</strong> applied
            </div>
        @endif

        <div class="glass-panel" style="padding: 1.25rem; margin-bottom: 1.5rem; border-color: rgba(16, 185, 129, 0.2); background: rgba(16, 185, 129, 0.02);">
            <h4 style="font-family: var(--font-outfit); font-size: 0.95rem; color: var(--accent); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.4rem;">
                <i class="fa-solid fa-award"></i> Carbon Rewards Credit
            </h4>
            
            <div class="summary-row" style="margin-bottom: 0; font-size: 0.85rem;">
                <span>EXP Earned in Order</span>
                <strong style="color: var(--text-white);">+{{ $totalExpGained }} EXP</strong>
            </div>
        </div>

        <div class="summary-row total">
            <span>Net Price</span>
            <span>${{ number_format($netPrice, 2) }}</span>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem; height: 48px; font-size: 1rem;">
                <i class="fa-solid fa-leaf"></i> Place Order & Claim EXP
            </button>
        </form>

        <a href="{{ route('cart.index') }}" class="btn btn-secondary" style="width: 100%; margin-top: 0.5rem; text-align: center;">
            Return to Shopping Cart
        </a>
    </div>
</div>
@endsection
