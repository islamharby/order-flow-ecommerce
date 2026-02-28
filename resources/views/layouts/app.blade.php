<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body { font-family: 'Instrument Sans', sans-serif; background: #f5f5f4; color: #1b1b18; min-height: 100vh; line-height: 1.5; }
            .container { max-width: 56rem; margin: 0 auto; padding: 1.5rem; }
            nav { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem; padding: 0.5rem 0; border-bottom: 1px solid #e5e5e0; }
            nav a { color: #1b1b18; text-decoration: none; padding: 0.5rem 1rem; border-radius: 0.25rem; }
            nav a:hover { background: #e5e5e0; }
            .btn { display: inline-block; padding: 0.5rem 1rem; background: #1b1b18; color: #fff; border: none; border-radius: 0.25rem; cursor: pointer; font: inherit; text-decoration: none; }
            .btn:hover { background: #333; }
            .btn-secondary { background: #e5e5e0; color: #1b1b18; }
            .btn-secondary:hover { background: #d4d4d4; }
            .card { background: #fff; border-radius: 0.5rem; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #e5e5e0; }
            th { font-weight: 600; }
            .alert { padding: 1rem; border-radius: 0.25rem; margin-bottom: 1rem; }
            .alert-error { background: #fef2f2; color: #991b1b; }
            .alert-success { background: #f0fdf4; color: #166534; }
            .form-group { margin-bottom: 1rem; }
            .form-group label { display: block; margin-bottom: 0.25rem; font-weight: 500; }
            .form-group input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #d4d4d4; border-radius: 0.25rem; font: inherit; }
            .form-group input:focus { outline: none; border-color: #1b1b18; }
            .text-sm { font-size: 0.875rem; }
            .text-muted { color: #6b7280; }
        </style>
    @endif
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ route('home') }}">{{ config('app.name') }}</a>
            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <a href="{{ route('products.index') }}">Products</a>
                <a href="{{ route('cart.show') }}">Cart</a>
                @auth
                    @if(auth()->user()->role === \App\Enums\UserRole::Admin)
                        <a href="{{ route('admin.orders.index') }}">Admin</a>
                    @else
                        <a href="{{ route('user.dashboard') }}">Dashboard</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </nav>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <ul style="list-style: none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
