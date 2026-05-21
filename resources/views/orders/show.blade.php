@extends('layouts.app')

@section('title', 'Order Invoice Details - EcoCart')

@section('content')
<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
    <a href="{{ route('orders.index') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
        <i class="fa-solid fa-arrow-left"></i> Back to My Orders
    </a>
    
    <a href="{{ route('dashboard') }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
        <i class="fa-solid fa-gauge-high"></i> Go to Eco Dashboard
    </a>
</div>

<div class="glass-panel" style="padding: 3rem; margin-bottom: 3rem;">
    <!-- Invoice Header -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--border-color); padding-bottom: 1.5rem; margin-bottom: 2rem;">
        <div>
            <h1 style="font-family: var(--font-outfit); font-size: 2rem; font-weight: 800; color: var(--text-white);">
                Order Invoice <span style="font-family: monospace; color: var(--accent);">#EC-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
            </h1>
            <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.25rem;">
                Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}
            </p>
        </div>
        
        <div style="text-align: right;">
            <div style="display: inline-block; padding: 0.4rem 1rem; border-radius: 30px; font-size: 0.85rem; font-weight: bold; text-transform: uppercase;
                @if($order->status === 'delivered') background: rgba(16,185,129,0.15); color: #a7f3d0; border: 1px solid rgba(16,185,129,0.3);
                @elseif($order->status === 'cancelled') background: rgba(239,68,68,0.15); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3);
                @else background: rgba(245,158,11,0.15); color: #fde68a; border: 1px solid rgba(245,158,11,0.3);
                @endif">
                Status: {{ $order->status }}
            </div>
        </div>
    </div>

    <!-- Invoice Body: 2-column info summary -->
    <div class="dashboard-grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 2.5rem; gap: 2rem;">
        <div class="glass-panel" style="padding: 1.5rem; background: rgba(255,255,255,0.01);">
            <h4 style="font-family: var(--font-outfit); font-size: 1rem; margin-bottom: 0.75rem; color: var(--text-gray);">
                Transaction Totals
            </h4>
            
            <div class="summary-row" style="margin-bottom: 0.5rem; font-size: 0.85rem;">
                <span>Cart Subtotal</span>
                <span>${{ number_format($order->total_price, 2) }}</span>
            </div>

            @if($order->discount_applied > 0)
                <div class="summary-row" style="margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--accent);">
                    <span>Discount Applied</span>
                    <span>-${{ number_format($order->discount_applied, 2) }}</span>
                </div>
            @endif

            <div class="summary-row" style="border-top: 1px solid var(--border-color); padding-top: 0.5rem; font-weight: bold; font-size: 1.1rem; margin-bottom: 0; color: var(--accent);">
                <span>Total Paid</span>
                <span>${{ number_format($order->net_price, 2) }}</span>
            </div>
        </div>

        <div class="glass-panel" style="padding: 1.5rem; background: rgba(16,185,129,0.02); border-color: rgba(16,185,129,0.2);">
            <h4 style="font-family: var(--font-outfit); font-size: 1rem; margin-bottom: 0.75rem; color: var(--accent); display: flex; align-items: center; gap: 0.4rem;">
                <i class="fa-solid fa-award"></i> Environmental Rewards Credit
            </h4>
            
            <div class="summary-row" style="margin-bottom: 0.5rem; font-size: 0.85rem;">
                <span>Eco Experience points</span>
                <strong style="color: var(--text-white);">+{{ $order->exp_gained }} EXP gained</strong>
            </div>

            <div class="summary-row" style="margin-bottom: 0; font-size: 0.85rem;">
                <span>Carbon Footprint Saved</span>
                <strong style="color: var(--accent);">{{ number_format($order->carbon_saved, 2) }} kg CO<sub>2</sub>e saved</strong>
            </div>
        </div>
    </div>

    <!-- Items list table -->
    <h3 style="font-family: var(--font-outfit); font-size: 1.25rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
        <i class="fa-solid fa-list text-primary"></i> Invoice Line Items
    </h3>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Product Details</th>
                    <th>Carbon Level</th>
                    <th>Carbon Emission Snapshot</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Unit Price</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            @if($item->product)
                                <a href="{{ route('product.show', $item->product_id) }}" style="color: var(--text-white); text-decoration: none; font-weight: 600; transition: color 0.3s ease;">
                                    {{ $item->product->name }}
                                </a>
                            @else
                                <span style="color: var(--text-muted); font-style: italic;">[Product Deleted: {{ $item->product_id }}]</span>
                            @endif
                        </td>
                        <td>
                            <span class="carbon-badge carbon-{{ $item->carbon_level }}" style="margin-bottom: 0; padding: 0.15rem 0.5rem; font-size: 0.65rem;">
                                {{ $item->carbon_level }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ number_format($item->carbon_value, 2) }} kg CO<sub>2</sub>e</strong>
                        </td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right;">${{ number_format($item->price, 2) }}</td>
                        <td style="text-align: right; font-weight: bold; color: var(--accent);">${{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
