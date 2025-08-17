<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login'); // Halaman utama (login)
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ================================
    // 🧑‍🎓 Routes untuk Siswa
    // ================================
    Route::middleware('siswa')->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/', [SiswaController::class, 'index'])->name('index');
        Route::get('/ekskul', [SiswaController::class, 'ekskul'])->name('ekskul');

        // Tambahkan GET untuk tampilkan form dan POST untuk proses daftar
        Route::get('/daftar-ekskul', [SiswaController::class, 'showFormDaftar'])->name('daftarEkskul');
        Route::post('/daftar-ekskul', [SiswaController::class, 'daftarEkskul'])->name('prosesDaftarEkskul');

        Route::get('/status', [SiswaController::class, 'status'])->name('status');
        Route::get('/kegiatan', [SiswaController::class, 'kegiatan'])->name('kegiatan');
        Route::get('/kehadiran', [SiswaController::class, 'kehadiran'])->name('kehadiran');
    });


    // ================================
    // 👩‍🏫 Routes untuk Guru
    // ================================
    Route::middleware('guru')->prefix('guru')->name('guru.')->group(function () {
        Route::get('/', [GuruController::class, 'index'])->name('index');

        // Pendaftaran Ekskul (Verifikasi)
        Route::get('/pendaftaran', [GuruController::class, 'pendaftaran'])->name('pendaftaran');
        Route::post('/pendaftaran/{id}/terima', [GuruController::class, 'terimaPendaftaran'])->name('pendaftaran.terima');
        Route::post('/pendaftaran/{id}/tolak', [GuruController::class, 'tolakPendaftaran'])->name('pendaftaran.tolak');

        // Kegiatan Ekskul
        Route::get('/kegiatan', [GuruController::class, 'kegiatan'])->name('kegiatan');
        Route::post('/kegiatan', [GuruController::class, 'storeKegiatan'])->name('kegiatan.store');

        // Absensi Ekskul
        Route::get('/absensi', [GuruController::class, 'absensi'])->name('absensi');
        Route::post('/absensi', [GuruController::class, 'storeAbsensi'])->name('absensi.store');

        // Laporan Ekskul
        Route::get('/laporan', [GuruController::class, 'laporan'])->name('laporan');
    });


    // ================================
    // 👨‍💼 Routes untuk Admin
    // ================================
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/', [AdminController::class, 'index'])->name('index');

        // CRUD Ekskul
        Route::get('/ekskul', [AdminController::class, 'ekskul'])->name('ekskul');
        Route::post('/ekskul', [AdminController::class, 'storeEkskul'])->name('ekskul.store');
        Route::put('/ekskul/{id}', [AdminController::class, 'updateEkskul'])->name('ekskul.update');
        Route::delete('/ekskul/{id}', [AdminController::class, 'destroyEkskul'])->name('ekskul.destroy');

        // CRUD User
        Route::get('/user', [AdminController::class, 'user'])->name('user');
        Route::post('/user', [AdminController::class, 'storeUser'])->name('user.store');
        Route::put('/user/{id}', [AdminController::class, 'updateUser'])->name('user.update');
        Route::delete('/user/{id}', [AdminController::class, 'destroyUser'])->name('user.destroy');

        // Laporan
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
    });

    // ================================
    // ⚙️ Profile Routes
    // ================================
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

// Auth routes (Laravel Breeze)
require __DIR__.'/auth.php';
