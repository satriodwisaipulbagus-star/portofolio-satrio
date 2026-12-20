<?php

use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Portofolio Publik
|--------------------------------------------------------------------------
| Semua rute di sini otomatis mendapat prefix "/api" dan middleware "api"
| (stateless, tanpa session dan tanpa CSRF).
|
| Contoh URL lengkap:
|   http://127.0.0.1:8000/api/portfolio/profile
|   http://127.0.0.1:8000/api/portfolio/projects
|--------------------------------------------------------------------------
*/

// Endpoint READ-ONLY (GET) dan tidak memerlukan autentikasi.
Route::prefix('portfolio')->group(function () {
    Route::get('/profile',         [PortfolioController::class, 'profile']);
    Route::get('/skills',          [PortfolioController::class, 'skills']);
    Route::get('/projects',        [PortfolioController::class, 'projects']);
    Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail']);
    Route::get('/experiences',     [PortfolioController::class, 'experiences']);
    Route::get('/certificates',    [PortfolioController::class, 'certificates']);
});
