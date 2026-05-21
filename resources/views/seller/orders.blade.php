@extends('layouts.app')

@section('title', 'Manage Customer Orders - Seller Center')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('seller.dashboard') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
        <i class="fa-solid fa-arrow-left"></i> Back to Seller Dashboard
    </a>
</div>

<div class="section-title">
    <i class="fa-solid fa-list-check text-primary"></i> Customer Orders Management
</div>

@if($orders->isEmpty())
    <div class="glass-panel" style="padding: 4rem; text-align: center; color: var(--text-gray);">
        <i class="fa-solid fa-receipt" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
        <p style="font-size: 1.1rem; font-weight: 500;">No customer orders found.</p>
        <p style="font-size: 0.9rem; color: var(--text-muted); margin-top: 0.25rem;">Orders will appear here automatically when customer transactions contain your inventory items.</p>
    </div>
@else
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Order Reference</th>
                    <th>Purchase Date</th>
                    <th>Customer Name</th>
                    <th>Net Invoice Total</th>
                    <th>Current Status</th>
                    <th>Adjust Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td style="font-weight: bold; font-family: monospace;">#EC-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $order->created_at->format('M d, Y h:i A') }}</td>
                        <td><strong>{{ $order->user ? $order->user->name : 'Deleted Account' }}</strong></td>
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

    <!-- Pagination -->
    <div style="display: flex; justify-content: center; margin-top: 2rem;">
        {{ $orders->links() }}
    </div>
@endif
@endsection
