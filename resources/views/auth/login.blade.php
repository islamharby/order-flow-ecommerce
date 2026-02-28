@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="card" style="max-width: 28rem;">
    <h1 style="margin-bottom: 1rem;">Login</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required autocomplete="current-password">
        </div>
        <div class="form-group">
            <label style="display: inline-flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" name="remember">
                <span>Remember me</span>
            </label>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
</div>
@endsection
