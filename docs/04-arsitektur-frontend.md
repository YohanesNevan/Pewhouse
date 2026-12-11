# 04. Arsitektur & Bedah Kode Frontend (Bootstrap 5.3 Murni & Blade)

Seluruh antarmuka **Pewhouse** dibangun menggunakan **Laravel Blade** + **Bootstrap 5.3.3 (CDN)** + **Bootstrap Icons 1.11.3 (CDN)** tanpa ketergantungan Tailwind CSS atau Alpine.js, mengikuti gaya praktikum kelas (`webapp`).

---

## 1. Alasan Teknis Memakai Bootstrap 5 via CDN
1. **Selaras dengan praktikum kelas (`webapp`):** Struktur `main/app.blade.php`, `card`, `table-responsive`, `nav-pills`, `form-control`, `is-invalid`, dan `invalid-feedback` langsung familiar bagi seluruh anggota kelompok.
2. **Praktis untuk *Live Coding*:** Setiap perubahan HTML/CSS di file `.blade.php` langsung tampil saat refresh browser tanpa perlu menjalankan `npm run dev` atau `npm run build`.
3. **Pagination Terintegrasi:** `Paginator::useBootstrapFive()` diaktifkan di `app/Providers/AppServiceProvider.php` sehingga `{{ $animals->links() }}` otomatis dirender dengan gaya pagination Bootstrap 5.

---

## 2. Peta Struktur Folder `resources/views/`

```text
resources/views/
├── main/
│   ├── public.blade.php           # Layout pengunjung tanpa login (Navbar hijau + Footer)
│   └── app.blade.php              # Layout pasca-login terpadu (Navbar + Dropdown User + Sidebar dinamis per role)
├── layouts/
│   └── guest.blade.php            # Layout terpusat Bootstrap 5 untuk halaman Login & Register
├── auth/
│   ├── login.blade.php            # Form login Bootstrap 5
│   └── register.blade.php         # Form registrasi adopter Bootstrap 5
├── profile/
│   └── edit.blade.php             # Edit profil, ubah password, hapus akun (extends main.app)
├── dashboard.blade.php            # Dashboard terpadu: menampilkan tampilan Admin atau Adopter sesuai role
├── public/                        # Halaman Pengunjung (extends main.public)
│   ├── home.blade.php             # Beranda (hero, kategori, hewan tersedia + count pelamar, prinsip, banner donasi)
│   ├── about.blade.php            # Halaman Tentang Kami & statistik penampungan
│   ├── animals/
│   │   ├── index.blade.php        # Katalog hewan + filter cari, kategori, status + pagination
│   │   └── show.blade.php         # Detail profil hewan + tombol Ajukan Adopsi dinamis
│   └── donations/
│       └── index.blade.php        # Form donasi sukarela (Guest & Adopter) + info rekening + total terverifikasi
├── adopter/                       # Halaman Khusus Adopter (extends main.app)
│   ├── adoptions/
│   │   ├── index.blade.php        # Daftar pengajuan saya + filter status + aksi Detail/Edit/Batalkan
│   │   ├── create.blade.php       # Form ajukan adopsi 2 kolom + live preview foto hewan
│   │   ├── edit.blade.php         # Form edit pengajuan pending 2 kolom + live preview foto hewan
│   │   ├── show.blade.php         # Detail pengajuan + catatan review admin
│   │   └── thanks.blade.php       # Halaman konfirmasi pasca-pengajuan + opsi donasi sukarela
│   └── donations/
│       └── index.blade.php        # Riwayat donasi milik adopter login (/my-donations)
└── admin/                         # Halaman Khusus Admin (extends main.app)
    ├── categories/
    │   ├── index.blade.php        # Tabel CRUD kategori hewan + jumlah hewan per kategori
    │   ├── create.blade.php       # Form tambah kategori hewan
    │   └── edit.blade.php         # Form edit kategori hewan
    ├── animals/
    │   ├── index.blade.php        # Tabel CRUD data hewan + foto + pagination
    │   ├── create.blade.php       # Form tambah hewan + upload foto
    │   └── edit.blade.php         # Form edit hewan + pratinjau foto tersimpan
    ├── adoptions/
    │   ├── index.blade.php        # Daftar screening adopsi + filter status + jumlah per status
    │   └── show.blade.php         # Detail screening pelamar + form Setujui / Tolak / Selesaikan Adopsi
    └── donations/
        ├── index.blade.php        # Rekap total dana terverifikasi + tabel donasi (Guest & Adopter)
        └── show.blade.php         # Preview besar foto bukti transfer + tombol Verifikasi / Tolak
```

