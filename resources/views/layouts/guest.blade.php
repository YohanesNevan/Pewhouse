<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Pewhouse — Adopsi Hewan' }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex flex-column justify-content-center align-items-center py-5">
        <div class="mb-4 text-center">
            <a href="{{ route('home') }}" class="text-decoration-none text-success fw-bold fs-3">
                <i class="bi bi-house-heart-fill me-2"></i>Pewhouse
            </a>
            <p class="text-muted small mb-0 mt-1">Sistem Informasi Adopsi Hewan & Donasi Sukarela</p>
        </div>

        <div class="card shadow-sm border-0 w-100" style="max-width: 450px;">
            <div class="card-body p-4 p-sm-5">
                {{ $slot }}
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('home') }}" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
