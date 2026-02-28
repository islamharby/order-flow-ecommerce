@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 style="margin-bottom: 1rem;">Dashboard</h1>
<p style="margin-bottom: 1rem;">Hello, {{ auth()->user()->name }}.</p>
<p>
    <a href="{{ route('products.index') }}" class="btn">Browse products</a>
    <a href="{{ route('cart.show') }}" class="btn btn-secondary">View cart</a>
</p>
@endsection
