<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel Admin — Pewhouse')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" class="bg-cream-50 text-stone-800 font-sans antialiased selection:bg-forest-100 selection:text-forest-900">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen"
             x-cloak
             x-transition.opacity
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-stone-900/40 backdrop-blur-sm md:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-stone-200/90 flex flex-col justify-between transition-transform duration-200 ease-out md:static md:shrink-0">
            <div>
                {{-- Brand Header --}}
                <div class="h-16 px-5 flex items-center justify-between border-b border-stone-200/80">
                    <a href="{{ route('admin.dashboard') }}" class="focus:outline-none">
                        <x-brand-logo subtitle="Admin Panel" />
                    </a>
                    <button @click="sidebarOpen = false"
                            type="button"
                            class="md:hidden p-1.5 rounded-lg text-stone-500 hover:bg-stone-100"
                            aria-label="Tutup menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Navigation --}}
                <nav class="p-3.5 space-y-6">
                    <div>
                        <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-stone-400">
                            Utama
                        </p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-forest-800 text-cream-50' : 'text-stone-600 hover:bg-cream-100 hover:text-stone-900' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                </svg>
                                <span>Dashboard</span>
                            </a>
                        </div>
                    </div>

                    <div>
                        <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-stone-400">
                            Manajemen Shelter
                        </p>
                        <div class="space-y-1">
                            <a href="{{ route('admin.animals.index') }}"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('admin.animals.*') ? 'bg-forest-800 text-cream-50' : 'text-stone-600 hover:bg-cream-100 hover:text-stone-900' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                                <span>Data Hewan</span>
                            </a>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-stone-200/80">
                        <a href="{{ route('home') }}"
                           class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium text-stone-500 hover:bg-cream-100 hover:text-stone-900 transition">
                            <span>Lihat Web Publik</span>
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                        </a>
                    </div>
                </nav>
            </div>

            {{-- Admin Account Footer --}}
            <div class="p-3.5 border-t border-stone-200/80 bg-cream-50/60">
                <div class="flex items-center gap-3 px-2 py-1.5 mb-2">
                    <div class="w-8 h-8 rounded-full bg-forest-100 text-forest-800 text-xs font-bold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-stone-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-stone-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-stone-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Wrapper --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white/90 backdrop-blur-sm border-b border-stone-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true"
                            type="button"
                            class="md:hidden p-2 -ml-2 rounded-lg text-stone-600 hover:bg-stone-100"
                            aria-label="Buka menu navigasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                    <h1 class="font-serif text-lg sm:text-xl font-semibold text-stone-900 truncate">
                        @yield('header', 'Panel Admin')
                    </h1>
                </div>

                <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full bg-forest-50 text-forest-800 border border-forest-200/80 shrink-0">
                    <span class="w-1.5 h-1.5 rounded-full bg-forest-600"></span>
                    Administrator
                </span>
            </header>

            <main class="p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
                @if (session('success'))
                    <div x-data="{ show: true }"
                         x-show="show"
                         class="mb-6 px-4 py-3.5 rounded-xl bg-forest-50 border border-forest-200 text-sm text-forest-900 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-forest-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button @click="show = false" type="button" class="text-forest-700/70 hover:text-forest-900 text-xs font-medium">
                            Tutup
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
