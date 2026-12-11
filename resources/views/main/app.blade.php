<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pewhouse — Sistem Informasi Adopsi Hewan')</title>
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
<body class="bg-light">

    <!-- Navbar / Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="{{ auth()->user()->role == 'admin' ? route('admin.dashboard') : route('dashboard') }}">
                <i class="bi bi-house-heart-fill me-2"></i>Pewhouse
            </a>

            <div class="d-flex align-items-center">
                @auth
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle text-success fw-semibold btn-sm" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="bi bi-person me-2"></i>Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('home') }}">
                                <i class="bi bi-globe me-2"></i>Lihat Web Publik
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Body Container -->
    <div class="container-fluid px-4 pb-5">
        <div class="row">
            <!-- Sidebar Navigasi Berdasarkan Role -->
            <div class="col-md-3 col-lg-2 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-bold">
                        <i class="bi bi-list me-1"></i> Navigasi Menu
                    </div>
                    <div class="card-body p-2">
                        @auth
                        <div class="nav flex-column nav-pills" role="tablist" aria-orientation="vertical">
                            @if (auth()->user()->role == 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a>
                                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                                    <i class="bi bi-tags me-2"></i>Kategori Hewan
                                </a>
                                <a href="{{ route('admin.animals.index') }}" class="nav-link {{ request()->routeIs('admin.animals.*') ? 'active' : '' }}">
                                    <i class="bi bi-grid me-2"></i>Data Hewan
                                </a>
                                <a href="{{ route('admin.adoptions.index') }}" class="nav-link {{ request()->routeIs('admin.adoptions.*') ? 'active' : '' }}">
                                    <i class="bi bi-card-checklist me-2"></i>Pengajuan Adopsi
                                </a>
                                <a href="{{ route('admin.donations.index') }}" class="nav-link {{ request()->routeIs('admin.donations.*') ? 'active' : '' }}">
                                    <i class="bi bi-heart-fill me-2"></i>Verifikasi Donasi
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a>
                                <a href="{{ route('adopter.adoptions.index') }}" class="nav-link {{ request()->routeIs('adopter.adoptions.index', 'adopter.adoptions.show', 'adopter.adoptions.edit', 'adopter.adoptions.thanks') ? 'active' : '' }}">
                                    <i class="bi bi-card-checklist me-2"></i>Pengajuan Saya
                                </a>
                                <a href="{{ route('adopter.adoptions.create') }}" class="nav-link {{ request()->routeIs('adopter.adoptions.create') ? 'active' : '' }}">
                                    <i class="bi bi-plus-circle me-2"></i>Form Adopsi
                                </a>
                                <a href="{{ route('adopter.donations.index') }}" class="nav-link {{ request()->routeIs('adopter.donations.*') ? 'active' : '' }}">
                                    <i class="bi bi-heart me-2"></i>Donasi Saya
                                </a>
                            @endif

                            <hr class="my-2">

                            <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                                <i class="bi bi-person me-2"></i>Profil Akun
                            </a>
                            <a href="{{ route('home') }}" class="nav-link text-muted">
                                <i class="bi bi-box-arrow-up-right me-2"></i>Web Publik
                            </a>
                        </div>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-md-9 col-lg-10">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
