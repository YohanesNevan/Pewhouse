<x-guest-layout>
    <x-slot:title>Daftar Adopter — Pewhouse</x-slot:title>

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Buat Akun Adopter</h4>
        <p class="text-muted small mb-0">Daftar gratis untuk mulai mengajukan adopsi hewan peliharaan.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Masukkan nama lengkap" required autofocus autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@email.com" required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimal 8 karakter" required autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control @error('password_confirmation') is-invalid @enderror"
                   placeholder="Ulangi password" required autocomplete="new-password">
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success w-100 fw-semibold">
            <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
        </button>

        <hr class="my-4">

        <p class="text-center small text-muted mb-0">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">
                Masuk di sini
            </a>
        </p>
    </form>
</x-guest-layout>
