<?php

use Illuminate\Support\Facades\Route;

// Halaman portofolio utama (Latihan 3) yang kini mengambil datanya dari API (Latihan 6)
Route::get('/', function () {
    return view('portofolio');
});

// Halaman welcome bawaan Laravel (kartu identitas Lat 4a dan panel API Lat 5a)
Route::get('/welcome', function () {
    return view('welcome');
});
