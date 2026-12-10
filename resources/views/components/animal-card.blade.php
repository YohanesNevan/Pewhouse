@props(['animal'])

@php
    $genderLabel = match ($animal->gender) {
        'male' => 'Jantan',
        'female' => 'Betina',
        default => 'Belum diketahui',
    };

    $ageLabel = is_numeric($animal->age) ? $animal->age . ' tahun' : $animal->age;

    $statusMeta = match ($animal->status) {
        'available' => ['label' => 'Tersedia', 'dot' => 'bg-emerald-600', 'text' => 'text-emerald-900'],
        'reserved' => ['label' => 'Dipesan', 'dot' => 'bg-amber-600', 'text' => 'text-amber-900'],
        default => ['label' => 'Teradopsi', 'dot' => 'bg-stone-500', 'text' => 'text-stone-700'],
    };
@endphp

<article class="group bg-white rounded-2xl border border-stone-200/90 overflow-hidden hover:border-stone-300 hover:shadow-md transition flex flex-col">
    {{-- Photo --}}
    <a href="{{ route('public.animals.show', $animal) }}" class="relative block aspect-[4/3] bg-cream-100 overflow-hidden">
        @if ($animal->image)
            <img src="{{ asset('storage/' . $animal->image) }}"
                 alt="{{ $animal->name }}"
                 class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-500 ease-out">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-stone-400 gap-2">
                <svg class="w-10 h-10 text-stone-300" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <span class="text-xs font-medium text-stone-400">Foto belum tersedia</span>
            </div>
        @endif

        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-cream-50/95 backdrop-blur-sm border border-stone-200/70 {{ $statusMeta['text'] }}">
            <span class="w-1.5 h-1.5 rounded-full {{ $statusMeta['dot'] }}"></span>
            {{ $statusMeta['label'] }}
        </span>
    </a>

    {{-- Content --}}
    <div class="p-5 grow flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between gap-2 text-xs mb-1.5">
                <span class="font-semibold text-clay-600 uppercase tracking-wider">
                    {{ $animal->category->name ?? 'Umum' }}
                </span>
                <span class="text-stone-500">{{ $genderLabel }}</span>
            </div>

            <h3 class="font-serif text-xl font-semibold text-stone-900 group-hover:text-forest-800 transition">
                <a href="{{ route('public.animals.show', $animal) }}">
                    {{ $animal->name }}
                </a>
            </h3>

            <p class="text-sm text-stone-600 mt-1">
                {{ $animal->species }} &middot; {{ $ageLabel }}
            </p>
        </div>

        <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between">
            <span class="text-xs text-stone-500">Adopsi gratis</span>
            <a href="{{ route('public.animals.show', $animal) }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest-800 hover:text-forest-950 transition">
                <span>Lihat detail</span>
                <svg class="w-4 h-4 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</article>
