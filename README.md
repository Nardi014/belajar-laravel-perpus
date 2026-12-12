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

# Sistem E-Perpustakaan & Praktikum Pemrograman Web 2 (Laravel)

Repositori ini berisi proyek aplikasi **E-Perpustakaan** beserta rangkaian **Latihan Praktikum Pertemuan 13 sampai 19** menggunakan framework Laravel, MySQL (Eloquent ORM), dan Blade Templating.

## Teknologi yang Digunakan

- PHP & Laravel
- MySQL & Eloquent ORM
- Blade Templating
- RESTful API & Fetch API
- Barryvdh Laravel DomPDF (Export PDF)
- PHPUnit / Artisan Feature Testing

## Fitur Utama Proyek E-Perpustakaan

| Modul | Fitur | URL Pengujian |
| :--- | :--- | :--- |
| Pertemuan 13 | Manajemen Laboratorium | `/laboratorium` |
| Pertemuan 14 | Autentikasi (Register, Login, Dashboard & Logout) | `/perpus/register`, `/perpus/login`, `/perpus/dashboard` |
| Pertemuan 15 | Katalog Buku berbasis Web Client & RESTful API | `/perpus/katalog-api` |
| Pertemuan 16 | Cek Peminjaman Buku (Error Handling & Automated Testing) | `/perpus/cek-pinjam/{kode}` |
| Pertemuan 17 | Laporan Perpustakaan (Preview/Download PDF & Export Excel) | `/perpus/laporan` |

## Daftar Latihan Pertemuan 14 - 19

| Pertemuan | Materi Latihan | URL / Perintah Pengujian |
| :--- | :--- | :--- |
| Pertemuan 14 | Portal Akademik Multi-Role (Admin & Mahasiswa) | `/register`, `/login`, `/dashboard`, `/panel-admin`, `/krs-mahasiswa` |
| Pertemuan 15 | RESTful API Data Mahasiswa & Web Client | `/api/mahasiswa`, `/client-mahasiswa` |
| Pertemuan 16 | Kalkulator IP Mahasiswa (Try-Catch, Debug, Custom 404 & Test) | `/uji-nilai` |
| Pertemuan 17 | Laporan Kas Himpunan Mahasiswa (Filter, PDF, CSV & Print) | `/laporan` |
| Pertemuan 18 | Alur Kerja Git (Branch `fitur-kontak`, Merge ke `main` & Push) | `/kontak` |
| Pertemuan 19 | Laboratorium Keamanan Web (Anti-SQL Injection & Anti-XSS) | `/lab-keamanan` |

## Cara Menjalankan Proyek

1. Salin file konfigurasi `.env.example` menjadi `.env` lalu sesuaikan koneksi database MySQL.
2. Instal dependensi proyek dengan perintah `composer install`.
3. Generate application key dengan perintah `php artisan key:generate`.
4. Jalankan migrasi database dengan perintah `php artisan migrate`.
5. Jalankan server lokal dengan perintah `php artisan serve`.
6. Jalankan seluruh pengujian otomatis dengan perintah `php artisan test`