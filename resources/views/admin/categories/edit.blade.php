@extends('main.app')
@section('title', 'Edit Kategori — Pewhouse Admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Kategori: {{ $category->name }}</h5>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light btn-sm text-success fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Nama Kategori</label>
                <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                       class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="form-label fw-bold">Deskripsi <span class="text-muted fw-normal">(Opsional)</span></label>
                <textarea id="description" name="description" rows="3"
                          class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-success">Perbarui Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection
