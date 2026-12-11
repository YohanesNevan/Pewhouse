# Dokumentasi Proyek Pewhouse (Panduan Presentasi & Teknis)

**Pewhouse** adalah aplikasi web **Sistem Informasi Adopsi Hewan & Donasi Sukarela** berbasis **Laravel 13**, **MySQL**, **Laravel Breeze**, dan **Bootstrap 5.3 murni**. Proyek ini disusun mengikuti pola struktur dan gaya penulisan kode praktikum Pemrograman Web Lanjut di kelas (`webapp`) sehingga sederhana, terstruktur, dan mudah dijelaskan saat presentasi maupun sesi *live coding*.

---

## 1. Daftar Isi Dokumentasi

| No | Dokumen | Isi Utama |
| :-: | :--- | :--- |
| 1 | **[01-workflow-dan-role.md](01-workflow-dan-role.md)** | Matriks peran (`Guest`, `Adopter`, `Admin`), diagram alur aplikasi, siklus status hewan & pengajuan adopsi, serta alur donasi sukarela. |
| 2 | **[02-database-dan-migrasi.md](02-database-dan-migrasi.md)** | ERD lengkap, klasifikasi tabel master vs transaksional, detail kolom & ENUM, kronologi file migrasi, serta struktur Seeder. |
| 3 | **[03-arsitektur-backend.md](03-arsitektur-backend.md)** | Peta Controller flat, tabel lengkap `routes/web.php`, `RoleMiddleware`, validasi, upload file, dan bedah kode `DB::transaction`. |
| 4 | **[04-arsitektur-frontend.md](04-arsitektur-frontend.md)** | Struktur layout Bootstrap 5.3 (CDN), peta Blade Views, pola form & error handling, sidebar dinamis per role, dan *live preview* foto hewan. |
| 5 | **[05-panduan-tanya-jawab-dan-live-coding.md](05-panduan-tanya-jawab-dan-live-coding.md)** | Bank pertanyaan umum dosen beserta jawaban teknis dan *cheat sheet* cepat untuk *live coding* individu. |
| 6 | **[06-daftar-command-terminal.md](06-daftar-command-terminal.md)** | Kumpulan lengkap command terminal (Artisan, migrasi, seeder, storage, testing, Pint, Git) beserta penjelasan fungsinya bila ditanya dosen. |
| 7 | **[07-script-presentasi.md](07-script-presentasi.md)** | Naskah presentasi siap baca (pembagian segmen kelompok, alur demo live end-to-end, checklist sebelum maju, dan tips Q&A). |

---

## 2. Pemenuhan Ketentuan Tugas Akhir Mata Kuliah

| Ketentuan Dosen | Implementasi di Pewhouse |
| :--- | :--- |
| Minimal 3 tabel (min. 2 master + 1 transaksional) | **5 tabel domain:** 3 Master (`users`, `categories`, `animals`) + 2 Transaksional (`adoption_applications`, `donations`). |
| Authentication (Login / Register) | **Laravel Breeze** (`/login`, `/register`, `/logout`, `/profile`) dengan default role register = `adopter`. |
| Authorization (Pembatasan hak akses) | **`RoleMiddleware`** (`role:admin`, `role:adopter`, mendukung multi-role) + validasi kepemilikan data di Controller (`abort(403)`). |
| Halaman pengunjung tanpa login | Beranda (`/`), Katalog Hewan (`/animals`), Detail Hewan (`/animals/{animal}`), Tentang Kami (`/about`), dan Donasi Publik (`/donate`). |
| Sederhana, fungsional, UI baik | Struktur Controller flat mengikuti praktikum kelas + **Bootstrap 5.3 murni & Bootstrap Icons (CDN)** bertema hijau shelter (`bg-success`). |

---

## 3. Fitur Unggulan Pewhouse (Untuk Dipaparkan saat Presentasi)

1. **Multi-Applicant Screening dengan Auto-Reject Otomatis (`DB::transaction` + `lockForUpdate`):**
   - Hewan berstatus `available` dapat dilamar oleh banyak calon adopter sekaligus.
   - Jumlah pelamar aktif (`pending`) tampil langsung secara *real-time* di kartu hewan (`X pelamar`) menggunakan `withCount` tanpa masalah query N+1.
   - Begitu Admin menyetujui 1 pelamar terpilih, sistem secara atomik dalam satu transaksi database: (1) mengubah pengajuan terpilih menjadi `approved`, (2) mengunci status hewan menjadi `reserved`, dan (3) otomatis menolak seluruh pengajuan `pending` lainnya untuk hewan yang sama disertai catatan penolakan otomatis.
2. **Siklus Hidup Status Hewan yang Terjaga (3 Tahap):**
   - `available` (terbuka) → `reserved` (dikunci menunggu serah terima fisik) → `adopted` (selesai permanen setelah Admin menekan tombol *Selesaikan Adopsi*).
