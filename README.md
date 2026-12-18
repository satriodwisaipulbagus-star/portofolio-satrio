# Portofolio Web — Latihan 4a (Setup Laravel & MySQL)

| Identitas | Keterangan |
|:---|:---|
| Nama | Satrio Dwi Saipul Bagus |
| NPM | 24312117 |
| Kelas | [KELAS] |
| Branch | `Lat-4a_SetupLaravel` |

## Versi yang Dipakai dan Alasannya

| Komponen | Versi | Alasan |
|:---|:---|:---|
| PHP | 8.2.12 | Sudah terpasang di XAMPP laptop saya, termasuk rentang yang diizinkan (8.2–8.4), dan semua paket stabil di versi ini. |
| Laravel | 11.57.2 | Struktur lebih ramping (tanpa `Kernel.php`) dan mendukung `php artisan install:api` untuk RESTful API di latihan berikutnya. |
| Database | MariaDB (bawaan XAMPP) | Dipakai lewat driver `mysql`. Collation diset `utf8mb4_unicode_ci` karena MariaDB tidak mengenal `utf8mb4_0900_ai_ci` milik MySQL 8. |

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
# buat database portofolio_web, lalu isi DB_* di .env
php artisan migrate
php artisan serve
```

## Folder Penting Laravel

| Folder / File | Fungsi |
|:---|:---|
| `app/Models/` | Model, yaitu representasi tabel database (M di MVC). |
| `app/Http/Controllers/` | Controller, tempat logika pemrosesan request (C di MVC). |
| `resources/views/` | Template Blade untuk tampilan (V di MVC). |
| `routes/web.php` | Daftar rute halaman web. |
| `database/migrations/` | Skrip pembuatan tabel database. |
| `config/` | Konfigurasi aplikasi (database, mail, dan lain-lain). |
| `bootstrap/app.php` | Pusat konfigurasi aplikasi dan middleware di Laravel 11. |
| `public/` | Root server, berisi `index.php` sebagai pintu masuk aplikasi. |
| `.env` | Konfigurasi lingkungan (tidak di-upload ke GitHub). |

## Perintah Artisan yang Dipakai

| Perintah | Fungsi |
|:---|:---|
| `php artisan serve` | Menjalankan server pengembangan lokal. |
| `php artisan migrate` | Membuat tabel di database sesuai file migration. |
| `php artisan migrate:status` | Melihat status tiap migration (Ran atau Pending). |
| `php artisan migrate:fresh` | Menghapus semua tabel lalu migrasi ulang dari awal. |
| `php artisan config:clear` | Membersihkan cache konfigurasi setelah `.env` diubah. |
| `php artisan make:model` | Membuat file Model baru. |
| `php artisan make:controller` | Membuat file Controller baru. |
| `php artisan route:list` | Menampilkan semua rute yang terdaftar. |

## Screenshot

Halaman welcome dengan kartu identitas dan nama database aktif:

![Halaman welcome Laravel](docs/welcome.png)