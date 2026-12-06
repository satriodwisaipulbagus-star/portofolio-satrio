<?php

return [
    'admin_name' => env('ADMIN_NAME', 'Admin'),
    'admin_email' => env('ADMIN_EMAIL'),
    'admin_password' => env('ADMIN_PASSWORD'),

    // Tautan CV (kosongkan jika belum ada; tombol "View CV" otomatis tersembunyi).
    // Contoh: taruh file di public/cv-satrio.pdf lalu isi 'cv-satrio.pdf'
    'cv_file' => env('PORTFOLIO_CV_FILE'),

    // ===== Konten halaman About (UBAH SESUAI DATA ASLI) =====
    'education' => [
        ['org' => 'Universitas Teknokrat Indonesia', 'period' => '2024 – Sekarang',
         'title' => 'Teknik Informatika', 'meta' => 'Fakultas Teknik dan Ilmu Komputer', 'tag' => 'S1'],
        // Isi 'period' (mis. '2021 – 2024') dan ganti 'title' dengan jurusanmu.
        // Jika 'period' dikosongkan, label tahun otomatis tidak ditampilkan.
        ['org' => 'SMKN 1 Way Panji', 'period' => '',
         'title' => 'Sekolah Menengah Kejuruan', 'meta' => 'Way Panji, Lampung Selatan', 'tag' => 'SMK'],
    ],
    'experience' => [
        ['org' => 'Proyek Mandiri', 'period' => '2026',
         'title' => 'Web Developer', 'meta' => 'Portfolio Laravel & MySQL', 'tag' => 'Personal'],
    ],

    // ===== Foto kenangan =====
    // Simpan foto di public/images/memories/ lalu tambahkan di sini.
    'memories' => [
        ['image' => 'images/profile2.jpg', 'caption' => 'Gunung Seminung'],
        ['image' => 'images/memories/2.jpg', 'caption' => 'Kenangan 2'],
        ['image' => 'images/memories/3.jpg', 'caption' => 'Kenangan 3'],
        ['image' => 'images/memories/4.jpg', 'caption' => 'Kenangan 4'],
    ],
];
