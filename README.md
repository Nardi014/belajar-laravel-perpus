# E-Perpustakaan & Direktori Laboratorium (Laravel 13)

Proyek praktikum Pemrograman Web 2 menggunakan Laravel 13, MySQL (Laragon), dan DomPDF.

## Daftar Fitur per Pertemuan
- **Pertemuan 13 (MVC & Routing):** Direktori Laboratorium (`/laboratorium`, filter status, detail).
- **Pertemuan 14 (Auth & Role):** Register, Login, Logout, dan Middleware Role Pustakawan/Anggota (`/perpus/login`).
- **Pertemuan 15 (RESTful API):** Endpoint CRUD JSON (`/api/buku`) dan Web Client Fetch API (`/perpus/katalog-api`).
- **Pertemuan 16 (Error Handling & Testing):** Try-Catch, Logging, Custom 404, Debug `dd()`, dan Automated Testing (`PerpusTest`).
- **Pertemuan 17 (Laporan & Export):** Filter stok, Preview/Download PDF, Export CSV, dan Cetak Langsung (`/perpus/laporan`).
- **Pertemuan 18 (Git & GitHub):** Version control, branching, merging, dan publikasi repositori.
- **Pertemuan 19 (Keamanan Web):** Mitigasi XSS, SQL Injection, CSRF, dan Mass Assignment.

## Cara Instalasi Lokal
1. Clone repositori: `git clone <url-repo-github>`
2. Masuk folder proyek dan instal dependensi: `composer install`
3. Salin `.env.example` menjadi `.env`, atur koneksi database `belajar_laravel`, lalu jalankan `php artisan key:generate`
4. Jalankan migrasi: `php artisan migrate`
5. Jalankan server lokal: `php artisan serve`