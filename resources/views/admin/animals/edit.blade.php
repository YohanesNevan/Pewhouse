@extends('layouts.admin')

@section('title', 'Edit Hewan — Pewhouse')
@section('header', 'Edit Data Hewan: ' . $animal->name)

@section('content')
    <div class="max-w-2xl bg-white p-6 sm:p-8 rounded-2xl border border-stone-200 shadow-sm">
        <form action="{{ route('admin.animals.update', $animal) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Hewan</label>
                    <input type="text" name="name" value="{{ old('name', $animal->name) }}" required
                           class="w-full rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori</label>
                    <select name="category_id" required
                            class="w-full rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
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
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis / Ras</label>
                    <input type="text" name="species" value="{{ old('species', $animal->species) }}" required
                           class="w-full rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    @error('species') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Umur</label>
                    <input type="text" name="age" value="{{ old('age', $animal->age) }}" required
                           class="w-full rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    @error('age') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Jenis Kelamin</label>
                    <select name="gender" required
                            class="w-full rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                        <option value="male" {{ old('gender', $animal->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $animal->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="unknown" {{ old('gender', $animal->gender) == 'unknown' ? 'selected' : '' }}>Unknown</option>
                    </select>
                    @error('gender') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status Ketersediaan</label>
                <select name="status" required
                        class="w-full rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    <option value="available" {{ old('status', $animal->status) == 'available' ? 'selected' : '' }}>Available (Tersedia)</option>
                    <option value="reserved" {{ old('status', $animal->status) == 'reserved' ? 'selected' : '' }}>Reserved (Dipesan)</option>
                    <option value="adopted" {{ old('status', $animal->status) == 'adopted' ? 'selected' : '' }}>Adopted (Sudah Diadopsi)</option>
                </select>
                @error('status') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi & Kondisi Kesehatan</label>
                <textarea name="description" rows="4" required
                          class="w-full rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">{{ old('description', $animal->description) }}</textarea>
                @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Ganti Foto Hewan (Opsional)</label>
                @if ($animal->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}"
                             class="w-24 h-24 rounded-xl object-cover border border-stone-200">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                @error('image') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3 pt-3 border-t border-stone-100">
                <button type="submit"
                        class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    Perbarui Data
                </button>
                <a href="{{ route('admin.animals.index') }}"
                   class="px-5 py-2.5 bg-stone-100 hover:bg-stone-200 text-slate-700 text-sm font-semibold rounded-xl transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection