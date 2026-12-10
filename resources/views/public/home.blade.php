@extends('layouts.public')

@section('title', 'Pewhouse — Adopsi Hewan & Rumah Singgah')

@section('content')

    {{-- HERO SECTION --}}
    <section class="border-b border-stone-200/80 bg-cream-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-3 text-xs font-semibold tracking-widest uppercase text-clay-600">
                        <span class="w-7 h-px bg-clay-500"></span>
                        <span>Rumah Singgah & Adopsi</span>
                    </div>

                    <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-stone-900 tracking-tight leading-[1.12]">
                        Beri mereka <span class="italic font-normal text-forest-800">rumah baru</span> yang aman dan hangat.
                    </h1>

                    <p class="text-base text-stone-600 leading-relaxed max-w-xl">
                        Pewhouse mempertemukan hewan penampungan yang telah dirawat dengan keluarga yang siap berkomitmen. Proses pengajuan adopsi sepenuhnya gratis tanpa pungutan wajib.
                    </p>

                    <div class="flex flex-wrap items-center gap-4 pt-1">
                        <a href="{{ route('public.animals.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-cream-50 bg-forest-800 hover:bg-forest-900 rounded-xl transition">
                            <span>Jelajahi Katalog</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                        <a href="#tentang"
                           class="px-5 py-3 text-sm font-semibold text-stone-700 hover:text-stone-950 border border-stone-300 hover:border-stone-400 rounded-xl bg-white/70 transition">
                            Cara Adopsi
                        </a>
                    </div>

                    {{-- Grounded Facts Strip --}}
                    <dl class="grid grid-cols-3 gap-6 pt-6 mt-2 border-t border-stone-200/90 max-w-lg">
                        <div>
                            <dt class="text-xs text-stone-500">Siap diadopsi</dt>
                            <dd class="font-serif text-2xl font-semibold text-stone-900 mt-0.5">
                                {{ $categories->sum('animals_count') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-stone-500">Biaya adopsi</dt>
                            <dd class="font-serif text-2xl font-semibold text-stone-900 mt-0.5">Gratis</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-stone-500">Donasi</dt>
                            <dd class="font-serif text-2xl font-semibold text-stone-900 mt-0.5">Sukarela</dd>
                        </div>
                    </dl>
                </div>

                <div class="lg:col-span-6">
                    <figure class="space-y-3">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-cream-200 border border-stone-200/80 shadow-sm">
                            <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1080&q=85"
                                 alt="Dua anjing bermain bersama di halaman penampungan Pewhouse"
                                 class="w-full h-full object-cover">
                        </div>
                        <figcaption class="flex items-center justify-between text-xs text-stone-500 px-1">
                            <span>Penampungan Pewhouse, Yogyakarta</span>
                            <span>Kunjungan Senin – Sabtu, 09.00 – 16.00 WIB</span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    {{-- KATEGORI HEWAN --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7">
            <div>
                <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-stone-900">Telusuri per kategori</h2>
                <p class="text-sm text-stone-600 mt-1">Pilih jenis hewan yang sesuai dengan ruang dan rutinitas Anda.</p>
            </div>
        </div>

        @if ($categories->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5">
                @foreach ($categories as $category)
                    <x-category-card :category="$category" />
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl border border-dashed border-stone-300 p-8 text-center text-sm text-stone-500">
                Data kategori hewan belum tersedia.
            </div>
        @endif
    </section>

    {{-- HEWAN TERSEDIA --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-stone-900">Menunggu keluarga baru</h2>
                <p class="text-sm text-stone-600 mt-1">Daftar hewan terbaru yang siap diajukan untuk adopsi saat ini.</p>
            </div>
            <a href="{{ route('public.animals.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-forest-800 hover:text-forest-950 transition">
                <span>Lihat semua hewan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        @if ($animals->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($animals as $animal)
                    <x-animal-card :animal="$animal" />
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-stone-200 p-12 text-center">
                <h3 class="font-serif text-lg font-semibold text-stone-900">Belum ada hewan yang terdaftar</h3>
                <p class="text-sm text-stone-500 mt-1.5 max-w-md mx-auto">
                    Saat ini belum ada hewan yang berstatus tersedia di katalog. Silakan kunjungi kembali dalam waktu dekat.
                </p>
            </div>
        @endif
    </section>

    {{-- TENTANG & PRINSIP ADOPSI --}}
    <section id="tentang" class="bg-cream-100 border-y border-stone-200/80 my-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                <div class="lg:col-span-5 space-y-4">
                    <div class="inline-flex items-center gap-3 text-xs font-semibold tracking-widest uppercase text-clay-600">
                        <span class="w-7 h-px bg-clay-500"></span>
                        <span>Prinsip Pewhouse</span>
                    </div>
                    <h2 class="font-serif text-3xl font-semibold text-stone-900 leading-snug">
                        Proses seleksi yang jujur demi kesejahteraan jangka panjang.
                    </h2>
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Kami percaya adopsi bukan transaksi, melainkan komitmen. Setiap pengajuan ditinjau langsung oleh pengurus penampungan berdasarkan kecocokan lingkungan dan kesiapan adopter.
                    </p>
                </div>

                <div class="lg:col-span-7 divide-y divide-stone-300/70 border-t border-b border-stone-300/70">
                    <div class="py-6 flex gap-5">
                        <span class="font-serif text-lg font-semibold text-forest-800 shrink-0 w-8">01</span>
                        <div>
                            <h3 class="text-base font-semibold text-stone-900">Perawatan & Informasi Terbuka</h3>
                            <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">
                                Setiap hewan didata usia, karakter, dan kondisi kesehatannya secara apa adanya sebelum tampil di katalog adopsi.
                            </p>
                        </div>
                    </div>

                    <div class="py-6 flex gap-5">
                        <span class="font-serif text-lg font-semibold text-forest-800 shrink-0 w-8">02</span>
                        <div>
                            <h3 class="text-base font-semibold text-stone-900">Pengajuan Transparan Tanpa Biaya</h3>
                            <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">
                                Calon adopter cukup membuat akun, memilih hewan yang sesuai, lalu mengisi formulir kesiapan tempat tinggal dan alasan adopsi.
                            </p>
                        </div>
                    </div>

                    <div class="py-6 flex gap-5">
                        <span class="font-serif text-lg font-semibold text-forest-800 shrink-0 w-8">03</span>
                        <div>
                            <h3 class="text-base font-semibold text-stone-900">Peninjauan Independen dari Donasi</h3>
                            <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">
                                Persetujuan adopsi tidak pernah dipengaruhi oleh ada atau tidaknya donasi. Prioritas kami sepenuhnya pada kesiapan merawat hewan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- DONASI SUKARELA --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-forest-900 text-cream-50 rounded-2xl p-8 sm:p-12 border border-forest-800 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
            <div class="max-w-2xl space-y-3">
                <p class="text-xs font-semibold uppercase tracking-widest text-clay-200">
                    Dukungan Operasional Penampungan
                </p>
                <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-cream-50 leading-snug">
                    Ingin membantu pakan & perawatan tanpa mengadopsi?
                </h2>
                <p class="text-sm sm:text-base text-forest-100/85 leading-relaxed">
                    Donasi terbuka bagi masyarakat umum maupun adopter secara sukarela. Kontribusi Anda membantu kebutuhan pakan harian, vaksinasi, dan penanganan medis hewan di penampungan.
                </p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('public.donations.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-3.5 text-sm font-semibold text-forest-950 bg-cream-50 hover:bg-cream-200 rounded-xl transition">
                    <span>Salurkan Donasi</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

@endsection
