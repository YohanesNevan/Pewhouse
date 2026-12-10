@extends('main.app')
@section('title', 'Kelola Hewan — Pewhouse Admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-success">
            <i class="bi bi-grid me-2"></i>Data Hewan Penampungan
        </h5>
        <a href="{{ route('admin.animals.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Hewan
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th style="width: 50px;">No.</th>
                        <th style="width: 75px;">Foto</th>
                        <th>Nama & Ras</th>
                        <th>Kategori</th>
                        <th>Umur / Kelamin</th>
                        <th>Status</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($animals as $animal)
                        @php
                            $genderLabel = $animal->gender === 'male' ? 'Jantan' : ($animal->gender === 'female' ? 'Betina' : 'Belum diketahui');
                            $badge = $animal->status === 'available' ? 'bg-success' : ($animal->status === 'reserved' ? 'bg-warning text-dark' : 'bg-secondary');
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">
                                @if ($animal->image)
                                    <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}"
                                         width="50" height="50" class="rounded" style="object-fit: cover;">
                                @else
                                    <span class="badge bg-light text-muted border">N/A</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $animal->name }}</div>
                                <small class="text-muted">{{ $animal->species }}</small>
                            </td>
                            <td>{{ $animal->category->name ?? '-' }}</td>
                            <td>{{ $animal->age }} tahun &bull; {{ $genderLabel }}</td>
                            <td class="text-center">
                                <span class="badge {{ $badge }}">{{ ucfirst($animal->status) }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.animals.edit', $animal) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                                <form action="{{ route('admin.animals.destroy', $animal) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus {{ $animal->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada data hewan. Klik <strong>Tambah Hewan</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $animals->links() }}
        </div>
    </div>
</div>
@endsection
