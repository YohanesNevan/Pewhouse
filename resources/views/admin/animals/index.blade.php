@extends('layouts.admin')

@section('title', 'Kelola Hewan — Pewhouse')
@section('header', 'Data Hewan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <p class="text-sm text-stone-600">
                Menampilkan <span class="font-semibold text-stone-900">{{ $animals->total() }}</span> data hewan pada katalog penampungan.
            </p>
        </div>
        <a href="{{ route('admin.animals.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-forest-800 hover:bg-forest-900 text-cream-50 text-sm font-semibold rounded-xl transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Hewan</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-stone-200/90 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-cream-100/70 border-b border-stone-200/80 text-[11px] font-semibold text-stone-500 uppercase tracking-wider">
                        <th class="py-3.5 px-5">Hewan</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Usia & Kelamin</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-sm">
                    @forelse ($animals as $animal)
                        @php
                            $genderLabel = match ($animal->gender) {
                                'male' => 'Jantan',
                                'female' => 'Betina',
                                default => 'Belum diketahui',
                            };
                            $ageLabel = is_numeric($animal->age) ? $animal->age . ' tahun' : $animal->age;
                            $statusMeta = match ($animal->status) {
                                'available' => ['label' => 'Tersedia', 'badge' => 'bg-emerald-50 text-emerald-800 border-emerald-200', 'dot' => 'bg-emerald-600'],
                                'reserved' => ['label' => 'Dipesan', 'badge' => 'bg-amber-50 text-amber-800 border-amber-200', 'dot' => 'bg-amber-500'],
                                default => ['label' => 'Teradopsi', 'badge' => 'bg-stone-100 text-stone-700 border-stone-200', 'dot' => 'bg-stone-500'],
                            };
                        @endphp
                        <tr class="hover:bg-cream-50/70 transition">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3.5">
                                    @if ($animal->image)
                                        <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}"
                                             class="w-11 h-11 rounded-xl object-cover border border-stone-200 shrink-0">
                                    @else
                                        <div class="w-11 h-11 rounded-xl bg-cream-100 border border-stone-200 flex items-center justify-center text-stone-400 shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-semibold text-stone-900">{{ $animal->name }}</div>
                                        <div class="text-xs text-stone-500">{{ $animal->species }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-stone-700">
                                {{ $animal->category->name ?? '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-stone-600">
                                <span>{{ $ageLabel }}</span>
                                <span class="text-stone-300 mx-1">&middot;</span>
                                <span>{{ $genderLabel }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusMeta['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusMeta['dot'] }}"></span>
                                    {{ $statusMeta['label'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.animals.edit', $animal) }}"
                                       class="px-3 py-1.5 text-xs font-semibold text-stone-700 bg-cream-100 hover:bg-cream-200 rounded-lg transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.animals.destroy', $animal) }}" method="POST" class="inline-block"
                                          onsubmit="return confirm('Yakin ingin menghapus data {{ $animal->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 rounded-lg transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-5 text-center">
                                <p class="text-sm font-medium text-stone-700">Belum ada data hewan</p>
                                <p class="text-xs text-stone-500 mt-1">Tambahkan data hewan pertama agar tampil di katalog adopsi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($animals->hasPages())
            <div class="px-5 py-4 border-t border-stone-200/80 bg-cream-50/40">
                {{ $animals->links() }}
            </div>
        @endif
    </div>
@endsection
