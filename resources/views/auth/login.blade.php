@extends('layouts.app')

@section('title', 'Login - EcoCart')

@section('content')
<div class="auth-container glass-panel tilt-card scroll-3d glow-track">
    <div class="tilt-shine"></div>
    <div class="auth-title">Welcome Back to <span>EcoCart</span></div>
    
    <form action="{{ route('login') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" autofocus class="form-control" placeholder="name@domain.com">
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required autocomplete="current-password" class="form-control" placeholder="••••••••">
        </div>

        <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
            <input type="checkbox" name="remember" id="remember" style="accent-color: var(--primary); height: 16px; width: 16px; cursor: pointer;">
            <label for="remember" style="margin-bottom: 0; cursor: pointer; user-select: none; font-size: 0.85rem;">Remember my session</label>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
            <i class="fa-solid fa-right-to-bracket"></i> Sign In to EcoCart
        </button>
    </form>
    
    <div class="auth-footer-text">
        Don't have an account? <a href="{{ route('register') }}">Create an account</a>
    </div>
</div>
@endsection
