@extends('layouts.admin')

@section('title', 'Edit Hewan — Pewhouse')
@section('header', 'Edit Hewan: ' . $animal->name)

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.animals.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-stone-900 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Kembali ke Data Hewan</span>
        </a>
    </div>

    <form action="{{ route('admin.animals.update', $animal) }}"
          method="POST"
          enctype="multipart/form-data"
          x-data="{ previewUrl: @js($animal->image ? asset('storage/' . $animal->image) : null) }"
          class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf
        @method('PUT')

        {{-- Left Column: Main Info --}}
        <div class="lg:col-span-8 bg-white p-6 sm:p-7 rounded-2xl border border-stone-200/90 space-y-5">
            <div class="pb-4 border-b border-stone-100">
                <h2 class="text-sm font-semibold text-stone-900">Informasi Utama</h2>
                <p class="text-xs text-stone-500 mt-0.5">Perbarui data profil atau kondisi terbaru hewan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-stone-700 mb-1.5">Nama Hewan</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $animal->name) }}" required
                           class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-forest-700 focus:ring-forest-700">
                    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-stone-700 mb-1.5">Kategori</label>
                    <select id="category_id" name="category_id" required
                            class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-forest-700 focus:ring-forest-700">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $animal->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="species" class="block text-sm font-medium text-stone-700 mb-1.5">Jenis / Ras</label>
                    <input id="species" type="text" name="species" value="{{ old('species', $animal->species) }}" required
                           class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-forest-700 focus:ring-forest-700">
                    @error('species') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="age" class="block text-sm font-medium text-stone-700 mb-1.5">Umur (Tahun)</label>
                    <input id="age" type="number" min="0" name="age" value="{{ old('age', $animal->age) }}" required
                           class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-forest-700 focus:ring-forest-700">
                    @error('age') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="gender" class="block text-sm font-medium text-stone-700 mb-1.5">Jenis Kelamin</label>
                    <select id="gender" name="gender" required
                            class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-forest-700 focus:ring-forest-700">
                        <option value="male" {{ old('gender', $animal->gender) == 'male' ? 'selected' : '' }}>Jantan (Male)</option>
                        <option value="female" {{ old('gender', $animal->gender) == 'female' ? 'selected' : '' }}>Betina (Female)</option>
                        <option value="unknown" {{ old('gender', $animal->gender) == 'unknown' ? 'selected' : '' }}>Belum diketahui</option>
                    </select>
                    @error('gender') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-stone-700 mb-1.5">Deskripsi & Kondisi Kesehatan</label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-forest-700 focus:ring-forest-700">{{ old('description', $animal->description) }}</textarea>
                @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Right Column: Status, Photo & Actions --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-stone-200/90 space-y-5">
                <div>
                    <label for="status" class="block text-sm font-medium text-stone-700 mb-1.5">Status Ketersediaan</label>
                    <select id="status" name="status" required
                            class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-forest-700 focus:ring-forest-700">
                        <option value="available" {{ old('status', $animal->status) == 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                        <option value="reserved" {{ old('status', $animal->status) == 'reserved' ? 'selected' : '' }}>Dipesan (Reserved)</option>
                        <option value="adopted" {{ old('status', $animal->status) == 'adopted' ? 'selected' : '' }}>Teradopsi (Adopted)</option>
                    </select>
                    @error('status') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-stone-700 mb-1.5">Ganti Foto Hewan (Opsional)</label>

                    <div class="mb-3 aspect-[4/3] rounded-xl overflow-hidden bg-cream-100 border border-dashed border-stone-300 flex items-center justify-center">
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="{{ $animal->name }}" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!previewUrl">
                            <div class="text-center px-4 text-stone-400">
                                <p class="text-xs">Belum ada foto tersimpan</p>
                            </div>
                        </template>
                    </div>

                    <input id="image" type="file" name="image" accept="image/*"
                           @change="previewUrl = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : previewUrl"
                           class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-forest-50 file:text-forest-800 hover:file:bg-forest-100">
                    @error('image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-4 border-t border-stone-100 flex flex-col gap-2.5">
                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-forest-800 hover:bg-forest-900 text-cream-50 text-sm font-semibold rounded-xl transition">
                        Perbarui Data
                    </button>
                    <a href="{{ route('admin.animals.index') }}"
                       class="w-full text-center py-2.5 px-4 bg-cream-100 hover:bg-cream-200 text-stone-700 text-sm font-medium rounded-xl transition">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
@endsection
