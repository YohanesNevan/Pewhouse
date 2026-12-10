<x-guest-layout>
    <x-slot:title>Masuk — Pewhouse</x-slot:title>

    <div class="mb-8">
        <p class="text-xs font-semibold uppercase tracking-widest text-clay-600 mb-2">Akses Akun</p>
        <h1 class="font-serif text-3xl font-semibold text-stone-900 tracking-tight">Selamat datang kembali</h1>
        <p class="text-sm text-stone-500 mt-1.5">Masuk untuk mengajukan adopsi atau memantau status pengajuan Anda.</p>
    </div>

    @if (session('status'))
        <div class="mb-6 p-3.5 rounded-xl bg-forest-50 border border-forest-200 text-sm text-forest-800">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-stone-700 mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 focus:border-forest-700 focus:ring-forest-700">
            @error('email')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div x-data="{ show: false }">
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-medium text-stone-700">Kata Sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-forest-800 hover:text-forest-950 transition">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                       placeholder="Masukkan kata sandi"
                       class="w-full rounded-xl bg-white border-stone-300 px-3.5 py-2.5 pr-10 text-sm text-stone-900 placeholder:text-stone-400 focus:border-forest-700 focus:ring-forest-700">
                <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-stone-600"
                        aria-label="Tampilkan atau sembunyikan kata sandi">
                    <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember Me --}}
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" name="remember"
                   class="rounded border-stone-300 text-forest-800 focus:ring-forest-700">
            <label for="remember_me" class="ml-2.5 text-sm text-stone-600">Tetap masuk di perangkat ini</label>
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="w-full py-3 px-4 bg-forest-800 hover:bg-forest-900 text-cream-50 font-semibold text-sm rounded-xl transition">
            Masuk ke Akun
        </button>

        {{-- Register Link --}}
        <p class="text-center text-sm text-stone-600 pt-3 border-t border-stone-200/80">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-forest-800 hover:text-forest-950 transition">
                Daftar sebagai Adopter
            </a>
        </p>
    </form>
</x-guest-layout>
