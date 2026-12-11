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
