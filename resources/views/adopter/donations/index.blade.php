@extends('main.app')
@section('title', 'Riwayat Donasi Saya — Pewhouse')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 bg-success text-white">
            <div class="card-body">
                <div class="small text-white-50">Total Donasi Terverifikasi</div>
                <div class="h3 fw-bold mb-0 mt-1">Rp {{ number_format($verifiedTotal, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="small text-muted">Menunggu Verifikasi</div>
                <div class="h3 fw-bold text-warning mb-0 mt-1">{{ $pendingCount }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-success">
            <i class="bi bi-heart me-2"></i>Riwayat Donasi Saya
        </h5>
        <a href="{{ route('public.donations.index') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Donasi Baru
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Tanggal</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Catatan</th>
                        <th>Status</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($donations as $donation)
                        @php
                            $methodLabel = $donation->payment_method === 'qris' ? 'QRIS' : ($donation->payment_method === 'e_wallet' ? 'E-Wallet' : 'Transfer Bank');
                            $statusBadge = $donation->payment_status === 'verified' ? 'bg-success' : ($donation->payment_status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark');
                            $statusText = $donation->payment_status === 'verified' ? 'Terverifikasi' : ($donation->payment_status === 'rejected' ? 'Ditolak' : 'Menunggu');
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ ($donation->donated_at ?? $donation->created_at)->format('d M Y, H:i') }}</td>
                            <td class="fw-bold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $methodLabel }}</td>
                            <td>
                                @if ($donation->adoptionApplication && $donation->adoptionApplication->animal)
                                    <div class="small fw-semibold">Pasca pengajuan: {{ $donation->adoptionApplication->animal->name }}</div>
                                @endif
                                <span class="small text-muted">{{ $donation->notes ?: '-' }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
                            </td>
                            <td class="text-center">
                                @if ($donation->proof_of_payment)
                                    <a href="{{ asset('storage/' . $donation->proof_of_payment) }}" target="_blank" class="btn btn-outline-success btn-sm">
                                        Lihat
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat donasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $donations->links() }}
        </div>
    </div>
</div>
@endsection
