<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PenggunaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.session')->group(function () {
    Route::get('/', [JadwalController::class, 'index'])->name('jadwal');

    Route::get('api/pelatihan', [ApiController::class, 'pelatihan']);
    Route::get('api/ringkasan', [ApiController::class, 'ringkasan']);
    Route::get('api/ics', [ApiController::class, 'ics']);
    Route::post('api/simpanan', [ApiController::class, 'simpanan']);

    Route::middleware('guest')->group(function () {
        Route::get('masuk', [AuthController::class, 'formMasuk'])->name('login');
        Route::post('masuk', [AuthController::class, 'masuk']);
        Route::get('daftar', [AuthController::class, 'formDaftar'])->name('daftar');
        Route::post('daftar', [AuthController::class, 'daftar']);
    });

    Route::middleware('auth')->group(function () {
        Route::post('keluar', [AuthController::class, 'keluar'])->name('keluar');
        Route::get('akun', [AkunController::class, 'index'])->name('akun');
        Route::put('akun', [AkunController::class, 'gantiSandi']);
        Route::get('jadwal-saya', [AkunController::class, 'jadwalSaya'])->name('jadwal-saya');
        Route::delete('jadwal-saya/{id}', [AkunController::class, 'hapusSimpanan'])->name('jadwal-saya.hapus');

        Route::middleware('can:admin')->prefix('admin')->group(function () {
            Route::resource('pelatihan', PelatihanController::class)->except('show');
            Route::get('pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
            Route::put('pengguna/{pengguna}', [PenggunaController::class, 'update'])->name('pengguna.update');
            Route::delete('pengguna/{pengguna}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');
        });
    });
});
