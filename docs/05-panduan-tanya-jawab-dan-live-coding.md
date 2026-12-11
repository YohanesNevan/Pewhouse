# 05. Panduan Tanya Jawab Dosen & Cheat Sheet Live Coding

Dokumen ini disiapkan khusus untuk membantu persiapan **penilaian individu (50% nilai: tanya jawab + live coding)** agar setiap anggota kelompok menguasai alur dan kode Pewhouse dengan percaya diri.

---

## Bagian A: Bank Pertanyaan Tanya Jawab (Q&A) & Jawabannya

### 1. Konsep Umum & Arsitektur
**Q: Jelaskan tabel master dan tabel transaksional di aplikasi kalian!**
- **Master (3 tabel):** `users` (data akun), `categories` (kategori hewan), `animals` (data hewan penampungan).
- **Transaksional (2 tabel):** `adoption_applications` (transaksi pengajuan adopsi yang menghubungkan `users` dan `animals`) dan `donations` (transaksi donasi sukarela yang opsional terhubung ke `users` dan `adoption_applications`).

**Q: Bagaimana cara kalian membatasi hak akses antara Admin, Adopter, dan Guest?**
- Untuk halaman publik (`/`, `/animals`, `/about`, `/donate`) tidak diberi middleware `auth`, sehingga Guest bisa mengaksesnya.
- Untuk halaman khusus login dipakai middleware `auth`.
- Untuk membedakan role dipakai **`RoleMiddleware`** (`app/Http/Middleware/RoleMiddleware.php`) yang didaftarkan di `bootstrap/app.php` dengan alias `'role'`. Di `routes/web.php`, grup admin memakai `middleware(['auth', 'role:admin'])` dan grup adopter memakai `middleware(['auth', 'role:adopter'])`. Jika role tidak cocok, middleware memanggil `abort(403)`.
- Selain itu, di `AdoptionController` kami juga cek kepemilikan data (`if ($adoption->user_id !== auth()->id()) abort(403)`) agar adopter tidak bisa membuka atau mengedit pengajuan milik orang lain lewat URL.

**Q: Kenapa saat register user baru tidak bisa jadi Admin?**
- Di tabel `users`, kolom `role` memiliki nilai default `'adopter'`.
- Di model `User.php`, kolom `role` **tidak dimasukkan ke `#[Fillable]`**, sehingga user tidak bisa menyisipkan input `role=admin` dari form registrasi (*mass-assignment protection*). Akun admin hanya dibuat secara eksplisit di `DatabaseSeeder.php`.

### 2. Database, Relasi & Logika Transaksi
**Q: Kenapa `user_id` di tabel `donations` dibuat `nullable`?**
- Karena sesuai model bisnis, donasi sukarela terbuka juga untuk **masyarakat umum (Guest) tanpa login**. Ketika Guest berdonasi di `/donate`, `user_id` disimpan `null` dan identitasnya tercatat pada kolom `donor_name` & `donor_email`.

**Q: Kenapa `adoption_application_id` di tabel `donations` menggunakan `nullOnDelete()` bukan `cascade`?**
- Agar jika adopter membatalkan pengajuan adopsinya (atau datanya dihapus), **riwayat donasi yang sudah masuk tetap tersimpan sah** dan tidak ikut terhapus oleh database — hanya referensi `adoption_application_id`-nya yang berubah menjadi `null`.

**Q: Apa fungsi `DB::transaction()` dan `lockForUpdate()` saat Admin menyetujui adopsi?**
- Saat Admin klik **Setujui (`approve`)**, ada 3 operasi database sekaligus: (1) update pengajuan terpilih jadi `approved`, (2) update status hewan jadi `reserved`, dan (3) auto-reject semua pengajuan `pending` lain untuk hewan yang sama.
- **`DB::transaction()`** memastikan ketiganya bersifat atomik (*all-or-nothing*): jika salah satu gagal, semua otomatis di-*rollback* agar data tidak pincang.
- **`lockForUpdate()`** mengunci baris hewan & pengajuan selama transaksi berlangsung agar tidak terjadi *race condition* bila tombol disetujui dua kali secara bersamaan.

**Q: Bagaimana cara kalian menampilkan jumlah pelamar (`X pelamar`) di kartu hewan tanpa membuat query lambat (N+1)?**
- Di `HomeController` dan `DashboardController`, kami menggunakan **`withCount()`** pada Eloquent:
  ```php
  Animal::with('category')
      ->withCount(['adoptionApplications as pending_applications_count' => function ($query) {
          $query->where('status', 'pending');
      }])
  ```
- Laravel menghitung jumlah pengajuan `pending` dalam satu query agregasi SQL sekaligus, lalu hasilnya langsung bisa dibaca di Blade melalui `$animal->pending_applications_count`.

**Q: Bagaimana jika Admin mencoba menghapus kategori yang masih punya data hewan?**
- Di database, relasi `animals.category_id` memang memakai `onDelete('cascade')`. Namun di level aplikasi (`CategoryController@destroy`), kami menambahkan pengecekan `if ($category->animals()->exists())` sehingga penghapusan otomatis dibatalkan dengan pesan error. Tujuannya mencegah kehilangan banyak data hewan secara tidak sengaja.

### 3. Upload File, Validasi & Frontend
**Q: Di mana foto hewan dan bukti transfer disimpan, dan bagaimana cara menampilkannya di Blade?**
- Disimpan melalui `$request->file(...)->store('animals', 'public')` (untuk foto hewan) dan `->store('donations', 'public')` (untuk bukti bayar) ke folder `storage/app/public/`.
- Agar bisa diakses browser melalui `asset('storage/' . $animal->image)`, kita menjalankan `php artisan storage:link` yang membuat shortcut `public/storage` → `storage/app/public`.

