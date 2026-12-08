<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\LowonganController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Landing Page)
Route::get('/', function () {
    return view('home');
})->name('home');

// Dashboard MABU - POV Mahasiswa / Pelajar (butuh login)
Route::middleware('auth')->prefix('dashboard')->name('mabu.')->group(function () {
    Route::view('/dashboard', 'mabu.dashboard')->name('dashboard');

    // Jadwal (pakai controller)
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal');
    Route::post('/jadwal', [ScheduleController::class, 'store'])->name('schedule.store');
    Route::put('/jadwal/{schedule}', [ScheduleController::class, 'update'])->name('schedule.update');
    Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('schedule.destroy');

    // Profil Mahasiswa
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/profil/data-diri', [ProfilController::class, 'dataDiri'])->name('profil.data-diri');
    Route::put('/profil/data-diri', [ProfilController::class, 'updateDataDiri'])->name('profil.data-diri.update');
    Route::get('/profil/pengalaman', [ProfilController::class, 'pengalaman'])->name('profil.pengalaman');
    Route::put('/profil/pengalaman', [ProfilController::class, 'updatePengalaman'])->name('profil.pengalaman.update');

    // Lowongan
    Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan');
    Route::view('/lowongan/barista-akhir-pekan', 'mabu.lowongan-detail')->name('lowongan.detail');
    Route::get('/lowongan/search', [LowonganController::class, 'index'])->name('lowongan.search');
    // Redirect sementara untuk route yang file view-nya sudah dihapus
    Route::view('/rekomendasi', 'mabu.rekomendasi')->name('rekomendasi');
    Route::redirect('/lamaran', '/dashboard/dashboard')->name('lamaran');
    Route::redirect('/cv', '/dashboard/dashboard')->name('cv');
    Route::redirect('/dokumen', '/dashboard/dashboard')->name('dokumen');
});

// Dashboard MABU - POV Perusahaan / Mitra UMKM
Route::prefix('perusahaan')->name('perusahaan.')->group(function () {
    Route::get('/dashboard', function () {
        return view('mabu.perusahaan-dashboard');
    })->name('dashboard');
    Route::get('/lowongan', function () {
        return view('mabu.perusahaan-lowongan');
    })->name('lowongan.index');
    Route::get('/lowongan/create', function () {
        return view('mabu.perusahaan-create-lowongan');
    })->name('lowongan.create');
});

// Setelah login, /dashboard langsung masuk ke Main Page
Route::redirect('/dashboard', '/dashboard/dashboard')->name('dashboard');

// Manajemen akun (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
