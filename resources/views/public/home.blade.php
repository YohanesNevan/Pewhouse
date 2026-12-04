@extends('layouts.public')

@section('title', 'Pewhouse — Temukan Sahabat Baru Melalui Adopsi')

@section('content')

    {{-- B. HERO SECTION --}}
    <section class="bg-white border-b border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-block px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                        Adopsi Gratis &bull; Donasi Sukarela
                    </span>
                    <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Beri Rumah Hangat untuk Sahabat Baru Anda.
                    </h1>
                    <p class="text-lg text-slate-600 leading-relaxed max-w-2xl">
                        Pewhouse menghubungkan hewan penampungan yang sehat dan terawat dengan keluarga penyayang. Proses pengajuan transparan tanpa biaya adopsi wajib.
                    </p>
                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="{{ route('public.animals.index') }}"
                           class="px-6 py-3.5 text-sm font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-sm transition">
                            Temukan Hewan
                        </a>
                        <a href="#tentang"
                           class="px-6 py-3.5 text-sm font-semibold text-slate-700 bg-stone-100 hover:bg-stone-200 rounded-xl transition">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="aspect-[4/3] rounded-3xl overflow-hidden bg-stone-200 shadow-lg border border-stone-200">
                        <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=900&q=80"
                             alt="Hewan peliharaan di Pewhouse"
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- C. KATEGORI HEWAN --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-slate-900">Jelajahi Berdasarkan Kategori</h2>
            <p class="text-sm text-slate-600 mt-1">Pilih jenis hewan peliharaan yang sesuai dengan lingkungan rumah Anda.</p>
        </div>

        @if($categories->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($categories as $category)
                    <x-category-card :category="$category" />
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-dashed border-stone-300 p-8 text-center text-sm text-slate-500">
                Data kategori belum tersedia di database.
            </div>
        @endif
    </section>

    {{-- D. HEWAN TERSEDIA --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Siap untuk Diadopsi</h2>
                <p class="text-sm text-slate-600 mt-1">Hewan-hewan yang saat ini menunggu keluarga baru di penampungan.</p>
            </div>
            <a href="{{ route('public.animals.index') }}" class="text-sm font-semibold text-amber-600 hover:text-amber-700">
                Lihat Semua Hewan &rarr;
            </a>
        </div>

        @if($animals->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($animals as $animal)
                    <x-animal-card :animal="$animal" />
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-stone-200 p-12 text-center">
                <h3 class="text-base font-semibold text-slate-900">Belum Ada Data Hewan</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                    Saat ini belum ada hewan yang terdaftar di database. Silakan periksa kembali secara berkala.
                </p>
            </div>
        @endif
    </section>

    {{-- E. TENTANG PEWHOUSE --}}
    <section id="tentang" class="bg-white border-y border-stone-200 my-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="max-w-3xl mb-12">
                <h2 class="text-2xl font-bold text-slate-900">Tentang Pewhouse</h2>
                <p class="text-slate-600 mt-3 leading-relaxed">
                    Pewhouse hadir untuk memastikan setiap hewan terlantar mendapatkan perawatan layak serta proses adopsi yang bertanggung jawab.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-6 rounded-2xl bg-stone-50 border border-stone-200">
                    <h3 class="font-bold text-slate-900 mb-2">Tujuan Penampungan</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Menyediakan tempat singgah sementara yang aman dan menghubungkan hewan dengan pemilik baru yang berkomitmen jangka panjang.
                    </p>
                </div>
                <div class="p-6 rounded-2xl bg-stone-50 border border-stone-200">
                    <h3 class="font-bold text-slate-900 mb-2">Kepedulian & Kesehatan</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Setiap hewan dicatat kondisi kesehatannya secara terbuka sebelum siap diajukan untuk adopsi oleh masyarakat.
                    </p>
                </div>
                <div class="p-6 rounded-2xl bg-stone-50 border border-stone-200">
                    <h3 class="font-bold text-slate-900 mb-2">Seleksi Bertanggung Jawab</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Pengajuan adopsi ditinjau berdasarkan kesiapan tempat tinggal dan komitmen calon adopter, bukan berdasarkan kemampuan finansial donasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- F. DONASI SUKARELA --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-amber-600 rounded-3xl p-8 sm:p-12 text-white flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
            <div class="max-w-2xl space-y-3">
                <h2 class="text-2xl sm:text-3xl font-bold">Adopsi Gratis, Donasi Sepenuhnya Sukarela</h2>
                <p class="text-amber-50 text-sm sm:text-base leading-relaxed">
                    Pewhouse tidak memungut biaya adopsi. Donasi bersifat sukarela, tidak wajib, dan sama sekali tidak memengaruhi keputusan persetujuan adopsi. Dukungan Anda digunakan untuk pakan dan perawatan hewan penampungan.
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('public.donations.index') }}"
                   class="inline-block px-6 py-3.5 text-sm font-bold text-amber-700 bg-white hover:bg-amber-50 rounded-xl shadow-sm transition">
                    Informasi Donasi
                </a>
            </div>
        </div>
    </section>

@endsection