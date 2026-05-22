{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')
@section('title', "Login — Yan's Pizza")
@section('content')
<div class="form-page">
    <div class="form-card">
        <h2>Welcome back</h2>
        <p class="form-subtitle">Sign in to your account to order</p>

        @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $e)<div>⚠ {{ $e }}</div>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" placeholder="you@example.com"
                   class="{{ $errors->has('email') ? 'is-invalid' : '' }}" autofocus required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="••••••••"
                   class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror

            <div style="display:flex;align-items:center;gap:8px;margin-top:14px;">
                <input type="checkbox" id="remember" name="remember" style="width:auto;accent-color:var(--gold);">
                <label for="remember" style="margin:0;font-size:13px;color:var(--muted);letter-spacing:0;text-transform:none;">Remember me</label>
            </div>

            <button type="submit" class="form-btn">Sign In</button>
        </form>
        <div class="form-link">Don't have an account? <a href="{{ route('register') }}">Create one</a></div>
    </div>
</div>
@endsection