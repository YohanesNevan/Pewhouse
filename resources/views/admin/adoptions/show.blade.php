@extends('main.app')
@section('title', 'Detail Screening Adopsi — Pewhouse Admin')

@section('content')
@php
    $statusBadge = match ($adoption->status) {
        'approved' => 'bg-success',
        'completed' => 'bg-primary',
        'rejected' => 'bg-danger',
        default => 'bg-warning text-dark',
    };
    $statusText = match ($adoption->status) {
        'approved' => 'Disetujui (Menunggu Serah Terima)',
        'completed' => 'Selesai Diadopsi',
        'rejected' => 'Ditolak',
        default => 'Menunggu Peninjauan',
    };
    $animal = $adoption->animal;
@endphp

<div class="mb-3">
    <a href="{{ route('admin.adoptions.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengajuan
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Detail Pelamar --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold text-success">Profil & Kesiapan Pelamar</h5>
                <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th style="width: 30%;" class="text-muted">Nama Pelamar</th>
                        <td class="fw-bold">{{ $adoption->user->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Email</th>
                        <td>{{ $adoption->user->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Telepon / WhatsApp</th>
                        <td>{{ $adoption->phone }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tanggal Pengajuan</th>
                        <td>{{ $adoption->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Alamat Lengkap</th>
                        <td>{{ $adoption->address }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Alasan & Kesiapan</th>
                        <td>{{ $adoption->reason_for_adoption }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Panel Keputusan Admin --}}
        @if ($adoption->status === 'pending' && $animal && $animal->status === 'available')
            @if ($otherPendingCount > 0)
                <div class="alert alert-warning small">
                    <strong>Multi-Applicant Screening:</strong>
                    Terdapat <strong>{{ $otherPendingCount }} pelamar lain</strong> yang menunggu untuk <strong>{{ $animal->name }}</strong>.
                    Menyetujui pelamar ini akan otomatis menolak pengajuan menunggu lainnya dan mengubah status hewan menjadi <em>Reserved</em>.
                </div>
            @endif

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm border-success h-100">
                        <div class="card-header bg-success text-white fw-bold">Setujui Pelamar</div>
                        <div class="card-body">
                            <form action="{{ route('admin.adoptions.approve', $adoption) }}" method="POST"
                                  onsubmit="return confirm('Setujui pelamar ini dan kunci hewan menjadi Reserved?')">
                                @csrf
                                @method('PATCH')
                                <div class="mb-3">
                                    <label for="approve_notes" class="form-label small fw-bold">Catatan / Jadwal Pengambilan</label>
                                    <textarea id="approve_notes" name="admin_notes" rows="3" class="form-control"
                                              placeholder="Misal: Silakan datang hari Sabtu pukul 10.00 WIB."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle me-1"></i> Setujui & Reserved
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm border-danger h-100">
                        <div class="card-header bg-danger text-white fw-bold">Tolak Pengajuan</div>
                        <div class="card-body">
                            <form action="{{ route('admin.adoptions.reject', $adoption) }}" method="POST"
                                  onsubmit="return confirm('Tolak pengajuan adopsi ini?')">
                                @csrf
                                @method('PATCH')
                                <div class="mb-3">
                                    <label for="reject_notes" class="form-label small fw-bold">Alasan Penolakan</label>
                                    <textarea id="reject_notes" name="admin_notes" rows="3" class="form-control"
                                              placeholder="Tuliskan alasan penolakan..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="bi bi-x-circle me-1"></i> Tolak Pengajuan
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($adoption->status === 'approved' && $animal && $animal->status === 'reserved')
            <div class="card bg-success text-white shadow-sm mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h6 class="fw-bold mb-1">Konfirmasi Serah Terima Fisik</h6>
                        <p class="small text-white-50 mb-0">
                            Klik tombol di samping jika {{ $animal->name }} sudah diserahkan kepada {{ $adoption->user->name ?? 'adopter' }}. Status hewan akan menjadi <strong>Adopted</strong>.
                        </p>
                    </div>
                    <form action="{{ route('admin.adoptions.complete', $adoption) }}" method="POST"
                          onsubmit="return confirm('Konfirmasi bahwa serah terima fisik telah selesai?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-light text-success fw-bold">
                            <i class="bi bi-check2-all me-1"></i> Selesaikan Adopsi
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if ($adoption->reviewed_at || $adoption->admin_notes)
            <div class="card shadow-sm">
                <div class="card-header bg-light fw-bold d-flex justify-content-between">
                    <span>Catatan Peninjauan</span>
                    @if ($adoption->reviewed_at)
                        <small class="text-muted">Ditinjau {{ $adoption->reviewed_at->format('d M Y') }}</small>
                    @endif
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $adoption->admin_notes ?: '-' }}</p>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Hewan Terkait</div>
            <div class="card-body">
                @if ($animal)
                    @if ($animal->image)
                        <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}"
                             class="img-fluid rounded mb-3 w-100" style="max-height: 200px; object-fit: cover;">
                    @endif
                    <span class="badge bg-success-subtle text-success mb-1">{{ $animal->category->name ?? 'Umum' }}</span>
                    <h5 class="fw-bold mb-1">{{ $animal->name }}</h5>
                    <p class="small text-muted mb-2">{{ $animal->species }} &bull; {{ $animal->age }} tahun</p>
                    <hr>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Status Hewan:</span>
                        <strong class="text-uppercase">{{ $animal->status }}</strong>
                    </div>
                @else
                    <p class="text-muted small mb-0">Data hewan tidak ditemukan.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
