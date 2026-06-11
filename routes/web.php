<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect('/login'); });

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {

    // ADMIN ROUTE
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/users', [AdminController::class, 'userIndex'])->name('admin.users.index');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
Route::get('/kelas', function () { return view('admin.kelas'); })->name('admin.kelas');
Route::get('/mapel', function () { return view('admin.mapel'); })->name('admin.mapel');

// Note: Kamu bisa menambahkan fungsi POST sesungguhnya di AdminController jika ingin melakukan simpan data asli ke database mysql.
    });

    // GURU ROUTE
    Route::middleware(['role:guru'])->prefix('guru')->group(function () {
        Route::get('/dashboard', [GuruController::class, 'index'])->name('guru.dashboard');
        Route::get('/materi/create', [GuruController::class, 'createMateri'])->name('materi.create');
        Route::post('/materi', [GuruController::class, 'storeMateri'])->name('materi.store');
        Route::get('/tugas', function () { return view('guru.tugas'); })->name('guru.tugas');
Route::get('/nilai', function () { return view('guru.nilai'); })->name('guru.nilai');
    });

    // SISWA ROUTE
    Route::middleware(['role:siswa'])->prefix('siswa')->group(function () {
        Route::get('/dashboard', [SiswaController::class, 'index'])->name('siswa.dashboard');
        Route::get('/nilai', [SiswaController::class, 'lihatNilai'])->name('siswa.nilai');
        Route::get('/materi', function () { return view('siswa.materi'); })->name('siswa.materi');
Route::get('/tugas', function () { return view('siswa.tugas'); })->name('siswa.tugas');
    });
});