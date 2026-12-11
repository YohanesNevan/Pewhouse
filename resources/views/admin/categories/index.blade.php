@extends('main.app')
@section('title', 'Kelola Kategori — Pewhouse Admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold text-success">
            <i class="bi bi-tags me-2"></i>Data Kategori Hewan
        </h5>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th style="width: 55px;">No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width: 135px;">Jumlah Hewan</th>
                        <th style="width: 155px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="text-center">{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="fw-bold">{{ $category->name }}</td>
                            <td class="text-muted">{{ $category->description ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $category->animals_count }} hewan
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada data kategori. Klik <strong>Tambah Kategori</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
