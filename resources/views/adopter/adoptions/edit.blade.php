@extends('main.app')
@section('title', 'Edit Pengajuan Adopsi — Pewhouse')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-bold text-success">
        <i class="bi bi-pencil-square me-2"></i>Edit Pengajuan Adopsi
    </h5>
    <a href="{{ route('adopter.adoptions.show', $adoption) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-4 align-items-start">
    {{-- Kolom Kiri: Form Edit --}}
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark fw-semibold py-3">
                <i class="bi bi-pencil-square me-2"></i>Perbarui Data Pengajuan
            </div>
            <div class="card-body p-4">
                <form action="{{ route('adopter.adoptions.update', $adoption) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="animal_id" class="form-label fw-bold">Pilih Hewan</label>
                            <select id="animal_id" name="animal_id" class="form-select @error('animal_id') is-invalid @enderror" required>
                                @foreach ($animals as $animal)
                                    @php
                                        $genderLabel = $animal->gender === 'male' ? 'Jantan' : ($animal->gender === 'female' ? 'Betina' : 'Belum diketahui');
                                    @endphp
                                    <option value="{{ $animal->id }}"
                                            data-name="{{ $animal->name }}"
                                            data-category="{{ $animal->category->name ?? 'Umum' }}"
                                            data-species="{{ $animal->species }}"
                                            data-age="{{ $animal->age }} tahun"
                                            data-gender="{{ $genderLabel }}"
                                            data-description="{{ $animal->description ?? '' }}"
                                            data-image="{{ $animal->image ? asset('storage/' . $animal->image) : '' }}"
                                            {{ old('animal_id', $adoption->animal_id) == $animal->id ? 'selected' : '' }}>
                                        {{ $animal->name }} — {{ $animal->category->name ?? 'Umum' }} ({{ $animal->species }})
                                    </option>
                                @endforeach
                            </select>
                            @error('animal_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label fw-bold">Nomor Telepon / WhatsApp</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $adoption->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-bold">Alamat Lengkap Tempat Tinggal</label>
                        <textarea id="address" name="address" rows="3"
                                  class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $adoption->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="reason_for_adoption" class="form-label fw-bold">Alasan & Kesiapan Mengadopsi</label>
                        <textarea id="reason_for_adoption" name="reason_for_adoption" rows="4"
                                  class="form-control @error('reason_for_adoption') is-invalid @enderror" required>{{ old('reason_for_adoption', $adoption->reason_for_adoption) }}</textarea>
                        @error('reason_for_adoption')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('adopter.adoptions.show', $adoption) }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Pratinjau Foto Hewan --}}
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-success py-3">
                <i class="bi bi-image me-2"></i>Hewan yang Dipilih
            </div>
            <div class="card-body">
                <div class="rounded overflow-hidden bg-light border mb-3 d-flex align-items-center justify-content-center" style="height: 220px;">
                    <img id="preview-image" src="" alt="Foto Hewan" class="w-100 h-100 d-none" style="object-fit: cover;">
                    <div id="preview-no-image" class="text-center text-muted d-none">
                        <i class="bi bi-image fs-1 d-block"></i>
                        <small>Foto belum tersedia</small>
                    </div>
                </div>

                <span id="preview-category" class="badge bg-success-subtle text-success mb-2"></span>
                <h5 id="preview-name" class="fw-bold mb-1"></h5>
                <p id="preview-meta" class="small text-muted mb-2"></p>
                <p id="preview-description" class="small text-secondary mb-0"></p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('animal_id');
        const img = document.getElementById('preview-image');
        const noImg = document.getElementById('preview-no-image');
        const categoryEl = document.getElementById('preview-category');
        const nameEl = document.getElementById('preview-name');
        const metaEl = document.getElementById('preview-meta');
        const descEl = document.getElementById('preview-description');

        function updatePreview() {
            const option = select.options[select.selectedIndex];
            if (!option) {
                return;
            }

            categoryEl.textContent = option.dataset.category;
            nameEl.textContent = option.dataset.name;
            metaEl.textContent = option.dataset.species + ' • ' + option.dataset.age + ' • ' + option.dataset.gender;
            descEl.textContent = option.dataset.description || 'Tidak ada deskripsi tambahan.';

            if (option.dataset.image) {
                img.src = option.dataset.image;
                img.alt = option.dataset.name;
                img.classList.remove('d-none');
                noImg.classList.add('d-none');
            } else {
                img.classList.add('d-none');
                noImg.classList.remove('d-none');
            }
        }

        select.addEventListener('change', updatePreview);
        updatePreview();
    });
</script>
@endsection
