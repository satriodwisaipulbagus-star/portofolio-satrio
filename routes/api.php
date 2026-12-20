<?php

use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Portofolio Publik
|--------------------------------------------------------------------------
| Semua rute di sini otomatis mendapat prefix "/api" dan middleware "api"
| (stateless, tanpa session dan tanpa CSRF).
|--------------------------------------------------------------------------
*/

Route::prefix('portfolio')->group(function () {
    // --- 1. Endpoint publik (READ-ONLY / GET) ---
    Route::get('/profile',         [PortfolioController::class, 'profile']);
    Route::get('/skills',          [PortfolioController::class, 'skills']);
    Route::get('/projects',        [PortfolioController::class, 'projects']);
    Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail']);
    Route::get('/experiences',     [PortfolioController::class, 'experiences']);
    Route::get('/certificates',    [PortfolioController::class, 'certificates']);

    // --- 2. Endpoint publik (MUTATION / POST) ---
    // throttle:5,1 = maksimal 5 request per 1 menit per IP untuk mencegah
    // spam formulir kontak. Kelebihannya dijawab HTTP 429 Too Many Requests.
    Route::post('/messages', [PortfolioController::class, 'storeMessage'])
        ->middleware('throttle:5,1');
});
