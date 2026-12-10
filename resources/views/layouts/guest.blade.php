<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Masuk — Pewhouse' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream-50 text-stone-800 font-sans antialiased selection:bg-forest-100 selection:text-forest-900">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Editorial Panel (Desktop) --}}
        <aside class="hidden lg:flex lg:col-span-5 relative bg-forest-950 text-cream-50 flex-col justify-between p-12 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?auto=format&fit=crop&w=1000&q=80"
                 alt="Kucing penampungan Pewhouse"
                 class="absolute inset-0 w-full h-full object-cover opacity-30 mix-blend-luminosity">
            <div class="absolute inset-0 bg-gradient-to-t from-forest-950 via-forest-950/75 to-forest-950/60"></div>

            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-block focus:outline-none">
                    <x-brand-logo variant="light" subtitle="Animal Shelter" />
                </a>
            </div>

            <div class="relative z-10 space-y-5 max-w-sm">
                <p class="font-serif text-3xl font-medium leading-snug text-cream-50">
                    Setiap hewan berhak mendapatkan <span class="italic font-normal text-cream-200">kesempatan kedua</span> di rumah yang peduli.
                </p>
                <p class="text-sm text-forest-100/80 leading-relaxed">
                    Masuk ke akun Anda untuk mengajukan adopsi, memantau status peninjauan dari pengurus, dan melihat riwayat dukungan sukarela.
                </p>
                <div class="pt-4 border-t border-cream-100/15 text-xs text-forest-200/80">
                    Adopsi gratis &bull; Peninjauan transparan &bull; Yogyakarta
                </div>
            </div>
        </aside>

        {{-- Right Form Panel --}}
        <div class="lg:col-span-7 flex flex-col justify-between px-6 py-8 sm:px-12 lg:px-16">
            {{-- Top Bar --}}
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="lg:hidden">
                    <x-brand-logo />
                </a>
                <a href="{{ route('home') }}"
                   class="ml-auto inline-flex items-center gap-1.5 text-sm font-medium text-stone-500 hover:text-stone-900 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            {{-- Form Slot --}}
            <div class="w-full max-w-md mx-auto my-auto py-10">
                {{ $slot }}
            </div>

            {{-- Subtle Footer --}}
            <div class="text-center lg:text-left text-xs text-stone-400">
                &copy; {{ date('Y') }} Pewhouse Shelter. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </div>
</body>
</html>
