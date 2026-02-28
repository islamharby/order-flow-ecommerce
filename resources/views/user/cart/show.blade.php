@extends('layouts.app')

@section('title', 'Cart')

@section('content')
<h1 style="margin-bottom: 1.5rem;">Cart</h1>
@if($items->isEmpty())
    <p class="text-muted">Your cart is empty.</p>
    <a href="{{ route('products.index') }}" class="btn">Browse products</a>
@else
    <table class="card" style="padding: 0;">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>{{ $item->productName ?? '—' }}</td>
                    <td>${{ $item->productPrice ?? '—' }}</td>
                    <td>
                        <form action="{{ route('cart.update', $item->productId) }}" method="POST" style="display: inline-flex; gap: 0.25rem;">
                            @csrf
                            @method('PUT')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="0" style="width: 4rem; padding: 0.25rem;">
                            <button type="submit" class="btn btn-secondary" style="padding: 0.25rem 0.5rem;">Update</button>
                        </form>
                    </td>
                    <td>${{ $item->lineTotal() ?? '—' }}</td>
                    <td>
                        <form action="{{ route('cart.destroy', $item->productId) }}" method="POST" style="display: inline;" onsubmit="return confirm('Remove this item?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; background: #fef2f2; color: #991b1b;">Remove</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p style="margin: 1rem 0;"><strong>Total: ${{ number_format($totalAmount, 2) }}</strong></p>
    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <button type="submit" class="btn">Checkout</button>
    </form>
@endif
@endsection