3. **Adopsi Gratis & Independensi Donasi Sukarela:**
   - Pada halaman screening adopsi Admin, data donasi sama sekali tidak ditampilkan agar penilaian adopsi murni berdasarkan kesiapan calon adopter.
   - Donasi sukarela terbuka untuk **Masyarakat Umum (Guest tanpa login)** maupun **Adopter (Login)** melalui transfer manual + unggah bukti bayar, dengan verifikasi Admin (`verified`/`rejected`) dan rekap total dana khusus yang terverifikasi.
   - Relasi `donations.adoption_application_id` memakai `nullOnDelete()` sehingga donasi tetap sah tersimpan meskipun pengajuan adopsi ditolak atau dibatalkan.
4. **CRUD Master Lengkap (`Kategori` & `Hewan`) dengan Proteksi Integritas Data:**
   - Admin dapat mengelola kedua tabel master utama langsung dari antarmuka: **Kategori Hewan** (`/admin/categories`) dan **Data Hewan** (`/admin/animals`).
   - Kategori yang masih memiliki data hewan tidak dapat dihapus (`error` flash) agar tidak secara tidak sengaja menghapus hewan-hewan di bawahnya.
5. **Form Adopsi Interaktif dengan Pratinjau Foto Hewan:**
   - Saat adopter memilih hewan pada dropdown form adopsi (`create`/`edit`), foto, kategori, ras, umur, dan deskripsi hewan langsung tampil di panel kanan menggunakan JavaScript standar sederhana.

---

## 4. Rundown & Skenario Demo Presentasi (Disarankan)

1. **Pembukaan & Konsep Bisnis (1–2 menit):**
   - Perkenalkan Pewhouse (adopsi gratis + donasi sukarela), arsitektur 5 tabel, dan 3 peran pengguna (`Guest`, `Adopter`, `Admin`).
2. **Demo Pengunjung Tanpa Login / Guest (2 menit):**
   - Buka `/` (Beranda), tunjukkan kategori hewan, daftar hewan tersedia, dan jumlah pelamar di kartu hewan.
   - Buka `/animals` (coba filter kategori / pencarian), klik salah satu hewan (`/animals/{id}`) untuk melihat tombol *"Masuk untuk Ajukan Adopsi"*.
   - Buka `/donate`, tunjukkan bahwa **Guest tanpa login** tetap bisa mengirim donasi sukarela beserta upload bukti transfer.
3. **Demo Alur Adopter — Login, CRUD Pengajuan & Opsi Donasi (3 menit):**
   - Login sebagai Adopter (`adopter@pewhouse.com` / `password123`) → langsung diarahkan ke `/dashboard`.
   - Klik **Ajukan Adopsi** pada salah satu hewan → tunjukkan pratinjau foto hewan otomatis di sebelah kanan form.
   - Kirim pengajuan → tampil halaman konfirmasi **Pengajuan Terkirim** dengan pilihan *Salurkan Donasi Sukarela* atau *Lewati*.
   - Tunjukkan menu **Pengajuan Saya** (`/adopter/adoptions`): bisa melihat Detail, Edit (selama `pending`), atau Batalkan.
   - *(Opsional untuk demo Multi-Applicant)*: Register akun Adopter ke-2 lalu ajukan adopsi untuk **hewan yang sama** → tunjukkan di Beranda/Katalog kartu hewan kini menampilkan **`2 pelamar`**.
4. **Demo Alur Admin — CRUD Kategori & Hewan, Screening Multi-Applicant & Verifikasi Donasi (4 menit):**
   - Login sebagai Admin (`admin@pewhouse.com` / `password123`) → masuk `/admin/dashboard`.
   - Tunjukkan **Kategori Hewan** (`/admin/categories`): tambah kategori baru & tunjukkan proteksi hapus jika kategori masih punya hewan.
   - Tunjukkan **Data Hewan** (`/admin/animals`): CRUD hewan + upload foto.
   - Buka **Pengajuan Adopsi** (`/admin/adoptions`) → klik **Tinjau** pada salah satu dari 2 pelamar.
   - Klik **Setujui & Reserved** sambil isi jadwal pengambilan → tunjukkan hasil transaksi: pelamar 1 `Disetujui`, hewan otomatis `Reserved`, dan pelamar 2 otomatis `Ditolak` dengan pesan sistem.
   - Klik **Selesaikan Adopsi** → pengajuan menjadi `Selesai` (`completed`) dan hewan menjadi `Adopted` (terkunci permanen di halaman publik).
   - Buka **Verifikasi Donasi** (`/admin/donations`) → klik **Periksa Bukti** pada donasi Guest/Adopter → klik **Verifikasi** → tunjukkan **Total Dana Terverifikasi** bertambah otomatis.
5. **Penutup & Persiapan Tanya Jawab / Live Coding:**
   - Tampilkan struktur kode singkat (`routes/web.php`, 1 Controller, 1 View Bootstrap) untuk menekankan kerapian dan kesesuaian dengan materi kelas.

---

## 5. Persiapan Menjalankan Aplikasi Saat Presentasi

```bash
# Jalankan migrasi & isi data awal (Admin, Adopter, 5 Kategori, 7 Hewan)
php artisan migrate:fresh --seed

# Pastikan symlink storage aktif agar foto hewan & bukti bayar tampil
php artisan storage:link

# Jalankan server lokal
php artisan serve
```

**Akun Demo Hasil Seeder:**
- **Admin:** `admin@pewhouse.com` | Password: `password123`
- **Adopter:** `adopter@pewhouse.com` | Password: `password123`
