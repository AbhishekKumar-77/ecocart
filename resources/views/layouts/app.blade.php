<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EcoCart - Carbon Friendly E-Commerce')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <nav class="navbar">
            <a href="{{ route('home') }}" class="logo" id="main-logo">
                <i class="fa-solid fa-leaf text-primary"></i> <span>EcoCart</span>
            </a>
            
            <ul class="nav-links">
                <li><a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog') ? 'active' : '' }}">Shop Catalog</a></li>
                @auth
                    @if(auth()->user()->isCustomer())
                        <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                        <li><a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.index') ? 'active' : '' }}">My Orders</a></li>
                    @elseif(auth()->user()->isSeller())
                        <li><a href="{{ route('seller.dashboard') }}" class="{{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">Seller Panel</a></li>
                        <li><a href="{{ route('seller.products.index') }}" class="{{ request()->routeIs('seller.products.*') ? 'active' : '' }}">My Products</a></li>
                        <li><a href="{{ route('seller.orders') }}" class="{{ request()->routeIs('seller.orders') ? 'active' : '' }}">Seller Orders</a></li>
                    @elseif(auth()->user()->isAdmin())
                        <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Admin Panel</a></li>
                    @endif
                @endauth
            </ul>

            <div class="nav-buttons">
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('cart.index') }}" class="btn btn-secondary" style="position: relative;">
                            <i class="fa-solid fa-cart-shopping"></i> Cart
                            @php $cartCount = count(session('cart', [])) @endphp
                            @if($cartCount > 0)
                                <span style="position: absolute; top: -8px; right: -8px; background: var(--accent); color: var(--bg-dark); font-size: 0.75rem; font-weight: bold; height: 20px; width: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 5px var(--accent);">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    @endif
                    
                    <span style="color: var(--text-gray); font-size: 0.9rem; margin-right: 0.5rem;">
                        Hi, <strong>{{ auth()->user()->name }}</strong> 
                        @if(auth()->user()->isCustomer())
                            <span style="color: var(--accent); font-size: 0.8rem;">(Lvl {{ auth()->user()->level }})</span>
                        @endif
                    </span>
                    
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Join Now</a>
                @endauth
            </div>
        </nav>
    </header>

    <!-- ADD: Particle Canvas for 3D floating particles -->
    <canvas id="particle-canvas"></canvas>

    <main>
        @if(session('success'))
            <div class="alert alert-success glass-panel">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error glass-panel">
                <i class="fa-solid fa-circle-xmark"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger glass-panel">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div style="flex: 1;">
                    <ul style="list-style: none;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @if(session()->has('level_up'))
        @php $levelUpData = session('level_up') @endphp
        <div class="level-up-modal" id="lvlUpModal">
            <div class="level-up-card glass-panel">
                <span class="level-up-badge">👑</span>
                <h2 class="level-up-title">LEVEL UP!</h2>
                <p class="level-up-text">
                    Incredible! You have reached <strong>Level {{ $levelUpData['new_level'] }}</strong>! <br>
                    Your commitment to eco-friendly, carbon-conscious purchases has earned you a new reward!
                </p>
                <div class="level-up-coupon">
                    <p style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">Your Reward Coupon</p>
                    <p class="level-up-coupon-code">{{ $levelUpData['coupon_code'] }}</p>
                    <p style="font-size: 0.9rem; font-weight: bold; color: var(--text-white); margin-top: 0.25rem;">{{ $levelUpData['discount'] }}% OFF Next Order</p>
                </div>
                <button onclick="document.getElementById('lvlUpModal').style.display='none'" class="btn btn-primary" style="width: 100%;">
                    Awesome, Thank You!
                </button>
            </div>
        </div>
    @endif

    <footer class="site-footer">
        <div class="footer-shimmer"></div>
        <p>&copy; {{ date('Y') }} EcoCart — Carbon-Friendly E-Commerce Platform. Built for a greener future. 🌍</p>
    </footer>

    <!-- 3D Effects JavaScript -->
    <script src="{{ asset('js/3d-effects.js') }}"></script>
</body>
</html>
