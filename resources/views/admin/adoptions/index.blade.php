@extends('main.app')
@section('title', 'Screening Pengajuan Adopsi — Pewhouse Admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h5 class="mb-0 fw-bold text-success">
            <i class="bi bi-card-checklist me-2"></i>Screening Pengajuan Adopsi
        </h5>
        <span class="small text-muted">Penilaian murni berdasarkan kesiapan pelamar (terpisah dari donasi).</span>
    </div>

    <div class="card-body">
        {{-- Filter Status --}}
        <div class="mb-3 d-flex flex-wrap gap-2">
            @php
                $filters = [
                    '' => ['label' => 'Semua', 'count' => $counts['all']],
                    'pending' => ['label' => 'Menunggu', 'count' => $counts['pending']],
                    'approved' => ['label' => 'Disetujui', 'count' => $counts['approved']],
                    'completed' => ['label' => 'Selesai', 'count' => $counts['completed']],
                    'rejected' => ['label' => 'Ditolak', 'count' => $counts['rejected']],
                ];
            @endphp
            @foreach ($filters as $value => $meta)
                <a href="{{ $value === '' ? route('admin.adoptions.index') : route('admin.adoptions.index', ['status' => $value]) }}"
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
                        <th>Calon Adopter</th>
                        <th>Hewan</th>
                        <th>Telepon / WA</th>
                        <th>Tanggal Ajuan</th>
                        <th>Status</th>
                        <th style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        @php
                            $statusBadge = match ($application->status) {
                                'approved' => 'bg-success',
                                'completed' => 'bg-primary',
                                'rejected' => 'bg-danger',
                                default => 'bg-warning text-dark',
                            };
                            $statusText = match ($application->status) {
                                'approved' => 'Disetujui',
                                'completed' => 'Selesai',
                                'rejected' => 'Ditolak',
                                default => 'Menunggu',
                            };
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold">{{ $application->user->name ?? '-' }}</div>
                                <small class="text-muted">{{ $application->user->email ?? '' }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $application->animal->name ?? 'Hewan dihapus' }}</div>
                                <small class="text-muted">
                                    {{ $application->animal->category->name ?? 'Umum' }}
                                    &bull; Status hewan: {{ ucfirst($application->animal->status ?? '-') }}
                                </small>
                            </td>
                            <td>{{ $application->phone }}</td>
                            <td class="text-center">{{ $application->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.adoptions.show', $application) }}" class="btn btn-success btn-sm">
                                    Tinjau
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada pengajuan adopsi yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $applications->links() }}
        </div>
    </div>
</div>
@endsection
