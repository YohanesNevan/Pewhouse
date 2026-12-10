<footer class="bg-forest-950 text-stone-300 mt-24 border-t border-forest-900">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
            {{-- Brand & Mission --}}
            <div class="md:col-span-5 space-y-4">
                <x-brand-logo variant="light" subtitle="Animal Shelter" />
                <p class="text-sm text-stone-400 leading-relaxed max-w-sm">
                    Rumah singgah dan platform adopsi hewan tanpa biaya wajib. Setiap dukungan donasi bersifat sukarela dan dialokasikan untuk pakan, vaksinasi, serta perawatan medis.
                </p>
            </div>

            {{-- Navigation --}}
            <div class="md:col-span-3">
                <h3 class="text-xs font-semibold text-cream-200 uppercase tracking-widest mb-4">Navigasi</h3>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="text-stone-400 hover:text-cream-50 transition">Beranda</a>
                    </li>
                    <li>
                        <a href="{{ route('public.animals.index') }}" class="text-stone-400 hover:text-cream-50 transition">Katalog Hewan</a>
                    </li>
                    <li>
                        <a href="{{ route('public.about') }}" class="text-stone-400 hover:text-cream-50 transition">Tentang Kami</a>
                    </li>
                    <li>
                        <a href="{{ route('public.donations.index') }}" class="text-stone-400 hover:text-cream-50 transition">Donasi Sukarela</a>
                    </li>
                </ul>
            </div>

            {{-- Shelter Contact --}}
            <div class="md:col-span-4">
                <h3 class="text-xs font-semibold text-cream-200 uppercase tracking-widest mb-4">Lokasi & Jam Kunjungan</h3>
                <ul class="space-y-2.5 text-sm text-stone-400">
                    <li>Jl. Penampungan Hewan No. 12, Yogyakarta</li>
                    <li>Senin – Sabtu, 09.00 – 16.00 WIB</li>
                    <li class="pt-1">
                        <span class="text-stone-500">Email:</span> halo@pewhouse.test
                    </li>
                    <li>
                        <span class="text-stone-500">Telepon:</span> (0274) 555-0199
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-forest-900 mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-stone-500">
            <p>&copy; {{ date('Y') }} Pewhouse Shelter. Seluruh hak cipta dilindungi.</p>
            <p>Adopsi bertanggung jawab &bull; Tanpa pungutan wajib</p>
        </div>
    </div>
</footer>
