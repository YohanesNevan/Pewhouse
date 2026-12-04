<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Panel — Pewhouse')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-slate-800 antialiased">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-slate-900 text-stone-300 hidden md:flex flex-col justify-between shrink-0">
            <div>
                <div class="h-16 flex items-center gap-2.5 px-6 border-b border-slate-800">
                    <span class="w-8 h-8 rounded-lg bg-amber-600 text-white flex items-center justify-center font-bold">P</span>
                    <span class="font-bold text-lg text-white">Pewhouse Admin</span>
                </div>

                <nav class="p-4 space-y-1.5 text-sm">
                    <a href="{{ route('admin.dashboard') }}"
                       class="block px-4 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.animals.index') }}"
                       class="block px-4 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.animals.*') ? 'bg-amber-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                        Kelola Hewan
                    </a>
                    <a href="{{ route('home') }}"
                       class="block px-4 py-2.5 rounded-xl font-medium text-stone-400 hover:bg-slate-800 hover:text-white transition">
                        Lihat Web Publik
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800">
                <div class="text-xs text-stone-400 mb-2 px-2">{{ Auth::user()->name }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-400 hover:bg-slate-800 rounded-xl transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-stone-200 px-6 flex items-center justify-between">
                <h1 class="font-bold text-lg text-slate-900">@yield('header', 'Admin Panel')</h1>
                <span class="text-xs font-medium px-3 py-1 rounded-full bg-amber-100 text-amber-800">Role: Admin</span>
            </header>

            <main class="p-6 max-w-6xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>