# Portofolio Web - Latihan 6 (Integrasi Frontend & Backend dengan Fetch API)

| Identitas | Keterangan |
|:---|:---|
| Nama | Satrio Dwi Saipul Bagus |
| NPM | 24312117 |
| Kelas | IF 24 CX |
| Branch | `Lat-6_FetchIntegrasi` |

## Versi yang Dipakai dan Alasannya

| Komponen | Versi | Alasan |
|:---|:---|:---|
| PHP | 8.2.12 | Sudah terpasang di XAMPP laptop saya dan termasuk rentang yang diizinkan (8.2-8.4). |
| Laravel | 11.57.2 | Struktur lebih ramping (tanpa `Kernel.php`) dan mendukung `php artisan install:api` untuk RESTful API di latihan berikutnya. |
| Database | MariaDB (bawaan XAMPP) | Dipakai lewat driver `mysql`. Collation diset `utf8mb4_unicode_ci` karena MariaDB tidak mengenal `utf8mb4_0900_ai_ci` milik MySQL 8. |

## Cara Menjalankan

Tidak perlu `npm`: CSS Tailwind sudah dikompilasi dan ikut di repository (`public/css/portfolio.css`).

```bash
composer install
cp .env.example .env              # sudah berisi konfigurasi MySQL (XAMPP)
php artisan key:generate
# nyalakan MySQL, lalu buat database kosong bernama portofolio_web
php artisan migrate:fresh --seed  # mengisi 12 skill, 3 proyek, 2 sertifikat, dst.
php artisan serve
```

Buka `http://127.0.0.1:8000` untuk halaman portofolio, dan `http://127.0.0.1:8000/welcome` untuk halaman welcome (kartu identitas dan panel API dari latihan sebelumnya).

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
| `php artisan config:publish cors` | Membuat berkas `config/cors.php` (tidak ada secara bawaan di Laravel 11). |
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

## Integrasi Frontend dan Backend (Latihan 6)

Halaman portofolio dari Latihan 3 dipindahkan ke Laravel sebagai view Blade, lalu bagian yang tadinya statis kini diambil dari database lewat API.

| Bagian halaman | Sumber data | Fungsi di `public/js/portfolio.js` |
|:---|:---|:---|
| Skills (dikelompokkan per kategori, dengan badge level) | `GET /api/portfolio/skills` | `loadSkills()` |
| Projects (kartu, tag teknologi, tautan) | `GET /api/portfolio/projects?per_page=20` | `loadProjects()` |
| Certificates | `GET /api/portfolio/certificates` | `loadCertificates()` |
| Formulir kontak | `POST /api/portfolio/messages` | submit handler `contact-form` |
| Statistik GitHub | `GET https://api.github.com/users/satriodwisaipulbagus-star` | `loadGitHubStats()` |

### Berkas yang terlibat

| Berkas | Fungsi |
|:---|:---|
| `resources/views/portofolio.blade.php` | Halaman portofolio (Latihan 3) dengan kontainer dinamis |
| `public/js/portfolio.js` | Seluruh logika fetch, render DOM, skeleton, dan formulir |
| `public/assets/js/app.js` | Animasi dan interaksi dari Latihan 3 (menu, tema, tab); handler formulir `mailto` dihapus |
| `resources/css/portfolio.css` | Sumber Tailwind CSS v4 |
| `public/css/portfolio.css` | Hasil kompilasi Tailwind (sudah di-commit) |
| `routes/web.php` | `/` menampilkan portofolio, `/welcome` menampilkan welcome bawaan |
| `config/cors.php` | Daftar origin yang boleh mengakses `api/*` (dibuat dengan `php artisan config:publish cors`) |

Kalau class Tailwind di Blade atau JS diubah, kompilasi ulang CSS-nya:

```bash
npm install -D @tailwindcss/cli tailwindcss
npx @tailwindcss/cli -i resources/css/portfolio.css -o public/css/portfolio.css --minify
```

### Pemetaan field API ke tampilan

| Tampilan | Field JSON |
|:---|:---|
| Skill | `name`, `category`, `level` |
| Proyek | `title`, `summary`, `thumbnail_url`, `demo_url`, `repo_url`, `skills[].name` |
| Sertifikat | `title`, `issuer`, `issued_date_readable`, `credential_url` |
| Formulir | `sender_name`, `sender_email`, `subject`, `body` |

### Penanganan state

- **Loading:** kartu skeleton (`animate-pulse`) tampil selama data diambil.
- **Empty state:** pesan ramah muncul kalau tabel di database masih kosong atau pencarian tidak menemukan hasil.
- **Error state:** kalau server mati, muncul pesan galat dengan tombol "Coba lagi".
- **Formulir:** tombol terkunci dengan spinner saat mengirim. Status `201` menampilkan toast hijau dan mengosongkan formulir. Status `422` menampilkan pesan error tepat di bawah field yang salah. Status `429` menampilkan pesan agar menunggu 1 menit.
- **Pencarian proyek:** memfilter judul, ringkasan, deskripsi, dan teknologi di sisi klien dengan debounce 350 ms.
- **Keamanan tampilan:** semua data dari database di-escape sebelum masuk `innerHTML`, dan hanya tautan `http(s)` atau path lokal yang diterima.
- **CORS:** diatur di `config/cors.php`, hanya mengizinkan `127.0.0.1` dan `localhost` pada port 8000 dan 5173. Halaman ini dilayani dari origin yang sama dengan API, jadi tidak membutuhkan izin CORS. Pengaturan ini disiapkan untuk frontend yang berjalan di port lain, misalnya Vite di port 5173. Di production, daftar origin harus diganti dengan domain frontend yang sebenarnya.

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

### Integrasi Fetch API (Latihan 6)

**Halaman portofolio dengan data dari database**

![Halaman portofolio](docs/fetch-halaman.png)

**Loading skeleton saat data diambil (Network throttling)**

![Skeleton loading](docs/fetch-skeleton.png)

**Validasi 422 tampil inline di bawah field**

![Validasi 422 inline](docs/fetch-422.png)

**Pengiriman sukses (201) dengan toast notifikasi**

![Toast sukses 201](docs/fetch-201.png)
