@props([
    'variant' => 'default', // default, light
    'subtitle' => null,
])

@php
    $isLight = $variant === 'light';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <span class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 {{ $isLight ? 'bg-cream-100/15 text-cream-50 ring-1 ring-cream-100/20' : 'bg-forest-800 text-cream-50' }}">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M3.5 10.5L12 3.75L20.5 10.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M5.75 9.5V19.25C5.75 19.8023 6.19772 20.25 6.75 20.25H17.25C17.8023 20.25 18.25 19.8023 18.25 19.25V9.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="9.75" cy="12.75" r="1.05" fill="currentColor" />
            <circle cx="14.25" cy="12.75" r="1.05" fill="currentColor" />
            <circle cx="12" cy="11.25" r="1.05" fill="currentColor" />
            <path d="M9.6 16.45C9.6 15.1 10.65 14.15 12 14.15C13.35 14.15 14.4 15.1 14.4 16.45C14.4 17.15 13.85 17.6 13.15 17.6C12.7 17.6 12.35 17.45 12 17.45C11.65 17.45 11.3 17.6 10.85 17.6C10.15 17.6 9.6 17.15 9.6 16.45Z" fill="currentColor" />
        </svg>
    </span>
    <span class="flex flex-col leading-none">
        <span class="font-serif text-lg font-semibold tracking-tight {{ $isLight ? 'text-cream-50' : 'text-stone-900' }}">
            Pewhouse
        </span>
        @if ($subtitle)
            <span class="text-[11px] font-medium tracking-wide uppercase mt-0.5 {{ $isLight ? 'text-forest-200' : 'text-stone-500' }}">
                {{ $subtitle }}
            </span>
        @endif
    </span>
</span>
