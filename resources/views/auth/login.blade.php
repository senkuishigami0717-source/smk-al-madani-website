@extends('layouts.auth')

@section('title', 'Login - SMK Al-Madani Garut')

@section('content')
    <div class="login-box">
        <div class="login-logo">
            <img src="{{ asset('images/logo-128.png') }}" alt="Logo SMK Al-Madani" />
        </div>
        <h1>Login Sistem</h1>
        <p class="subtitle">SMK Al-Madani Garut - Madani Management System</p>

        @if ($errors->any())
            <div class="error-msg" id="errorMsg">{{ $errors->first() }}</div>
        @endif

        @if (session('status'))
            <div class="form-alert success" role="status">{{ session('status') }}</div>
        @endif

        <form id="loginForm" action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="loginEmail">Email</label>
                <input
                    type="email"
                    id="loginEmail"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@smkalmadani.sch.id"
                    autocomplete="email"
                    maxlength="100"
                    required
                    autofocus
                />
            </div>
            <div class="form-group">
                <label for="loginPassword">Password</label>
                <input
                    type="password"
                    id="loginPassword"
                    name="password"
                    placeholder="••••••••"
                    autocomplete="current-password"
                    required
                />
            </div>
            <button type="submit" class="login-btn">Masuk <i class="fas fa-arrow-right"></i></button>
        </form>

        <p class="login-footer">
            Belum punya akun? <a href="{{ route('kontak') }}">Hubungi Admin</a>
        </p>
    </div>

    <script>
        document.getElementById('loginForm')?.addEventListener('submit', function () {
            const button = this.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.textContent = 'Memproses...';
            }
        });
    </script>
@endsection