---

## 3. Penjelasan 3 Layout Utama

### A. Layout Publik (`resources/views/main/public.blade.php`)
- Menggunakan `<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">` dengan tombol *hamburger* responsif untuk layar kecil.
- Di sisi kanan navbar, tombol auth bersifat dinamis:
  - Jika belum login (`@else`): tombol **Masuk** & **Daftar Adopter**.
  - Jika sudah login (`@auth`): tombol **Panel Admin** (untuk `admin`) atau **Dashboard** (untuk `adopter`).
- Menggunakan `@yield('content')` di tengah dan footer `bg-dark text-light` di bawah.

### B. Layout Dashboard Terpadu (`resources/views/main/app.blade.php`)
Mengikuti persis pola `webapp/resources/views/main/app.blade.php`:
- **Navbar Atas (`bg-success`):** Logo Pewhouse + dropdown akun kanan (`auth()->user()->name` & `role`) berisi link **Profile**, **Lihat Web Publik**, dan form **Logout** (`@csrf` + `POST`).
- **Grid 2 Kolom (`container-fluid px-4`):**
  - **Sidebar Kiri (`col-md-3 col-lg-2`):** Kartu `Navigasi Menu` dengan `nav flex-column nav-pills` yang otomatis berganti isi berdasarkan `@if (auth()->user()->role == 'admin') ... @else ... @endif`.
  - **Konten Kanan (`col-md-9 col-lg-10`):** Otomatis merender flash message Bootstrap dismissible (`session('success')` & `session('error')`), dilanjutkan `@yield('content')`.

### C. Layout Auth (`resources/views/layouts/guest.blade.php`)
- Komponen `<x-guest-layout>` menggunakan Bootstrap 5 murni dengan kartu terpusat (`max-width: 450px`), logo Pewhouse di atas, dan link kembali ke Beranda di bawah.

---

## 4. Pola Kode Blade & Interaksi UI yang Dipakai

### A. Penanganan Validasi Form Bootstrap (`is-invalid` & `invalid-feedback`)
Digunakan secara konsisten di seluruh form (Login, Register, Hewan, Adopsi, Donasi, Profil):

```blade
<div class="mb-3">
    <label for="phone" class="form-label fw-bold">Nomor Telepon / WhatsApp</label>
    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
           class="form-control @error('phone') is-invalid @enderror" required>
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
```

### B. Konfirmasi Hapus / Aksi Sensitif (`@method` + `confirm`)
Karena HTML form standar hanya mendukung `GET` dan `POST`, aksi `PUT`, `PATCH`, dan `DELETE` menggunakan method spoofing Laravel (`@method('DELETE')` / `@method('PATCH')`):

```blade
<form action="{{ route('admin.animals.destroy', $animal) }}" method="POST" class="d-inline"
      onsubmit="return confirm('Yakin ingin menghapus {{ $animal->name }}?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
</form>
```

### C. Tombol "Ajukan Adopsi" Dinamis (`public/animals/show.blade.php`)
Tampilan tombol otomatis menyesuaikan 2 faktor sekaligus (**status hewan** & **status login/role user**):
- Jika `status === 'reserved'` → tombol nonaktif *"Sedang Dipesan (Reserved)"*.
- Jika `status === 'adopted'` → info sudah teradopsi + tombol *"Lihat Hewan Tersedia Lainnya"*.
- Jika `status === 'available'`:
  - **Guest** → tombol *"Masuk untuk Ajukan Adopsi"* (`/login`).
  - **Adopter yang sudah mengajukan** → tombol *"Lihat Status Pengajuan Saya"*.
  - **Adopter lain** → tombol *"Ajukan Adopsi [Nama Hewan]"* (`/adopter/adoptions/create?animal_id=...`).
  - **Admin** → tombol *"Edit Data Hewan"*.

### D. Pratinjau Foto Hewan Secara Langsung (`adopter/adoptions/create.blade.php` & `edit.blade.php`)
Setiap `<option>` di dropdown `#animal_id` menyimpan atribut data standar HTML5 (`data-name`, `data-category`, `data-species`, `data-age`, `data-gender`, `data-description`, `data-image`). JavaScript murni (~25 baris) membaca `option.dataset` saat halaman dimuat dan saat dropdown berubah (`change`), lalu memperbarui gambar dan detail hewan di kartu kanan tanpa reload halaman dan tanpa library tambahan.
