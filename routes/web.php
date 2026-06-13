<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Rute Dashboard Utama
Route::get('/dashboard', [TaskController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rute Seluruh Tugas
Route::get('/seluruh-tugas', [TaskController::class, 'allTasks'])
    ->middleware(['auth', 'verified'])
    ->name('seluruh.tugas');

// Rute Tambah Tugas
Route::get('/tambah-tugas', [TaskController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('tambah.tugas');

Route::post('/tambah-tugas', [TaskController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('simpan.tugas');

// Rute Detail Tugas & Manajemen Status
Route::get('/tugas/{task}', [TaskController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('detail.tugas');

Route::patch('/tugas/{task}/status', [TaskController::class, 'updateStatus'])
    ->middleware(['auth', 'verified'])
    ->name('status.tugas');

Route::delete('/tugas/{task}', [TaskController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('hapus.tugas');

// Rute Edit Tugas
Route::get('/tugas/{task}/edit', [TaskController::class, 'edit'])
    ->middleware(['auth', 'verified'])
    ->name('edit.tugas');

Route::put('/tugas/{task}', [TaskController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('update.tugas');

// Rute Profile Bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';