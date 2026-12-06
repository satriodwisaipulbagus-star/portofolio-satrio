<?php

use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\MemoryController;
use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Admin\AwardController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactMessageController;

// ===== Halaman publik =====
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('contact.store');

// ===== Login admin (bisa diakses tamu) =====
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.attempt');

// ===== Area admin (wajib login) =====
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('skills', SkillController::class)->except('show');
    Route::resource('memories', MemoryController::class)->except('show');
    Route::resource('certificates', CertificateController::class)->except('show');
    Route::resource('awards', AwardController::class)->except('show');
    Route::resource('projects', ProjectController::class)->except('show');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'destroy']);
    Route::patch('/messages/{message}/unread', [ContactMessageController::class, 'markUnread'])->name('messages.unread');
});