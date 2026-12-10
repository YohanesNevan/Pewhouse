@extends('main.app')
@section('title', 'Profil Akun — Pewhouse')

@section('content')
<div class="row g-4">
    {{-- Update Profile Information --}}
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-success py-3">
                <i class="bi bi-person me-2"></i>Informasi Profil
            </div>
            <div class="card-body">
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success small">Profil berhasil diperbarui.</div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nama</label>
                        <input id="name" name="name" type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <input id="email" name="email" type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Update Password --}}
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold text-success py-3">
                <i class="bi bi-shield-lock me-2"></i>Ubah Password
            </div>
            <div class="card-body">
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success small">Password berhasil diperbarui.</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-bold">Password Saat Ini</label>
                        <input id="current_password" name="current_password" type="password"
                               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required>
                        @error('current_password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Password Baru</label>
                        <input id="password" name="password" type="password"
                               class="form-control @error('password', 'updatePassword') is-invalid @enderror" required>
                        @error('password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-bold">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                               class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-success">Perbarui Password</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Delete Account --}}
    <div class="col-12">
        <div class="card shadow-sm border-danger">
            <div class="card-header bg-white fw-bold text-danger py-3">
                <i class="bi bi-trash me-2"></i>Hapus Akun
            </div>
            <div class="card-body">
                <p class="small text-muted">
                    Setelah akun dihapus, seluruh data akun Anda akan terhapus permanen. Masukkan password untuk konfirmasi.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}" class="row g-3 align-items-end"
                      onsubmit="return confirm('Yakin ingin menghapus akun Anda secara permanen?')">
                    @csrf
                    @method('DELETE')

                    <div class="col-md-5">
                        <label for="delete_password" class="form-label fw-bold">Password</label>
                        <input id="delete_password" name="password" type="password"
                               class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                               placeholder="Masukkan password Anda" required>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-danger">Hapus Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