**Q: Kenapa di form edit dan hapus ada `@csrf` dan `@method('PUT')` / `@method('DELETE')`?**
- `@csrf` melindungi form dari serangan *Cross-Site Request Forgery* dengan token sesi Laravel.
- HTML `<form>` hanya mendukung method `GET` dan `POST`, sehingga `@method('PUT')`, `@method('PATCH')`, atau `@method('DELETE')` digunakan agar Laravel mengenali method HTTP sesuai definisi rute di `routes/web.php`.

---

## Bagian B: Cheat Sheet Live Coding Individu

Dosen biasanya meminta modifikasi sederhana dan langsung menguji hasilnya di browser. Karena Pewhouse memakai **Bootstrap 5 CDN** dan **Controller flat**, semua perubahan bisa dilakukan sangat cepat tanpa `npm run build`! *(Untuk daftar lengkap command terminal Artisan & Git, lihat juga **[06-daftar-command-terminal.md](06-daftar-command-terminal.md)**.)*

### Skenario 1: Menambah Textbox Baru di Form & Menyimpannya ke Database
*(Contoh: Dosen minta tambah textbox "Catatan Kesehatan" atau "Lokasi" pada form Tambah/Edit Hewan)*

1. **Buat migrasi tambah kolom:**
   ```bash
   php artisan make:migration add_lokasi_to_animals_table --table=animals
   ```
   Di method `up()`:
   ```php
   $table->string('lokasi')->nullable()->after('species');
   ```
   Lalu jalankan: `php artisan migrate`
2. **Daftarkan kolom di `$fillable` pada `app/Models/Animal.php`:**
   Tambahkan `'lokasi'` di dalam array `protected $fillable = [...]`.
3. **Tambahkan textbox di Blade (`resources/views/admin/animals/create.blade.php` & `edit.blade.php`):**
   ```blade
   <div class="mb-3">
       <label for="lokasi" class="form-label fw-bold">Lokasi</label>
       <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $animal->lokasi ?? '') }}"
              class="form-control @error('lokasi') is-invalid @enderror">
       @error('lokasi')
           <div class="invalid-feedback">{{ $message }}</div>
       @enderror
   </div>
   ```
4. **Tambahkan validasi & simpan di `app/Http/Controllers/AnimalController.php`** (`store()` dan `update()`):
   - Di `$request->validate([...])`: `'lokasi' => 'nullable|string|max:255',`
   - Di `Animal::create([...])` / `$animal->update([...])`: `'lokasi' => $request->lokasi,`
5. **Tampilkan di tabel / halaman detail:**
   `{{ $animal->lokasi ?? '-' }}`

---

### Skenario 2: Menampilkan Data Tertentu / Filter Baru di Halaman
*(Contoh: Dosen minta tampilkan hanya hewan berumur ≤ 2 tahun, atau tampilkan total hewan berdasarkan kategori tertentu)*

1. **Edit query di Controller terkait** (misalnya `app/Http/Controllers/HomeController.php` atau `AnimalController.php`):
   ```php
   // Contoh filter umur <= 2 tahun
   $animals = Animal::with('category')->where('age', '<=', 2)->get();

   // Contoh hitung total data tertentu dan kirim lewat compact()
   $totalKucing = Animal::whereHas('category', function ($q) {
       $q->where('name', 'Kucing');
   })->count();

   return view('public.home', compact('categories', 'animals', 'totalKucing'));
   ```
2. **Tampilkan di file Blade terkait:**
   ```blade
   <span class="badge bg-success">Total Kucing: {{ $totalKucing }}</span>
   ```

---

### Skenario 3: Menambah Kolom Baru pada Tabel Daftar Data
*(Contoh: Dosen minta tampilkan kolom "Tanggal Ditambahkan" atau "Deskripsi" di tabel Data Hewan Admin)*

1. Buka `resources/views/admin/animals/index.blade.php`.
2. Tambahkan `<th>Tanggal Input</th>` di dalam `<thead><tr>`.
3. Tambahkan `<td>{{ $animal->created_at->format('d M Y') }}</td>` di dalam `<tbody><tr>`.
4. Sesuaikan angka `colspan="..."` pada baris `@empty` (tambah 1).

---

### Skenario 4: Menambah Validasi Baru di Form
*(Contoh: Dosen minta nomor telepon di Form Adopsi harus angka minimal 10 digit)*

1. Buka `app/Http/Controllers/AdoptionController.php` pada method `store()`.
2. Ubah aturan validasi `'phone'`:
   ```php
   'phone' => 'required|numeric|digits_between:10,15',
   ```
3. Tambahkan pesan custom (opsional):
   ```php
   'phone.numeric' => 'Nomor telepon harus berupa angka.',
   'phone.digits_between' => 'Nomor telepon harus 10 sampai 15 digit.',
   ```
4. Refresh form di browser dan coba input huruf → pesan error Bootstrap merah otomatis tampil karena `is-invalid` & `invalid-feedback` sudah terpasang!

---

### Skenario 5: Menambah Halaman / Menu Baru di Sidebar
1. Tambah route di `routes/web.php`:
   ```php
   Route::get('/halaman-baru', [HomeController::class, 'halamanBaru'])->name('halaman.baru');
   ```
2. Tambah method di Controller (`HomeController.php`):
   ```php
   public function halamanBaru()
   {
       return view('public.halaman-baru');
   }
   ```
3. Buat file view `resources/views/public/halaman-baru.blade.php` dengan `@extends('main.public')` (untuk publik) atau `@extends('main.app')` (untuk dashboard).
4. Tambahkan link `<a href="{{ route('halaman.baru') }}" class="nav-link">...</a>` di `resources/views/main/public.blade.php` atau `resources/views/main/app.blade.php`.
