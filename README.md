# Cinépolis Indonesia — Aplikasi Manajemen Tiket Bioskop (Laravel 12)

Aplikasi manajemen loket & admin bioskop berbasis **Laravel 12**, **Bootstrap 4 (RuangAdmin)**, dan **MySQL / PostgreSQL**.

## Fitur Utama
- **Autentikasi & Keamanan Sesi:** Halaman Login WebGL Smoke tema Cinépolis (Dark/Light) & Logout dengan *anti-back-button history*.
- **Dashboard Analitik:** 4 kartu KPI duotone, grafik pendapatan 7 hari (Chart.js), okupansi jadwal per studio, dan daftar transaksi terbaru.
- **Kelola Data (11 Modul CRUD Penuh):** Bioskop, Studio (Regular, Macro XE, VIP/Luxe), Kursi (+ Generate Otomatis), Genre, Film (Galeri Poster + Lightbox HD), Harga Tiket, Jadwal Tayang, Metode Pembayaran, Promo (%), F&B / Concession, dan User.
- **Loket Booking 5-Step Wizard:** Pilih Film → Studio & Jam Tayang → Denah Kursi Interaktif (anti *double booking* + opsi VIP/Luxe) → Tambah F&B Opsional → Pembayaran & Cetak Struk QR Code.
- **Laporan Penjualan:** Filter periode, cabang bioskop, kelas studio, dan status pembayaran + cetak A4.

## Akun Login Default
| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin123` |
| Operator / Kasir | `operator` | `operator123` |

## Menjalankan Secara Lokal (Laragon / XAMPP)
1. Clone repository & install dependency:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
2. Buat database MySQL `project_pajriah` (atau import `database/project_pajriah.sql`), sesuaikan `.env`.
3. Jalankan migrasi & seeder (jika belum import SQL):
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```

## Deploy ke Vercel
Project ini sudah dilengkapi `Dockerfile.vercel` (PHP 8.3 + Apache + PostgreSQL/MySQL) dan dukungan otomatis `DATABASE_URL` untuk **Neon Postgres (Vercel Marketplace)**.