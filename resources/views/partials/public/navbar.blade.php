<nav x-data="{ open: false }" class="bg-white/95 backdrop-blur border-b border-stone-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            {{-- Logo --}}
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amber-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        P
                    </span>
                    <span class="font-bold text-xl tracking-tight text-slate-900">Pewhouse</span>
                </a>
            </div>

            {{-- Menu Desktop --}}
            <div class="hidden md:flex md:items-center md:space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-medium {{ request()->routeIs('home') ? 'text-amber-600' : 'text-slate-600 hover:text-amber-600' }} transition">
                    Home
                </a>
                <a href="{{ route('public.about') }}" class="text-sm font-medium {{ request()->routeIs('public.about') ? 'text-amber-600' : 'text-slate-600 hover:text-amber-600' }} transition">
                    Tentang Kami
                </a>
                <a href="{{ route('public.animals.index') }}" class="text-sm font-medium {{ request()->routeIs('public.animals.*') ? 'text-amber-600' : 'text-slate-600 hover:text-amber-600' }} transition">
                    Adopsi Hewan
                </a>
                <a href="{{ route('public.donations.index') }}" class="text-sm font-medium {{ request()->routeIs('public.donations.*') ? 'text-amber-600' : 'text-slate-600 hover:text-amber-600' }} transition">
                    Donasi
                </a>
            </div>

            {{-- Tombol Auth Desktop --}}
            <div class="hidden md:flex md:items-center md:gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-semibold text-white bg-amber-600 rounded-lg hover:bg-amber-700 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-amber-600 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-white bg-amber-600 rounded-lg hover:bg-amber-700 shadow-sm transition">
                        Daftar
                    </a>
                @endauth
            </div>

            {{-- Hamburger Mobile --}}
            <div class="flex items-center md:hidden">
                <button @click="open = !open" type="button" class="p-2 rounded-lg text-slate-600 hover:bg-stone-100 focus:outline-none" aria-label="Toggle Menu">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menu Dropdown Mobile --}}
    <div x-show="open" x-transition class="md:hidden bg-white border-b border-stone-200 px-4 pt-2 pb-4 space-y-1">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-stone-100">Home</a>
        <a href="{{ route('public.about') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-stone-100">Tentang Kami</a>
        <a href="{{ route('public.animals.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-stone-100">Adopsi Hewan</a>
        <a href="{{ route('public.donations.index') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-slate-700 hover:bg-stone-100">Donasi</a>
        <div class="pt-3 border-t border-stone-200 flex flex-col gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="w-full text-center px-4 py-2 text-sm font-semibold text-white bg-amber-600 rounded-lg">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="w-full text-center px-4 py-2 text-sm font-semibold text-slate-700 border border-stone-300 rounded-lg">Login</a>
                <a href="{{ route('register') }}" class="w-full text-center px-4 py-2 text-sm font-semibold text-white bg-amber-600 rounded-lg">Daftar</a>
            @endauth
        </div>
    </div>
</nav>