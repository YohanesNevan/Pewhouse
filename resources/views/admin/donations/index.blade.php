@extends('main.app')
@section('title', 'Verifikasi Donasi — Pewhouse Admin')

@section('content')
{{-- Ringkasan Donasi --}}
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 bg-success text-white h-100">
            <div class="card-body">
                <div class="small text-white-50">Total Dana Terverifikasi</div>
                <div class="h4 fw-bold mb-0 mt-1">Rp {{ number_format($verifiedTotal, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="small text-muted">Menunggu Cek</div>
                <div class="h3 fw-bold text-warning mb-0 mt-1">{{ $counts['pending'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="small text-muted">Terverifikasi</div>
                <div class="h3 fw-bold text-success mb-0 mt-1">{{ $counts['verified'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="small text-muted">Ditolak</div>
                <div class="h3 fw-bold text-danger mb-0 mt-1">{{ $counts['rejected'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold text-success">
            <i class="bi bi-heart-fill me-2"></i>Daftar Donasi Masuk
        </h5>
    </div>

    <div class="card-body">
        {{-- Filter Status --}}
        <div class="mb-3 d-flex flex-wrap gap-2">
            @php
                $filters = [
                    '' => ['label' => 'Semua', 'count' => $counts['all']],
                    'pending' => ['label' => 'Menunggu', 'count' => $counts['pending']],
                    'verified' => ['label' => 'Terverifikasi', 'count' => $counts['verified']],
                    'rejected' => ['label' => 'Ditolak', 'count' => $counts['rejected']],
                ];
            @endphp
            @foreach ($filters as $value => $meta)
                <a href="{{ $value === '' ? route('admin.donations.index') : route('admin.donations.index', ['status' => $value]) }}"
                   class="btn btn-sm {{ $statusFilter === $value ? 'btn-success' : 'btn-outline-secondary' }}">
                    {{ $meta['label'] }} ({{ $meta['count'] }})
                </a>
            @endforeach
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Donatur</th>
                        <th>Tipe</th>
                        <th>Nominal & Metode</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th style="width: 130px;">Aksi</th>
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
                            <td>
                                <div class="fw-bold">{{ $donation->donor_name }}</div>
                                <small class="text-muted">{{ $donation->donor_email ?: 'Tanpa email' }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $donation->user_id ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-dark' }}">
                                    {{ $donation->user_id ? 'Adopter' : 'Guest' }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</div>
                                <small class="text-muted">{{ $methodLabel }}</small>
                            </td>
                            <td class="text-center">{{ ($donation->donated_at ?? $donation->created_at)->format('d M Y, H:i') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.donations.show', $donation) }}" class="btn btn-success btn-sm">
                                    Periksa Bukti
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data donasi.</td>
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
