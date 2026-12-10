@extends('main.app')
@section('title', 'Detail Donasi — Pewhouse Admin')

@section('content')
@php
    $methodLabel = $donation->payment_method === 'qris' ? 'QRIS' : ($donation->payment_method === 'e_wallet' ? 'E-Wallet' : 'Transfer Bank');
    $statusBadge = $donation->payment_status === 'verified' ? 'bg-success' : ($donation->payment_status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark');
    $statusText = $donation->payment_status === 'verified' ? 'Terverifikasi' : ($donation->payment_status === 'rejected' ? 'Ditolak' : 'Menunggu Verifikasi');
@endphp

<div class="mb-3">
    <a href="{{ route('admin.donations.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Donasi
    </a>
</div>

<div class="row g-4">
    {{-- Foto Bukti Transfer --}}
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-bold">Foto Bukti Transfer</h6>
                @if ($donation->proof_of_payment)
                    <a href="{{ asset('storage/' . $donation->proof_of_payment) }}" target="_blank" class="btn btn-outline-success btn-sm">
                        Buka Ukuran Penuh <i class="bi bi-box-arrow-up-right ms-1"></i>
                    </a>
                @endif
            </div>
            <div class="card-body text-center bg-light">
                @if ($donation->proof_of_payment)
                    <img src="{{ asset('storage/' . $donation->proof_of_payment) }}"
                         alt="Bukti transfer {{ $donation->donor_name }}"
                         class="img-fluid rounded border" style="max-height: 480px;">
                @else
                    <p class="text-muted py-5 mb-0">Bukti transfer belum tersedia.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Detail & Aksi Verifikasi --}}
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
                <span class="badge {{ $donation->user_id ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-dark' }}">
                    {{ $donation->user_id ? 'Adopter Login' : 'Guest' }}
                </span>
            </div>
            <div class="card-body">
                <div class="mb-3 pb-3 border-bottom">
                    <div class="small text-muted">Nominal Donasi</div>
                    <div class="h3 fw-bold text-success mb-0">Rp {{ number_format($donation->amount, 0, ',', '.') }}</div>
                </div>

                <table class="table table-sm table-borderless mb-3">
                    <tr>
                        <th class="text-muted">Nama Donatur</th>
                        <td class="text-end fw-semibold">{{ $donation->donor_name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Email</th>
                        <td class="text-end">{{ $donation->donor_email ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Metode</th>
                        <td class="text-end">{{ $methodLabel }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Waktu</th>
                        <td class="text-end">{{ ($donation->donated_at ?? $donation->created_at)->format('d M Y, H:i') }}</td>
                    </tr>
                    @if ($donation->adoptionApplication && $donation->adoptionApplication->animal)
                        <tr>
                            <th class="text-muted">Referensi Adopsi</th>
                            <td class="text-end">{{ $donation->adoptionApplication->animal->name }}</td>
                        </tr>
                    @endif
                </table>

                <div class="p-3 bg-light rounded border small mb-4">
                    <div class="fw-bold text-muted mb-1">Catatan Donatur:</div>
                    {{ $donation->notes ?: 'Tidak ada catatan.' }}
                </div>

                @if ($donation->payment_status === 'pending')
                    <div class="row g-2">
                        <div class="col-6">
                            <form action="{{ route('admin.donations.verify', $donation) }}" method="POST"
                                  onsubmit="return confirm('Verifikasi donasi ini sebagai sah?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle me-1"></i> Verifikasi
                                </button>
                            </form>
                        </div>
                        <div class="col-6">
                            <form action="{{ route('admin.donations.reject', $donation) }}" method="POST"
                                  onsubmit="return confirm('Tolak bukti transfer donasi ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-x-circle me-1"></i> Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
