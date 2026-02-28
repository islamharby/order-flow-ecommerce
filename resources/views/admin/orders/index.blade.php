@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<h1 style="margin-bottom: 1.5rem;">Orders</h1>
@forelse($orders as $order)
    <div class="card" style="margin-bottom: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 0.75rem;">
            <strong>Order #{{ $order->id }}</strong>
            <span class="badge badge-{{ $order->status->value }}">{{ ucfirst($order->status->value) }}</span>
            <span class="text-muted">${{ number_format($order->total_amount, 2) }}</span>
            <span class="text-muted text-sm">{{ $order->created_at->format('M j, Y H:i') }}</span>
            @if($order->status !== \App\Enums\OrderStatus::Refunded)
                <form action="{{ route('admin.orders.refund', $order) }}" method="POST" style="display: inline;" onsubmit="return confirm('Refund this order?');">
                    @csrf
                    <button type="submit" class="btn btn-danger">Refund</button>
                </form>
            @endif
        </div>
        <p class="text-sm text-muted">{{ $order->user?->name ?? 'User' }} ({{ $order->user?->email ?? $order->user_id }})</p>
        <table style="margin-top: 0.5rem;">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Unit price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? '—' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format($item->unit_price, 2) }}</td>
                        <td>${{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@empty
    <p class="text-muted">No orders yet.</p>
@endforelse
@endsection
