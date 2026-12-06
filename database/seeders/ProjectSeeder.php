<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Website Portofolio Pribadi',
                'description' => 'Website portofolio responsif dengan mode gelap dan terang, dibangun bertahap dari frontend hingga dashboard admin.',
                'tech' => ['Tailwind CSS', 'Laravel', 'MySQL'],
                'image' => 'images/project-1.png',
                'is_featured' => true,
            ],
            [
                'title' => 'Sistem Manajemen Tugas',
                'description' => 'Aplikasi untuk mencatat, mengelompokkan, dan memantau tugas harian dengan status yang mudah diperbarui.',
                'tech' => ['PHP', 'MySQL', 'JavaScript'],
                'image' => 'images/project-2.jpg',
                'is_featured' => true,
            ],
            [
                'title' => 'Dashboard Analisis Data',
                'description' => 'Dashboard sederhana yang merangkum data menjadi tabel dan grafik agar mudah dibaca dan dibandingkan.',
                'tech' => ['Python', 'Excel', 'Data Visualization'],
                'image' => 'images/project-3.png',
                'is_featured' => true,
            ],
            [
                'title' => 'Katalog Produk Online',
                'description' => 'Halaman katalog dengan pencarian dan penyaringan produk berdasarkan kategori.',
                'tech' => ['HTML', 'Tailwind CSS', 'JavaScript'],
                'image' => 'images/project-4.jpg',
                'is_featured' => false,
            ],
            [
                'title' => 'Sistem Informasi Perpustakaan',
                'description' => 'Pengelolaan data buku, anggota, dan peminjaman dengan laporan sederhana.',
                'tech' => ['PHP', 'MySQL', 'Bootstrap'],
                'image' => 'images/project-5.jpg',
                'is_featured' => false,
            ],
            [
                'title' => 'Analisis Data Penjualan',
                'description' => 'Pembersihan dan analisis data penjualan untuk menemukan tren dan produk terlaris.',
                'tech' => ['Python', 'Pandas'],
                'image' => 'images/project-6.jpg',
                'is_featured' => false,
            ],
        ];

        foreach ($projects as $index => $data) {
            Project::firstOrCreate(
                ['title' => $data['title']],
                $data + ['sort_order' => $index + 1]
            );
        }
    }
}