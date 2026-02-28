@extends('layouts.app')

@section('title', 'Products')

@section('content')
<h1 style="margin-bottom: 1.5rem;">Products</h1>
@forelse($products as $product)
    <div class="card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div style="display: flex; align-items: baseline; gap: 0.5rem; flex-wrap: wrap;">
            <strong>{{ $product->name }}</strong>
            <span class="text-muted"> — ${{ number_format($product->price, 2) }}</span>
            <strong style="font-size: 1.125rem;">Stock: {{ $product->stock_quantity }}</strong>
        </div>
        @auth
            <form action="{{ route('cart.store') }}" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock_quantity) }}" style="width: 5rem; padding: 0.5rem;">
                <button type="submit" class="btn">Add to cart</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn">Login to add to cart</a>
        @endauth
    </div>
@empty
    <p class="text-muted">No products yet.</p>
@endforelse
@endsection
