# Portofolio Web - Latihan 5b (RESTful API - POST & Validasi)

| Identitas | Keterangan |
|:---|:---|
| Nama | Satrio Dwi Saipul Bagus |
| NPM | 24312117 |
| Kelas | IF 24 CX |
| Branch | `Lat-5b_RestAPI_POST` |

## Versi yang Dipakai dan Alasannya

| Komponen | Versi | Alasan |
|:---|:---|:---|
| PHP | 8.2.12 | Sudah terpasang di XAMPP laptop saya dan termasuk rentang yang diizinkan (8.2-8.4). |
| Laravel | 11.57.2 | Struktur lebih ramping (tanpa `Kernel.php`) dan mendukung `php artisan install:api` untuk RESTful API di latihan berikutnya. |
| Database | MariaDB (bawaan XAMPP) | Dipakai lewat driver `mysql`. Collation diset `utf8mb4_unicode_ci` karena MariaDB tidak mengenal `utf8mb4_0900_ai_ci` milik MySQL 8. |

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
# buat database portofolio_web, lalu isi DB_* dan DB_COLLATION=utf8mb4_unicode_ci di .env
php artisan migrate:fresh --seed
php artisan serve
```

## Skema Database (ERD)

```mermaid
erDiagram
    projects ||--o{ project_skill : "punya"
    skills   ||--o{ project_skill : "dipakai di"

    profiles {
        bigint id PK
        string full_name
        string headline
        text bio
        string email
    }
    skills {
        bigint id PK
        string name
        enum category
        enum level
    }
    projects {
        bigint id PK
        string title
        string slug UK
        string summary
        text description
        boolean is_featured
    }
    project_skill {
        bigint id PK
        bigint project_id FK
        bigint skill_id FK
    }
    experiences {
        bigint id PK
        string title
        string organization
        enum type
        date start_date
        date end_date
    }
    certificates {
        bigint id PK
        string title
        string issuer
        date issued_date
    }
    messages {
        bigint id PK
        string sender_name
        string sender_email
        string subject
        text body
        boolean is_read
    }
```

| Tabel | Fungsi | Catatan |
|:---|:---|:---|
| `profiles` | Identitas, bio, dan tautan sosial pemilik portofolio | Satu baris |
| `skills` | Daftar keahlian | `category` berupa enum: Frontend, Backend, Database, Tools |
| `projects` | Karya yang ditampilkan di kartu proyek | `slug` bersifat UNIQUE |
| `project_skill` | Tabel pivot relasi many-to-many proyek dan skill | Dua foreign key dengan `cascadeOnDelete`, serta unique gabungan `project_id` + `skill_id` |
| `experiences` | Pendidikan, organisasi, magang, dan kerja | Dipakai untuk timeline |
| `certificates` | Sertifikat dan penghargaan | |
| `messages` | Pesan dari formulir kontak | `is_read` bernilai false secara default |

## Model dan Relasi

| Model | Proteksi | Relasi |
|:---|:---|:---|
| `Project` | `$guarded = ['id']` | `skills()` belongsToMany Skill (pivot `project_skill`) |
| `Skill` | `$guarded = ['id']` | `projects()` belongsToMany Project (pivot `project_skill`) |
| `Profile`, `Experience`, `Certificate` | `$guarded = ['id']` | - |
| `Message` | `$fillable` (whitelist) | - Memakai whitelist karena menerima input dari pengunjung |

## Seeder

`PortfolioSeeder` mengisi data asli dari portofolio Latihan 3. Seeder memakai `updateOrCreate` dan `sync`, sehingga aman dijalankan berulang tanpa menggandakan data.

```bash
php artisan migrate:fresh --seed        # ulang dari nol dan isi data
php artisan db:seed --class=PortfolioSeeder   # isi ulang tanpa menghapus tabel
```

## Perintah Artisan yang Dipakai

| Perintah | Fungsi |
|:---|:---|
| `php artisan migrate:fresh --seed` | Menghapus semua tabel, migrasi ulang, lalu mengisi data seeder. |
| `php artisan migrate:status` | Melihat status tiap migration (Ran atau Pending). |
| `php artisan make:model NamaModel -m` | Membuat Model sekaligus file Migration. |
| `php artisan make:seeder NamaSeeder` | Membuat file Seeder baru. |
| `php artisan db:seed` | Menjalankan seeder tanpa migrasi ulang. |
| `php artisan tinker` | Mencoba query dan relasi Eloquent secara interaktif. |
| `php artisan config:clear` | Membersihkan cache konfigurasi setelah `.env` diubah. |
| `php artisan serve` | Menjalankan server pengembangan lokal. |
| `php artisan install:api` | Mengaktifkan routing API di Laravel 11 (membuat `routes/api.php`, memasang Sanctum). |
| `php artisan make:controller Api/PortfolioController --api` | Membuat controller API di subfolder `Api/`. |
| `php artisan route:list --path=api/portfolio` | Melihat daftar rute API portofolio. |
| `php artisan route:clear` | Membersihkan cache rute setelah `routes/api.php` diubah. |
| `php artisan make:request StoreMessageRequest` | Membuat kelas Form Request untuk validasi. |

## RESTful API (Latihan 5a)

Semua endpoint bersifat read-only (GET), tanpa autentikasi, dan mengembalikan JSON dengan amplop yang sama: `status`, `message`, dan `data`.

| Method | Endpoint | Fungsi |
|:---|:---|:---|
| GET | `/api/portfolio/profile` | Profil pemilik portofolio |
| GET | `/api/portfolio/skills` | Daftar skill (diurutkan per kategori) |
| GET | `/api/portfolio/projects` | Daftar proyek beserta skill-nya |
| GET | `/api/portfolio/projects/{slug}` | Detail satu proyek; `404` jika slug tidak ada |
| GET | `/api/portfolio/experiences` | Riwayat pendidikan dan pengalaman |
| GET | `/api/portfolio/certificates` | Daftar sertifikat |
| POST | `/api/portfolio/messages` | Mengirim pesan dari formulir kontak (Latihan 5b) |

Endpoint `/projects` juga mendukung query parameter opsional: `?featured=true`, `?search=laravel`, `?sort=latest|oldest|title`, dan `?page=1&per_page=6`.

Contoh respons `GET /api/portfolio/profile`:

```json
{
  "status": "success",
  "message": "Data profil berhasil diambil.",
  "data": {
    "id": 1,
    "name": "Satrio Dwi Saipul Bagus",
    "title": "Mahasiswa Teknik Informatika | Web Developer",
    "email": "satriodwisaipulbagus@gmail.com"
  }
}
```

Nama field di JSON (`name`, `title`, `avatar_url`, `repo_url`, `icon_class`) sengaja dipetakan dari kolom database (`full_name`, `headline`, `photo_url`, `github_url`, `icon`), sehingga struktur tabel bisa berubah tanpa merusak frontend.

### Perbedaan Routing API: Laravel 10 vs Laravel 11

- **Laravel 10:** `routes/api.php` sudah tersedia sejak instalasi dan terdaftar lewat `app/Http/Kernel.php` dan `RouteServiceProvider`, jadi tidak perlu langkah tambahan.
- **Laravel 11 (yang saya pakai):** skeleton dibuat ramping sehingga `routes/api.php` tidak ada. File itu dibuat dengan `php artisan install:api`, yang juga menambahkan baris `api:` di `bootstrap/app.php`, memasang Laravel Sanctum, dan membuat tabel `personal_access_tokens`.

### N+1 Query Problem

N+1 terjadi ketika aplikasi mengambil N data induk dengan 1 query, lalu menjalankan 1 query lagi untuk setiap data induk itu guna mengambil relasinya. Misalnya 3 proyek tanpa `with()` menghasilkan 1 + 3 = 4 query, dan 100 proyek menghasilkan 101 query, sehingga API makin lambat seiring bertambahnya data.

Solusinya adalah eager loading: `Project::with('skills')->get()`. Eloquent hanya menjalankan 2 query (satu untuk proyek, satu untuk semua skill dari proyek-proyek itu), berapa pun jumlah proyeknya. Eager loading dipakai di `projects()` dan `projectDetail()`.

## Endpoint POST: Kirim Pesan (Latihan 5b)

`POST /api/portfolio/messages` menerima pesan dari formulir kontak dan menyimpannya ke tabel `messages`.

Contoh payload:

```json
{
  "sender_name": "Budi Santoso",
  "sender_email": "budi.santoso@gmail.com",
  "subject": "Tawaran Wawancara Kerja Web Developer",
  "body": "Halo, kami telah mereview website portofolio Anda dan tertarik untuk berdiskusi."
}
```

### Aturan validasi (`StoreMessageRequest`)

| Field | Aturan |
|:---|:---|
| `sender_name` | wajib, teks, 3 sampai 100 karakter |
| `sender_email` | wajib, format email valid (`email:rfc,dns`), maksimal 255 karakter |
| `subject` | wajib, teks, 3 sampai 150 karakter |
| `body` | wajib, teks, 10 sampai 2000 karakter |

Pesan kesalahan ditulis dalam Bahasa Indonesia, dan respons gagal selalu berupa JSON walaupun klien lupa mengirim header `Accept: application/json`.

### Kode status HTTP yang dipakai

| Status | Kapan |
|:---|:---|
| `201 Created` | Pesan berhasil disimpan (ada resource baru di database) |
| `422 Unprocessable Entity` | JSON benar, tetapi isinya melanggar aturan validasi |
| `429 Too Many Requests` | Lebih dari 5 request per menit dari satu IP (`throttle:5,1`) |

### Keamanan

- **Form Request:** validasi dipisahkan dari controller, sehingga method `storeMessage()` hanya dijalankan kalau data sudah lolos validasi.
- **`validated()` bukan `all()`:** hanya empat field resmi yang diambil. Field yang disusupkan klien, seperti `is_read` atau `role`, dibuang.
- **`$fillable` di model `Message`:** hanya empat kolom yang boleh diisi massal. `is_read` sengaja tidak dimasukkan, jadi pengunjung tidak bisa menandai pesannya sendiri sebagai sudah dibaca.
- **Anti-XSS:** `strip_tags()` menghapus tag HTML sebelum disimpan, agar skrip berbahaya tidak tereksekusi saat admin membuka pesan nanti.
- **Rate limiting:** `throttle:5,1` membatasi spam dari satu alamat IP.

## Screenshot

**Halaman welcome (dari Latihan 4a)**

![Halaman welcome Laravel](docs/welcome.png)

**Tabel di phpMyAdmin**

![Daftar tabel database](docs/db-tables.png)

**Isi data tabel**

![Isi data tabel](docs/db-data.png)

**Uji relasi many-to-many di Tinker**

![Hasil Tinker](docs/tinker.png)

### Pengujian API (Latihan 5a)

**Panel status API di halaman welcome**

![Panel API di halaman welcome](docs/api-welcome.png)

**GET /api/portfolio/profile (200 OK)**

![Endpoint profile](docs/api-profile.png)

**GET /api/portfolio/skills (200 OK)**

![Endpoint skills](docs/api-skills.png)

**GET /api/portfolio/projects (200 OK)**

![Endpoint projects](docs/api-projects.png)

**GET /api/portfolio/experiences (200 OK)**

![Endpoint experiences](docs/api-experiences.png)

**GET /api/portfolio/certificates (200 OK)**

![Endpoint certificates](docs/api-certificates.png)

**GET /api/portfolio/projects/slug-tidak-ada (404 Not Found)**

![Endpoint 404](docs/api-404.png)

### Pengujian POST (Latihan 5b)

**POST dengan data tidak valid (422 Unprocessable Entity)**

![POST 422](docs/api-post-422.png)

**POST dengan data valid (201 Created)**

![POST 201](docs/api-post-201.png)

**Data pesan tersimpan di tabel `messages`**

![Tabel messages](docs/db-messages.png)
