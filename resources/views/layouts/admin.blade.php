<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body { font-family: 'Instrument Sans', sans-serif; background: #f5f5f4; color: #1b1b18; min-height: 100vh; line-height: 1.5; }
            .container { max-width: 56rem; margin: 0 auto; padding: 1.5rem; }
            nav { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem; padding: 0.5rem 0; border-bottom: 1px solid #e5e5e0; background: #1b1b18; color: #fff; margin: -1.5rem -1.5rem 2rem -1.5rem; padding: 1rem 1.5rem; }
            nav a { color: #fff; text-decoration: none; padding: 0.5rem 1rem; border-radius: 0.25rem; }
            nav a:hover { background: #333; }
            .btn { display: inline-block; padding: 0.5rem 1rem; background: #1b1b18; color: #fff; border: none; border-radius: 0.25rem; cursor: pointer; font: inherit; text-decoration: none; }
            .btn:hover { background: #333; }
            .btn-danger { background: #991b1b; }
            .btn-danger:hover { background: #b91c1c; }
            .card { background: #fff; border-radius: 0.5rem; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
            table { width: 100%; border-collapse: collapse; }
            th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #e5e5e0; }
            th { font-weight: 600; }
            .alert { padding: 1rem; border-radius: 0.25rem; margin-bottom: 1rem; }
            .alert-success { background: #f0fdf4; color: #166534; }
            .alert-error { background: #fef2f2; color: #991b1b; }
            .badge { display: inline-block; padding: 0.2rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; }
            .badge-pending { background: #fef3c7; color: #92400e; }
            .badge-completed { background: #d1fae5; color: #065f46; }
            .badge-refunded { background: #e5e7eb; color: #374151; }
            .text-muted { color: #6b7280; }
            .text-sm { font-size: 0.875rem; }
        </style>
    @endif
</head>
<body>
    <div class="container">
        <nav>
            <a href="{{ route('admin.orders.index') }}">Admin — Orders</a>
            <a href="{{ route('home') }}">Back to site</a>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn" style="background: #444;">Logout</button>
            </form>
        </nav>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
