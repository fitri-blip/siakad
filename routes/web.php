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
use App\Http\Controllers\Admin\KelolaDosenController;
use App\Http\Controllers\Admin\KelolaMahasiswaController;
use App\Http\Controllers\Admin\KelolaKelasController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\JadwalController as DosenJadwalController;
use App\Http\Controllers\Dosen\NilaiController as DosenNilaiController;
use App\Http\Controllers\Dosen\MahasiswaController as DosenMahasiswaController;
use App\Http\Controllers\Mahasiswa\KRSController;
use App\Http\Controllers\Mahasiswa\KHSController;
use App\Http\Controllers\Mahasiswa\TranskripController;
use App\Http\Controllers\Mahasiswa\KartuUjianController;

// ==========================================
// HOME -> REDIRECT KE LOGIN
// ==========================================
Route::get('/', function () {
    return redirect('/login');
});

// ==========================================
// AUTH ROUTES
// ==========================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'showLogoutPage'])->middleware('auth')->name('logout.page');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

// ==========================================
// PROTECTED ROUTES
// ==========================================
Route::middleware('auth')->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profil
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/profil/password', [ProfilController::class, 'passwordForm'])->name('profil.password');
    Route::put('/profil/password', [ProfilController::class, 'passwordUpdate'])->name('profil.password.update');

    // ==========================================
    // ADMIN
    // ==========================================
    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::resource('periode', PeriodeController::class)->except(['show','create','edit']);
        Route::get('periode/{id}/toggle/{aksi}', [PeriodeController::class, 'toggle'])->name('periode.toggle');
        Route::resource('matakuliah', MatakuliahController::class)->except(['show','create','edit']);
        Route::get('matakuliah/{id}/json', [MatakuliahController::class, 'getJson'])->name('matakuliah.json');
        Route::resource('jadwal', AdminJadwalController::class)->except(['show','create','edit','update']);
        Route::resource('nilai', AdminNilaiController::class)->except(['show','create','edit','update']);
        Route::resource('ujian', UjianController::class)->except(['show','create','edit','update']);
        Route::get('/absensi', [App\Http\Controllers\Admin\AbsensiController::class, 'index'])->name('absensi.index');
        // Kelola Dosen
        Route::get('/dosen', [KelolaDosenController::class, 'index'])->name('dosen.index');
        Route::post('/dosen', [KelolaDosenController::class, 'store'])->name('dosen.store');
        Route::delete('/dosen/{id}', [KelolaDosenController::class, 'destroy'])->name('dosen.destroy');
        
        // Kelola Mahasiswa
        Route::get('/mahasiswa', [KelolaMahasiswaController::class, 'index'])->name('mahasiswa.index');
        Route::post('/mahasiswa', [KelolaMahasiswaController::class, 'store'])->name('mahasiswa.store');
        Route::delete('/mahasiswa/{id}', [KelolaMahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');
        
        // Kelola Kelas
        Route::get('/kelas', [KelolaKelasController::class, 'index'])->name('kelas.index');
        Route::post('/kelas', [KelolaKelasController::class, 'store'])->name('kelas.store');
        Route::put('/kelas/{id}', [KelolaKelasController::class, 'update'])->name('kelas.update');
        Route::delete('/kelas/{id}', [KelolaKelasController::class, 'destroy'])->name('kelas.destroy');
    });

    // ==========================================
    // DOSEN
    // ==========================================
    Route::prefix('dosen')->middleware('role:dosen')->name('dosen.')->group(function () {
        Route::get('/dashboard', [DosenDashboardController::class, 'index'])->name('dashboard');
        Route::get('/jadwal', [DosenJadwalController::class, 'index'])->name('jadwal');
        Route::get('/nilai', [DosenNilaiController::class, 'index'])->name('nilai');
        Route::post('/nilai', [DosenNilaiController::class, 'store'])->name('nilai.store');
        Route::get('/mahasiswa', [DosenMahasiswaController::class, 'index'])->name('mahasiswa');
        Route::get('/absensi', [App\Http\Controllers\Dosen\AbsensiController::class, 'index'])->name('absensi');
        Route::post('/absensi', [App\Http\Controllers\Dosen\AbsensiController::class, 'store'])->name('absensi.store');
    });

    // ==========================================
    // MAHASISWA
    // ==========================================
    Route::prefix('mahasiswa')->middleware('role:mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/krs', [KRSController::class, 'index'])->name('krs.index');
        Route::post('/krs', [KRSController::class, 'store'])->name('krs.store');
        Route::get('/krs/batal/{id}', [KRSController::class, 'batal'])->name('krs.batal');
        Route::get('/khs', [KHSController::class, 'index'])->name('khs.index');
        Route::get('/transkrip', [TranskripController::class, 'index'])->name('transkrip.index');
        Route::get('/kartu-ujian', [KartuUjianController::class, 'index'])->name('kartu-ujian.index');
        Route::get('/absensi', [App\Http\Controllers\Mahasiswa\AbsensiController::class, 'index'])->name('absensi');
    });
});