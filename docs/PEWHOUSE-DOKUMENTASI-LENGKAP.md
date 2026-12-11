# Pewhouse — Dokumentasi Lengkap Tugas Akhir Pemrograman Web Lanjut

> **Dokumen Gabungan Utuh** yang menghimpun seluruh 8 dokumen teknis, database, backend, frontend, bank soal Q&A, *cheat sheet* live coding, daftar command terminal, hingga naskah presentasi proyek **Pewhouse** (Sistem Informasi Adopsi Hewan & Donasi Sukarela).

## Daftar Isi Gabungan

1. [Ringkasan Proyek & Gambaran Umum](#ringkasan-proyek)
2. [01. Workflow Aplikasi & Peran Role](#01-workflow-dan-role)
3. [02. Desain Database, Migrasi & Seeder](#02-database-dan-migrasi)
4. [03. Arsitektur & Bedah Kode Backend](#03-arsitektur-backend)
5. [04. Arsitektur & Bedah Kode Frontend](#04-arsitektur-frontend)
6. [05. Panduan Tanya Jawab & Cheat Sheet Live Coding](#05-panduan-tanya-jawab)
7. [06. Daftar Command Terminal Proyek Pewhouse](#06-daftar-command-terminal)
8. [07. Script Presentasi & Panduan Demo Live](#07-script-presentasi)

---

<a id="ringkasan-proyek"></a>

# Dokumentasi Proyek Pewhouse (Panduan Presentasi & Teknis)

**Pewhouse** adalah aplikasi web **Sistem Informasi Adopsi Hewan & Donasi Sukarela** berbasis **Laravel 13**, **MySQL**, **Laravel Breeze**, dan **Bootstrap 5.3 murni**. Proyek ini disusun mengikuti pola struktur dan gaya penulisan kode praktikum Pemrograman Web Lanjut di kelas (`webapp`) sehingga sederhana, terstruktur, dan mudah dijelaskan saat presentasi maupun sesi *live coding*.

---

## 1. Daftar Isi Dokumentasi

| No | Dokumen | Isi Utama |
| :-: | :--- | :--- |
| 1 | **[01-workflow-dan-role.md](#01-workflow-dan-role)** | Matriks peran (`Guest`, `Adopter`, `Admin`), diagram alur aplikasi, siklus status hewan & pengajuan adopsi, serta alur donasi sukarela. |
| 2 | **[02-database-dan-migrasi.md](#02-database-dan-migrasi)** | ERD lengkap, klasifikasi tabel master vs transaksional, detail kolom & ENUM, kronologi file migrasi, serta struktur Seeder. |
| 3 | **[03-arsitektur-backend.md](#03-arsitektur-backend)** | Peta Controller flat, tabel lengkap `routes/web.php`, `RoleMiddleware`, validasi, upload file, dan bedah kode `DB::transaction`. |
| 4 | **[04-arsitektur-frontend.md](#04-arsitektur-frontend)** | Struktur layout Bootstrap 5.3 (CDN), peta Blade Views, pola form & error handling, sidebar dinamis per role, dan *live preview* foto hewan. |
| 5 | **[05-panduan-tanya-jawab-dan-live-coding.md](#05-panduan-tanya-jawab)** | Bank pertanyaan umum dosen beserta jawaban teknis dan *cheat sheet* cepat untuk *live coding* individu. |
| 6 | **[06-daftar-command-terminal.md](#06-daftar-command-terminal)** | Kumpulan lengkap command terminal (Artisan, migrasi, seeder, storage, testing, Pint, Git) beserta penjelasan fungsinya bila ditanya dosen. |
| 7 | **[07-script-presentasi.md](#07-script-presentasi)** | Naskah presentasi siap baca (pembagian segmen kelompok, alur demo live end-to-end, checklist sebelum maju, dan tips Q&A). |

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

---

<a id="01-workflow-dan-role"></a>

# 01. Workflow Aplikasi & Peran Role

Dokumen ini menjelaskan pembagian hak akses (**Role**) serta alur kerja (**Workflow**) seluruh fitur utama pada sistem **Pewhouse**.

---

## 1. Peran Pengguna & Matriks Hak Akses

Pewhouse memiliki 3 jenis aktor: **Guest** (pengunjung tanpa akun), **Adopter** (pengguna terdaftar default), dan **Admin** (pengurus penampungan).

| Fitur / Halaman | URL | Guest | Adopter | Admin | Proteksi Route |
| :--- | :--- | :-: | :-: | :-: | :--- |
| Beranda | `/` | Ya | Ya | Ya | Publik |
| Katalog & Filter Hewan | `/animals` | Ya | Ya | Ya | Publik |
| Detail Profil Hewan | `/animals/{animal}` | Ya | Ya | Ya | Publik |
| Tentang Kami | `/about` | Ya | Ya | Ya | Publik |
| Form Donasi Sukarela | `/donate` (`GET`/`POST`) | Ya | Ya | Ya | Publik |
| Login & Register | `/login`, `/register` | Ya | — | — | `guest` |
| Edit Profil & Ganti Password | `/profile` | — | Ya | Ya | `auth` |
| Dashboard Adopter | `/dashboard` | — | Ya | Redirect ke Admin | `auth`, `verified` |
| CRUD Pengajuan Adopsi Saya | `/adopter/adoptions/*` | — | Ya (milik sendiri) | 403 | `auth`, `role:adopter` |
| Riwayat Donasi Saya | `/my-donations` | — | Ya (milik sendiri) | 403 | `auth`, `role:adopter` |
| Dashboard Admin | `/admin/dashboard` | — | 403 | Ya | `auth`, `role:admin` |
| CRUD Kategori Hewan | `/admin/categories/*` | — | 403 | Ya | `auth`, `role:admin` |
| CRUD Data Hewan | `/admin/animals/*` | — | 403 | Ya | `auth`, `role:admin` |
| Screening Pengajuan Adopsi | `/admin/adoptions/*` | — | 403 | Ya | `auth`, `role:admin` |
| Verifikasi Donasi Masuk | `/admin/donations/*` | — | 403 | Ya | `auth`, `role:admin` |

### Aturan Tambahan Hak Akses di Level Controller
- **Kepemilikan Data Adopter:** Seorang adopter hanya boleh melihat, mengedit, atau membatalkan `AdoptionApplication` yang `user_id`-nya sama dengan `auth()->id()`. Jika mencoba mengakses ID milik orang lain, sistem mengembalikan **HTTP 403**.
- **Penguncian Pengajuan yang Sudah Ditinjau:** Adopter hanya boleh mengedit atau membatalkan pengajuan selama `status === 'pending'`. Setelah berstatus `approved`, `rejected`, atau `completed`, tombol Edit/Batal hilang dan request langsung ditolak dengan **HTTP 403**.
- **Pembuatan Akun Admin:** Halaman `/register` publik selalu membuat user dengan role default `'adopter'` (kolom `role` tidak dimasukkan ke `$fillable` pada model `User`). Akun Admin dibuat secara aman lewat `DatabaseSeeder`.
- **Proteksi Hapus Kategori Master:** Di `CategoryController@destroy`, sistem mengecek `$category->animals()->exists()`. Jika kategori masih digunakan oleh hewan, penghapusan diblokir dengan pesan error agar tidak memicu *cascade delete* pada data hewan terkait.

---

## 2. Alur Autentikasi & Redirect Setelah Login

```mermaid
flowchart LR
    A["Pengunjung / Guest"] --> B{"Sudah punya akun?"}
    B -- "Belum" --> C["Register (/register)<br/>Role otomatis: adopter"]
    C --> D["Dashboard Adopter (/dashboard)"]
    B -- "Sudah" --> E["Login (/login)"]
    E --> F{"Cek Role User"}
    F -- "role == 'admin'" --> G["Dashboard Admin (/admin/dashboard)"]
    F -- "role == 'adopter'" --> D
```

---

## 3. Alur Transaksi Adopsi (Multi-Applicant Screening)

Proses adopsi dirancang menggunakan mekanisme **Multi-Applicant Screening**: satu hewan berstatus `available` boleh dilamar oleh beberapa calon adopter sekaligus agar pengurus dapat memilih keluarga yang paling siap.

### A. Siklus Status Hewan (`animals.status`)
1. **`available`**: Tampil terbuka di katalog dan bisa diajukan oleh banyak adopter (1 user maksimal 1 pengajuan aktif per hewan).
2. **`reserved`**: Terkunci sementara karena sudah ada 1 pelamar yang `approved` dan sedang menunggu jadwal serah terima fisik. Form pengajuan baru untuk hewan ini otomatis ditutup.
3. **`adopted`**: Serah terima fisik selesai (`completed`). Status hewan terkunci permanen.

### B. Siklus Status Pengajuan (`adoption_applications.status`)

```mermaid
flowchart TD
    S1["Adopter memilih hewan (status: available)"] --> S2["Isi Form Adopsi<br/>(phone, address, reason_for_adoption)"]
    S2 --> S3["Simpan Pengajuan<br/>status = 'pending'<br/>Hewan tetap 'available'"]
    S3 --> S4["Halaman Konfirmasi (thanks)<br/>Opsi Donasi Sukarela atau Lewati"]
    S3 --> S5["Admin Screening<br/>(Murni kesiapan, tanpa info donasi)"]

    S5 -- "Setujui (Approve)<br/>dalam DB::transaction" --> S6["Pengajuan terpilih -> 'approved'<br/>Isi reviewed_at & admin_notes"]
    S6 --> S7["Status Hewan -> 'reserved'"]
    S7 --> S8["Semua pengajuan 'pending' lain<br/>untuk hewan sama -> otomatis 'rejected'"]
    S8 --> S9["Serah Terima Fisik (Complete)<br/>dalam DB::transaction"]
    S9 --> S10["Pengajuan -> 'completed'<br/>Hewan -> 'adopted' (Permanen)"]

    S5 -- "Tolak Manual (Reject)" --> S11["Pengajuan -> 'rejected'<br/>Isi reviewed_at & admin_notes<br/>Hewan tetap 'available'"]
```

### C. Aturan Integritas Bisnis pada Adopsi
- **Anti-Duplikasi Pelamar:** Satu user tidak boleh mengajukan ulang hewan yang sama jika masih memiliki pengajuan berstatus `pending` atau `approved` untuk hewan tersebut.
- **Anti-Race Condition:** Aksi `approve`, `reject`, dan `complete` dijalankan di dalam `DB::transaction()` menggunakan **`lockForUpdate()`** pada baris `adoption_applications` dan `animals`, sehingga tidak mungkin terjadi 2 pelamar sama-sama ter-approve untuk hewan yang sama secara bersamaan.
- **Independensi dari Donasi:** Halaman screening Admin (`AdminAdoptionController`) tidak mengambil ataupun menampilkan data tabel `donations`.

---

## 4. Alur Transaksi Donasi Sukarela (Transfer Manual)

Donasi bersifat **100% sukarela** dan dapat dilakukan oleh siapa saja, baik masyarakat umum tanpa login maupun adopter yang baru saja mengajukan adopsi.

```mermaid
flowchart TD
    D1["Akses Halaman Donasi (/donate)"] --> D2{"Status Login?"}
    D2 -- "Guest (Tanpa Login)" --> D3["Isi Nama, Email (opsional),<br/>Nominal, Metode, Catatan,<br/>& Upload Bukti Transfer"]
    D3 --> D4["Simpan ke tabel donations<br/>user_id = NULL<br/>adoption_application_id = NULL<br/>payment_status = 'pending'"]

    D2 -- "Adopter (Login)" --> D5["Nama & Email terisi otomatis<br/>Opsional terhubung ke pengajuan adopsi<br/>+ Upload Bukti Transfer"]
    D5 --> D6["Simpan ke tabel donations<br/>user_id = auth()->id()<br/>payment_status = 'pending'"]

    D4 --> D7["Admin cek bukti di /admin/donations"]
    D6 --> D7

    D7 -- "Bukti Sah (Verify)" --> D8["payment_status = 'verified'<br/>Masuk ke Rekap Total Dana"]
    D7 -- "Bukti Tidak Valid (Reject)" --> D9["payment_status = 'rejected'<br/>Tidak dihitung di Rekap Total"]
```

### Aturan Integritas Donasi
- **Validasi Bukti Bayar:** Wajib gambar (`jpeg`, `png`, `jpg`, `webp`), maksimal 2MB, disimpan ke `storage/app/public/donations/`.
- **Ketahanan Histori Donasi:** Jika pengajuan adopsi milik adopter ditolak (`rejected`) atau dibatalkan (`deleted`), data donasi yang sudah masuk **tidak ikut terhapus** (`nullOnDelete()`).
- **Perhitungan Transparan:** Angka **Total Dana Terverifikasi** di halaman publik maupun Admin hanya menjumlahkan baris dengan `payment_status = 'verified'`.

---

<a id="02-database-dan-migrasi"></a>

# 02. Desain Database, Migrasi & Seeder

Pewhouse menggunakan **5 tabel utama** (3 Tabel Master + 2 Tabel Transaksional) ditambah tabel sistem bawaan Laravel (`sessions`, `password_reset_tokens`, `cache`, `jobs`).

---

## 1. Klasifikasi Tabel (Sesuai Ketentuan Mata Kuliah)

| Kategori | Nama Tabel | Peran dalam Sistem |
| :--- | :--- | :--- |
| **Tabel Master (1)** | `users` | Menyimpan akun pengguna (`admin` dan `adopter`). |
| **Tabel Master (2)** | `categories` | Menyimpan kategori jenis hewan (Anjing, Kucing, Burung, Ikan, Reptil). |
| **Tabel Master (3)** | `animals` | Menyimpan data profil, foto, dan status ketersediaan hewan di penampungan. |
| **Tabel Transaksional (1)** | `adoption_applications` | Mencatat transaksi pengajuan adopsi oleh adopter beserta hasil peninjauan admin. |
| **Tabel Transaksional (2)** | `donations` | Mencatat transaksi donasi sukarela (Guest maupun Adopter) beserta bukti transfer dan status verifikasi. |

---

## 2. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ ADOPTION_APPLICATIONS : "mengajukan"
    USERS ||--o{ DONATIONS : "berdonasi (opsional/guest)"
    CATEGORIES ||--o{ ANIMALS : "mengelompokkan"
    ANIMALS ||--o{ ADOPTION_APPLICATIONS : "dilamar"
    ADOPTION_APPLICATIONS ||--o{ DONATIONS : "referensi opsional"

    USERS {
        bigint id PK
        string name
        string email UK
        enum role "admin | adopter"
        timestamp email_verified_at
        string password
        string remember_token
        timestamps created_at_updated_at
    }

    CATEGORIES {
        bigint id PK
        string name
        string description
        timestamps created_at_updated_at
    }

    ANIMALS {
        bigint id PK
        bigint category_id FK "cascade"
        string name
        string species
        int age
        enum gender "male | female | unknown"
        string description
        string image
        enum status "available | reserved | adopted"
        timestamps created_at_updated_at
    }

    ADOPTION_APPLICATIONS {
        bigint id PK
        bigint user_id FK "cascade"
        bigint animal_id FK "cascade"
        string phone
        text address
        text reason_for_adoption
        enum status "pending | approved | rejected | completed"
        text admin_notes
        date reviewed_at
        timestamps created_at_updated_at
    }

    DONATIONS {
        bigint id PK
        bigint user_id FK "nullable, nullOnDelete"
        bigint adoption_application_id FK "nullable, nullOnDelete"
        string donor_name
        string donor_email
        bigint amount
        enum payment_status "pending | verified | rejected"
        string payment_method
        string proof_of_payment
        timestamp donated_at
        text notes
        timestamps created_at_updated_at
    }
```

---

## 3. Skema Detail Setiap Tabel (Kondisi Akhir Setelah Semua Migrasi)

### A. `users`
- `id` (`BIGINT UNSIGNED`, PK, AI)
- `name` (`VARCHAR(255)`)
- `email` (`VARCHAR(255)`, UNIQUE)
- `role` (`ENUM('admin', 'adopter')`, DEFAULT `'adopter'`) — ditambahkan via migrasi terpisah setelah email.
- `email_verified_at` (`TIMESTAMP`, nullable)
- `password` (`VARCHAR(255)`, di-hash otomatis oleh cast `'hashed'`)
- `remember_token`, `created_at`, `updated_at`

### B. `categories`
- `id` (`BIGINT UNSIGNED`, PK, AI)
- `name` (`VARCHAR(255)`) — divalidasi unik di `CategoryController` saat tambah/edit melalui panel Admin
- `description` (`VARCHAR(255)`, nullable)
- `created_at`, `updated_at`
- *(Proteksi aplikasi: kategori yang masih memiliki relasi data hewan tidak dapat dihapus dari panel Admin agar tidak memicu `ON DELETE CASCADE` secara tidak sengaja.)*

### C. `animals`
- `id` (`BIGINT UNSIGNED`, PK, AI)
- `category_id` (`FK → categories.id`, `ON DELETE CASCADE`)
- `name` (`VARCHAR(255)`) — nama panggilan hewan
- `species` (`VARCHAR(255)`) — jenis/ras (misal: Golden Retriever, Persia)
- `age` (`INT`) — umur dalam tahun
- `gender` (`ENUM('male', 'female', 'unknown')`)
- `description` (`VARCHAR(255)`, nullable)
- `image` (`VARCHAR(255)`, nullable) — path relatif di disk `public`, misal `animals/abc.jpg`
- `status` (`ENUM('available', 'reserved', 'adopted')`, DEFAULT `'available'`)
- `created_at`, `updated_at`

### D. `adoption_applications`
- `id` (`BIGINT UNSIGNED`, PK, AI)
- `user_id` (`FK → users.id`, `ON DELETE CASCADE`)
- `animal_id` (`FK → animals.id`, `ON DELETE CASCADE`)
- `phone` (`VARCHAR(255)`, nullable)
- `address` (`TEXT`, nullable)
- `reason_for_adoption` (`TEXT`, nullable)
- `status` (`ENUM('pending', 'approved', 'rejected', 'completed')`, DEFAULT `'pending'`)
- `admin_notes` (`TEXT`, nullable) — catatan jadwal serah terima atau alasan penolakan
- `reviewed_at` (`DATE`, nullable) — tanggal peninjauan oleh admin
- `created_at`, `updated_at`

### E. `donations`
- `id` (`BIGINT UNSIGNED`, PK, AI)
- `user_id` (`FK → users.id`, **nullable**, `ON DELETE SET NULL`) — bernilai `NULL` jika donasi dari masyarakat umum (Guest).
- `adoption_application_id` (`FK → adoption_applications.id`, **nullable**, `ON DELETE SET NULL`) — agar donasi tidak ikut terhapus bila pengajuan dibatalkan/dihapus.
- `donor_name` (`VARCHAR(255)`, DEFAULT `'Donatur'`)
- `donor_email` (`VARCHAR(255)`, nullable)
- `amount` (`BIGINT UNSIGNED`) — nominal dalam Rupiah
- `payment_status` (`ENUM('pending', 'verified', 'rejected')`, DEFAULT `'pending'`)
- `payment_method` (`VARCHAR(255)`, nullable, DEFAULT `'bank_transfer'`) — `bank_transfer`, `qris`, `e_wallet`
- `proof_of_payment` (`VARCHAR(255)`, nullable) — path file gambar di disk `public`, misal `donations/xyz.png`
- `donated_at` (`TIMESTAMP`, nullable)
- `notes` (`TEXT`, nullable)
- `created_at`, `updated_at`

---

## 4. Kronologi File Migrasi (`database/migrations/`)

Urutan eksekusi migrasi saat menjalankan `php artisan migrate`:

| Urutan | File Migrasi | Tujuan |
| :-: | :--- | :--- |
| 1–3 | `0001_01_01_000000_create_users_table.php`<br>`0001_01_01_000001_create_cache_table.php`<br>`0001_01_01_000002_create_jobs_table.php` | Membuat tabel bawaan Laravel (`users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`). |
| 4 | `2026_12_01_152853_add_role_to_users_table.php` | Menambahkan kolom `role` (`admin`/`adopter`, default `adopter`) ke tabel `users`. |
| 5 | `2026_12_01_152948_create_categories_table.php` | Membuat tabel master `categories`. |
| 6 | `2026_12_01_153044_create_animals_table.php` | Membuat tabel master `animals` beserta FK ke `categories`. |
| 7 | `2026_12_01_153133_create_adoption_applications_table.php` | Membuat tabel transaksional `adoption_applications`. |
| 8 | `2026_12_01_153220_create_donations_table.php` | Membuat tabel awal `donations`. |
| 9 | `2026_12_10_141953_add_completed_status_to_adoption_applications_table.php` | **Alter table:** Menambahkan nilai `'completed'` pada ENUM `adoption_applications.status` untuk menandai serah terima fisik selesai. |
| 10 | `2026_12_10_141955_update_donations_table_for_manual_public_donations.php` | **Alter table:** Mengubah `user_id` menjadi `nullable` + `nullOnDelete`, mengubah FK `adoption_application_id` ke `nullOnDelete`, menambahkan `donor_name`, `donor_email`, `proof_of_payment`, serta migrasi kolom status ke `payment_status` (`pending`, `verified`, `rejected`). |

> **Catatan Teknis Migrasi:** Kedua migrasi `alter table` (nomor 9 & 10) ditulis menggunakan Laravel Schema Builder sehingga kompatibel penuh di **MySQL** (pengembangan & presentasi) maupun **SQLite in-memory** (pengujian otomatis Pest). Selain itu, jika ada data lama pada `donations.status`, nilainya otomatis dipetakan (`completed` → `verified`, `failed` → `rejected`) sebelum kolom lama dihapus.

---

## 5. Relasi Eloquent pada Model (`app/Models/`)

| Model | `$fillable` | `$casts` | Relasi Eloquent |
| :--- | :--- | :--- | :--- |
| **`User`** | `name`, `email`, `password` *(kolom `role` sengaja dikecualikan demi keamanan mass-assignment)* | `email_verified_at` (`datetime`), `password` (`hashed`) | `hasMany(AdoptionApplication)`, `hasMany(Donation)` |
| **`Category`** | `name`, `description` | — | `hasMany(Animal)` |
| **`Animal`** | `category_id`, `name`, `species`, `age`, `gender`, `description`, `image`, `status` | — | `belongsTo(Category)`, `hasMany(AdoptionApplication)` |
| **`AdoptionApplication`** | `user_id`, `animal_id`, `phone`, `address`, `reason_for_adoption`, `status`, `admin_notes`, `reviewed_at` | `reviewed_at` (`date`) | `belongsTo(User)`, `belongsTo(Animal)`, `hasMany(Donation)` |
| **`Donation`** | `user_id`, `adoption_application_id`, `donor_name`, `donor_email`, `amount`, `payment_status`, `payment_method`, `proof_of_payment`, `donated_at`, `notes` | `amount` (`integer`), `donated_at` (`datetime`) | `belongsTo(User)`, `belongsTo(AdoptionApplication)` |

---

## 6. Database Seeder (`database/seeders/`)

Menjalankan `php artisan migrate:fresh --seed` akan mengeksekusi `database/seeders/DatabaseSeeder.php`:
1. Membuat akun **Admin** (`admin@pewhouse.com` / `password123`) dengan `$admin->role = 'admin'` secara eksplisit dan `email_verified_at = now()`.
2. Membuat akun **Adopter** (`adopter@pewhouse.com` / `password123`) dengan `$adopter->role = 'adopter'`.
3. Memanggil **`CategorySeeder`** untuk membuat 5 kategori (`Anjing`, `Kucing`, `Burung`, `Ikan`, `Reptil`).
4. Memanggil **`AnimalSeeder`** untuk membuat 7 data hewan contoh berstatus `available` (`Milo`, `Bruno`, `Mochi`, `Luna`, `Kiwi`, `Nemo`, `Rex`).

---

<a id="03-arsitektur-backend"></a>

# 03. Arsitektur & Bedah Kode Backend

Struktur backend Pewhouse disusun **sederhana, flat, dan eksplisit** mengikuti pola praktikum kelas (`webapp`): seluruh Controller utama berada langsung di `app/Http/Controllers/`, validasi ditulis langsung dengan `$request->validate([...], [...])`, dan pengecekan kepemilikan ditulis langsung di dalam method Controller.

---

## 1. Peta File Backend (`app/` & `routes/`)

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/                          # Controller Autentikasi bawaan Breeze
│   │   │   ├── AuthenticatedSessionController.php  # Redirect login: admin -> admin.dashboard, adopter -> dashboard
│   │   │   └── RegisteredUserController.php        # Register user baru (role default DB: adopter)
│   │   ├── HomeController.php             # Halaman publik tanpa login (/, /animals, /animals/{id}, /about)
│   │   ├── DashboardController.php        # Dashboard terpadu pasca-login (adopter & admin)
│   │   ├── CategoryController.php         # CRUD Kategori Hewan + proteksi hapus (Admin)
│   │   ├── AnimalController.php           # CRUD Data Hewan (Admin)
│   │   ├── AdoptionController.php         # CRUD Pengajuan Adopsi & halaman thanks (Adopter)
│   │   ├── AdminAdoptionController.php    # Screening adopsi: approve, reject, complete (Admin)
│   │   ├── DonationController.php         # Form & simpan donasi publik (/donate) + riwayat (/my-donations)
│   │   ├── AdminDonationController.php    # Verifikasi bukti transfer & rekap total (Admin)
│   │   └── ProfileController.php          # Edit profil, ubah password, hapus akun (Breeze)
│   └── Middleware/
│       └── RoleMiddleware.php             # Pembatasan akses berbasis role (mendukung multi-role)
├── Models/
│   ├── User.php
│   ├── Category.php
│   ├── Animal.php
│   ├── AdoptionApplication.php
│   └── Donation.php
└── Providers/
    └── AppServiceProvider.php             # Mengaktifkan Paginator::useBootstrapFive()

bootstrap/app.php                          # Mendaftarkan alias middleware 'role' => RoleMiddleware::class
routes/web.php                             # Definisi seluruh rute web aplikasi
routes/auth.php                            # Definisi rute login, register, reset password, logout (Breeze)
```

---

## 2. Daftar Lengkap Route Aplikasi (`routes/web.php`)

### A. Route Pengunjung Tanpa Login (Publik)
| Method | URL | Route Name | Controller@Method | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | `HomeController@index` | Beranda: kategori + 6 hewan terbaru `available` |
| `GET` | `/animals` | `public.animals.index` | `HomeController@animals` | Katalog hewan + cari nama/ras + filter kategori & status |
| `GET` | `/animals/{animal}` | `public.animals.show` | `HomeController@showAnimal` | Detail profil hewan + tombol ajukan adopsi dinamis |
| `GET` | `/about` | `public.about` | `HomeController@about` | Halaman Tentang Pewhouse & statistik shelter |
| `GET` | `/donate` | `public.donations.index` | `DonationController@index` | Form donasi sukarela (Guest & Adopter) + total terverifikasi |
| `POST` | `/donate` | `public.donations.store` | `DonationController@store` | Simpan donasi manual + upload foto bukti transfer |

### B. Route Pengguna Login Umum (`middleware: auth`)
| Method | URL | Route Name | Controller@Method | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/dashboard` | `dashboard` | `DashboardController@index` | Dashboard Adopter (jika `admin`, otomatis redirect ke `admin.dashboard`) |
| `GET/PATCH/DELETE` | `/profile` | `profile.*` | `ProfileController` | Kelola profil & password akun |

### C. Route Khusus Adopter (`middleware: auth, role:adopter`)
| Method | URL | Route Name | Controller@Method | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/my-adoptions` | `my-adoptions` | Redirect → `/adopter/adoptions` | Shortcut menuju daftar pengajuan adopter |
| `GET` | `/my-donations` | `adopter.donations.index` | `DonationController@myDonations` | Riwayat donasi & status verifikasi milik adopter |
| `GET` | `/adopter/adoptions` | `adopter.adoptions.index` | `AdoptionController@index` | Daftar pengajuan saya + filter status |
| `GET` | `/adopter/adoptions/create` | `adopter.adoptions.create` | `AdoptionController@create` | Form pengajuan adopsi (support `?animal_id=...`) |
| `POST` | `/adopter/adoptions` | `adopter.adoptions.store` | `AdoptionController@store` | Simpan pengajuan baru (`status = 'pending'`) |
| `GET` | `/adopter/adoptions/{adoption}/thanks` | `adopter.adoptions.thanks` | `AdoptionController@thanks` | Halaman konfirmasi + opsi donasi sukarela |
| `GET` | `/adopter/adoptions/{adoption}` | `adopter.adoptions.show` | `AdoptionController@show` | Detail pengajuan & catatan review admin |
| `GET` | `/adopter/adoptions/{adoption}/edit` | `adopter.adoptions.edit` | `AdoptionController@edit` | Form edit pengajuan (khusus status `pending`) |
| `PUT/PATCH` | `/adopter/adoptions/{adoption}` | `adopter.adoptions.update` | `AdoptionController@update` | Perbarui pengajuan (khusus status `pending`) |
| `DELETE` | `/adopter/adoptions/{adoption}` | `adopter.adoptions.destroy` | `AdoptionController@destroy` | Batalkan/hapus pengajuan (khusus status `pending`) |

### D. Route Khusus Admin (`middleware: auth, role:admin`, prefix `/admin`)
| Method | URL | Route Name | Controller@Method | Fungsi |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `admin.dashboard` | `DashboardController@admin` | Ringkasan statistik shelter & 5 hewan terbaru |
| `RESOURCE` | `/admin/categories/*` | `admin.categories.*` | `CategoryController` (`except: show`) | CRUD Kategori Hewan + cek relasi sebelum hapus |
| `RESOURCE` | `/admin/animals/*` | `admin.animals.*` | `AnimalController` (`except: show`) | CRUD Data Hewan + upload/hapus foto |
| `GET` | `/admin/adoptions` | `admin.adoptions.index` | `AdminAdoptionController@index` | Daftar seluruh pengajuan + filter status |
| `GET` | `/admin/adoptions/{adoption}` | `admin.adoptions.show` | `AdminAdoptionController@show` | Detail screening pelamar + info jumlah pelamar lain |
| `PATCH` | `/admin/adoptions/{adoption}/approve` | `admin.adoptions.approve` | `AdminAdoptionController@approve` | Setujui 1 pelamar, kunci hewan `reserved`, auto-reject lainnya |
| `PATCH` | `/admin/adoptions/{adoption}/reject` | `admin.adoptions.reject` | `AdminAdoptionController@reject` | Tolak pengajuan manual (hewan tetap `available`) |
| `PATCH` | `/admin/adoptions/{adoption}/complete` | `admin.adoptions.complete` | `AdminAdoptionController@complete` | Selesaikan serah terima (`completed` & `adopted`) |
| `GET` | `/admin/donations` | `admin.donations.index` | `AdminDonationController@index` | Daftar donasi + rekap total dana terverifikasi |
| `GET` | `/admin/donations/{donation}` | `admin.donations.show` | `AdminDonationController@show` | Detail donasi & foto bukti transfer |
| `PATCH` | `/admin/donations/{donation}/verify` | `admin.donations.verify` | `AdminDonationController@verify` | Verifikasi donasi (`payment_status = 'verified'`) |
| `PATCH` | `/admin/donations/{donation}/reject` | `admin.donations.reject` | `AdminDonationController@reject` | Tolak bukti donasi (`payment_status = 'rejected'`) |

---

## 3. Bedah Logika Kode Inti Backend

### A. Pembatasan Hak Akses (`RoleMiddleware.php`)
Didaftarkan di `bootstrap/app.php` dengan alias `'role'`. Menggunakan parameter variadik `...$roles` (mengikuti `webapp`) agar bisa menerima satu role (`role:admin`) maupun banyak role (`role:admin,adopter`):

```php
public function handle(Request $request, Closure $next, string ...$roles): Response
{
    $allowedRoles = [];
    foreach ($roles as $role) {
        foreach (explode(',', $role) as $r) {
            $allowedRoles[] = trim($r);
        }
    }

    if (! $request->user() || ! in_array($request->user()->role, $allowedRoles, true)) {
        abort(403, 'Akses ditolak.');
    }

    return $next($request);
}
```

### B. Query Efisien Tanpa N+1 untuk Jumlah Pelamar (`HomeController.php` & `DashboardController.php`)
Untuk menampilkan badge **`X pelamar`** di setiap kartu hewan tanpa menjalankan query berulang di dalam loop `@foreach`, controller menggunakan `with()` (eager loading kategori) dan `withCount()`:

```php
$animals = Animal::with('category')
    ->withCount(['adoptionApplications as pending_applications_count' => function ($query): void {
        $query->where('status', 'pending');
    }])
    ->where('status', 'available')
    ->latest()
    ->take(6)
    ->get();
```

### C. Validasi & Upload File Foto (`AnimalController.php` & `DonationController.php`)
File gambar divalidasi MIME & ukuran maksimal 2MB, lalu disimpan ke `storage/app/public/` menggunakan Laravel Storage. Saat update atau hapus data hewan, file lama dibersihkan agar storage tidak menumpuk:

```php
if ($request->hasFile('image')) {
    if ($animal->image && Storage::disk('public')->exists($animal->image)) {
        Storage::disk('public')->delete($animal->image);
    }
    $pathFoto = $request->file('image')->store('animals', 'public');
}
```

### D. Multi-Applicant Approval & Auto-Reject dengan `DB::transaction` (`AdminAdoptionController.php`)
Ini adalah bagian paling krusial di backend untuk menjaga konsistensi data:

```php
$result = DB::transaction(function () use ($adoption, $request): array {
    // 1. Kunci baris agar tidak terjadi race condition jika ada 2 klik bersamaan
    $lockedAdoption = AdoptionApplication::where('id', $adoption->id)->lockForUpdate()->firstOrFail();
    $lockedAnimal = Animal::where('id', $lockedAdoption->animal_id)->lockForUpdate()->firstOrFail();

    // 2. Pastikan status masih valid sebelum dieksekusi
    if ($lockedAdoption->status !== 'pending' || $lockedAnimal->status !== 'available') {
        return ['ok' => false, 'message' => '...'];
    }

    $tanggal = now()->toDateString();

    // 3. Setujui pelamar terpilih
    $lockedAdoption->update([
        'status' => 'approved',
        'reviewed_at' => $tanggal,
        'admin_notes' => $request->admin_notes ?: 'Pengajuan disetujui...',
    ]);

    // 4. Kunci hewan menjadi reserved
    $lockedAnimal->update(['status' => 'reserved']);

    // 5. Otomatis tolak semua pelamar pending lain untuk hewan yang sama
    $autoRejected = AdoptionApplication::where('animal_id', $lockedAnimal->id)
        ->where('id', '!=', $lockedAdoption->id)
        ->where('status', 'pending')
        ->update([
            'status' => 'rejected',
            'reviewed_at' => $tanggal,
            'admin_notes' => 'Mohon maaf, hewan ini telah dialokasikan kepada calon adopter lain.',
        ]);

    return ['ok' => true, 'auto_rejected' => $autoRejected];
});
```

### E. Pengujian Otomatis (`tests/Feature/`)
Seluruh alur bisnis di atas telah diuji otomatis menggunakan **Pest PHP** (`php artisan test --compact`, **39 test lulus**):
- `tests/Feature/AdminCategoryTest.php`: CRUD kategori hewan, validasi nama duplikat, proteksi hapus saat masih ada hewan terkait, serta blokir akses Guest/Adopter (`403`).
- `tests/Feature/AdopterAdoptionTest.php`: Proteksi guest/role, dashboard adopter, CRUD pengajuan `pending`, anti-duplikasi, blokir akses milik user lain (`403`), blokir edit/hapus setelah ditinjau (`403`).
- `tests/Feature/AdoptionScreeningAndDonationTest.php`: Multi-applicant screening, auto-reject pelamar lain, penguncian hewan `reserved`, penyelesaian `completed`/`adopted`, penolakan manual, jumlah pelamar di kartu hewan, donasi Guest & Adopter + upload bukti, ketahanan donasi saat pengajuan dihapus, verifikasi & total dana terverifikasi Admin, serta verifikasi `DatabaseSeeder`.

---

<a id="04-arsitektur-frontend"></a>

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

---

<a id="05-panduan-tanya-jawab"></a>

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

Dosen biasanya meminta modifikasi sederhana dan langsung menguji hasilnya di browser. Karena Pewhouse memakai **Bootstrap 5 CDN** dan **Controller flat**, semua perubahan bisa dilakukan sangat cepat tanpa `npm run build`! *(Untuk daftar lengkap command terminal Artisan & Git, lihat juga **[06-daftar-command-terminal.md](#06-daftar-command-terminal)**.)*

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

---

<a id="06-daftar-command-terminal"></a>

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

---

<a id="07-script-presentasi"></a>

# 07. Script Presentasi & Panduan Demo Live Pewhouse

Dokumen ini adalah naskah presentasi siap pakai untuk **Presentasi Tugas Akhir Pemrograman Web Lanjut (Pertemuan 14 & 15)**. Durasi ideal **10–12 menit** (disisakan waktu untuk sesi **Tanya Jawab & Live Coding Individu**).

---

## Checklist Persiapan 10 Menit Sebelum Maju

Pastikan hal berikut sudah beres sebelum giliran kelompok kalian dipanggil:
- [ ] Koneksi internet aktif (untuk memuat **Bootstrap 5 & Bootstrap Icons CDN**).
- [ ] Layanan MySQL aktif (XAMPP / Laragon / MySQL Service).
- [ ] Jalankan `php artisan migrate:fresh --seed` agar database bersih dan terisi data demo (Admin, Adopter, 5 Kategori, 7 Hewan).
- [ ] Jalankan `php artisan storage:link` agar foto upload & bukti transfer tampil normal.
- [ ] Jalankan `php artisan serve` di terminal dan buka `http://127.0.0.1:8000` di browser.
- [ ] Siapkan **2 file gambar contoh** di folder Desktop/Pictures:
  1. `foto-hewan-demo.jpg` (untuk demo tambah hewan oleh Admin).
  2. `bukti-transfer-demo.png` (untuk demo upload bukti donasi sukarela).
- [ ] Siapkan 1 jendela browser normal + 1 jendela *Incognito* (opsional, mempermudah demo 2 akun tanpa sering logout-login).
- [ ] Buka VS Code di folder `Pewhouse` dan siapkan tab file `routes/web.php`, `app/Http/Controllers/AdminAdoptionController.php`, dan `app/Http/Middleware/RoleMiddleware.php` untuk sesi tanya jawab.

---

## Pembagian Peran Kelompok (Fleksibel 2–4 Orang)

- **Pembicara 1 (Opening & Konsep + Demo Guest):** Segmen 1, 2, dan 3.
- **Pembicara 2 (Demo Adopter & Multi-Applicant):** Segmen 4.
- **Pembicara 3 (Demo Admin — Master Data, Screening & Verifikasi Donasi):** Segmen 5.
- **Pembicara 4 / Semua (Penutup, Kode Inti & Transisi Q&A):** Segmen 6 *(jika kelompok 2–3 orang, cukup gabungkan segmennya)*.

---

## Naskah Presentasi (Siap Baca & Natural)

---

### Segmen 1 — Pembukaan & Konsep Bisnis *(~1,5 menit)*

> **[Aksi di Layar]:** Tampilkan halaman Beranda (`http://127.0.0.1:8000`).

**Naskah:**
> "Selamat pagi/siang Bapak/Ibu Dosen dan teman-teman sekalian.
> Hari ini kelompok kami akan mempresentasikan tugas akhir mata kuliah Pemrograman Web Lanjut dengan proyek web bernama **Pewhouse**, yaitu **Sistem Informasi Adopsi Hewan dan Donasi Sukarela** berbasis **Laravel 13**, **MySQL**, **Laravel Breeze**, dan **Bootstrap 5**.
>
> Konsep bisnis Pewhouse cukup sederhana dan jelas:
> Pertama, **adopsi hewan sepenuhnya gratis tanpa biaya wajib**, sehingga proses seleksi pelamar murni menilai kesiapan calon adopter, bukan kemampuan bayar.
> Kedua, **donasi bersifat 100% sukarela** untuk membantu pakan dan perawatan penampungan, terbuka baik bagi masyarakat umum tanpa login maupun bagi adopter, dan sama sekali tidak memengaruhi keputusan persetujuan adopsi.
>
> Dari sisi ketentuan mata kuliah, proyek ini sudah memenuhi seluruh persyaratan:
> - Kami memiliki **5 tabel domain**, terdiri dari **3 tabel master** (`users`, `categories`, `animals`) dan **2 tabel transaksional** (`adoption_applications` dan `donations`).
> - Memiliki **Authentication** menggunakan Laravel Breeze (login, register, profil, dan logout).
> - Memiliki **Authorization** dua lapis dengan `RoleMiddleware` (`admin` dan `adopter`) serta pengecekan kepemilikan data di Controller.
> - Memiliki **5 halaman pengunjung** yang dapat diakses tanpa login."

---

### Segmen 2 — Penjelasan Singkat Database & Alur Role *(~1 menit)*

> **[Aksi di Layar]:** Boleh tampilkan diagram ERD di `docs/02-database-dan-migrasi.md` atau langsung tetap di aplikasi sambil menjelaskan singkat.

**Naskah:**
> "Secara singkat, di aplikasi ini ada **3 peran pengguna**:
> 1. **Guest (Pengunjung tanpa login):** bisa melihat Beranda, Katalog Hewan, Detail Hewan, Tentang Kami, dan mengirim Donasi Sukarela.
> 2. **Adopter (User terdaftar):** role default saat register. Bisa mengakses Dashboard Adopter, membuat/mengedit/membatalkan pengajuan adopsi yang masih `pending`, serta melihat riwayat donasinya.
> 3. **Admin (Pengurus penampungan):** mengelola master **Kategori Hewan** dan **Data Hewan**, melakukan **screening pengajuan adopsi**, serta **memverifikasi bukti transfer donasi**."

---

### Segmen 3 — Demo Halaman Pengunjung Tanpa Login / Guest *(~2 menit)*

> **[Aksi di Layar]:**
> 1. Scroll halaman **Beranda (`/`)**: tunjukkan kategori hewan dan kartu hewan tersedia.
> 2. Klik menu **Katalog Hewan (`/animals`)**: coba ketik nama hewan (misal `Mochi`) atau klik filter kategori `Kucing`.
> 3. Klik **Lihat Detail** pada salah satu hewan (`/animals/{id}`).
> 4. Klik menu **Tentang Kami (`/about`)**.
> 5. Klik menu **Donasi Sukarela (`/donate`)** → isi form sebagai Guest (Nama: `Budi Santoso`, Nominal: `100000`, Metode: `Transfer Bank`, upload `bukti-transfer-demo.png`) → klik **Kirim Konfirmasi Donasi**.

**Naskah:**
> "Sekarang kami demo mulai dari sisi **Pengunjung tanpa login (Guest)**.
> Di halaman **Beranda**, pengunjung langsung melihat kategori hewan dan hewan yang berstatus **Tersedia**. Perhatikan di setiap kartu hewan ada informasi jumlah pelamar aktifnya agar pengunjung tahu secara transparan berapa orang yang sedang melamar hewan tersebut.
>
> Di **Katalog Hewan**, pengunjung bisa mencari berdasarkan nama/ras serta memfilter kategori dan status hewan. Saat membuka **Detail Hewan**, karena belum login, tombol utamanya mengarahkan pengunjung untuk **Masuk untuk Ajukan Adopsi**.
>
> Selanjutnya, pengunjung juga bisa melihat halaman **Tentang Kami** yang menampilkan statistik penampungan secara dinamis dari database.
>
> Lalu di halaman **Donasi Sukarela (`/donate`)**, masyarakat umum **tanpa perlu login** tetap bisa berdonasi dengan memilih nominal, metode transfer, dan mengunggah bukti bayar. Data ini akan tersimpan di tabel `donations` dengan `user_id = NULL` dan `payment_status = 'pending'` untuk diverifikasi Admin."

---

### Segmen 4 — Demo Adopter: Login, CRUD Adopsi & Multi-Applicant *(~3 menit)*

> **[Aksi di Layar]:**
> 1. Klik **Masuk** → Login dengan `adopter@pewhouse.com` / `password123`.
> 2. Tunjukkan **Dashboard Adopter (`/dashboard`)** — ringkasan status & daftar hewan siap diadopsi.
> 3. Klik **Ajukan Adopsi** pada hewan **Mochi** → tunjukkan pratinjau foto & info hewan otomatis muncul di sebelah kanan saat dropdown dipilih.
> 4. Isi nomor WA, alamat, dan alasan adopsi → klik **Kirim Pengajuan Adopsi**.
> 5. Tunjukkan halaman konfirmasi **Pengajuan Terkirim (`thanks`)** yang menawarkan opsi *Salurkan Donasi Sukarela* atau *Lewati*. Klik **Ke Riwayat Pengajuan**.
> 6. Di **Pengajuan Saya (`/adopter/adoptions`)**, tunjukkan bahwa selama status masih `Menunggu`, adopter bisa klik **Detail**, **Edit**, atau **Batalkan**.
> 7. **Demo Multi-Applicant (Sangat Direkomendasikan!):** Logout → klik **Daftar Adopter (`/register`)** → buat akun baru (misal `Siti Aminah`, `siti@example.com`, `password123`) → langsung masuk Dashboard Adopter → ajukan adopsi untuk **hewan yang sama (`Mochi`)**.
> 8. Klik **Lihat Web Publik** → tunjukkan kartu hewan `Mochi` sekarang menampilkan **`2 pelamar`**!

**Naskah:**
> "Sekarang kita masuk sebagai **Adopter** menggunakan akun demo `adopter@pewhouse.com`. Setelah login, sistem otomatis mengarahkan ke **Dashboard Adopter** sesuai role.
>
> Di sini adopter bisa melihat ringkasan pengajuannya dan langsung klik **Ajukan Adopsi** pada hewan yang tersedia, misalnya **Mochi**. Pada form adopsi, begitu hewan dipilih di dropdown, panel kanan langsung menampilkan pratinjau foto dan profil hewannya.
>
> Setelah formulir dikirim, adopter diarahkan ke halaman konfirmasi yang menawarkan opsi **Donasi Sukarela** — namun sifatnya opsional dan ada tombol **Lewati** ke riwayat pengajuan. Di menu **Pengajuan Saya**, selama status masih `Menunggu`, adopter masih dapat mengedit atau membatalkan pengajuan miliknya sendiri, namun tidak bisa mengakses pengajuan milik orang lain karena dilindungi cek kepemilikan `403`.
>
> Untuk menunjukkan fitur **Multi-Applicant Screening**, sekarang saya daftar akun adopter baru lewat halaman `/register` — perhatikan role-nya otomatis menjadi `adopter`, bukan admin — lalu melamar hewan yang sama yaitu **Mochi**.
>
> Jika kita lihat kembali di halaman publik, status Mochi tetap **Tersedia** dan sekarang tertulis **`2 pelamar`** yang dihitung efisien menggunakan Eloquent `withCount` tanpa masalah query N+1."

---

### Segmen 5 — Demo Admin: CRUD Master, Screening Adopsi & Verifikasi Donasi *(~3,5 menit)*

> **[Aksi di Layar]:**
> 1. Logout → Login sebagai Admin (`admin@pewhouse.com` / `password123`) → otomatis masuk **Panel Admin (`/admin/dashboard`)**.
> 2. Klik **Kategori Hewan (`/admin/categories`)**:
>    - Tambah kategori baru (misal `Kelinci`) → tampil di tabel.
>    - Coba klik **Hapus** pada kategori `Kucing` (yang punya hewan) → tunjukkan pesan error proteksi hapus!
> 3. Klik **Data Hewan (`/admin/animals`)**:
>    - Tunjukkan daftar hewan + klik **Tambah Hewan** (atau **Edit**) dan upload `foto-hewan-demo.jpg`.
> 4. Klik **Pengajuan Adopsi (`/admin/adoptions`)**:
>    - Terlihat 2 pengajuan `Menunggu` untuk **Mochi**. Klik **Tinjau** pada pelamar pertama.
>    - Tunjukkan bahwa di halaman screening **tidak ada informasi donasi** sama sekali, dan ada peringatan bahwa terdapat **1 pelamar lain** yang menunggu untuk hewan ini.
>    - Isi catatan jadwal pengambilan (misal *"Silakan datang Sabtu jam 10.00 WIB"*) → klik **Setujui & Kunci Hewan (Reserved)**.
>    - Tunjukkan hasil transaksi atomik (`DB::transaction`):
>      1. Pelamar pertama menjadi **Disetujui (`approved`)**.
>      2. Status hewan Mochi otomatis menjadi **Reserved**.
>      3. Kembali ke daftar pengajuan: pelamar kedua (`Siti Aminah`) **otomatis Ditolak (`rejected`)** dengan catatan otomatis sistem!
>    - Masuk lagi ke detail pelamar pertama → klik **Selesaikan Adopsi** → pengajuan menjadi **Selesai (`completed`)** dan status hewan menjadi **Adopted** secara permanen.
> 5. Klik **Verifikasi Donasi (`/admin/donations`)**:
>    - Tunjukkan donasi Guest (`Budi Santoso`, Rp 100.000) yang berstatus `Menunggu`.
>    - Klik **Periksa Bukti** → tunjukkan pratinjau foto bukti transfer → klik **Verifikasi**.
>    - Kembali ke daftar donasi → tunjukkan **Total Dana Terverifikasi** otomatis bertambah menjadi **Rp 100.000**.

**Naskah:**
> "Terakhir, kita masuk sebagai **Admin** (`admin@pewhouse.com`). Sidebar otomatis berubah menampilkan menu manajemen shelter.
>
> Pertama, di menu **Kategori Hewan**, Admin dapat melakukan CRUD tabel master kategori. Di sini kami tambahkan proteksi di Controller: jika Admin mencoba menghapus kategori yang masih memiliki hewan, seperti kategori Kucing, sistem menolaknya dengan pesan peringatan agar data hewan tidak ikut terhapus oleh *cascade delete*.
>
> Kedua, di menu **Data Hewan**, Admin bisa mengelola profil, foto, dan status seluruh hewan di penampungan.
>
> Ketiga, di menu **Pengajuan Adopsi**, terlihat dua pelamar untuk **Mochi**. Saat kita klik **Tinjau**, perlu kami tekankan bahwa tidak ada data donasi yang ditampilkan agar penilaian benar-benar objektif. Sistem juga memberi peringatan bahwa ada pelamar lain untuk hewan yang sama.
>
> Ketika Admin menyetujui pelamar pertama, di backend kami menjalankan `DB::transaction()` dengan `lockForUpdate()` untuk mencegah *race condition*. Hasilnya terjadi secara atomik: pelamar terpilih menjadi **Disetujui**, status Mochi berubah menjadi **Reserved** sehingga tidak bisa dilamar lagi, dan pelamar kedua **otomatis ditolak** dengan catatan dari sistem.
>
> Setelah serah terima fisik dilakukan, Admin klik **Selesaikan Adopsi** sehingga status pengajuan menjadi **Completed** dan Mochi berstatus **Adopted** secara permanen.
>
> Keempat, di menu **Verifikasi Donasi**, Admin memeriksa bukti transfer dari donasi Guest tadi. Setelah diklik **Verifikasi**, statusnya berubah menjadi **Terverifikasi** dan langsung masuk ke rekap **Total Dana Terverifikasi** baik di panel Admin maupun di halaman publik."

---

### Segmen 6 — Penutup & Transisi ke Tanya Jawab / Live Coding *(~30 detik)*

> **[Aksi di Layar]:** Tampilkan kembali Dashboard Admin atau `routes/web.php` di VS Code.

**Naskah:**
> "Sebagai tambahan kualitas kode, kami juga menulis **39 automated test menggunakan Pest PHP** yang menguji autentikasi, pembatasan role 403, CRUD kategori & hewan, alur multi-applicant adopsi, hingga verifikasi donasi — dan semuanya lulus.
>
> Sekian presentasi dan demo aplikasi **Pewhouse** dari kelompok kami. Selanjutnya kami siap menerima pertanyaan, masukan, maupun sesi *live coding* dari Bapak/Ibu Dosen. Terima kasih."

---

## Tips Tambahan Saat Sesi Tanya Jawab & Live Coding

1. **Jangan panik jika ditanya bagian yang bukan kamu buat:** Baca dulu rangkuman di [05-panduan-tanya-jawab-dan-live-coding.md](#05-panduan-tanya-jawab) dan [06-daftar-command-terminal.md](#06-daftar-command-terminal) agar seluruh anggota hafal alur dasar MVC.
2. **Pola hafalan cepat Live Coding (4 langkah):**
   - Tambah input/kolom: **Migration (`make:migration` + `migrate`) → Model (`$fillable`) → Controller (`validate` + `create/update`) → Blade View (`input` + `@error`)**.
   - Tampilkan data tertentu: **Controller (query Eloquent + `compact()`) → Blade View (`{{ ... }}`)**.
3. **Jika muncul error di layar saat live coding:** Baca pesan error paling atas (nama file & baris) dengan tenang. Biasanya hanya kurang koma, lupa tambah ke `$fillable`, atau lupa menjalankan `php artisan migrate`.
