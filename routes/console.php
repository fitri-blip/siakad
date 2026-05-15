<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\Admin\MatakuliahController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\NilaiController as AdminNilaiController;
use App\Http\Controllers\Admin\UjianController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\JadwalController as DosenJadwalController;
use App\Http\Controllers\Dosen\NilaiController as DosenNilaiController;
use App\Http\Controllers\Dosen\MahasiswaController as DosenMahasiswaController;
use App\Http\Controllers\Mahasiswa\KRSController;
use App\Http\Controllers\Mahasiswa\KHSController;
use App\Http\Controllers\Mahasiswa\TranskripController;
use App\Http\Controllers\Mahasiswa\KartuUjianController;

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

// Protected
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/profil/password', [ProfilController::class, 'passwordForm'])->name('profil.password');
    Route::put('/profil/password', [ProfilController::class, 'passwordUpdate'])->name('profil.password.update');

    // Admin
    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::resource('periode', PeriodeController::class)->except(['show','create','edit']);
        Route::get('periode/{id}/toggle/{aksi}', [PeriodeController::class, 'toggle'])->name('periode.toggle');
        Route::resource('matakuliah', MatakuliahController::class)->except(['show','create','edit']);
        Route::get('matakuliah/{id}/json', [MatakuliahController::class, 'getJson'])->name('matakuliah.json');
        Route::resource('jadwal', AdminJadwalController::class)->except(['show','create','edit','update']);
        Route::resource('nilai', AdminNilaiController::class)->except(['show','create','edit','update']);
        Route::resource('ujian', UjianController::class)->except(['show','create','edit','update']);
    });

    // Dosen
    Route::prefix('dosen')->middleware('role:dosen')->name('dosen.')->group(function () {
        Route::get('/dashboard', [DosenDashboardController::class, 'index'])->name('dashboard');
        Route::get('/jadwal', [DosenJadwalController::class, 'index'])->name('jadwal');
        Route::get('/nilai', [DosenNilaiController::class, 'index'])->name('nilai');
        Route::post('/nilai', [DosenNilaiController::class, 'store'])->name('nilai.store');
        Route::get('/mahasiswa', [DosenMahasiswaController::class, 'index'])->name('mahasiswa');
    });

    // Mahasiswa
    Route::prefix('mahasiswa')->middleware('role:mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/krs', [KRSController::class, 'index'])->name('krs.index');
        Route::post('/krs', [KRSController::class, 'store'])->name('krs.store');
        Route::get('/krs/batal/{id}', [KRSController::class, 'batal'])->name('krs.batal');
        Route::get('/khs', [KHSController::class, 'index'])->name('khs.index');
        Route::get('/transkrip', [TranskripController::class, 'index'])->name('transkrip.index');
        Route::get('/kartu-ujian', [KartuUjianController::class, 'index'])->name('kartu-ujian.index');
    });
});