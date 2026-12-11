<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pewhouse — Adopsi Hewan & Donasi Sukarela')</title>
    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Pewhouse Warm Cream & Brown Theme -->
    <link rel="stylesheet" href="{{ asset('css/pewhouse-theme.css') }}">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <!-- Navbar Publik -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-house-heart-fill me-2"></i>Pewhouse
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublic"
                    aria-controls="navbarPublic" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPublic">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.animals.*') ? 'active fw-semibold' : '' }}" href="{{ route('public.animals.index') }}">
                            Katalog Hewan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.about') ? 'active fw-semibold' : '' }}" href="{{ route('public.about') }}">
                            Tentang Kami
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('public.donations.*') ? 'active fw-semibold' : '' }}" href="{{ route('public.donations.index') }}">
                            Donasi Sukarela
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        @if (auth()->user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-light text-success fw-semibold btn-sm">
                                <i class="bi bi-speedometer2 me-1"></i> Panel Admin
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-light text-success fw-semibold btn-sm">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-light text-success fw-semibold btn-sm">
                            Daftar Adopter
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-house-heart-fill text-success me-2"></i>Pewhouse Shelter
                    </h5>
                    <p class="text-secondary small mb-0">
                        Platform adopsi hewan peliharaan tanpa biaya wajib dengan dukungan donasi sukarela yang transparan untuk pakan dan perawatan hewan penampungan.
                    </p>
                </div>
                <div class="col-md-3">
                    <h6 class="fw-bold text-uppercase small mb-3">Navigasi</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-secondary text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('public.animals.index') }}" class="text-secondary text-decoration-none">Katalog Hewan</a></li>
                        <li class="mb-2"><a href="{{ route('public.about') }}" class="text-secondary text-decoration-none">Tentang Kami</a></li>
                        <li class="mb-2"><a href="{{ route('public.donations.index') }}" class="text-secondary text-decoration-none">Donasi Sukarela</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold text-uppercase small mb-3">Kontak Penampungan</h6>
                    <ul class="list-unstyled small text-secondary mb-0">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Jl. Penampungan Hewan No. 12, Yogyakarta</li>
                        <li class="mb-2"><i class="bi bi-clock me-2"></i>Senin – Sabtu, 09.00 – 16.00 WIB</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>halo@pewhouse.test</li>
                        <li><i class="bi bi-telephone me-2"></i>(0274) 555-0199</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="text-center text-secondary small">
                &copy; {{ date('Y') }} Pewhouse Shelter. Adopsi Gratis &bull; Donasi Sukarela.
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
