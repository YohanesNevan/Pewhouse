@extends('main.public')
@section('title', 'Tentang Kami — Pewhouse')

@section('content')
<div class="container py-5">
    <div class="row g-4 align-items-center mb-5">
        <div class="col-lg-7">
            <span class="badge bg-success-subtle text-success mb-2">Tentang Pewhouse</span>
            <h1 class="h2 fw-bold mb-3">Menghubungkan Hewan Penampungan dengan Keluarga Penuh Kasih.</h1>
            <p class="text-muted">
                Pewhouse adalah sistem informasi adopsi hewan dan donasi sukarela yang dirancang untuk memudahkan masyarakat mengenal hewan penampungan, mengajukan adopsi secara transparan tanpa biaya wajib, serta ikut mendukung perawatan hewan melalui donasi sukarela.
            </p>
        </div>
        <div class="col-lg-5">
            <div class="row g-3 text-center">
                <div class="col-4">
                    <div class="card shadow-sm border-0 p-3">
                        <div class="h3 fw-bold text-success mb-0">{{ $totalAnimals }}</div>
                        <div class="small text-muted">Total Hewan</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card shadow-sm border-0 p-3">
                        <div class="h3 fw-bold text-dark mb-0">{{ $adoptedAnimals }}</div>
                        <div class="small text-muted">Teradopsi</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card shadow-sm border-0 p-3">
                        <div class="h3 fw-bold text-dark mb-0">{{ $totalCategories }}</div>
                        <div class="small text-muted">Kategori</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-success mb-3"><i class="bi bi-check2-circle me-2"></i>Alur Adopsi Hewan</h5>
                    <ol class="text-muted small mb-0 ps-3">
                        <li class="mb-2">Pengunjung melihat katalog dan detail hewan yang berstatus <strong>Tersedia</strong>.</li>
                        <li class="mb-2">Daftar atau masuk sebagai <strong>Adopter</strong>, lalu isi formulir kesiapan adopsi.</li>
                        <li class="mb-2">Admin melakukan <em>screening</em> pelamar tanpa memandang ada/tidaknya donasi.</li>
                        <li>Pelamar terpilih disetujui (status hewan <em>Reserved</em>), lalu setelah serah terima fisik status menjadi <em>Adopted</em>.</li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-success mb-3"><i class="bi bi-heart-fill me-2"></i>Prinsip Donasi Sukarela</h5>
                    <p class="text-muted small">
                        Seluruh donasi di Pewhouse bersifat sukarela dan terbuka baik untuk masyarakat umum (tanpa login) maupun adopter yang sudah terdaftar. Donasi diverifikasi langsung oleh admin melalui bukti transfer manual dan digunakan untuk kebutuhan pakan, kandang, serta vaksinasi hewan.
                    </p>
                    <a href="{{ route('public.donations.index') }}" class="btn btn-success btn-sm">
                        Informasi & Form Donasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
