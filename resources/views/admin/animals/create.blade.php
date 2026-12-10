@extends('layouts.admin')

@section('title', 'Tambah Hewan — Pewhouse')
@section('header', 'Tambah Data Hewan')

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

    <form action="{{ route('admin.animals.store') }}"
          method="POST"
          enctype="multipart/form-data"
          x-data="{ previewUrl: null }"
          class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf

        {{-- Left Column: Main Info --}}
        <div class="lg:col-span-8 bg-white p-6 sm:p-7 rounded-2xl border border-stone-200/90 space-y-5">
            <div class="pb-4 border-b border-stone-100">
                <h2 class="text-sm font-semibold text-stone-900">Informasi Utama</h2>
                <p class="text-xs text-stone-500 mt-0.5">Lengkapi identitas dasar dan kondisi kesehatan hewan.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-stone-700 mb-1.5">Nama Hewan</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Misal: Mochi" required
                           class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-forest-700 focus:ring-forest-700">
                    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-medium text-stone-700 mb-1.5">Kategori</label>
                    <select id="category_id" name="category_id" required
                            class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-forest-700 focus:ring-forest-700">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                    <input id="species" type="text" name="species" value="{{ old('species') }}" placeholder="Misal: Persia" required
                           class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-forest-700 focus:ring-forest-700">
                    @error('species') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="age" class="block text-sm font-medium text-stone-700 mb-1.5">Umur (Tahun)</label>
                    <input id="age" type="number" min="0" name="age" value="{{ old('age') }}" placeholder="Misal: 2" required
                           class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-forest-700 focus:ring-forest-700">
                    @error('age') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="gender" class="block text-sm font-medium text-stone-700 mb-1.5">Jenis Kelamin</label>
                    <select id="gender" name="gender" required
                            class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 focus:border-forest-700 focus:ring-forest-700">
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Jantan (Male)</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Betina (Female)</option>
                        <option value="unknown" {{ old('gender') == 'unknown' ? 'selected' : '' }}>Belum diketahui</option>
                    </select>
                    @error('gender') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-stone-700 mb-1.5">Deskripsi & Kondisi Kesehatan</label>
                <textarea id="description" name="description" rows="4" required
                          placeholder="Ceritakan karakter, kebiasaan, status vaksinasi, atau kebutuhan khusus hewan..."
                          class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-forest-700 focus:ring-forest-700">{{ old('description') }}</textarea>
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
                        <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                        <option value="reserved" {{ old('status') == 'reserved' ? 'selected' : '' }}>Dipesan (Reserved)</option>
                        <option value="adopted" {{ old('status') == 'adopted' ? 'selected' : '' }}>Teradopsi (Adopted)</option>
                    </select>
                    @error('status') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-stone-700 mb-1.5">Foto Hewan</label>

                    <div class="mb-3 aspect-[4/3] rounded-xl overflow-hidden bg-cream-100 border border-dashed border-stone-300 flex items-center justify-center">
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="Pratinjau foto hewan" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!previewUrl">
                            <div class="text-center px-4 text-stone-400">
                                <svg class="w-8 h-8 mx-auto mb-1.5 text-stone-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                </svg>
                                <p class="text-xs">JPG, PNG, atau WEBP (maks. 2MB)</p>
                            </div>
                        </template>
                    </div>

                    <input id="image" type="file" name="image" accept="image/*"
                           @change="previewUrl = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                           class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-forest-50 file:text-forest-800 hover:file:bg-forest-100">
                    @error('image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-4 border-t border-stone-100 flex flex-col gap-2.5">
                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-forest-800 hover:bg-forest-900 text-cream-50 text-sm font-semibold rounded-xl transition">
                        Simpan Data Hewan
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
