# 🌟 KATALOKA — Platform Suara & Aspirasi Kampus Berbasis AI

> **Kataloka** adalah platform web modern untuk menjembatani mahasiswa dan manajemen kampus dalam menyampaikan serta menindaklanjuti aspirasi, keluhan fasilitas, dan kritik yang membangun secara transparan, cerdas, dan responsif.

---

## 📖 Tentang Aplikasi

Kataloka dirancang untuk mempermudah ekosistem kampus dalam menciptakan lingkungan belajar yang lebih baik. Platform ini menyelesaikan permasalahan lambatnya penanganan birokrasi tradisional melalui integrasi **Analisis AI Otomatis**, **Papan Aspirasi Terbuka**, **Linimasa Penanganan 3 Tahap Real-Time**, serta **Kuesioner/Survei Evaluasi Pembelajaran**.

Desain antarmuka Kataloka mengusung estetika visual modern yang terinspirasi dari gaya *Moonli* (palet warna hitam pekat, aksen *neon lime* `#B5F938`, latar *clean slate* `#F7F8F5`, tipografi Syne & Space Grotesk) dengan performa perpindahan halaman **Single Page Application (SPA)** yang instan berkat Laravel Livewire v4.

---

## ✨ Fitur-Fitur Utama

### 🎓 1. Untuk Mahasiswa (Pengguna Umum)
- **Tulis Aspirasi Baru & Ekstraksi AI:**
  - Mahasiswa dapat mengirim keluhan, ide perbaikan, atau aspirasi ke berbagai kategori (Fasilitas, Akademik, Administrasi, Kebersihan, Keamanan, Kegiatan).
  - **Analisis AI Cerdas:** AI secara otomatis mengekstrak inti permasalahan menjadi rangkuman singkat serta mendeteksi level urgensi (*Normal*, *High*, atau *Urgent*).
  - **Lampiran Foto Bukti Kerusakan (Opsional):** Dilengkapi fitur unggah foto bukti dengan pratinjau langsung sebelum dikirim.
  - **Mode Anonim:** Pilihan untuk menyembunyikan identitas pelapor demi keamanan dan kenyamanan privasi mahasiswa.
  - **Opsi Privasi Aspirasi (Mode Privat):** Mahasiswa dapat memilih untuk tidak menampilkan aspirasinya di papan publik—aduan privat hanya dapat dilihat oleh pelapor dan administrator kampus (cocok untuk laporan sensitif atau pribadi).
- **Papan Aspirasi Publik & Komunitas:**
  - Telusuri aspirasi mahasiswa lain secara transparan.
  - Filter interaktif berdasarkan kategori, status penyelesaian, pencarian live kata kunci, dan pengurutan (Terbaru, Terpopuler, Paling Mendesak).
  - Navigasi paginasi dengan nomor halaman yang rapi.
- **Dukungan Aspirasi (Upvote):**
  - Berikan upvote pada aspirasi publik untuk menunjukkan dukungan dan membantu menarik perhatian pihak kampus.
- **Linimasa Progres Penanganan:**
  - Pantau status tindak lanjut aduan melalui 3 tahap visual: *1. Terkirim* ➔ *2. Sedang Diproses* ➔ *3. Tuntas/Selesai*.
- **Kuesioner / Survei Mahasiswa:**
  - Mahasiswa yang telah login dapat berpartisipasi mengisi survei evaluasi mutu pembelajaran dan kualitas perkuliahan yang diterbitkan kampus.

---

### 🛡️ 2. Untuk Administrator Kampus
- **Dashboard Analitik & Grafik Visual:**
  - Ringkasan metrik: Total Aspirasi, Tiket Menunggu, Sedang Diproses, Tuntas, dan Masukan Berstatus Mendesak.
  - Grafik distribusi kategori aduan dan status penanganan interaktif menggunakan Chart.js.
  - Pemantauan cepat tiket-tiket prioritas tinggi (*Urgent Feedbacks*).
- **Manajemen Aspirasi & Tanggapan Resmi:**
  - Admin dapat memperbarui status tiket (*Pending*, *Sedang Diproses*, *Tuntas*, atau *Ditolak*).
  - Mengirimkan tanggapan resmi dari pihak kampus; tanggapan dapat dilihat publik jika aspirasinya bersifat publik, atau hanya pelapor dan admin jika privat.
  - Fitur **Tindakan Massal (Bulk Actions):** Ubah status banyak aspirasi sekaligus dengan satu kali klik.
  - Fitur **Cetak Laporan:** Membuka dialog cetak browser; pengguna dapat memilih simpan sebagai PDF jika browser mendukungnya.
- **Pusat Manajemen Survei:**
  - Membuat survei berkala (skala 1–5 kepuasan belajar, pilihan ganda, dan kotak saran).
  - Mengaktifkan/menonaktifkan survei kapan saja.
  - **Privasi Hasil Survei:** Skor rata-rata hanya ditampilkan kepada administrator. Jumlah partisipan ditampilkan pada halaman survei untuk semua pengunjung.

---

## ⚡ Teknologi yang Digunakan

