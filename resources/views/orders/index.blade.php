@extends('layouts.app')

@section('title', 'My Orders - EcoCart')

@section('content')
<div class="section-title">
    <i class="fa-solid fa-box text-primary"></i> My Order History
</div>

@if($orders->isEmpty())
    <div class="glass-panel" style="padding: 4rem; text-align: center; color: var(--text-gray);">
        <i class="fa-solid fa-box-open" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
        <p style="font-size: 1.1rem; font-weight: 500;">You have not placed any orders yet.</p>
        <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.25rem;">Start purchasing low carbon products to earn experience points!</p>
        <a href="{{ route('catalog') }}" class="btn btn-primary" style="margin-top: 1.5rem;">Browse Eco Store</a>
    </div>
@else
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date Placed</th>
                    <th>Subtotal</th>
                    <th>Discount Used</th>
                    <th>Net Total Paid</th>
                    <th>EXP Points Earned</th>
                    <th>Carbon Saved (kg)</th>
                    <th>Order Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td style="font-weight: bold; font-family: monospace;">#EC-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                        <td>${{ number_format($order->total_price, 2) }}</td>
                        <td style="color: var(--accent); font-weight: 500;">
                            @if($order->discount_applied > 0)
                                -${{ number_format($order->discount_applied, 2) }}
                            @else
                                $0.00
                            @endif
                        </td>
                        <td style="font-weight: bold; color: var(--accent);">${{ number_format($order->net_price, 2) }}</td>
                        <td><strong style="color: var(--primary);">+{{ $order->exp_gained }} EXP</strong></td>
                        <td style="color: var(--accent); font-weight: bold;">{{ number_format($order->carbon_saved, 2) }} kg</td>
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
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary" style="padding: 0.35rem 0.75rem; font-size: 0.8rem;">
                                View Invoice
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div style="display: flex; justify-content: center; margin-top: 2rem;">
        {{ $orders->links() }}
    </div>
@endif
@endsection
