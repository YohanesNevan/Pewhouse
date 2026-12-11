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

1. **Jangan panik jika ditanya bagian yang bukan kamu buat:** Baca dulu rangkuman di [05-panduan-tanya-jawab-dan-live-coding.md](05-panduan-tanya-jawab-dan-live-coding.md) dan [06-daftar-command-terminal.md](06-daftar-command-terminal.md) agar seluruh anggota hafal alur dasar MVC.
2. **Pola hafalan cepat Live Coding (4 langkah):**
   - Tambah input/kolom: **Migration (`make:migration` + `migrate`) → Model (`$fillable`) → Controller (`validate` + `create/update`) → Blade View (`input` + `@error`)**.
   - Tampilkan data tertentu: **Controller (query Eloquent + `compact()`) → Blade View (`{{ ... }}`)**.
3. **Jika muncul error di layar saat live coding:** Baca pesan error paling atas (nama file & baris) dengan tenang. Biasanya hanya kurang koma, lupa tambah ke `$fillable`, atau lupa menjalankan `php artisan migrate`.
