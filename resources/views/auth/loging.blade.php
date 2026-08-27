@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/login.css') }}">

<div class="login-container">
    <div class="login-card">

        <h2 class="login-title">Login</h2>

        @if(session('error'))
            <p class="error-text">{{ session('error') }}</p>
        @endif

        <form method="POST" action="{{ route('do.login') }}">
            @csrf

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>

    </div>
</div>

@endsection
