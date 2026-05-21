@extends('layouts.app')

@section('title', 'Join EcoCart - Carbon Friendly E-Commerce')

@section('content')
<div class="auth-container glass-panel tilt-card scroll-3d glow-track">
    <div class="tilt-shine"></div>
    <div class="auth-title">
        Join <span>EcoCart</span>
    </div>
    
    <div style="text-align: center; margin-bottom: 1.5rem; padding: 0.5rem; border-radius: 8px; background: rgba(255,255,255,0.03); border: 1px solid var(--border-color); font-size: 0.85rem;">
        @if($role === 'seller')
            <span style="color: var(--accent); font-weight: bold;"><i class="fa-solid fa-store"></i> SELLER ACCOUNT REGISTRATION</span>
            <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.25rem;">Sell eco-friendly products and manage carbon emissions.</p>
        @else
            <span style="color: var(--primary); font-weight: bold;"><i class="fa-solid fa-user"></i> CUSTOMER ACCOUNT REGISTRATION</span>
            <p style="color: var(--text-muted); font-size: 0.75rem; margin-top: 0.25rem;">Browse carbon details, buy green products, and earn rewards!</p>
        @endif
    </div>
    
    <form action="{{ route('register') }}" method="POST">
        @csrf
        
        <input type="hidden" name="role" value="{{ $role }}">

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required autocomplete="name" autofocus class="form-control" placeholder="John Doe">
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" class="form-control" placeholder="john@example.com">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required autocomplete="new-password" class="form-control" placeholder="Minimum 8 characters">
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required class="form-control" placeholder="••••••••">
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
            <i class="fa-solid fa-user-plus"></i> Create Eco Account
        </button>
    </form>
    
    <div class="auth-footer-text">
        Already have an account? <a href="{{ route('login') }}">Sign In</a>
        <br>
        @if($role === 'customer')
            <a href="{{ route('seller.register') }}" style="display: block; margin-top: 0.75rem; font-size: 0.8rem; font-weight: normal; color: var(--text-muted);">
                Are you a seller? <span style="color: var(--accent); font-weight: 500;">Register as Seller here &rarr;</span>
            </a>
        @else
            <a href="{{ route('register') }}" style="display: block; margin-top: 0.75rem; font-size: 0.8rem; font-weight: normal; color: var(--text-muted);">
                Are you a shopper? <span style="color: var(--primary); font-weight: 500;">Register as Customer here &rarr;</span>
            </a>
        @endif
    </div>
</div>
@endsection
