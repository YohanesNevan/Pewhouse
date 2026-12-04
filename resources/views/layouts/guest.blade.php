<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masuk — Pewhouse')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-slate-800 antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-12">
        {{-- Logo Pewhouse --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 mb-8">
            <span class="w-10 h-10 rounded-xl bg-amber-600 text-white flex items-center justify-center font-bold text-xl shadow-sm">
                P
            </span>
            <span class="font-bold text-2xl tracking-tight text-slate-900">Pewhouse</span>
        </a>

        {{-- Card Form --}}
        <div class="w-full max-w-md bg-white px-6 py-8 sm:px-8 sm:py-10 shadow-sm border border-stone-200 rounded-2xl">
            {{ $slot }}
        </div>

        {{-- Link Kembali --}}
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-sm text-slate-500 hover:text-amber-600 transition">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>