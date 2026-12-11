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
