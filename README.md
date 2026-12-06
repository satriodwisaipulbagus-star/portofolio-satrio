# Portfolio Satrio

Website portofolio pribadi Satrio Dwi Saipul Bagus (mahasiswa Teknik Informatika,
Universitas Teknokrat Indonesia), dibangun bertahap dari frontend statis hingga
aplikasi Laravel dengan database MySQL dan dashboard admin.

Versi ini adalah **Tahap 3**: data Skills, Projects, dan pesan kontak tersimpan di MySQL,
dikelola lewat dashboard admin yang dilindungi login.

## Tampilan (template baru)

Beranda mengikuti alur: Home (hero berlapis, animasi scroll) → About (foto interaktif, Education,
Experience, Skills) → Portfolio (judul raksasa, tab Projects/Certificates/Awards, carousel) →
Memories → Contact. Konten statis (Education, Experience, Certificates, Awards, foto Memories,
file CV) diubah di `config/portfolio.php`. Foto kenangan disimpan di `public/images/memories/`.
Animasi scroll memakai JavaScript biasa di `resources/js/app.js` (tanpa library tambahan).

## Teknologi

- PHP 8.2, Laravel 12 (Blade, Eloquent ORM, migration, seeder, middleware)
- MySQL / MariaDB
- Tailwind CSS 4 dan Vite
- JavaScript (tema gelap dan terang, menu mobile, animasi scroll)

## Fitur

- Halaman publik responsif dengan mode gelap dan terang (pilihan tersimpan di browser)
- Skills dan Projects dibaca dari database
- Formulir kontak tervalidasi yang menyimpan pesan ke database
- Login admin, logout, dan route admin dilindungi middleware `auth`
- Dashboard admin: ringkasan, CRUD Projects (unggah gambar, tautan Demo dan GitHub),
  CRUD Skills, dan pesan kontak (baca, tandai belum dibaca, hapus)
- Keamanan: validasi di server, perlindungan CSRF, password di-hash (bcrypt),
  pembatasan percobaan login dan kiriman formulir, validasi jenis dan ukuran gambar
- Tes otomatis (`php artisan test`)

## Kebutuhan

- PHP 8.2 atau lebih baru dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`
- Composer 2
- Node.js 20 atau lebih baru dan npm
- MySQL atau MariaDB (misalnya dari XAMPP)

## Cara menjalankan

Jalankan perintah dari folder proyek.

1. Pasang dependensi PHP:

```
   composer install
```

2. Salin pengaturan lingkungan dan buat kunci aplikasi:

```
   copy .env.example .env
   php artisan key:generate
```

3. Buat database kosong di MySQL, misalnya lewat phpMyAdmin:

```sql
   CREATE DATABASE portfolio_satrio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4. Buka `.env`, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
   Isi juga akun admin (password minimal 12 karakter):

```
   ADMIN_NAME="Nama Anda"
   ADMIN_EMAIL=email@contoh.com
   ADMIN_PASSWORD=password-yang-kuat
```

5. Buat tabel dan isi data awal (Skills, Projects, akun admin):

```
   php artisan migrate --seed
```

6. Hubungkan folder unggahan gambar:

```
   php artisan storage:link
```

7. Pasang dan bangun aset:

```
   npm install
   npm run build
```

8. Jalankan server:

```
   php artisan serve
```

Buka `http://127.0.0.1:8000`. Halaman admin ada di `http://127.0.0.1:8000/admin/login`.

## Akun admin

Akun dibuat dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` saat `php artisan migrate --seed`.
Password disimpan sebagai hash. Kredensial untuk penilaian disampaikan terpisah di laporan,
bukan di repositori.

## Menjalankan tes

```
php artisan test
```

Tes memakai database SQLite di memori, sehingga data MySQL tidak tersentuh.
`tests/TestCase.php` menghentikan tes jika database yang dipakai bukan database tes.

## Struktur singkat

```
app/Http/Controllers/        controller halaman publik, kontak, dan Admin/
app/Models/                  Project, Skill, ContactMessage, User
database/migrations/         struktur tabel
database/seeders/            data awal
resources/views/             layout, partials, sections, admin, errors
routes/web.php               seluruh route
tests/Feature/               tes otomatis
```

## Catatan

- Data Skills, Projects, dan persentase skill bawaan adalah **contoh** dan bisa diubah di dashboard.
- Foto proyek yang belum tersedia diganti gradasi bernomor secara otomatis.
- Untuk produksi: set `APP_ENV=production` dan `APP_DEBUG=false`, gunakan pengguna database
  khusus dengan password kuat (bukan `root`), dan jangan mengunggah file `.env`.