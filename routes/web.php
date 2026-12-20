<?php

use App\Http\Controllers\PortofolioController;
use Illuminate\Support\Facades\Route;

// Halaman welcome: kartu identitas (Lat 4a) dan panel status API (Lat 5a)
Route::get('/', function () {
    return view('welcome');
});

// Halaman portofolio tambahan (data dari database)
Route::get('/portofolio', [PortofolioController::class, 'index']);
