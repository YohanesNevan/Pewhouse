@extends('main.public')
@section('title', 'Katalog Hewan — Pewhouse')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-1">Katalog Hewan Pewhouse</h1>
        <p class="text-muted mb-0">Temukan hewan peliharaan yang siap diadopsi secara gratis tanpa biaya wajib.</p>
    </div>

    {{-- Form Pencarian & Filter --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form action="{{ route('public.animals.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="q" class="form-label small fw-bold">Cari Nama / Ras</label>
                    <input type="text" id="q" name="q" value="{{ $search }}" class="form-control" placeholder="Misal: Mochi, Persia...">
                </div>
                <div class="col-md-3">
                    <label for="category" class="form-label small fw-bold">Kategori</label>
                    <select id="category" name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $selectedCategory == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->animals_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label small fw-bold">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="available" {{ $selectedStatus === 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="reserved" {{ $selectedStatus === 'reserved' ? 'selected' : '' }}>Dipesan</option>
                        <option value="adopted" {{ $selectedStatus === 'adopted' ? 'selected' : '' }}>Teradopsi</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if ($search !== '' || $selectedCategory || $selectedStatus !== '')
                        <a href="{{ route('public.animals.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <p class="small text-muted mb-3">
        Menampilkan <strong>{{ $animals->total() }}</strong> hewan.
    </p>

    {{-- Daftar Kartu Hewan --}}
    @if ($animals->isNotEmpty())
        <div class="row g-4">
            @foreach ($animals as $animal)
                @php
                    $genderLabel = $animal->gender === 'male' ? 'Jantan' : ($animal->gender === 'female' ? 'Betina' : 'Belum diketahui');
                    $pendingCount = (int) ($animal->pending_applications_count ?? 0);
                    $badgeClass = $animal->status === 'available' ? 'bg-success' : ($animal->status === 'reserved' ? 'bg-warning text-dark' : 'bg-secondary');
                    $statusLabel = $animal->status === 'available' ? 'Tersedia' : ($animal->status === 'reserved' ? 'Dipesan' : 'Teradopsi');
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden">
                        <div class="position-relative bg-secondary-subtle" style="height: 220px;">
                            @if ($animal->image)
                                <img src="{{ asset('storage/' . $animal->image) }}"
                                     alt="{{ $animal->name }}"
                                     class="w-100 h-100" style="object-fit: cover;">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image fs-1"></i>
                                    <span class="small">Foto belum tersedia</span>
                                </div>
                            @endif
                            <span class="badge {{ $badgeClass }} position-absolute top-0 end-0 m-3">{{ $statusLabel }}</span>
                        </div>

                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="text-success fw-semibold text-uppercase">{{ $animal->category->name ?? 'Umum' }}</span>
                                <span class="text-muted">{{ $genderLabel }}</span>
                            </div>
                            <h5 class="card-title fw-bold mb-1">{{ $animal->name }}</h5>
                            <p class="card-text text-muted small mb-3">
                                {{ $animal->species }} &bull; {{ $animal->age }} tahun
                            </p>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                @if ($animal->status === 'available')
                                    <span class="small text-muted">
                                        <i class="bi bi-people me-1"></i>
                                        {{ $pendingCount > 0 ? $pendingCount . ' pelamar' : 'Belum ada pelamar' }}
                                    </span>
                                @elseif ($animal->status === 'reserved')
                                    <span class="small text-warning fw-semibold">Menunggu serah terima</span>
                                @else
                                    <span class="small text-muted">Sudah diadopsi</span>
                                @endif

                                <a href="{{ route('public.animals.show', $animal) }}" class="btn btn-success btn-sm">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $animals->links() }}
        </div>
    @else
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-search fs-1 d-block mb-2"></i>
                <p class="mb-3">Tidak ada hewan yang cocok dengan filter pencarian.</p>
                <a href="{{ route('public.animals.index') }}" class="btn btn-success btn-sm">Lihat Semua Hewan</a>
            </div>
        </div>
    @endif
</div>
@endsection
