@extends('layouts.app')

@section('title', 'EcoCart - Shop Environmentally Friendly Products')

@section('content')
<section class="hero glass-panel scroll-3d">
    <!-- 3D Floating Elements -->
    <div class="hero-float-container">
        <div class="float-element" style="--delay: 0s; --duration: 6s; top: 10%; left: 5%;">🌱</div>
        <div class="float-element" style="--delay: 1s; --duration: 8s; top: 20%; right: 10%;">🌿</div>
        <div class="float-element" style="--delay: 2s; --duration: 7s; bottom: 15%; left: 15%;">🍃</div>
        <div class="float-element" style="--delay: 0.5s; --duration: 9s; top: 30%; right: 20%;">🌳</div>
        <div class="float-element" style="--delay: 1.5s; --duration: 5s; bottom: 25%; right: 5%;">♻️</div>
        <div class="float-element" style="--delay: 3s; --duration: 10s; top: 5%; left: 40%;">🌎</div>
    </div>
    
    <h1>Shop Sustainable, <span>Save the Planet</span></h1>
    <p>
        Browse eco-friendly products, track their carbon emissions, and earn EXP + discount coupons for choosing low-carbon alternatives. Your choices today shape a greener tomorrow.
    </p>
    <div style="display: flex; justify-content: center; gap: 1rem; position: relative; z-index: 2;">
        <a href="#catalog" class="btn btn-primary btn-3d">Start Green Shopping</a>
        @guest
            <a href="{{ route('seller.register') }}" class="btn btn-secondary">Become a Seller</a>
        @endguest
    </div>
    
    <!-- 3D Stats Bar -->
    <div class="hero-stats-bar">
        <div class="hero-stat">
            <div class="hero-stat-icon">🌿</div>
            <div class="hero-stat-value counter-animate" data-target="1250">0</div>
            <div class="hero-stat-label">Carbon Saved (kg)</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-icon">📦</div>
            <div class="hero-stat-value counter-animate" data-target="340">0</div>
            <div class="hero-stat-label">Eco Products</div>
        </div>
        <div class="hero-stat">
            <div class="hero-stat-icon">👥</div>
            <div class="hero-stat-value counter-animate" data-target="2800">0</div>
            <div class="hero-stat-label">Green Shoppers</div>
        </div>
    </div>
</section>

<div class="catalog-container" id="catalog">
    <!-- Filter Sidebar -->
    <aside class="filter-sidebar glass-panel scroll-3d">
        <h3>Filters</h3>
        <form action="{{ route('catalog') }}" method="GET">
            <div class="filter-group">
                <label for="search">Search Products</label>
                <input type="text" name="search" id="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Search by name...">
            </div>

            <div class="filter-group">
                <label for="carbon_level">Carbon Footprint Level</label>
                <select name="carbon_level" id="carbon_level" class="form-control">
                    <option value="all">All Levels</option>
                    <option value="low" {{ ($filters['carbon_level'] ?? '') === 'low' ? 'selected' : '' }}>Low (+30 EXP) 🟢</option>
                    <option value="medium" {{ ($filters['carbon_level'] ?? '') === 'medium' ? 'selected' : '' }}>Medium (+15 EXP) 🟡</option>
                    <option value="high" {{ ($filters['carbon_level'] ?? '') === 'high' ? 'selected' : '' }}>High (+5 EXP) 🔴</option>
                </select>
            </div>

            <div class="filter-group">
                <label>Price Range ($)</label>
                <div class="price-range">
                    <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" class="form-control" placeholder="Min" min="0">
                    <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" class="form-control" placeholder="Max" min="0">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 0.5rem;">
                <i class="fa-solid fa-filter"></i> Apply Filters
            </button>
            <a href="{{ route('catalog') }}" class="btn btn-secondary" style="width: 100%; margin-top: 0.5rem; text-align: center;">
                Clear Filters
            </a>
        </form>
    </aside>

    <!-- Product Grid -->
    <section>
        <div class="section-title scroll-3d">
            <i class="fa-solid fa-leaf text-primary"></i> Eco Products
        </div>
        
        @if($products->isEmpty())
            <div class="glass-panel" style="padding: 4rem; text-align: center; color: var(--text-gray);">
                <i class="fa-solid fa-box-open" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                <p style="font-size: 1.1rem; font-weight: 500;">No products match your active search filters.</p>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.25rem;">Try adjusting your carbon filters or search queries.</p>
            </div>
        @else
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card glass-panel tilt-card glow-track scroll-3d">
                        <div class="tilt-shine"></div>
                        <div class="product-image-container">
                            @if($product->image_path)
                                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                            @else
                                <i class="fa-solid fa-image no-image"></i>
                            @endif
                        </div>
                        
                        <div class="product-details">
                            <a href="{{ route('product.show', $product->id) }}" class="product-title">{{ $product->name }}</a>
                            <div class="product-price">${{ number_format($product->price, 2) }}</div>
                            
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <span class="carbon-badge carbon-{{ $product->carbon_level }}">
                                    @if($product->carbon_level === 'low')
                                        <i class="fa-solid fa-seedling"></i> Low Impact
                                    @elseif($product->carbon_level === 'medium')
                                        <i class="fa-solid fa-tree"></i> Med Impact
                                    @else
                                        <i class="fa-solid fa-industry"></i> High Impact
                                    @endif
                                </span>
                                
                                <span class="exp-tag">
                                    +{{ $product->exp_reward }} EXP
                                </span>
                            </div>
                            
                            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.25rem; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $product->description }}
                            </p>

                            <div class="card-footer">
                                <a href="{{ route('product.show', $product->id) }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
                                    View Details
                                </a>
                                
                                @auth
                                    @if(auth()->user()->isCustomer())
                                        <form action="{{ route('cart.add', $product) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
                                                <i class="fa-solid fa-cart-plus"></i> Add
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
                                        Add to Cart
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Links -->
            <div style="display: flex; justify-content: center; margin-top: 2rem;">
                {{ $products->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
