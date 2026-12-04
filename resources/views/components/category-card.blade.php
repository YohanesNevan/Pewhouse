@props(['category'])

<a href="{{ route('public.animals.index', ['category' => $category->id]) }}"
   class="group block bg-white p-6 rounded-2xl border border-stone-200 hover:border-amber-500 hover:shadow-md transition">
    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white flex items-center justify-center transition mb-4">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
        </svg>
    </div>
    <h3 class="font-bold text-slate-900 group-hover:text-amber-600 transition">
        {{ $category->name }}
    </h3>
    <p class="text-xs text-slate-500 mt-1">
        {{ $category->animals_count ?? 0 }} hewan tersedia
    </p>
</a>