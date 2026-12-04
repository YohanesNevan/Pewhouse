@extends('layouts.admin')

@section('title', 'Kelola Hewan — Pewhouse')
@section('header', 'Daftar Hewan')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <p class="text-sm text-slate-600">Kelola seluruh data hewan yang tampil di katalog adopsi.</p>
        <a href="{{ route('admin.animals.create') }}"
           class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
            + Tambah Hewan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-stone-50 border-b border-stone-200 text-xs font-semibold text-slate-500 uppercase">
                        <th class="py-3.5 px-4">Foto</th>
                        <th class="py-3.5 px-4">Nama & Ras</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Umur / Gender</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 text-sm">
                    @forelse ($animals as $animal)
                        <tr class="hover:bg-stone-50/70">
                            <td class="py-3 px-4">
                                @if ($animal->image)
                                    <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}"
                                         class="w-12 h-12 rounded-lg object-cover border border-stone-200">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-stone-100 flex items-center justify-center text-xs text-slate-400">
                                        N/A
                                    </div>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-slate-900">{{ $animal->name }}</div>
                                <div class="text-xs text-slate-500">{{ $animal->species }}</div>
                            </td>
                            <td class="py-3 px-4">{{ $animal->category->name ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $animal->age }} &bull; {{ $animal->gender }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    {{ $animal->status === 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                    {{ ucfirst($animal->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right space-x-2">
                                <a href="{{ route('admin.animals.edit', $animal) }}"
                                   class="inline-block px-3 py-1.5 text-xs font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.animals.destroy', $animal) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm('Yakin ingin menghapus {{ $animal->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-500">
                                Belum ada data hewan. Klik <strong>+ Tambah Hewan</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-stone-200">
            {{ $animals->links() }}
        </div>
    </div>
@endsection