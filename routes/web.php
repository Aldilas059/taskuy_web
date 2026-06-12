<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Ubah rute /dashboard bawaan menjadi ini:
Route::get('/dashboard', [TaskController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rute untuk menampilkan halaman formulir tambah tugas
Route::get('/tambah-tugas', [TaskController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('tambah.tugas');

// Rute untuk memproses/menyimpan data ke database (nanti kita buat logikanya)
Route::post('/tambah-tugas', [TaskController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('simpan.tugas');

// Rute untuk melihat detail tugas
Route::get('/tugas/{task}', [TaskController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('detail.tugas');

// Rute untuk menyimpan status checkbox (Selesai/Belum)
Route::patch('/tugas/{task}/status', [TaskController::class, 'updateStatus'])
    ->middleware(['auth', 'verified'])
    ->name('status.tugas');

// Rute untuk menghapus tugas
Route::delete('/tugas/{task}', [TaskController::class, 'destroy'])
    ->middleware(['auth', 'verified'])
    ->name('hapus.tugas');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
