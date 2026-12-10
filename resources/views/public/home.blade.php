@extends('main.public')
@section('title', 'Pewhouse — Adopsi Hewan & Donasi Sukarela')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-white border-bottom py-5">
        <div class="container py-3">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge bg-success-subtle text-success border border-success-subtle mb-3 px-3 py-2">
                        <i class="bi bi-heart-fill me-1"></i> Adopsi Gratis &bull; Donasi Sukarela
                    </span>
                    <h1 class="display-5 fw-bold text-dark mb-3">
                        Beri Rumah Hangat untuk Sahabat Baru Anda.
                    </h1>
                    <p class="lead text-muted mb-4">
                        Pewhouse menghubungkan hewan penampungan yang sehat dan terawat dengan keluarga penyayang. Pengajuan adopsi sepenuhnya gratis tanpa pungutan wajib.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ route('public.animals.index') }}" class="btn btn-success btn-lg px-4">
                            <i class="bi bi-search me-1"></i> Lihat Katalog Hewan
                        </a>
                        <a href="{{ route('public.donations.index') }}" class="btn btn-outline-success btn-lg px-4">
                            <i class="bi bi-gift me-1"></i> Donasi Sukarela
                        </a>
                    </div>
                    <div class="row g-3 pt-3 border-top">
                        <div class="col-4">
                            <div class="h4 fw-bold text-success mb-0">{{ $categories->sum('animals_count') }}</div>
                            <div class="small text-muted">Hewan Tersedia</div>
                        </div>
                        <div class="col-4">
                            <div class="h4 fw-bold text-dark mb-0">Gratis</div>
                            <div class="small text-muted">Biaya Adopsi</div>
                        </div>
                        <div class="col-4">
                            <div class="h4 fw-bold text-dark mb-0">Sukarela</div>
                            <div class="small text-muted">Dukungan Donasi</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1000&q=80"
                         alt="Hewan di penampungan Pewhouse"
                         class="img-fluid rounded-4 shadow-sm w-100"
                         style="max-height: 400px; object-fit: cover;">
                    <div class="d-flex justify-content-between text-muted small mt-2 px-1">
                        <span><i class="bi bi-geo-alt me-1"></i>Yogyakarta</span>
                        <span><i class="bi bi-clock me-1"></i>Senin – Sabtu, 09.00 – 16.00 WIB</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori Hewan --}}
    <section class="container py-5">
        <div class="mb-4">
            <h2 class="h3 fw-bold mb-1">Jelajahi Berdasarkan Kategori</h2>
            <p class="text-muted small mb-0">Pilih kategori hewan yang sesuai dengan tempat tinggal Anda.</p>
        </div>

        @if ($categories->isNotEmpty())
            <div class="row g-3">
                @foreach ($categories as $category)
                    <div class="col-6 col-md-4 col-lg">
                        <a href="{{ route('public.animals.index', ['category' => $category->id]) }}"
                           class="card h-100 shadow-sm text-decoration-none border-0">
                            <div class="card-body d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">{{ $category->name }}</h6>
                                    <span class="small text-muted">{{ $category->animals_count }} tersedia</span>
                                </div>
                                <span class="badge bg-success-subtle text-success rounded-circle p-2">
                                    <i class="bi bi-chevron-right"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-light border text-center text-muted">
                Data kategori belum tersedia.
            </div>
        @endif
    </section>

    {{-- Hewan Tersedia --}}
    <section class="container pb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="h3 fw-bold mb-1">Siap untuk Diadopsi</h2>
                <p class="text-muted small mb-0">Hewan terbaru yang saat ini menunggu keluarga baru di penampungan.</p>
            </div>
            <a href="{{ route('public.animals.index') }}" class="btn btn-outline-success btn-sm">
                Lihat Semua Hewan <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if ($animals->isNotEmpty())
            <div class="row g-4">
                @foreach ($animals as $animal)
                    @php
                        $genderLabel = $animal->gender === 'male' ? 'Jantan' : ($animal->gender === 'female' ? 'Betina' : 'Belum diketahui');
                        $pendingCount = (int) ($animal->pending_applications_count ?? 0);
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden">
                            <div class="position-relative bg-secondary-subtle" style="height: 220px;">
                                @if ($animal->image)
                                    <img src="{{ asset('storage/' . $animal->image) }}"
                                         alt="{{ $animal->name }}"
                                         class="w-100 h-100" style="object-fit: cover;">
                                @else
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                        <i class="bi bi-image fs-1"></i>
                                        <span class="small">Foto belum tersedia</span>
                                    </div>
                                @endif
                                <span class="badge bg-success position-absolute top-0 end-0 m-3">Tersedia</span>
                            </div>

                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                    <span class="text-success fw-semibold text-uppercase">{{ $animal->category->name ?? 'Umum' }}</span>
                                    <span class="text-muted">{{ $genderLabel }}</span>
                                </div>
                                <h5 class="card-title fw-bold mb-1">{{ $animal->name }}</h5>
                                <p class="card-text text-muted small mb-3">
                                    {{ $animal->species }} &bull; {{ $animal->age }} tahun
                                </p>

                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">
                                        <i class="bi bi-people me-1"></i>
                                        {{ $pendingCount > 0 ? $pendingCount . ' pelamar' : 'Belum ada pelamar' }}
                                    </span>
                                    <a href="{{ route('public.animals.show', $animal) }}" class="btn btn-success btn-sm">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Belum ada hewan yang tersedia untuk diadopsi saat ini.
                </div>
            </div>
        @endif
    </section>

    {{-- Prinsip Adopsi --}}
    <section class="bg-white border-top border-bottom py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="h3 fw-bold">Mengapa Mengadopsi di Pewhouse?</h2>
                <p class="text-muted small">Proses seleksi yang transparan demi kesejahteraan hewan jangka panjang.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border bg-light">
                        <div class="card-body">
                            <h5 class="fw-bold text-success"><i class="bi bi-1-circle me-2"></i>Data Kesehatan Terbuka</h5>
                            <p class="small text-muted mb-0">
                                Setiap hewan didata jenis, umur, dan kondisi kesehatannya secara terbuka sebelum siap diajukan adopsi.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border bg-light">
                        <div class="card-body">
                            <h5 class="fw-bold text-success"><i class="bi bi-2-circle me-2"></i>Adopsi Tanpa Biaya</h5>
                            <p class="small text-muted mb-0">
                                Tidak ada pungutan biaya wajib. Calon adopter cukup mendaftar akun dan mengisi formulir kesiapan.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border bg-light">
                        <div class="card-body">
                            <h5 class="fw-bold text-success"><i class="bi bi-3-circle me-2"></i>Seleksi Independen</h5>
                            <p class="small text-muted mb-0">
                                Persetujuan adopsi murni berdasarkan kesiapan calon adopter, tidak pernah dipengaruhi oleh donasi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Banner Donasi Sukarela --}}
    <section class="container pt-5">
        <div class="card bg-success text-white border-0 shadow-sm">
            <div class="card-body p-4 p-md-5 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-4">
                <div>
                    <h3 class="fw-bold mb-2">Dukung Pakan & Perawatan Lewat Donasi Sukarela</h3>
                    <p class="mb-0 text-white-50">
                        Terbuka untuk masyarakat umum tanpa login maupun adopter. Seluruh donasi bersifat sukarela dan digunakan untuk kebutuhan hewan penampungan.
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <a href="{{ route('public.donations.index') }}" class="btn btn-light text-success fw-bold px-4 py-2">
                        <i class="bi bi-heart-fill me-1"></i> Salurkan Donasi
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
