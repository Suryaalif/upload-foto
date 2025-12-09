<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Aplikasi Upload Foto</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('photos.index') }}">
                📸 Upload Foto
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="navMenu" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @else
                        <li class="nav-item d-flex align-items-center me-2">
                            <span class="nav-link">
                                <i class="bi bi-person-circle me-1"></i>
                                {{ Auth::user()->name }} ({{ Auth::user()->role }})
                            </span>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('photos.index') }}">Galeri</a>
                        </li>

                        {{-- ================================
                             ROLE NAVIGATION SYSTEM
                           ================================ --}}

                        {{-- ADMIN → hanya kategori --}}
                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('categories.index') }}">
                                    Kategori
                                </a>
                            </li>
                        @endif

                        {{-- SUPER ADMIN → kategori + role --}}
                        @if(Auth::user()->role === 'super_admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('categories.index') }}">
                                    Kategori
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('roles.index') }}">
                                    Role
                                </a>
                            </li>
                        @endif

                        <li class="nav-item ms-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="btn btn-outline-light btn-sm">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @if(session('error'))
            <div class="container mb-3">
                <div class="alert alert-danger">{{ session('error') }}</div>
            </div>
        @endif
        @if(session('success'))
            <div class="container mb-3">
                <div class="alert alert-success">{{ session('success') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
