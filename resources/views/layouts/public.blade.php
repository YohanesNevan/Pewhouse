<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Pewhouse — Adopsi Hewan & Donasi Sukarela')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @include('partials.public.navbar')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('partials.public.footer')

</body>
</html>