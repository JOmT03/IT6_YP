{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')
@section('title', "Register — Yan's Pizza")
@section('content')
<div class="form-page">
    <div class="form-card">
        <h2>Create account</h2>
        <p class="form-subtitle">Join us and start ordering today</p>

        @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $e)<div>⚠ {{ $e }}</div>@endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}" placeholder="Juan dela Cruz"
                   class="{{ $errors->has('name') ? 'is-invalid' : '' }}" autofocus required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}" placeholder="you@example.com"
                   class="{{ $errors->has('email') ? 'is-invalid' : '' }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Minimum 6 characters"
                   class="{{ $errors->has('password') ? 'is-invalid' : '' }}" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror

            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   placeholder="Re-enter password" required>

            <button type="submit" class="form-btn">Create Account</button>
        </form>
        <div class="form-link">Already have an account? <a href="{{ route('login') }}">Sign in</a></div>
    </div>
</div>
@endsection