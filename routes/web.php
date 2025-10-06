<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\DashboardController;

// Halaman utama diarahkan ke daftar dosen
Route::get('/', function () {
    return redirect()->route('dosen.index');
});

// Resource route untuk CRUD
Route::resource('dosen', DosenController::class);
Route::resource('mata_kuliah', MataKuliahController::class);

// Dashboard bonus
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
