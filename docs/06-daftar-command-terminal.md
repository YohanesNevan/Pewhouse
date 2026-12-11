# 06. Daftar Command Terminal Proyek Pewhouse

Dokumen ini berisi kumpulan lengkap perintah terminal (**Artisan**, **Composer**, **Pest**, **Pint**, dan **Git**) yang digunakan dalam pengembangan, setup ulang, demo presentasi, serta persiapan **tanya jawab & live coding** proyek **Pewhouse**.

---

## 1. Setup Awal Proyek (Setelah `git clone`)

Jalankan urutan perintah berikut saat pertama kali meng-clone repository di laptop baru (atau laptop teman kelompok):

```bash
# 1. Masuk ke folder proyek
cd Pewhouse

# 2. Install seluruh dependency PHP (folder vendor/)
composer install

# 3. Salin file konfigurasi environment (Windows PowerShell)
Copy-Item .env.example .env

# 4. Generate APP_KEY unik untuk enkripsi & sesi Laravel
php artisan key:generate

# 5. (Pastikan database MySQL 'pewhouse' sudah dibuat & sesuai di .env)
#    Jalankan seluruh migrasi tabel + isi data awal (Admin, Adopter, 5 Kategori, 7 Hewan)
php artisan migrate --seed

# 6. Buat symlink public/storage -> storage/app/public agar foto hewan & bukti bayar tampil
php artisan storage:link

# 7. Jalankan server pengembangan lokal
php artisan serve
```

> **Catatan Frontend:** Karena Pewhouse memakai **Bootstrap 5.3 & Bootstrap Icons via CDN**, kamu **tidak wajib** menjalankan `npm install` atau `npm run dev` untuk melihat tampilan. Pastikan saja laptop tersambung ke internet saat membuka browser.

---

## 2. Command Database, Migrasi & Seeder

| Command | Fungsi | Kapan Dipakai |
| :--- | :--- | :--- |
| `php artisan migrate` | Menjalankan file migrasi baru yang belum pernah dieksekusi. | Setelah `git pull` atau setelah membuat migrasi baru saat live coding. |
| `php artisan migrate:status` | Melihat daftar migrasi mana yang sudah (`Ran`) atau belum (`Pending`). | Mengecek apakah database lokal sudah sinkron dengan kode. |
| `php artisan migrate:rollback` | Membatalkan 1 batch migrasi terakhir (menjalankan method `down()`). | Jika salah mengetik nama kolom pada migrasi terakhir. |
| `php artisan migrate:fresh --seed` | **Hapus semua tabel**, jalankan ulang semua migrasi dari awal, lalu isi data dari `DatabaseSeeder`. | **Paling sering dipakai sebelum presentasi** agar database bersih & punya data demo lengkap. |
| `php artisan db:seed` | Menjalankan `DatabaseSeeder` tanpa menghapus tabel. | Mengisi ulang akun Admin/Adopter, kategori, dan hewan contoh. |
| `php artisan db:seed --class=CategorySeeder` | Menjalankan 1 seeder tertentu saja. | Saat hanya ingin mengisi ulang data kategori. |

---

## 3. Command Pembuatan File (`make:*`) — Berguna Saat Live Coding

Jika dosen meminta menambah kolom, tabel, controller, atau fitur baru secara langsung:

```bash
# Membuat file migrasi untuk menambah kolom ke tabel yang sudah ada (misal tabel animals)
php artisan make:migration add_lokasi_to_animals_table --table=animals

# Membuat file migrasi untuk membuat tabel baru
php artisan make:migration create_vaccines_table

# Membuat Model sekaligus file migrasinya (-m)
php artisan make:model Vaccine -m

# Membuat Controller biasa
php artisan make:controller ReportController

# Membuat Resource Controller lengkap (index, create, store, show, edit, update, destroy)
php artisan make:controller CategoryController --resource

# Membuat Middleware baru
php artisan make:middleware CheckStatusMiddleware

# Membuat Seeder baru
php artisan make:seeder VaccineSeeder

# Membuat Feature Test Pest baru
php artisan make:test --pest AdminCategoryTest
```

---

## 4. Command Inspeksi, Debugging & Bersihkan Cache

Sangat berguna bila dosen meminta menunjukkan daftar route, mengecek isi database lewat terminal, atau mengatasi error cache:

