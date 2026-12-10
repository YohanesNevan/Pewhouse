@extends('main.app')
@section('title', 'Dashboard — Pewhouse')

@section('content')
    @if (auth()->user()->role == 'admin')
        {{-- DASHBOARD ADMIN --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold text-success">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard Admin
                </h5>
                <a href="{{ route('admin.animals.create') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Hewan
                </a>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Anda masuk sebagai
                    <span class="badge bg-success text-uppercase">Admin</span>.
                </p>

                <div class="row g-3">
                    <div class="col-md-6 col-lg-3">
                        <div class="card border bg-light h-100">
                            <div class="card-body">
                                <div class="small text-muted">Total Hewan</div>
                                <div class="h3 fw-bold mb-0">{{ $totalAnimals }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card border bg-light h-100">
                            <div class="card-body">
                                <div class="small text-muted">Hewan Tersedia</div>
                                <div class="h3 fw-bold text-success mb-0">{{ $availableAnimals }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="{{ route('admin.adoptions.index', ['status' => 'pending']) }}" class="card border bg-light h-100 text-decoration-none text-dark">
                            <div class="card-body">
                                <div class="small text-muted">Pengajuan Menunggu</div>
                                <div class="h3 fw-bold text-warning mb-0">{{ $pendingAdoptions }}</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <a href="{{ route('admin.donations.index') }}" class="card border bg-light h-100 text-decoration-none text-dark">
                            <div class="card-body">
                                <div class="small text-muted">Donasi Terverifikasi ({{ $pendingDonations }} pending)</div>
                                <div class="h5 fw-bold text-success mb-0 mt-1">Rp {{ number_format($verifiedDonationsTotal, 0, ',', '.') }}</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Hewan Terbaru --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-bold">Data Hewan Terbaru</h6>
                <a href="{{ route('admin.animals.index') }}" class="btn btn-outline-success btn-sm">Kelola Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Foto</th>
                                <th>Nama & Ras</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentAnimals as $animal)
                                @php
                                    $badge = $animal->status === 'available' ? 'bg-success' : ($animal->status === 'reserved' ? 'bg-warning text-dark' : 'bg-secondary');
                                @endphp
                                <tr>
                                    <td class="ps-3">
                                        @if ($animal->image)
                                            <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}" width="45" height="45" class="rounded" style="object-fit: cover;">
                                        @else
                                            <span class="badge bg-light text-muted border">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $animal->name }}</div>
                                        <small class="text-muted">{{ $animal->species }}</small>
                                    </td>
                                    <td>{{ $animal->category->name ?? '-' }}</td>
                                    <td><span class="badge {{ $badge }}">{{ ucfirst($animal->status) }}</span></td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('admin.animals.edit', $animal) }}" class="btn btn-warning btn-sm">Edit</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data hewan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        {{-- DASHBOARD ADOPTER --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold text-success">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard Adopter
                </h5>
                <a href="{{ route('adopter.adoptions.create') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Ajukan Adopsi
                </a>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Anda masuk sebagai
                    <span class="badge bg-success text-uppercase">Adopter</span>.
                </p>

                <div class="row g-3">
                    <div class="col-6 col-lg-3">
                        <div class="card border bg-light h-100">
                            <div class="card-body">
                                <div class="small text-muted">Total Pengajuan</div>
                                <div class="h3 fw-bold mb-0">{{ $totalPengajuan }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="card border bg-light h-100">
                            <div class="card-body">
                                <div class="small text-muted">Menunggu</div>
                                <div class="h3 fw-bold text-warning mb-0">{{ $menunggu }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="card border bg-light h-100">
                            <div class="card-body">
                                <div class="small text-muted">Disetujui / Selesai</div>
                                <div class="h3 fw-bold text-success mb-0">{{ $disetujui }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="card border bg-light h-100">
                            <div class="card-body">
                                <div class="small text-muted">Ditolak</div>
                                <div class="h3 fw-bold text-danger mb-0">{{ $ditolak }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pengajuan Terbaru Adopter --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-bold">Pengajuan Adopsi Terbaru</h6>
                <a href="{{ route('adopter.adoptions.index') }}" class="btn btn-outline-success btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Hewan</th>
                                <th>Tanggal Ajuan</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentApplications as $application)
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
                                    <td class="ps-3">
                                        <div class="fw-bold">{{ $application->animal->name ?? '-' }}</div>
                                        <small class="text-muted">{{ $application->animal->category->name ?? 'Umum' }}</small>
                                    </td>
                                    <td>{{ $application->created_at->format('d M Y') }}</td>
                                    <td><span class="badge {{ $statusBadge }}">{{ $statusText }}</span></td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('adopter.adoptions.show', $application) }}" class="btn btn-outline-secondary btn-sm">Detail</a>
                                        @if ($application->status === 'pending')
                                            <a href="{{ route('adopter.adoptions.edit', $application) }}" class="btn btn-warning btn-sm">Edit</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada pengajuan adopsi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Hewan Siap Diadopsi --}}
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Hewan Siap Diadopsi</h6>
            </div>
            <div class="card-body">
                @if ($availableAnimals->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($availableAnimals as $animal)
                            @php
                                $isActive = in_array($animal->id, $activeAnimalIds, true);
                                $pendingCount = (int) ($animal->pending_applications_count ?? 0);
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border">
                                    <div class="bg-secondary-subtle" style="height: 170px;">
                                        @if ($animal->image)
                                            <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}" class="w-100 h-100" style="object-fit: cover;">
                                        @else
                                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted small">Foto belum tersedia</div>
                                        @endif
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-success-subtle text-success">{{ $animal->category->name ?? 'Umum' }}</span>
                                            <span class="small text-muted">{{ $pendingCount }} pelamar</span>
                                        </div>
                                        <h6 class="fw-bold mb-1">{{ $animal->name }}</h6>
                                        <p class="small text-muted mb-3">{{ $animal->species }} &bull; {{ $animal->age }} tahun</p>

                                        <div class="mt-auto">
                                            @if ($isActive)
                                                <button type="button" class="btn btn-outline-warning btn-sm w-100" disabled>
                                                    Sedang Anda Ajukan
                                                </button>
                                            @else
                                                <a href="{{ route('adopter.adoptions.create', ['animal_id' => $animal->id]) }}" class="btn btn-success btn-sm w-100">
                                                    Ajukan Adopsi
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-center text-muted mb-0 py-3">Belum ada hewan berstatus tersedia.</p>
                @endif
            </div>
        </div>
    @endif
@endsection
