<x-guest-layout>
    <x-slot:title>Masuk — Pewhouse</x-slot:title>

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Masuk ke Akun</h4>
        <p class="text-muted small mb-0">Masuk untuk mengajukan adopsi atau memantau status pengajuan Anda.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success small">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@email.com" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label fw-semibold">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-success text-decoration-none">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Masukkan password" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
            <label class="form-check-label small text-muted" for="remember_me">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-success w-100 fw-semibold">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>

        <hr class="my-4">

        <p class="text-center small text-muted mb-0">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">
                Daftar sebagai Adopter
            </a>
        </p>
    </form>
</x-guest-layout>
