@extends('main.app')
@section('title', 'Pengajuan Adopsi Saya — Pewhouse')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h5 class="mb-0 fw-bold text-success">
            <i class="bi bi-card-checklist me-2"></i>Pengajuan Adopsi Saya
        </h5>
        <a href="{{ route('adopter.adoptions.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Ajukan Adopsi Baru
        </a>
    </div>

    <div class="card-body">
        {{-- Filter Status --}}
        <div class="mb-3 d-flex flex-wrap gap-2">
            @php
                $filters = [
                    '' => 'Semua',
                    'pending' => 'Menunggu',
                    'approved' => 'Disetujui',
                    'completed' => 'Selesai',
                    'rejected' => 'Ditolak',
                ];
            @endphp
            @foreach ($filters as $value => $label)
                <a href="{{ $value === '' ? route('adopter.adoptions.index') : route('adopter.adoptions.index', ['status' => $value]) }}"
                   class="btn btn-sm {{ $statusFilter === $value ? 'btn-success' : 'btn-outline-secondary' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th>Hewan</th>
                        <th>Telepon / WA</th>
                        <th>Tanggal Ajuan</th>
                        <th>Status</th>
                        <th style="width: 200px;">Aksi</th>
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
                                'completed' => 'Selesai Diadopsi',
                                'rejected' => 'Ditolak',
                                default => 'Menunggu',
                            };
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>
                                <div class="fw-bold">{{ $application->animal->name ?? 'Hewan dihapus' }}</div>
                                <small class="text-muted">
                                    {{ $application->animal->category->name ?? 'Umum' }}
                                    @if ($application->animal)
                                        &bull; {{ $application->animal->species }}
                                    @endif
                                </small>
                            </td>
                            <td>{{ $application->phone }}</td>
                            <td class="text-center">{{ $application->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('adopter.adoptions.show', $application) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                @if ($application->status === 'pending')
                                    <a href="{{ route('adopter.adoptions.edit', $application) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('adopter.adoptions.destroy', $application) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin membatalkan pengajuan adopsi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada pengajuan adopsi.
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
