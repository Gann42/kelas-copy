<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\adminController;
use App\Http\Controllers\siswaController;
use App\Http\Controllers\kontenController;
use App\Http\Controllers\kbmController;
use App\Http\Controllers\kelasController;

// Landing page
Route::get('/', [kontenController::class, 'landing'])->name('landing');

// Register
Route::get('/register', [adminController::class, 'formRegister'])->name('formRegister');
Route::post('/register', [adminController::class, 'prosesRegister'])->name('prosesRegister');

// Login
Route::get('/login', [adminController::class, 'formLogin'])->name('formLogin');
Route::post('/login', [adminController::class, 'prosesLogin'])->name('prosesLogin');

// Protected routes with ceklogin middleware
Route::middleware(['ceklogin'])->group(function () {
    // Home
    Route::get('/home', [adminController::class, 'home'])->name('home');
    
    // Logout
    Route::get('/logout', [adminController::class, 'logout'])->name('logout');
    
    // CRUD Siswa & Kelas - hanya untuk admin
    Route::middleware(['admin'])->group(function () {
        Route::get('/siswa/create', [siswaController::class, 'create'])->name('siswa.create');
        Route::post('/siswa/store', [siswaController::class, 'store'])->name('siswa.store');

        Route::get('/kelas', [kelasController::class, 'index'])->name('kelas.index');
        Route::get('/kelas/create', [kelasController::class, 'create'])->name('kelas.create');
        Route::post('/kelas/store', [kelasController::class, 'store'])->name('kelas.store');
        Route::get('/kelas/{id}', [kelasController::class, 'show'])->name('kelas.show');
        Route::get('/kelas/{id}/edit', [kelasController::class, 'edit'])->name('kelas.edit');
        Route::put('/kelas/{id}', [kelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{id}', [kelasController::class, 'destroy'])->name('kelas.destroy');
        Route::post('/kelas/{id}/siswa', [kelasController::class, 'addSiswa'])->name('kelas.siswa.store');
        Route::delete('/kelas/{id}/siswa/{idkelas}', [kelasController::class, 'removeSiswa'])->name('kelas.siswa.destroy');

        Route::get('/kbm/create', [kbmController::class, 'create'])->name('kbm.create');
        Route::post('/kbm/store', [kbmController::class, 'store'])->name('kbm.store');
        Route::get('/kbm/{id}/edit', [kbmController::class, 'edit'])->name('kbm.edit');
        Route::put('/kbm/{id}', [kbmController::class, 'update'])->name('kbm.update');
        Route::delete('/kbm/{id}', [kbmController::class, 'destroy'])->name('kbm.destroy');
    });
    
    // Ajax routes untuk data siswa
    Route::get('/siswa/data', [siswaController::class, 'getData'])->name('siswa.data');
    Route::get('/siswa/search', [siswaController::class, 'search'])->name('siswa.search');
    
    // Edit, Update, Delete siswa untuk semua user yang login
    Route::get('/siswa/{id}/edit', [siswaController::class, 'edit'])->name('siswa.edit');
    Route::post('/siswa/{id}/update', [siswaController::class, 'update'])->name('siswa.update');
    Route::get('/siswa/{id}/delete', [siswaController::class, 'destroy'])->name('siswa.delete');
    
    // Konten
    Route::get('/detil/{id}', [kontenController::class, 'detil'])->name('detil');
    
    // KBM (Jadwal Pelajaran)
    Route::get('/kbm', [kbmController::class, 'index'])->name('kbm.index');
    Route::get('/kbm/data', [kbmController::class, 'getData'])->name('kbm.data');
    Route::get('/kbm/guru/{idguru}', [kbmController::class, 'showByGuru'])->name('kbm.by-guru');
    Route::get('/kbm/kelas/{idwalas}', [kbmController::class, 'showByKelas'])->name('kbm.by-kelas');
});
