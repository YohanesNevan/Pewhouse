@extends('main.public')
@section('title', 'Donasi Sukarela — Pewhouse')

@section('content')
<div class="container py-5">
    <div class="row g-4 align-items-center mb-4">
        <div class="col-lg-8">
            <span class="badge bg-success-subtle text-success mb-2">Dukungan Sukarela</span>
            <h1 class="h2 fw-bold mb-2">Bantu Pakan & Perawatan Hewan Penampungan</h1>
            <p class="text-muted mb-0">
                Terbuka untuk masyarakat umum (tanpa perlu login) maupun adopter. Donasi <strong>100% sukarela</strong> dan tidak memengaruhi persetujuan adopsi.
            </p>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 bg-success text-white">
                <div class="card-body">
                    <div class="small text-white-50 text-uppercase">Total Dana Terverifikasi</div>
                    <div class="h3 fw-bold my-1">Rp {{ number_format($verifiedTotal, 0, ',', '.') }}</div>
                    <div class="small text-white-50">Dari {{ $verifiedCount }} donasi terverifikasi</div>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4 align-items-start">
        {{-- Form Donasi --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-bold text-success py-3">
                    <i class="bi bi-wallet2 me-2"></i>Form Konfirmasi Donasi Manual
                </div>
                <div class="card-body p-4">
                    @if ($linkedApplication)
                        <div class="alert alert-info d-flex justify-content-between align-items-center small">
                            <div>
                                <strong>Terhubung dengan pengajuan:</strong> {{ $linkedApplication->animal->name ?? 'Hewan' }}.
                                <br>Donasi ini tetap sukarela dan tidak memengaruhi seleksi adopsi.
                            </div>
                            <a href="{{ route('adopter.adoptions.show', $linkedApplication) }}" class="btn btn-outline-primary btn-sm ms-2">
                                Lewati
                            </a>
                        </div>
                    @endif

                    <form action="{{ route('public.donations.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        @if ($linkedApplication)
                            <input type="hidden" name="adoption_application_id" value="{{ $linkedApplication->id }}">
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="donor_name" class="form-label fw-bold">Nama Donatur</label>
                                <input type="text" id="donor_name" name="donor_name"
                                       class="form-control @error('donor_name') is-invalid @enderror"
                                       value="{{ old('donor_name', auth()->user()->name ?? '') }}"
                                       placeholder="Nama Anda atau anonim" required>
                                @error('donor_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="donor_email" class="form-label fw-bold">Email <span class="text-muted fw-normal">(Opsional)</span></label>
                                <input type="email" id="donor_email" name="donor_email"
                                       class="form-control @error('donor_email') is-invalid @enderror"
                                       value="{{ old('donor_email', auth()->user()->email ?? '') }}"
                                       placeholder="nama@email.com">
                                @error('donor_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label fw-bold">Nominal Donasi (Rp)</label>
                                <input type="number" id="amount" name="amount" min="10000" step="1000"
                                       class="form-control @error('amount') is-invalid @enderror"
                                       value="{{ old('amount', 50000) }}" required>
                                <small class="text-muted">Minimal Rp 10.000</small>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label fw-bold">Metode Transfer</label>
                                <select id="payment_method" name="payment_method"
                                        class="form-select @error('payment_method') is-invalid @enderror" required>
                                    <option value="bank_transfer" {{ old('payment_method', 'bank_transfer') === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank (BCA / Mandiri)</option>
                                    <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>QRIS Pewhouse</option>
                                    <option value="e_wallet" {{ old('payment_method') === 'e_wallet' ? 'selected' : '' }}>E-Wallet (GoPay / OVO / Dana)</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="proof_of_payment" class="form-label fw-bold">Foto Bukti Transfer</label>
                            <input type="file" id="proof_of_payment" name="proof_of_payment" accept="image/*"
                                   class="form-control @error('proof_of_payment') is-invalid @enderror" required>
                            <small class="text-muted">Format JPG, PNG, atau WEBP (maks. 2MB).</small>
                            @error('proof_of_payment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label fw-bold">Catatan <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea id="notes" name="notes" rows="3"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      placeholder="Misal: Untuk pembelian pakan kucing atau vaksinasi...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-semibold">
                            <i class="bi bi-send me-1"></i> Kirim Konfirmasi Donasi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Info Rekening --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-success text-white fw-bold py-3">
                    <i class="bi bi-bank me-2"></i>Rekening Resmi Penampungan
                </div>
                <div class="card-body">
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="small text-muted">Bank Central Asia (BCA)</div>
                        <div class="fs-5 fw-bold font-monospace">123-456-7890</div>
                        <div class="small text-muted">a.n. Yayasan Penampungan Pewhouse</div>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="small text-muted">Bank Mandiri</div>
                        <div class="fs-5 fw-bold font-monospace">137-00-9876543-2</div>
                        <div class="small text-muted">a.n. Yayasan Penampungan Pewhouse</div>
                    </div>
                    <div>
                        <div class="small text-muted">E-Wallet (GoPay / OVO / Dana)</div>
                        <div class="fs-5 fw-bold font-monospace">0812-3456-7890</div>
                        <div class="small text-muted">a.n. Pewhouse Shelter Yogyakarta</div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="fw-bold mb-2">Alur Verifikasi Donasi</h6>
                    <ol class="small text-muted mb-0 ps-3">
                        <li class="mb-1">Transfer manual sesuai nominal sukarela yang diinginkan.</li>
                        <li class="mb-1">Unggah foto bukti transfer pada formulir di samping.</li>
                        <li>Pengurus memeriksa bukti bayar dan memverifikasi donasi Anda.</li>
                    </ol>
                    @auth
                        @if (auth()->user()->role == 'adopter')
                            <hr>
                            <a href="{{ route('adopter.donations.index') }}" class="btn btn-outline-success btn-sm w-100">
                                <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Donasi Saya
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
