# TapakGema — Ruang Catatan Perkuliahan Minimalis

**TapakGema** adalah aplikasi web catatan kuliah ringan yang dirancang khusus untuk mahasiswa agar dapat merangkum 2–3 poin inti materi perkuliahan dalam waktu di bawah satu menit—**tanpa struktur folder yang rumit dan tanpa tekanan *streak* harian**.

Berangkat dari kebiasaan mahasiswa yang sering malas mencatat karena tampilan editor kosong yang terasa berat serta catatan lama yang jarang dibaca ulang, TapakGema menggabungkan pencatatan ringkas (*micro-note*), pengingat materi pertemuan lalu secara otomatis, dan manajemen tugas dalam satu pintu.

---

## Fitur Utama

* **App-First Split-Screen Authentication:** Alur masuk langsung menuju halaman Login/Register tanpa *landing page* panjang, dilengkapi ringkasan konsep produk di panel kiri untuk konteks portofolio.
* **Strip Ringkasan Semester & Kilas Balik Otomatis:** Menampilkan jumlah mata kuliah aktif, total pertemuan tercatat, dan tanggungan tugas, disertai kartu **Kilas Balik** di bagian teratas dashboard yang otomatis menampilkan ringkasan catatan terakhir begitu ruang catatan dibuka.
* **Katalog Mata Kuliah Berpenanda Binder:** Pengelompokan mata kuliah dengan 4 pilihan warna binder (*Biru Kobalt*, *Hijau Sage*, *Kuning Amber*, *Ungu Violet*) dan indikator progres pertemuan santai berbasis target semester (misalnya `04/14 pertemuan`) tanpa penalti jika terlewat.
* **Catat Cepat (*Micro-Note*) di Bawah 1 Menit:** Form modal ringkas dengan nomor pertemuan otomatis (`pertemuan terakhir + 1`), judul topik, maksimal 3 poin inti materi, indikator tingkat pemahaman (*Paham*, *Lumayan*, *Perlu Review*), serta saklar (*toggle*) tugas menyatu.
* **Pengingat Tugas Terintegrasi:** Tugas yang dicentang saat mencatat materi otomatis terkumpul di daftar pengingat dashboard dengan fitur centang selesai sekali klik dan riwayat *undo*.
* **Arsip Pertemuan & Tautan Publik *Read-Only*:** Halaman detail per mata kuliah dengan tombol catat langsung di tempat, serta tautan berbagi (`/share/{token}`) yang dapat diaktifkan atau dimatikan kapan saja agar teman sekelas dapat membaca rangkuman tanpa perlu login.

---

## Desain UI/UX & Arsitektur Sistem

### Pendekatan Visual (*Academic Minimalist*)
* **Palet Warna:** Latar belakang kertas abu-abu lembut (`#F3F4F6`), permukaan kartu putih bersih (`#FFFFFF`), garis batas tipis `1px solid #E4E4E7`, serta aksen utama **Biru Kobalt (`#1D4ED8`)** tanpa efek gradasi maupun bayangan berat yang mendistraksi fokus membaca.
* **Tipografi:** Memadukan **Plus Jakarta Sans** untuk keterbacaan materi kuliah dan **JetBrains Mono** untuk metadata terstruktur seperti kode pertemuan (`P01`), rasio progres (`02/14`), dan tanggal tenggat.

### Arsitektur Database & Lapisan Keamanan
* **Relasi Database (4 Tabel Utama):** `users`, `courses`, `notes` (menyimpan daftar poin inti dalam format JSON melalui Eloquent `$casts`), dan `tasks` yang terhubung langsung dengan catatan asalnya.
* **Proteksi Data & Privasi:**
  * **Pencegahan IDOR:** Validasi kepemilikan `user_id` pada setiap proses tampil, simpan, ubah, dan hapus data di *Controller*.
  * **Tautan Publik Acak:** Menggunakan token unik 32 karakter (`Str::random(32)`) untuk rute publik baca saja dan otomatis mengembalikan status `404` saat tautan dimatikan pemiliknya.
  * **Keamanan Bawaan Laravel:** *Bcrypt password hashing*, perlindungan *CSRF* pada seluruh form, sanitasi *XSS* otomatis melalui Blade, serta *rate limiting* pada percobaan login.

---

## Tech Stack

* **Backend:** PHP 8.2+, Laravel 11/12, Laravel Breeze
* **Frontend:** Blade Template, Tailwind CSS, Alpine.js
* **Database & Build Tools:** MySQL (Laragon), Vite, Git

---

## Cara Instalasi Lokal

1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/USERNAME-KAMU/tapak-gema.git](https://github.com/USERNAME-KAMU/tapak-gema.git)
   cd tapak-gema
   ```

2. **Pasang dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi dan buat *application key*:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Atur koneksi database MySQL di file `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_tapak_gema
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi database beserta data demo dan kompilasi aset:**
   ```bash
   php artisan migrate --seed
   npm run build
   ```

6. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

---

## Akun Demo Pengujian

Jika menjalankan perintah `--seed`, gunakan akun berikut untuk langsung melihat contoh katalog mata kuliah, catatan pertemuan, tugas aktif, dan tautan publik:

* **Email:** `demo@tapakgema.test`
* **Password:** `password123`
