@extends('layouts.app')

@section('content')

<style>
    body {
        background: #f5f7fb !important;
    }
    .login-container {
        min-height: 100vh;
    }
    .login-left {
        background: linear-gradient(135deg, #4e73df 0%, #1cc88a 100%);
        background-size: cover;
        background-position: center;
        border-radius: 20px;
    }
    .login-card {
        border-radius: 20px;
        animation: slideIn 0.6s ease-out;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateX(40px); }
        to { opacity: 1; transform: translateX(0); }
    }
</style>

<div class="container login-container d-flex align-items-center">
    <div class="row w-100">

        <!-- BAGIAN KIRI -->
        <div class="col-md-7 d-none d-md-flex align-items-center justify-content-center">
            <div class="login-left w-100 h-75 d-flex flex-column align-items-center justify-content-center text-white p-5">
                <h1 class="fw-bold display-5">Selamat Datang!</h1>
                <p class="mt-3 fs-5 text-white-50 text-center">
                    Kelola galerimu dengan mudah, upload foto favoritmu, dan nikmati tampilan elegan.
                </p>
            </div>
        </div>

        <!-- BAGIAN KANAN (FORM LOGIN) -->
        <div class="col-md-5 d-flex align-items-center">
            <div class="card shadow-lg border-0 login-card w-100 p-4">

                <div class="text-center mb-4">
                    <h3 class="fw-bold mb-1">Login</h3>
                    <p class="text-muted">Silakan masuk untuk melanjutkan</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-envelope-fill"></i>
                            </span>
                            <input type="email" name="email" required class="form-control form-control-lg"
                                   placeholder="Masukkan email">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-2">
                        <label class="fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" name="password" required class="form-control form-control-lg"
                                   placeholder="Masukkan password">
                        </div>
                    </div>

                    <!-- 🔐 Lupa Password (DITAMBAHKAN DI SINI) -->
                    <div class="d-flex justify-content-end mt-1 mb-3">
                        <a href="{{ route('password.otp.request') }}" class="text-decoration-none fw-semibold">
                            Lupa Password?
                        </a>
                    </div>

                    <!-- Tombol Login -->
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold py-2 mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </button>
                </form>

                <div class="text-center mt-3">
                    <p class="text-muted mb-1">Belum punya akun?</p>
                    <a href="{{ route('register') }}" class="fw-bold">Daftar sekarang</a>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

@endsection
