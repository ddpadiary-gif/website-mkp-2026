<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftarController;
use App\Http\Controllers\AuthController;

// 1. Halaman Publik (Tanpa Login)
Route::get('/', function () {
    $galeriLinks = \App\Models\GaleriLink::latest()->get();
    return view('welcome', compact('galeriLinks'));
});

Route::get('/daftar', [PendaftarController::class, 'create']);
Route::post('/daftar', [PendaftarController::class, 'store']);
Route::get('/unlock-ig', [PendaftarController::class, 'unlockIg']);

// 2. Jalur Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// 3. Jalur Rahasia Admin (DIPROTEKSI DENGAN MIDDLEWARE AUTH)
Route::middleware('auth')->group(function () {
    Route::get('/admin/pendaftar', [PendaftarController::class, 'index']);
    Route::get('/admin/export', [PendaftarController::class, 'exportExcel']);
    Route::get('/admin/wawancara/{id}', [PendaftarController::class, 'wawancara']);
    Route::post('/admin/wawancara/{id}', [PendaftarController::class, 'simpanWawancara']);
    Route::post('/admin/galeri-link', [PendaftarController::class, 'storeGaleriLink']);
    Route::delete('/admin/galeri-link/{id}', [PendaftarController::class, 'deleteGaleriLink']);
});
