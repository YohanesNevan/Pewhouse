<footer class="bg-slate-900 text-stone-300 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Brand --}}
            <div>
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-8 h-8 rounded-lg bg-amber-600 text-white flex items-center justify-center font-bold">P</span>
                    <span class="font-bold text-xl text-white">Pewhouse</span>
                </div>
                <p class="text-sm text-stone-400 leading-relaxed">
                    Platform adopsi hewan peliharaan tanpa biaya wajib dengan dukungan donasi sukarela yang transparan untuk kesejahteraan hewan penampungan.
                </p>
            </div>

            {{-- Navigasi --}}
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Navigasi</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-amber-400 transition">Home</a></li>
                    <li><a href="{{ route('public.about') }}" class="hover:text-amber-400 transition">Tentang Kami</a></li>
                    <li><a href="{{ route('public.animals.index') }}" class="hover:text-amber-400 transition">Katalog Hewan</a></li>
                    <li><a href="{{ route('public.donations.index') }}" class="hover:text-amber-400 transition">Donasi Sukarela</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Kontak Penampungan</h3>
                <ul class="space-y-2.5 text-sm text-stone-400">
                    <li>Jl. Penampungan Hewan No. 12, Yogyakarta</li>
                    <li>Email: halo@pewhouse.test</li>
                    <li>Telepon: (0274) 555-0199</li>
                    <li>Jam Kunjungan: Senin – Sabtu, 09.00 – 16.00 WIB</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-800 mt-10 pt-6 text-center text-xs text-stone-500">
            &copy; {{ date('Y') }} Pewhouse Shelter. Seluruh hak cipta dilindungi.
        </div>
    </div>
</footer>