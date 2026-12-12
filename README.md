# 📝 TapakGema — Catatan Kuliah Minimalis & Anti-Mengekang

**TapakGema** adalah aplikasi web catatan kuliah berbasis Laravel yang dirancang khusus untuk mahasiswa dengan pendekatan **anti-mengekang** (*non-punitive*). Alih-alih membebani pengguna dengan sistem *streak* harian atau halaman kosong yang intimidatif, TapakGema berfokus pada kecepatan mencatat poin inti materi dalam waktu kurang dari 1 menit dan menyatukan pengingat tugas secara otomatis.

---

## 🎯 Latar Belakang & Filosofi Desain (UX)

Banyak aplikasi pencatat maupun *habit tracker* membuat mahasiswa merasa bersalah saat melewatkan satu hari karena indikator *streak* yang terputus. TapakGema hadir dengan tiga prinsip utama:

1. **Micro-Note di Bawah 1 Menit:** Mahasiswa cukup menuliskan judul topik, 2–3 poin inti materi, dan tingkat pemahaman (`Paham`, `Lumayan`, `Perlu Review`).
2. **Progress Santai Tanpa Hukuman:** Kemajuan kuliah dihitung berdasarkan rasio pertemuan (`X / 14 Pertemuan`), bukan konsistensi harian.
3. **Kilas Balik Otomatis:** Kartu sorotan lembut di bagian atas Dashboard menampilkan catatan pertemuan terakhir agar mahasiswa dapat mengingat materi sebelumnya tanpa harus membuka folder lama.

---

## ✨ Fitur Utama

- **Autentikasi Split-Screen Minimalis:** Halaman login modern dengan pembagian layar 50:50 yang bersih dan bebas distraksi.
- **Katalog Mata Kuliah:** Pengelompokan mata kuliah dengan label warna pastel lembut dan *progress bar* pertemuan.
- **Form Catat Cepat (Alpine.js):** Nomor pertemuan terisi otomatis melanjutkan catatan sebelumnya, dilengkapi pencegahan *double-submit*.
- **Pengingat Tugas Menyatu:** Saklar (*toggle*) tugas di dalam form catatan yang otomatis menambahkan tugas ke daftar pengingat Dashboard beserta fitur centang selesai dan *undo*.
- **Arsip Detail Mata Kuliah:** Melihat seluruh riwayat catatan pertemuan secara berurutan per mata kuliah.
- **Bagikan Link *Read-Only*:** Menghasilkan tautan publik dengan token acak 32 karakter (`/share/{token}`) yang dapat dibagikan ke teman kelas tanpa perlu login, lengkap dengan tombol salin cepat dan saklar matikan akses.

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8+, Laravel (Eloquent ORM, Blade, Breeze Auth)
- **Frontend:** Tailwind CSS, Alpine.js
- **Database:** MySQL
- **Development Environment:** Laragon, Vite, Git

---

## 🗄️ Arsitektur Database

Aplikasi menggunakan 4 tabel utama dengan relasi Eloquent:
- `users` — Data akun mahasiswa.
- `courses` — Katalog mata kuliah milik masing-masing user (*One-to-Many*).
- `notes` — Catatan *micro-note* per pertemuan dengan penyimpanan poin inti berformat JSON dan `share_token` (*One-to-Many* dari `courses`).
- `tasks` — Daftar tugas yang terhubung langsung ke catatan pertemuan asalnya (*One-to-One* dari `notes`).

---

## 🔒 Penerapan Keamanan Aplikasi

- **Pencegahan IDOR (*Insecure Direct Object Reference*):** Setiap akses ke detail mata kuliah, toggle tugas, maupun penghapusan catatan diverifikasi kepemilikannya (`user_id === auth()->id()`).
- **Privasi Link Publik:** Tautan berbagi menggunakan string acak 32 karakter (`Str::random(32)`) dan bersifat *opt-in* (nonaktif secara bawaan). Jika dimatikan, sistem langsung mengembalikan respons `404 Not Found`.
- **Proteksi Bawaan Laravel:** Hashing password menggunakan Bcrypt, token `@csrf` pada seluruh form, dan *auto-escaping* Blade (`{{ }}`) untuk mencegah serangan XSS.

---

## 🚀 Cara Menjalankan di Lokal

1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/USERNAME-KAMU/tapak-gema.git](https://github.com/USERNAME-KAMU/tapak-gema.git)
   cd tapak-gema
