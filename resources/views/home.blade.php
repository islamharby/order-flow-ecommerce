@extends('layouts.app')

@section('title', 'Home')

@section('content')
<h1 style="margin-bottom: 1rem;">Welcome</h1>
<p style="margin-bottom: 1.5rem;">Browse products, add to cart, and checkout.</p>
<p>
    <a href="{{ route('products.index') }}" class="btn">View products</a>
    @auth
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
    @endauth
</p>
@endsection
