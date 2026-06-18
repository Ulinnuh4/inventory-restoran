@extends('layouts.guest')

@section('content')
<div class="login-box">
    <div class="login-header">
        <img src="{{ asset('images/katsukai2.png') }}" alt="Logo Katsukai" class="login-logo">

        <h1 class="login-title">Selamat Datang</h1>
        <p class="login-subtitle">Manajemen Bahan Baku</p>
    </div>

    <div class="login-divider"></div>

    <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input
                id="email"
                type="email"
                class="form-input @error('email') is-invalid @enderror"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                autofocus
                placeholder="Masukkan email">

            @error('email')
                <div class="input-error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input
                id="password"
                type="password"
                class="form-input @error('password') is-invalid @enderror"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password">

            @error('password')
                <div class="input-error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-options">
            <label class="remember-wrap">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <span>Remember Me</span>
            </label>
        </div>

        <button type="submit" class="btn-primary-login">
            Masuk
        </button>
    </form>
</div>
@endsection