```bash
# Menampilkan seluruh route yang terdaftar (method, URI, name, controller)
php artisan route:list

# Menampilkan khusus route admin saja
php artisan route:list --path=admin

# Menampilkan khusus route adopter saja
php artisan route:list --path=adopter

# Menampilkan informasi versi PHP, Laravel, koneksi DB, dan konfigurasi aplikasi
php artisan about

# Masuk ke PHP REPL interaktif (Tinker) untuk mengecek data Eloquent langsung
php artisan tinker

# Contoh eksekusi satu baris Tinker (cek jumlah user/hewan tanpa masuk mode interaktif)
php artisan tinker --execute "echo App\Models\Animal::count();"
php artisan tinker --execute "dump(App\Models\User::pluck('role', 'email')->toArray());"

# Menghapus seluruh cache (config, route, view, cache aplikasi) jika perubahan belum terbaca
php artisan optimize:clear

# Menghapus cache satu per satu bila diperlukan
php artisan view:clear
php artisan route:clear
php artisan config:clear
```

---

## 5. Command Storage & Upload File

```bash
# Membuat symbolic link dari public/storage ke storage/app/public
php artisan storage:link

# Jika link rusak/bermasalah setelah pindah folder, hapus folder/link public/storage lalu jalankan ulang:
php artisan storage:link --force
```

> **Kenapa gambar tidak muncul setelah teman `git clone`?**
> Karena folder `storage/app/public/*` dan `/public/storage` diabaikan oleh `.gitignore`. Teman kelompok wajib menjalankan `php artisan storage:link` dan mengunggah foto baru via panel Admin (atau menyalin folder `storage/app/public/animals/` secara lokal).

---

## 6. Command Pengujian Otomatis (Pest) & Formatting Kode (Pint)

```bash
# Menjalankan seluruh automated test (39 test di proyek Pewhouse)
php artisan test --compact

# Menjalankan 1 file test tertentu saja (lebih cepat)
php artisan test --compact tests/Feature/AdminCategoryTest.php
php artisan test --compact tests/Feature/AdopterAdoptionTest.php
php artisan test --compact tests/Feature/AdoptionScreeningAndDonationTest.php

# Menjalankan 1 skenario test berdasarkan kata kunci nama test
php artisan test --compact --filter="multi-applicant"

# Merapikan gaya penulisan kode PHP (Laravel Pint) khusus file yang berubah
vendor/bin/pint --dirty
```

---

## 7. Command Git untuk Kolaborasi Kelompok

```bash
# Cek status file yang berubah dan branch aktif saat ini
git status

# Lihat daftar semua branch (lokal & remote)
git branch -a

# Ambil pembaruan terbaru dari branch main sebelum mulai ngoding
git checkout main
git pull origin main

# Buat branch baru untuk fitur/perbaikan
git checkout -b feat/nama-fitur

# Stage semua perubahan & commit dengan pesan jelas
git add .
git commit -m "feat: deskripsi singkat perubahan"

# Push branch fitur ke GitHub
git push -u origin feat/nama-fitur

# Merge branch fitur ke main lalu push ke GitHub
git checkout main
git pull origin main
git merge --no-ff feat/nama-fitur
git push origin main
```

---

## 8. Ringkasan Cepat: "Jika Dosen Bertanya Command Ini, Jawab Apa?"

| Pertanyaan Dosen | Jawaban Singkat & Tepat |
| :--- | :--- |
| **"Apa bedanya `migrate` dan `migrate:fresh --seed`?"** | `migrate` hanya menjalankan file migrasi baru tanpa menghapus data lama. `migrate:fresh --seed` menghapus seluruh tabel lalu membangun ulang database dari nol dan mengisi data awal dari `DatabaseSeeder`. |
| **"Kenapa harus jalankan `php artisan storage:link`?"** | Karena file upload disimpan di `storage/app/public` yang tidak bisa diakses langsung oleh browser. `storage:link` membuat *symbolic link* di `public/storage` agar gambar bisa dipanggil dengan `asset('storage/...')`. |
| **"Bagaimana cara cek semua route di proyek Laravel?"** | Dengan menjalankan `php artisan route:list` (bisa difilter dengan `--path=admin` atau `--name=adopter`). |
| **"Kalau disuruh tambah kolom baru saat live coding, command apa yang dijalankan?"** | `php artisan make:migration add_nama_kolom_to_nama_tabel --table=nama_tabel`, lalu tulis kolomnya di `up()`, kemudian jalankan `php artisan migrate`. |
| **"Apa fungsi `php artisan test` di proyek kalian?"** | Untuk menjalankan pengujian otomatis (**Pest PHP**) guna memastikan seluruh fitur utama (login, role middleware 403, CRUD kategori/hewan/adopsi, auto-reject multi-applicant, dan verifikasi donasi) berjalan tanpa bug setiap ada perubahan kode. |
| **"Apa fungsi `composer install` vs `php artisan key:generate`?"** | `composer install` mengunduh seluruh library PHP yang tercatat di `composer.lock` ke folder `vendor/`. `key:generate` membuat kunci enkripsi acak `APP_KEY` di `.env` untuk mengamankan session dan cookie. |
