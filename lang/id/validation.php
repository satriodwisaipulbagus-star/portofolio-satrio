<?php

return [
    'between' => [
        'array' => ':attribute harus memiliki :min sampai :max item.',
        'file' => ':attribute harus berukuran :min sampai :max kilobyte.',
        'numeric' => ':attribute harus antara :min sampai :max.',
        'string' => ':attribute harus terdiri dari :min sampai :max karakter.',
    ],
    'boolean' => ':attribute harus bernilai benar atau salah.',
    'dimensions' => 'Dimensi :attribute tidak valid (maksimal 4000 x 4000 piksel).',
    'email' => 'Format :attribute tidak valid.',
    'image' => ':attribute harus berupa gambar (JPG, PNG, atau WebP).',
    'in' => ':attribute yang dipilih tidak valid.',
    'integer' => ':attribute harus berupa bilangan bulat.',
    'max' => [
        'array' => ':attribute tidak boleh lebih dari :max item.',
        'file' => ':attribute tidak boleh lebih dari :max kilobyte.',
        'numeric' => ':attribute tidak boleh lebih dari :max.',
        'string' => ':attribute tidak boleh lebih dari :max karakter.',
    ],
    'mimes' => ':attribute harus berupa berkas bertipe: :values.',
    'min' => [
        'array' => ':attribute minimal memiliki :min item.',
        'file' => ':attribute minimal berukuran :min kilobyte.',
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'unique' => ':attribute sudah dipakai.',
    'uploaded' => ':attribute gagal diunggah. Pastikan ukurannya tidak melebihi batas.',
    'url' => ':attribute harus berupa alamat http atau https yang valid.',

    'custom' => [],

    // Nama kolom yang tampil di pesan error
    'attributes' => [
        'name' => 'Nama',
        'category' => 'Kategori',
        'level' => 'Level',
        'sort_order' => 'Urutan',
        'title' => 'Judul',
        'issuer' => 'Penerbit',
        'year' => 'Tahun',
        'description' => 'Deskripsi',
        'tech' => 'Teknologi',
        'image' => 'Gambar',
        'remove_image' => 'Hapus gambar',
        'demo_url' => 'Tautan demo',
        'github_url' => 'Tautan GitHub',
        'email' => 'Email',
        'password' => 'Password',
    ],
];