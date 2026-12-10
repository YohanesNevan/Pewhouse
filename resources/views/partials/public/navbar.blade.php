<header x-data="{ open: false }" class="sticky top-0 z-50 bg-cream-50/90 backdrop-blur-md border-b border-stone-200/80">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-[72px]">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-forest-700 rounded-lg">
                <x-brand-logo />
            </a>

            {{-- Desktop Navigation --}}
            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}"
                   class="text-sm font-medium transition py-1 border-b-2 {{ request()->routeIs('home') ? 'text-stone-900 border-forest-800' : 'text-stone-600 border-transparent hover:text-stone-900' }}">
                    Beranda
                </a>
                <a href="{{ route('public.animals.index') }}"
                   class="text-sm font-medium transition py-1 border-b-2 {{ request()->routeIs('public.animals.*') ? 'text-stone-900 border-forest-800' : 'text-stone-600 border-transparent hover:text-stone-900' }}">
                    Katalog Hewan
                </a>
                <a href="{{ route('public.about') }}"
                   class="text-sm font-medium transition py-1 border-b-2 {{ request()->routeIs('public.about') ? 'text-stone-900 border-forest-800' : 'text-stone-600 border-transparent hover:text-stone-900' }}">
                    Tentang Kami
                </a>
                <a href="{{ route('public.donations.index') }}"
                   class="text-sm font-medium transition py-1 border-b-2 {{ request()->routeIs('public.donations.*') ? 'text-stone-900 border-forest-800' : 'text-stone-600 border-transparent hover:text-stone-900' }}">
                    Donasi
                </a>
            </nav>

            {{-- Desktop Auth Actions --}}
            <div class="hidden md:flex items-center gap-3">
                @auth
                    @php
                        $dashboardUrl = Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard');
                        $dashboardLabel = Auth::user()->role === 'admin' ? 'Panel Admin' : 'Dashboard';
                    @endphp
                    <a href="{{ $dashboardUrl }}"
                       class="px-4 py-2 text-sm font-semibold text-cream-50 bg-forest-800 hover:bg-forest-900 rounded-lg transition">
                        {{ $dashboardLabel }}
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-2 text-sm font-medium text-stone-700 hover:text-stone-950 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 text-sm font-semibold text-cream-50 bg-forest-800 hover:bg-forest-900 rounded-lg transition">
                        Daftar Adopter
                    </a>
                @endauth
            </div>

            {{-- Mobile Menu Button --}}
            <div class="flex items-center md:hidden">
                <button @click="open = !open"
                        type="button"
                        class="p-2 rounded-lg text-stone-600 hover:text-stone-900 hover:bg-stone-200/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-forest-700"
                        aria-label="Buka menu navigasi"
                        :aria-expanded="open.toString()">
                    <svg x-show="!open" class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div x-show="open"
         x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="md:hidden bg-cream-50 border-t border-stone-200 px-4 pt-3 pb-5 space-y-1">
        <a href="{{ route('home') }}"
           class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-forest-50 text-forest-900' : 'text-stone-700 hover:bg-stone-100' }}">
            Beranda
        </a>
        <a href="{{ route('public.animals.index') }}"
           class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('public.animals.*') ? 'bg-forest-50 text-forest-900' : 'text-stone-700 hover:bg-stone-100' }}">
            Katalog Hewan
        </a>
        <a href="{{ route('public.about') }}"
           class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('public.about') ? 'bg-forest-50 text-forest-900' : 'text-stone-700 hover:bg-stone-100' }}">
            Tentang Kami
        </a>
        <a href="{{ route('public.donations.index') }}"
           class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('public.donations.*') ? 'bg-forest-50 text-forest-900' : 'text-stone-700 hover:bg-stone-100' }}">
            Donasi
        </a>

        <div class="pt-4 mt-3 border-t border-stone-200 flex flex-col gap-2">
            @auth
                @php
                    $dashboardUrl = Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard');
                    $dashboardLabel = Auth::user()->role === 'admin' ? 'Panel Admin' : 'Dashboard';
                @endphp
                <a href="{{ $dashboardUrl }}"
                   class="w-full text-center px-4 py-2.5 text-sm font-semibold text-cream-50 bg-forest-800 rounded-lg">
                    {{ $dashboardLabel }}
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="w-full text-center px-4 py-2.5 text-sm font-medium text-stone-700 border border-stone-300 rounded-lg hover:bg-stone-100">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="w-full text-center px-4 py-2.5 text-sm font-semibold text-cream-50 bg-forest-800 rounded-lg">
                    Daftar Adopter
                </a>
            @endauth
        </div>
    </div>
</header>
