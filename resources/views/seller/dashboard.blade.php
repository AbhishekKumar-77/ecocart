@extends('layouts.app')

@section('title', 'Seller Dashboard - EcoCart')

@section('content')
<div class="section-title">
    <i class="fa-solid fa-store text-primary"></i> Seller Admin Center
</div>

<!-- 3-Column stats grid -->
<div class="dashboard-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 3rem;">
    <!-- Metric 1 -->
    <div class="glass-panel" style="padding: 2rem; text-align: center;">
        <div style="font-size: 2rem; color: var(--accent); margin-bottom: 0.5rem;">
            <i class="fa-solid fa-wallet"></i>
        </div>
        <div class="metric-title" style="font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted);">
            Store Total Earnings
        </div>
        <div class="metric-value" style="font-size: 2.25rem; font-family: var(--font-outfit); font-weight: 800; color: var(--text-white); margin-top: 0.25rem;">
            ${{ number_format($totalSales, 2) }}
        </div>
    </div>
    
    <!-- Metric 2 -->
    <div class="glass-panel" style="padding: 2rem; text-align: center;">
        <div style="font-size: 2rem; color: var(--primary); margin-bottom: 0.5rem;">
            <i class="fa-solid fa-boxes-stacked"></i>
        </div>
        <div class="metric-title" style="font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted);">
            Active Products Uploaded
        </div>
        <div class="metric-value" style="font-size: 2.25rem; font-family: var(--font-outfit); font-weight: 800; color: var(--text-white); margin-top: 0.25rem;">
            {{ $productsCount }}
        </div>
    </div>

    <!-- Metric 3 -->
    <div class="glass-panel" style="padding: 2rem; text-align: center;">
        <div style="font-size: 2rem; color: var(--accent); margin-bottom: 0.5rem;">
            <i class="fa-solid fa-truck-ramp-box"></i>
        </div>
        <div class="metric-title" style="font-size: 0.8rem; text-transform: uppercase; color: var(--text-muted);">
            Total Item Units Sold
        </div>
        <div class="metric-value" style="font-size: 2.25rem; font-family: var(--font-outfit); font-weight: 800; color: var(--text-white); margin-top: 0.25rem;">
            {{ $totalItemsSold }}
        </div>
    </div>
</div>

<!-- Shortcuts Panel -->
<div class="glass-panel" style="padding: 2rem; margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h3 style="font-family: var(--font-outfit); font-weight: 700;">Catalog Management Shortcuts</h3>
        <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 0.25rem;">Quickly add new green products or manage active inventory levels.</p>
    </div>
    
    <div style="display: flex; gap: 1rem;">
        <a href="{{ route('seller.products.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-circle-plus"></i> Add New Product
        </a>
        <a href="{{ route('seller.products.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-boxes-packing"></i> Manage Product Inventory
        </a>
    </div>
</div>

<!-- Recent Orders Section -->
<section>
    <div class="section-title" style="display: flex; justify-content: space-between; align-items: center;">
        <span><i class="fa-solid fa-receipt text-primary"></i> Recent Customer Orders</span>
        <a href="{{ route('seller.orders') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
            View All Orders &rarr;
        </a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="glass-panel" style="padding: 3rem; text-align: center; color: var(--text-muted);">
            <i class="fa-solid fa-receipt" style="font-size: 2.5rem; margin-bottom: 0.5rem;"></i>
            <p>No customer orders have been received yet for your product list.</p>
        </div>
    @else
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Order Date</th>
                        <th>Order Value</th>
                        <th>Order Status</th>
                        <th>Modify Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                        <tr>
                            <td style="font-weight: bold; font-family: monospace;">#EC-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                            <td style="font-weight: bold; color: var(--accent);">${{ number_format($order->net_price, 2) }}</td>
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
                                <form action="{{ route('seller.orders.status', $order) }}" method="POST" style="display: flex; gap: 0.5rem;">
                                    @csrf
                                    <select name="status" class="form-control" style="width: 140px; padding: 0.25rem 0.5rem; height: 32px; font-size: 0.8rem;">
                                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn btn-secondary" style="padding: 0 0.75rem; height: 32px; font-size: 0.8rem;">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
