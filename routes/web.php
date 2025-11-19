<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\IdeSiswaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KritikController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\ResponGuruController;
use App\Http\Controllers\DashboardController;


// ============================
// 🔹 DASHBOARD UTAMA (TANPA /admin)
// ============================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
});


// ============================
// 🔹 LOGIN
// ============================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// ============================
// 🔹 ADMIN AREA (Pakai prefix admin)
// ============================
Route::middleware(['auth'])->prefix('admin')->group(function () {

    // IDE SISWA
    Route::controller(IdeSiswaController::class)->prefix('ide-siswa')->group(function () {
        Route::get('/', 'index')->name('ide-siswa.index');
        Route::post('/', 'store')->name('ide-siswa.store');
        Route::put('/{id}', 'update')->name('ide-siswa.update');
        Route::delete('/{id}', 'destroy')->name('ide-siswa.destroy');
    });

    // KATEGORI (CRUD otomatis)
    Route::resource('kategori', KategoriController::class);

    // KRITIK
    Route::controller(KritikController::class)->prefix('kritik')->group(function () {
        Route::get('/', 'index')->name('kritik.index');
        Route::post('/', 'store')->name('kritik.store');
        Route::put('/{id}', 'update')->name('kritik.update');
        Route::delete('/{id}', 'destroy')->name('kritik.destroy');
    });

// SARAN
Route::controller(SaranController::class)->prefix('saran')->group(function () {
    Route::get('/', 'index')->name('saran.index');
    Route::post('/', 'store')->name('saran.store');
    Route::get('/{id}/edit', 'edit')->name('saran.edit');      // <– tambahkan
    Route::put('/{id}', 'update')->name('saran.update');        // <– tambahkan
    Route::delete('/{id}', 'destroy')->name('saran.destroy');
});


    // RESPON GURU
    Route::resource('respon', ResponGuruController::class);
});


// ============================
// 🔹 REDIRECT ROOT
// ============================
Route::get('/', function () {
    return redirect()->route('login');
});
