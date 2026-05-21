@extends('layouts.app')

@section('title', 'Admin Platform Monitoring - EcoCart')

@section('content')
<div class="section-title">
    <i class="fa-solid fa-screwdriver-wrench text-primary"></i> Administrator Control Center
</div>

<!-- 4-Column stats grid -->
<div class="dashboard-grid" style="grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 3rem;">
    <!-- Customers -->
    <div class="glass-panel" style="padding: 1.5rem; text-align: center;">
        <div style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.25rem;">
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="metric-title" style="font-size: 0.75rem;">Total Customers</div>
        <div class="metric-value" style="font-size: 1.75rem; font-family: var(--font-outfit); font-weight: 800; color: var(--text-white);">
            {{ $totalCustomers }}
        </div>
    </div>
    
    <!-- Sellers -->
    <div class="glass-panel" style="padding: 1.5rem; text-align: center;">
        <div style="font-size: 1.5rem; color: var(--accent); margin-bottom: 0.25rem;">
            <i class="fa-solid fa-store"></i>
        </div>
        <div class="metric-title" style="font-size: 0.75rem;">Total Sellers</div>
        <div class="metric-value" style="font-size: 1.75rem; font-family: var(--font-outfit); font-weight: 800; color: var(--text-white);">
            {{ $totalSellers }}
        </div>
    </div>

    <!-- Products -->
    <div class="glass-panel" style="padding: 1.5rem; text-align: center;">
        <div style="font-size: 1.5rem; color: var(--primary); margin-bottom: 0.25rem;">
            <i class="fa-solid fa-box"></i>
        </div>
        <div class="metric-title" style="font-size: 0.75rem;">Total Products</div>
        <div class="metric-value" style="font-size: 1.75rem; font-family: var(--font-outfit); font-weight: 800; color: var(--text-white);">
            {{ $totalProducts }}
        </div>
    </div>

    <!-- Carbon Saved -->
    <div class="glass-panel" style="padding: 1.5rem; text-align: center; border-color: rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.03);">
        <div style="font-size: 1.5rem; color: var(--accent); margin-bottom: 0.25rem;">
            <i class="fa-solid fa-earth-americas"></i>
        </div>
        <div class="metric-title" style="font-size: 0.75rem; color: var(--accent);">Carbon Saved (CO<sub>2</sub>e)</div>
        <div class="metric-value" style="font-size: 1.75rem; font-family: var(--font-outfit); font-weight: 800; color: var(--accent);">
            {{ number_format($totalCarbonSaved, 2) }} kg
        </div>
    </div>
</div>

<div class="dashboard-grid" style="grid-template-columns: 2fr 1.1fr; gap: 2.5rem;">
    <!-- Left Panel: Product Monitoring -->
    <div class="glass-panel dashboard-panel">
        <h3 style="font-family: var(--font-outfit); font-size: 1.3rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-shield text-primary"></i> Misleading Carbon Verification Monitoring
        </h3>
        
        @if($products->isEmpty())
            <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No products uploaded to monitor.</p>
        @else
            <div class="table-container">
                <table style="font-size: 0.9rem;">
                    <thead>
                        <tr>
                            <th>Product Info</th>
                            <th>Seller</th>
                            <th>Carbon Info</th>
                            <th style="text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td>
                                    <div style="font-weight: 600;">{{ $product->name }}</div>
                                    <div style="font-size: 0.75rem; color: var(--accent);">${{ number_format($product->price, 2) }}</div>
                                </td>
                                <td>
                                    <div style="font-size: 0.85rem; font-weight: 500;">{{ $product->seller ? $product->seller->name : 'N/A' }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $product->seller ? $product->seller->email : '' }}</div>
                                </td>
                                <td>
                                    <span class="carbon-badge carbon-{{ $product->carbon_level }}" style="margin-bottom: 0.25rem; padding: 0.15rem 0.4rem; font-size: 0.6rem;">
                                        {{ $product->carbon_level }}
                                    </span>
                                    <div style="font-size: 0.75rem; color: var(--text-gray);">
                                        {{ number_format($product->carbon_value, 2) }} kg CO<sub>2</sub>e
                                    </div>
                                </td>
                                <td>
                                    <form action="{{ route('admin.products.toggle', $product) }}" method="POST" onsubmit="return confirm('WARNING: Are you sure you want to remove this product? This action is taken to combat greenwashing and fake/misleading carbon entries!');">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" style="padding: 0.35rem 0.6rem; font-size: 0.75rem; height: auto;">
                                            <i class="fa-solid fa-ban"></i> Flag & Remove
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="display: flex; justify-content: center; margin-top: 1.5rem;">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Right Panel: User/Seller Monitoring -->
    <div class="glass-panel dashboard-panel">
        <h3 style="font-family: var(--font-outfit); font-size: 1.3rem; margin-bottom: 1.25rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-users-gear text-primary"></i> Account Logs
        </h3>
        
        @if($users->isEmpty())
            <p style="color: var(--text-muted); text-align: center; padding: 2rem;">No registered accounts.</p>
        @else
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                @foreach($users as $usr)
                    <div class="glass-panel" style="padding: 1rem; background: rgba(255,255,255,0.01); display: flex; flex-direction: column; gap: 0.25rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 600; font-size: 0.9rem;">{{ $usr->name }}</span>
                            
                            <span style="font-size: 0.65rem; font-weight: bold; text-transform: uppercase; padding: 0.15rem 0.4rem; border-radius: 4px;
                                @if($usr->role === 'admin') background: rgba(239,68,68,0.15); color: #fca5a5;
                                @elseif($usr->role === 'seller') background: rgba(245,158,11,0.15); color: #fde68a;
                                @else background: rgba(16,185,129,0.15); color: #a7f3d0;
                                @endif">
                                {{ $usr->role }}
                            </span>
                        </div>
                        
                        <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $usr->email }}</div>
                        
                        @if($usr->isCustomer())
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.25rem; font-size: 0.75rem; border-top: 1px dashed rgba(255,255,255,0.04); padding-top: 0.25rem;">
                                <span style="color: var(--accent);">Level {{ $usr->level }}</span>
                                <span style="color: var(--text-muted);">{{ $usr->exp }} EXP</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            
            <div style="display: flex; justify-content: center; margin-top: 1.5rem;">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
