@extends('main.app')
@section('title', 'Detail Pengajuan Adopsi — Pewhouse')

@section('content')
@php
    $statusBadge = match ($adoption->status) {
        'approved' => 'bg-success',
        'completed' => 'bg-primary',
        'rejected' => 'bg-danger',
        default => 'bg-warning text-dark',
    };
    $statusText = match ($adoption->status) {
        'approved' => 'Disetujui',
        'completed' => 'Selesai Diadopsi',
        'rejected' => 'Ditolak',
        default => 'Menunggu Peninjauan',
    };
    $animal = $adoption->animal;
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('adopter.adoptions.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Pengajuan Saya
    </a>

    @if ($adoption->status === 'pending')
        <div class="d-flex gap-2">
            <a href="{{ route('adopter.adoptions.edit', $adoption) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit Pengajuan
            </a>
            <form action="{{ route('adopter.adoptions.destroy', $adoption) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin membatalkan pengajuan adopsi ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Batalkan
                </button>
            </form>
        </div>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold text-success">Detail Pengajuan Adopsi</h5>
                <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th style="width: 30%;" class="text-muted">Nama Pemohon</th>
                        <td>{{ auth()->user()->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tanggal Pengajuan</th>
                        <td>{{ $adoption->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Nomor Telepon / WA</th>
                        <td>{{ $adoption->phone }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Alamat Lengkap</th>
                        <td>{{ $adoption->address }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Alasan Adopsi</th>
                        <td>{{ $adoption->reason_for_adoption }}</td>
                    </tr>
                </table>
            </div>
        </div>

        @if ($adoption->reviewed_at || $adoption->admin_notes)
            <div class="card shadow-sm border-success">
                <div class="card-header bg-success-subtle fw-bold text-success d-flex justify-content-between">
                    <span><i class="bi bi-chat-left-text me-1"></i> Catatan Pengurus</span>
                    @if ($adoption->reviewed_at)
                        <small>Ditinjau {{ $adoption->reviewed_at->format('d M Y') }}</small>
                    @endif
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $adoption->admin_notes ?: 'Tidak ada catatan tambahan.' }}</p>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Hewan yang Diajukan</div>
            <div class="card-body">
                @if ($animal)
                    @if ($animal->image)
                        <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}"
                             class="img-fluid rounded mb-3 w-100" style="max-height: 200px; object-fit: cover;">
                    @endif
                    <span class="badge bg-success-subtle text-success mb-1">{{ $animal->category->name ?? 'Umum' }}</span>
                    <h5 class="fw-bold mb-1">{{ $animal->name }}</h5>
                    <p class="small text-muted mb-2">{{ $animal->species }} &bull; {{ $animal->age }} tahun</p>
                    <p class="small text-secondary mb-0">{{ $animal->description }}</p>
                @else
                    <p class="text-muted small mb-0">Data hewan tidak ditemukan.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
