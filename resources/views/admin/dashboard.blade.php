@extends('layouts.admin')

@section('title', 'Dashboard Admin — Pewhouse')
@section('header', 'Ringkasan Penampungan')

@section('content')
    @php
        $totalAnimals = \App\Models\Animal::count();
        $availableAnimals = \App\Models\Animal::where('status', 'available')->count();
        $adoptedOrReserved = \App\Models\Animal::whereIn('status', ['reserved', 'adopted'])->count();
        $totalCategories = \App\Models\Category::count();
        $recentAnimals = \App\Models\Animal::with('category')->latest()->take(5)->get();
    @endphp

    {{-- Top Greeting & Quick Action --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <p class="text-sm text-stone-500">Halo, {{ Auth::user()->name }}</p>
            <p class="text-sm text-stone-600 mt-0.5">Pantau ketersediaan hewan dan kelola data katalog penampungan dari sini.</p>
        </div>
        <a href="{{ route('admin.animals.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-forest-800 hover:bg-forest-900 text-cream-50 text-sm font-semibold rounded-xl transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Tambah Hewan</span>
        </a>
    </div>

    {{-- Summary Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-stone-200/90">
            <p class="text-xs font-medium text-stone-500 uppercase tracking-wider">Total Hewan</p>
            <p class="font-serif text-3xl font-semibold text-stone-900 mt-2">{{ $totalAnimals }}</p>
            <p class="text-xs text-stone-500 mt-1">Tercatat di penampungan</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200/90">
            <p class="text-xs font-medium text-stone-500 uppercase tracking-wider">Siap Diadopsi</p>
            <p class="font-serif text-3xl font-semibold text-forest-800 mt-2">{{ $availableAnimals }}</p>
            <p class="text-xs text-stone-500 mt-1">Status tersedia saat ini</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200/90">
            <p class="text-xs font-medium text-stone-500 uppercase tracking-wider">Dipesan / Teradopsi</p>
            <p class="font-serif text-3xl font-semibold text-clay-600 mt-2">{{ $adoptedOrReserved }}</p>
            <p class="text-xs text-stone-500 mt-1">Dalam proses atau selesai</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200/90">
            <p class="text-xs font-medium text-stone-500 uppercase tracking-wider">Kategori Hewan</p>
            <p class="font-serif text-3xl font-semibold text-stone-900 mt-2">{{ $totalCategories }}</p>
            <p class="text-xs text-stone-500 mt-1">Klasifikasi aktif</p>
        </div>
    </div>

    {{-- Recent Animals Table --}}
    <section class="bg-white rounded-2xl border border-stone-200/90 overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-200/80 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-semibold text-stone-900">Data Hewan Terbaru</h2>
                <p class="text-xs text-stone-500 mt-0.5">5 entri terakhir yang ditambahkan ke katalog.</p>
            </div>
            <a href="{{ route('admin.animals.index') }}"
               class="text-xs font-semibold text-forest-800 hover:text-forest-950 transition">
                Kelola semua &rarr;
            </a>
        </div>

        <div class="divide-y divide-stone-100">
            @forelse ($recentAnimals as $animal)
                @php
                    $statusStyle = match ($animal->status) {
                        'available' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'reserved' => 'bg-amber-50 text-amber-800 border-amber-200',
                        default => 'bg-stone-100 text-stone-700 border-stone-200',
                    };
                    $statusLabel = match ($animal->status) {
                        'available' => 'Tersedia',
                        'reserved' => 'Dipesan',
                        default => 'Teradopsi',
                    };
                @endphp
                <div class="px-5 py-3.5 flex items-center justify-between gap-4 hover:bg-cream-50/70 transition">
                    <div class="flex items-center gap-3.5 min-w-0">
                        @if ($animal->image)
                            <img src="{{ asset('storage/' . $animal->image) }}" alt="{{ $animal->name }}"
                                 class="w-10 h-10 rounded-lg object-cover border border-stone-200 shrink-0">
                        @else
                            <div class="w-10 h-10 rounded-lg bg-cream-100 border border-stone-200 flex items-center justify-center text-[11px] font-medium text-stone-400 shrink-0">
                                —
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-stone-900 truncate">{{ $animal->name }}</p>
                            <p class="text-xs text-stone-500 truncate">
                                {{ $animal->category->name ?? 'Umum' }} &middot; {{ $animal->species }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 shrink-0">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $statusStyle }}">
                            {{ $statusLabel }}
                        </span>
                        <a href="{{ route('admin.animals.edit', $animal) }}"
                           class="text-xs font-semibold text-stone-600 hover:text-forest-800 transition">
                            Edit
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center text-sm text-stone-500">
                    Belum ada data hewan. Mulai dengan menambahkan hewan pertama Anda.
                </div>
            @endforelse
        </div>
    </section>
@endsection
