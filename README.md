# Portofolio Web - Latihan 4b (Migration, Model & Seeder)

| Identitas | Keterangan |
|:---|:---|
| Nama | Satrio Dwi Saipul Bagus |
| NPM | 24312117 |
| Kelas | IF 24 CX |
| Branch | `Lat-4b_DatabaseModel` |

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

## Screenshot

**Halaman welcome (dari Latihan 4a)**

![Halaman welcome Laravel](docs/welcome.png)

**Tabel di phpMyAdmin**

![Daftar tabel database](docs/db-tables.png)

**Isi data tabel**

![Isi data tabel](docs/db-data.png)

**Uji relasi many-to-many di Tinker**

![Hasil Tinker](docs/tinker.png)
