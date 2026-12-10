@props(['category'])

@php
    $slug = strtolower(trim($category->name));
@endphp

<a href="{{ route('public.animals.index', ['category' => $category->id]) }}"
   class="group flex items-center justify-between gap-3 bg-white px-4 py-4 rounded-xl border border-stone-200/90 hover:border-forest-700/50 hover:shadow-sm transition">
    <div class="flex items-center gap-3.5 min-w-0">
        <div class="w-10 h-10 rounded-lg bg-cream-100 text-forest-800 group-hover:bg-forest-800 group-hover:text-cream-50 flex items-center justify-center shrink-0 transition">
            @if (str_contains($slug, 'kucing') || str_contains($slug, 'cat'))
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 10V5l3.5 2.5A7.5 7.5 0 0112 7c1.25 0 2.42.18 3.5.5L19 5v5a7 7 0 01-14 0z" />
                    <path d="M9.5 13h.01M14.5 13h.01M11 16l1 .8 1-.8" />
                </svg>
            @elseif (str_contains($slug, 'anjing') || str_contains($slug, 'dog'))
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 10.5L4 7.5C3.5 6.7 4 5.5 5 5.5c1.2 0 2.3.8 3 1.7a7.8 7.8 0 018 0c.7-.9 1.8-1.7 3-1.7 1 0 1.5 1.2 1 2l-2 3v2a6 6 0 01-12 0v-2z" />
                    <path d="M9.5 12.5h.01M14.5 12.5h.01M11 15.5h2" />
                </svg>
            @elseif (str_contains($slug, 'burung') || str_contains($slug, 'bird'))
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 7h.01M3.5 18.5L7 15m0 0a5 5 0 015-5h1.5a4.5 4.5 0 014.5 4.5V16a3 3 0 01-3 3H7v-4z" />
                    <path d="M18 10l2.5-1L18 12" />
                </svg>
            @elseif (str_contains($slug, 'ikan') || str_contains($slug, 'fish'))
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6.5 12c2-3.5 5.5-5 9.5-4.5 1.5.2 3 1.5 4 4.5-1 3-2.5 4.3-4 4.5-4 .5-7.5-1-9.5-4.5z" />
                    <path d="M6.5 12L3 9v6l3.5-3zM15.5 11h.01" />
                </svg>
            @elseif (str_contains($slug, 'reptil') || str_contains($slug, 'reptile'))
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 15c1.5-4.5 5-7 9-7 2.5 0 4.5 1.2 5.5 3-1 1.5-2.8 2.5-5 2.5H11c-2 0-3.5 1.5-3.5 3.5 0 1 .5 1.8 1.5 2" />
                    <path d="M15.5 10.5h.01" />
                </svg>
            @else
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="8.5" cy="9" r="1.5" />
                    <circle cx="15.5" cy="9" r="1.5" />
                    <circle cx="12" cy="6.5" r="1.5" />
                    <path d="M8.5 15.5c0-2 1.6-3.5 3.5-3.5s3.5 1.5 3.5 3.5c0 1.2-.9 2-2 2-.6 0-1.1-.2-1.5-.2s-.9.2-1.5.2c-1.1 0-2-.8-2-2z" />
                </svg>
            @endif
        </div>
        <div class="min-w-0">
            <h3 class="text-sm font-semibold text-stone-900 group-hover:text-forest-800 truncate transition">
                {{ $category->name }}
            </h3>
            <p class="text-xs text-stone-500 mt-0.5">
                {{ $category->animals_count ?? 0 }} tersedia
            </p>
        </div>
    </div>

    <svg class="w-4 h-4 text-stone-400 group-hover:text-forest-800 group-hover:translate-x-0.5 shrink-0 transition" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
    </svg>
</a>
