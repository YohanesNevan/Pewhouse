@props(['animal'])

<article class="bg-white rounded-2xl border border-stone-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
    {{-- Foto Hewan --}}
    <div class="relative aspect-[4/3] bg-stone-100 overflow-hidden">
        @if($animal->image)
            <img src="{{ asset('storage/' . $animal->image) }}"
                 alt="{{ $animal->name }}"
                 class="w-full h-full object-cover hover:scale-105 transition duration-300">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-stone-400">
                <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <span class="text-xs">Foto belum tersedia</span>
            </div>
        @endif

        {{-- Badge Status --}}
        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-semibold
            {{ $animal->status === 'available' ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
            {{ $animal->status === 'available' ? 'Tersedia' : ucfirst($animal->status) }}
        </span>
    </div>

    {{-- Detail Informasi --}}
    <div class="p-5 flex-grow flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-2 mb-1">
                <span class="text-xs font-semibold text-amber-600 uppercase tracking-wide">
                    {{ $animal->category->name ?? 'Umum' }}
                </span>
                <span class="text-xs text-slate-500">{{ $animal->gender }}</span>
            </div>
            <h3 class="text-lg font-bold text-slate-900">{{ $animal->name }}</h3>
            <p class="text-sm text-slate-600 mt-0.5">{{ $animal->species }} &bull; {{ $animal->age }}</p>
        </div>

        <div class="mt-5 pt-4 border-t border-stone-100">
            <a href="{{ route('public.animals.show', $animal) }}"
               class="block w-full text-center px-4 py-2.5 text-sm font-semibold text-amber-700 bg-amber-50 hover:bg-amber-600 hover:text-white rounded-xl transition">
                Lihat Detail
            </a>
        </div>
    </div>
</article>