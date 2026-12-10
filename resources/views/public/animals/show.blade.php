@extends('main.public')
@section('title', $animal->name . ' — Pewhouse')

@section('content')
@php
    $genderLabel = $animal->gender === 'male' ? 'Jantan' : ($animal->gender === 'female' ? 'Betina' : 'Belum diketahui');
    $badgeClass = $animal->status === 'available' ? 'bg-success' : ($animal->status === 'reserved' ? 'bg-warning text-dark' : 'bg-secondary');
    $statusLabel = $animal->status === 'available' ? 'Tersedia untuk Diadopsi' : ($animal->status === 'reserved' ? 'Dipesan (Reserved)' : 'Sudah Diadopsi');
@endphp

<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('public.animals.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="row g-4 align-items-start">
        {{-- Foto Hewan --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 overflow-hidden mb-3">
                @if ($animal->image)
                    <img src="{{ asset('storage/' . $animal->image) }}"
                         alt="{{ $animal->name }}"
                         class="w-100" style="max-height: 420px; object-fit: cover;">
                @else
                    <div class="bg-secondary-subtle d-flex flex-column align-items-center justify-content-center text-muted" style="height: 340px;">
                        <i class="bi bi-image fs-1"></i>
                        <span class="small">Foto belum tersedia</span>
                    </div>
                @endif
            </div>
            <div class="alert alert-success small mb-0">
                <i class="bi bi-info-circle me-1"></i>
                <strong>Adopsi Gratis:</strong> Pewhouse tidak memungut biaya adopsi wajib. Seleksi dilakukan berdasarkan kesiapan tempat tinggal dan perawatan.
            </div>
        </div>

        {{-- Detail & Tombol Ajukan Adopsi --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-success-subtle text-success text-uppercase">{{ $animal->category->name ?? 'Umum' }}</span>
                        <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                    </div>

                    <h1 class="h2 fw-bold mb-3">{{ $animal->name }}</h1>

                    <div class="row g-2 mb-4">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <div class="small text-muted">Jenis / Ras</div>
                                <div class="fw-semibold">{{ $animal->species }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <div class="small text-muted">Umur</div>
                                <div class="fw-semibold">{{ $animal->age }} tahun</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded border">
                                <div class="small text-muted">Kelamin</div>
                                <div class="fw-semibold">{{ $genderLabel }}</div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-uppercase small text-muted mb-2">Deskripsi & Kondisi Kesehatan</h6>
                    <p class="text-secondary mb-4">
                        {{ $animal->description ?: 'Belum ada deskripsi tambahan untuk hewan ini.' }}
                    </p>

                    <hr>

                    {{-- Aksi Pengajuan Adopsi --}}
                    @if ($animal->status === 'reserved')
                        <div class="alert alert-warning small">
                            <strong>Sedang Dipesan (Reserved):</strong> {{ $animal->name }} telah memiliki calon adopter terpilih dan sedang menunggu serah terima fisik.
                        </div>
                        <button type="button" class="btn btn-secondary w-100" disabled>
                            Sedang Dipesan (Reserved)
                        </button>
                    @elseif ($animal->status === 'adopted')
                        <div class="alert alert-secondary small">
                            <strong>{{ $animal->name }} Telah Menemukan Rumah Baru.</strong> Proses adopsi telah selesai secara permanen.
                        </div>
                        <a href="{{ route('public.animals.index', ['status' => 'available']) }}" class="btn btn-outline-success w-100">
                            Lihat Hewan Tersedia Lainnya
                        </a>
                    @else
                        @if ($pendingApplicantsCount > 0)
                            <p class="small text-muted mb-3">
                                <i class="bi bi-people me-1"></i>
                                Saat ini ada <strong>{{ $pendingApplicantsCount }} pelamar</strong> menunggu peninjauan. Anda tetap dapat ikut mengajukan diri.
                            </p>
                        @endif

                        @guest
                            <a href="{{ route('login') }}" class="btn btn-success w-100 mb-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk untuk Ajukan Adopsi
                            </a>
                            <p class="text-center small text-muted mb-0">
                                Belum punya akun?
                                <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">Daftar sebagai Adopter</a>
                            </p>
                        @else
                            @if (auth()->user()->role == 'admin')
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-muted">Anda masuk sebagai Admin.</span>
                                    <a href="{{ route('admin.animals.edit', $animal) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil me-1"></i> Edit Data Hewan
                                    </a>
                                </div>
                            @elseif ($existingApplication)
                                <div class="alert alert-info small">
                                    Anda sudah memiliki pengajuan aktif untuk <strong>{{ $animal->name }}</strong>.
                                </div>
                                <a href="{{ route('adopter.adoptions.show', $existingApplication) }}" class="btn btn-success w-100">
                                    Lihat Status Pengajuan Saya
                                </a>
                            @else
                                <a href="{{ route('adopter.adoptions.create', ['animal_id' => $animal->id]) }}" class="btn btn-success w-100">
                                    <i class="bi bi-heart-fill me-1"></i> Ajukan Adopsi {{ $animal->name }}
                                </a>
                            @endif
                        @endguest
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
