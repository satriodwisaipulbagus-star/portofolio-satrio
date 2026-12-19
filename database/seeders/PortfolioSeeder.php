<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    /**
     * Seeder ini aman dijalankan berulang (idempotent):
     * memakai updateOrCreate dan sync, sehingga tidak menggandakan data
     * dan tidak bentrok dengan kolom slug yang unik.
     */
    public function run(): void
    {
        $repo = 'https://github.com/satriodwisaipulbagus-star/portofolio-satrio';

        // 1. Profil
        Profile::updateOrCreate(
            ['email' => 'satriodwisaipulbagus@gmail.com'],
            [
                'full_name'     => 'Satrio Dwi Saipul Bagus',
                'headline'      => 'Mahasiswa Teknik Informatika | Web Developer',
                'bio'           => 'Mahasiswa Teknik Informatika di Universitas Teknokrat Indonesia yang tertarik pada Web Development dan Data Analysis. Saya senang membangun tampilan web yang rapi, responsif, dan mudah digunakan.',
                'photo_url'     => 'assets/images/profile.png',
                'cv_url'        => '/cv/satrio-cv-draft.pdf',
                'phone'         => null,
                'location'      => 'Bandar Lampung, Indonesia',
                'github_url'    => 'https://github.com/satriodwisaipulbagus-star',
                'linkedin_url'  => null,
                'instagram_url' => null,
            ]
        );

        // 2. Skills
        $skillData = [
            ['HTML5',         'Frontend', 'Intermediate', 'html5'],
            ['CSS3',          'Frontend', 'Intermediate', 'css3'],
            ['Tailwind CSS',  'Frontend', 'Intermediate', 'tailwindcss'],
            ['JavaScript',    'Frontend', 'Beginner',     'javascript'],
            ['PHP',           'Backend',  'Beginner',     'php'],
            ['Laravel',       'Backend',  'Beginner',     'laravel'],
            ['Python',        'Backend',  'Beginner',     'python'],
            ['MySQL',         'Database', 'Beginner',     'mysql'],
            ['Git & GitHub',  'Tools',    'Intermediate', 'github'],
            ['VS Code',       'Tools',    'Intermediate', 'vscode'],
            ['XAMPP',         'Tools',    'Beginner',     'xampp'],
            ['Excel',         'Tools',    'Beginner',     'excel'],
        ];

        $skills = [];
        foreach ($skillData as [$name, $category, $level, $icon]) {
            $skills[$name] = Skill::updateOrCreate(
                ['name' => $name],
                ['category' => $category, 'level' => $level, 'icon' => $icon]
            );
        }

        // 3. Projects + relasi many-to-many ke skills
        $projects = [
            [
                'title'         => 'Website Portofolio Pribadi',
                'summary'       => 'Website portofolio responsif dengan mode gelap dan terang, dibangun bertahap dari frontend hingga dashboard admin.',
                'description'   => 'Website portofolio satu halaman yang menampilkan profil, keahlian, proyek, sertifikat, dan formulir kontak. Dikerjakan bertahap: tampilan dengan Tailwind CSS, backend Laravel dengan MySQL, lalu dihubungkan lewat RESTful API.',
                'thumbnail_url' => 'assets/images/project-1.png',
                'is_featured'   => true,
                'skills'        => ['Tailwind CSS', 'Laravel', 'MySQL'],
            ],
            [
                'title'         => 'Sistem Manajemen Tugas',
                'summary'       => 'Aplikasi untuk mencatat, mengelompokkan, dan memantau tugas harian dengan status yang mudah diperbarui.',
                'description'   => 'Aplikasi pencatat tugas harian yang memungkinkan pengguna mengelompokkan tugas, menandai statusnya, dan memantau progres dengan antarmuka sederhana.',
                'thumbnail_url' => 'assets/images/project-2.jpg',
                'is_featured'   => false,
                'skills'        => ['PHP', 'MySQL', 'JavaScript'],
            ],
            [
                'title'         => 'Dashboard Analisis Data',
                'summary'       => 'Dashboard sederhana yang merangkum data menjadi tabel dan grafik agar mudah dibaca dan dibandingkan.',
                'description'   => 'Dashboard analisis data yang mengolah data mentah menjadi tabel ringkasan dan visualisasi grafik, sehingga tren dan perbandingan antar kategori mudah dipahami.',
                'thumbnail_url' => 'assets/images/project-3.png',
                'is_featured'   => true,
                'skills'        => ['Python', 'Excel'],
            ],
        ];

        foreach ($projects as $data) {
            $skillNames = $data['skills'];
            unset($data['skills']);

            $project = Project::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                $data + ['demo_url' => $repo, 'github_url' => $repo]
            );

            // sync() menjaga pivot tetap bersih walau seeder dijalankan ulang
            $project->skills()->sync(
                collect($skillNames)->map(fn ($name) => $skills[$name]->id)->all()
            );
        }

        // 4. Pendidikan & pengalaman
        $experiences = [
            [
                'title'        => 'Mahasiswa S1 Teknik Informatika',
                'organization' => 'Universitas Teknokrat Indonesia',
                'type'         => 'Pendidikan',
                'start_date'   => '2024-09-01',
                'end_date'     => null,
                'is_current'   => true,
                'description'  => 'Menempuh pendidikan sarjana pada bidang Teknik Informatika, Fakultas Teknik dan Ilmu Komputer.',
            ],
            [
                'title'        => 'Siswa Sekolah Menengah Kejuruan',
                'organization' => 'SMKN 1 Way Panji',
                'type'         => 'Pendidikan',
                'start_date'   => '2021-07-01',
                'end_date'     => '2024-06-30',
                'is_current'   => false,
                'description'  => 'Pendidikan kejuruan sebelum melanjutkan studi Teknik Informatika.',
            ],
            [
                'title'        => 'Front-end Developer',
                'organization' => 'Proyek Mandiri',
                'type'         => 'Kerja',
                'start_date'   => '2026-01-01',
                'end_date'     => null,
                'is_current'   => true,
                'description'  => 'Membangun halaman portofolio pribadi yang responsif menggunakan HTML, Tailwind CSS, dan JavaScript.',
            ],
        ];

        foreach ($experiences as $data) {
            Experience::updateOrCreate(
                ['title' => $data['title'], 'organization' => $data['organization']],
                $data
            );
        }

        // 5. Sertifikat
        $certificates = [
            [
                'title'          => 'Introduction to Data Science',
                'issuer'         => 'GSP Academy melalui Cisco Networking Academy',
                'issued_date'    => '2026-02-28',
                'credential_url' => '/certificates/introduction-to-data-science-certificate.pdf',
                'description'    => 'Menyelesaikan kursus pengantar Data Science dari Cisco Networking Academy.',
            ],
            [
                'title'          => 'Sertifikasi Google Ads Display',
                'issuer'         => 'Google Skillshop',
                'issued_date'    => '2026-12-13',
                'credential_url' => '/certificates/google-ads-display-certificate.pdf',
                'description'    => 'Lulus ujian sertifikasi Google Ads Display.',
            ],
        ];

        foreach ($certificates as $data) {
            Certificate::updateOrCreate(
                ['title' => $data['title'], 'issuer' => $data['issuer']],
                $data
            );
        }
    }
}
