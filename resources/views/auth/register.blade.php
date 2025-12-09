@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #20c997 0%, #0d6efd 100%);
        min-height: 100vh;
        font-family: 'Poppins', sans-serif;
    }

    /* Card efek glass */
    .glass-card {
        backdrop-filter: blur(15px);
        background: rgba(255, 255, 255, 0.15);
        border-radius: 20px;
        padding: 0;
        animation: fadeIn 0.5s ease-in-out;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Input styling */
    .form-control-lg {
        border-radius: 12px;
        padding: 14px;
        background: #ffffffd9 !important;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .form-control-lg:focus {
        border: 2px solid #20c997;
        box-shadow: 0 0 10px rgba(32, 201, 151, .4);
    }

    .input-group-text {
        background: #ffffffd9 !important;
        border: none;
    }

    /* Button glowing */
    .btn-register {
        background: linear-gradient(135deg, #0d6efd, #20c997);
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        transition: 0.3s ease;
        box-shadow: 0 6px 18px rgba(13, 110, 253, 0.3);
    }

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(13, 110, 253, 0.45);
    }

    .header-title {
        color: white;
        font-weight: 700;
        letter-spacing: .5px;
        font-size: 2rem;
        text-shadow: 0 2px 6px rgba(0,0,0,0.3);
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

    <div class="col-md-6 col-lg-5">

        <div class="glass-card p-4">

            <!-- Header -->
            <div class="text-center mb-4">
                <h2 class="header-title">
                    <i class="bi bi-person-plus-fill me-2"></i>Daftar Akun
                </h2>
            </div>

            <!-- Error Alert -->
            @if ($errors->any())
                <div class="alert alert-danger d-flex align-items-center shadow-sm">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- FORM REGISTER -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nama -->
                <div class="mb-3">
                    <label class="fw-semibold text-white">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-person-fill text-primary"></i>
                        </span>
                        <input type="text" name="name" class="form-control form-control-lg" placeholder="Masukkan nama" required>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="fw-semibold text-white">Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope-fill text-primary"></i>
                        </span>
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="Masukkan email" required>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="fw-semibold text-white">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock-fill text-primary"></i>
                        </span>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-4">
                    <label class="fw-semibold text-white">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-shield-lock-fill text-primary"></i>
                        </span>
                        <input type="password" name="password_confirmation" class="form-control form-control-lg" placeholder="Ulangi password" required>
                    </div>
                </div>

                <!-- Button -->
                <button type="submit" class="btn btn-register w-100">
                    <i class="bi bi-check-circle-fill me-2"></i>Daftar Sekarang
                </button>

            </form>

            <!-- Login Link -->
            <div class="text-center mt-4">
                <span class="text-light">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="fw-bold text-white text-decoration-underline">
                    Login di sini
                </a>
            </div>

        </div>

    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endsection
