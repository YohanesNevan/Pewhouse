@extends('main.app')
@section('title', 'Edit Hewan — Pewhouse Admin')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Data Hewan: {{ $animal->name }}</h5>
        <a href="{{ route('admin.animals.index') }}" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('admin.animals.update', $animal) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-bold">Nama Hewan</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $animal->name) }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label fw-bold">Kategori</label>
                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $animal->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="species" class="form-label fw-bold">Jenis / Ras</label>
                    <input type="text" id="species" name="species" value="{{ old('species', $animal->species) }}"
                           class="form-control @error('species') is-invalid @enderror" required>
                    @error('species')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="age" class="form-label fw-bold">Umur (Tahun)</label>
                    <input type="number" min="0" id="age" name="age" value="{{ old('age', $animal->age) }}"
                           class="form-control @error('age') is-invalid @enderror" required>
                    @error('age')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="gender" class="form-label fw-bold">Jenis Kelamin</label>
                    <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                        <option value="male" {{ old('gender', $animal->gender) == 'male' ? 'selected' : '' }}>Jantan (Male)</option>
                        <option value="female" {{ old('gender', $animal->gender) == 'female' ? 'selected' : '' }}>Betina (Female)</option>
                        <option value="unknown" {{ old('gender', $animal->gender) == 'unknown' ? 'selected' : '' }}>Belum diketahui</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="status" class="form-label fw-bold">Status Ketersediaan</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="available" {{ old('status', $animal->status) == 'available' ? 'selected' : '' }}>Available (Tersedia)</option>
                        <option value="reserved" {{ old('status', $animal->status) == 'reserved' ? 'selected' : '' }}>Reserved (Dipesan)</option>
                        <option value="adopted" {{ old('status', $animal->status) == 'adopted' ? 'selected' : '' }}>Adopted (Teradopsi)</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label fw-bold">Ganti Foto Hewan (Opsional)</label>
                    @if ($animal->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}" width="100" class="img-thumbnail">
                        </div>
                    @endif
                    <input type="file" id="image" name="image" accept="image/*"
                           class="form-control @error('image') is-invalid @enderror">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="description" class="form-label fw-bold">Deskripsi & Kondisi Kesehatan</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $animal->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.animals.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-success">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>
@endsection
