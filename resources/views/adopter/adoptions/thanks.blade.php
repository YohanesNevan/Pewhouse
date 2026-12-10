@extends('main.app')
@section('title', 'Pengajuan Terkirim — Pewhouse')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm text-center mb-4">
            <div class="card-body p-5">
                <div class="text-success mb-3">
                    <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                </div>
                <h3 class="fw-bold mb-2">Pengajuan Adopsi Berhasil Dikirim!</h3>
                <p class="text-muted mb-4">
                    Pengajuan Anda untuk mengadopsi <strong>{{ $adoption->animal->name ?? 'hewan pilihan Anda' }}</strong>
                    kini berstatus <strong>Menunggu Peninjauan</strong> oleh pengurus Pewhouse.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('adopter.adoptions.show', $adoption) }}" class="btn btn-success">
                        Lihat Detail Pengajuan
                    </a>
                    <a href="{{ route('adopter.adoptions.index') }}" class="btn btn-outline-secondary">
                        Ke Riwayat Pengajuan
                    </a>
                </div>
            </div>
        </div>

        {{-- Opsi Donasi Sukarela --}}
        <div class="card bg-success text-white shadow-sm border-0">
            <div class="card-body p-4">
                <span class="badge bg-light text-success mb-2">Opsional &bull; 100% Sukarela</span>
                <h5 class="fw-bold mb-2">Ingin Ikut Mendukung Pakan & Perawatan Hewan Penampungan?</h5>
                <p class="small text-white-50 mb-3">
                    Adopsi di Pewhouse sepenuhnya gratis. Anda dapat menyalurkan donasi sukarela secara terpisah atau langsung melewati langkah ini. Donasi sama sekali tidak memengaruhi keputusan persetujuan adopsi.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('public.donations.index', ['adoption_application_id' => $adoption->id]) }}" class="btn btn-light text-success fw-semibold btn-sm">
                        <i class="bi bi-heart-fill me-1"></i> Salurkan Donasi Sukarela
                    </a>
                    <a href="{{ route('adopter.adoptions.index') }}" class="btn btn-outline-light btn-sm">
                        Lewati ke Riwayat Adopsi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
