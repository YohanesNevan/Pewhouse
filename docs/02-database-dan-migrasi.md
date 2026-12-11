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

Menjalankan `php artisan migrate:fresh --seed` akan mengeksekusi [DatabaseSeeder.php](file:///d:/MataKuliah/Pewhouse/database/seeders/DatabaseSeeder.php):
1. Membuat akun **Admin** (`admin@pewhouse.com` / `password123`) dengan `$admin->role = 'admin'` secara eksplisit dan `email_verified_at = now()`.
2. Membuat akun **Adopter** (`adopter@pewhouse.com` / `password123`) dengan `$adopter->role = 'adopter'`.
3. Memanggil **`CategorySeeder`** untuk membuat 5 kategori (`Anjing`, `Kucing`, `Burung`, `Ikan`, `Reptil`).
4. Memanggil **`AnimalSeeder`** untuk membuat 7 data hewan contoh berstatus `available` (`Milo`, `Bruno`, `Mochi`, `Luna`, `Kiwi`, `Nemo`, `Rex`).