| Komponen | Teknologi |
| :--- | :--- |
| **Framework Backend** | [Laravel 13](https://laravel.com) (PHP 8.3+) |
| **Fullstack Reactive UI** | [Livewire v4](https://livewire.laravel.com) (SPA Mode dengan `wire:navigate`) |
| **Styling & Design System**| [Tailwind CSS v4](https://tailwindcss.com) + Moonli Theme (`#B5F938`, Black, Clean Canvas) |
| **Database** | SQLite (bawaan) atau MySQL |
| **Visualisasi Data** | [Chart.js](https://www.chartjs.org) |
| **AI Integration** | `AiFeedbackService` (Analisis teks otomatis, ekstraksi poin inti, dan deteksi urgensi) |
| **Bundler Aset** | [Vite](https://vitejs.dev) |

---

## 🚀 Panduan Instalasi & Menjalankan Proyek

### 1. Kebutuhan Sistem
- PHP >= 8.3
- Composer
- Node.js & NPM
- Ekstensi PHP PDO SQLite untuk konfigurasi bawaan, atau MySQL / MariaDB jika memilih database tersebut

### 2. Langkah Instalasi

1. **Clone repository ini:**
   ```bash
   git clone https://github.com/ahmadinumair/final-project-kataloka-aspirasi-kampus-AhmadinUmair-260558302015.git Kataloka
   cd Kataloka
   ```

2. **Pasang dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment:**
   Salin file `.env.example` menjadi `.env` lalu sesuaikan konfigurasi database:
   ```bash
   cp .env.example .env
   php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
   php artisan key:generate
   ```
   `.env.example` menggunakan SQLite secara bawaan. Perintah di atas membuat file database jika belum tersedia. Jika ingin menggunakan MySQL/MariaDB, ubah pengaturan database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kataloka
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Antarmuka menggunakan locale Indonesia (`APP_LOCALE=id`). Zona waktu tetap `UTC` secara bawaan; jangan mengubah `APP_TIMEZONE` pada database production yang sudah berisi data sebelum memastikan konvensi zona waktu timestamp yang tersimpan.
   Analisis aspirasi tetap berjalan dengan NLP lokal tanpa konfigurasi tambahan. Untuk mengaktifkan analisis melalui Google Gemini, isi API key pada `.env`:
   ```env
   GEMINI_API_KEY=isi_api_key_anda
   ```

4. **Migrasi Database & Seeding Data Awal:**
   ```bash
   php artisan migrate --seed
   ```
   Seeder hanya membuat akun dan konten demo pada lingkungan `local` atau `testing`. Untuk production, atur `APP_ENV=production`, `APP_DEBUG=false`, serta `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` dengan kredensial unik sebelum menjalankan `php artisan db:seed --force`; data demo baru tidak akan dibuat. Jangan gunakan database pengembangan yang sudah berisi akun atau data demo sebagai database production.

   Setelah deploy, uji halaman publik sebagai tamu—terutama `/feedbacks?tab=invalid`—dan pastikan hanya aspirasi publik yang tampil. Middleware aplikasi menambahkan CSP dengan nonce per-request dan mode CSP-safe Livewire, header `nosniff`, perlindungan framing, kebijakan referrer/permissions, serta HSTS ketika Laravel mengenali request sebagai HTTPS. Jika TLS berakhir di proxy Hostdata, konfigurasi hanya proxy dan header forwarded yang didokumentasikan Hostdata; alternatifnya, atur HSTS di web server. Di Hostdata, nonaktifkan `expose_php` dan sembunyikan versi Apache jika pengaturan tersebut tersedia. Verifikasi header aktual dengan `curl -I https://domain-anda`.

5. **Hubungkan Symlink Storage (opsional untuk file pada disk publik):**
   ```bash
   php artisan storage:link
   ```
   Foto bukti aduan disimpan pada disk privat dan disajikan melalui route berizin; foto tersebut tidak memerlukan symlink publik.

6. **Kompilasi Aset Frontend:**
   ```bash
   npm run build
   # Atau untuk mode development:
   npm run dev
   ```

7. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di browser pada: `http://127.0.0.1:8000`

---

## 🔑 Akun Bawaan (Default Credentials)

Setelah menjalankan `php artisan db:seed` di lingkungan lokal, akun berikut dapat digunakan untuk mencoba aplikasi:

| Peran (Role) | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator (lokal saja)** | `admin@kataloka.test` | `AdminKataloka123!` | Akun demo untuk pengembangan lokal. Ganti kredensial sebelum aplikasi digunakan di lingkungan nyata. |
| **Mahasiswa** | Dapat mendaftar langsung melalui menu **Daftar** di halaman awal menggunakan alamat email yang valid. |

---

## 🧪 Pengujian (Testing)

Pengujian yang tersedia mencakup halaman dan autentikasi, proteksi peran, pengelolaan aspirasi, analisis urgensi, serta survei:

```bash
php artisan test
```

---

<p align="center">
  Dibuat dengan ❤️ untuk kemajuan lingkungan kampus yang transparan dan kolaboratif.
</p>
