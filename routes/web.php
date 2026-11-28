<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Landing Page)
Route::get('/', function () {
    return view('home');
})->name('home');

// Dashboard MABU - butuh login
Route::middleware('auth')->prefix('dashboard')->name('mabu.')->group(function () {
    Route::view('/dashboard', 'mabu.dashboard')->name('dashboard');
    // Route::view('/jadwal', 'mabu.jadwal')->name('jadwal');

        // Jadwal (pakai controller)
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal');
    Route::post('/jadwal', [ScheduleController::class, 'store'])->name('schedule.store');
    Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('schedule.destroy');

    // Profil (hasilnya: URL /dashboard/profil & nama mabu.profil / mabu.profil.update)
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    // Route::view('/profil/data-diri', 'mabu.profil.data-diri')->name('profil.data-diri');
    Route::get('/profil/data-diri', [ProfilController::class, 'dataDiri'])->name('profil.data-diri');
    Route::put('/profil/data-diri', [ProfilController::class, 'updateDataDiri'])->name('profil.data-diri.update');
    Route::get('/profil/pengalaman', [ProfilController::class, 'pengalaman'])->name('profil.pengalaman');
Route::put('/profil/pengalaman', [ProfilController::class, 'updatePengalaman'])->name('profil.pengalaman.update');
    // Route::view('/profil/pengalaman', 'mabu.profil.pengalaman')->name('profil.pengalaman');
    // });
    // Route::view('/profil', 'mabu.profil')->name('profil');
    // Route::view('/profil/data-diri', 'mabu.profil.data-diri')->name('profil.data-diri');
    // Route::view('/profil/pengalaman', 'mabu.profil.pengalaman')->name('profil.pengalaman');

    Route::view('/lowongan', 'mabu.lowongan')->name('lowongan');
    // Route::view('/profil', 'mabu.profil')->name('profil');
    // Route::view('/profil/data-diri', 'mabu.profil.data-diri')->name('profil.data-diri');
    // Route::view('/profil/pengalaman', 'mabu.profil.pengalaman')->name('profil.pengalaman');

    Route::view('/lowongan', 'mabu.lowongan')->name('lowongan');

    // --- TAMBAHAN ROUTE UNTUK SEARCH LOWONGAN ---
    Route::get('/lowongan/search', function () {
        // Nantinya ini diarahkan ke Controller, misal: [LowonganController::class, 'search']
        return view('mabu.lowongan');
    })->name('lowongan.search');
    // ---------------------------------------------

    // Redirect sementara untuk route yang file view-nya sudah dihapus
    Route::redirect('/rekomendasi', '/dashboard/dashboard')->name('rekomendasi');
    Route::redirect('/lamaran', '/dashboard/dashboard')->name('lamaran');
    Route::redirect('/cv', '/dashboard/dashboard')->name('cv');
    Route::redirect('/dokumen', '/dashboard/dashboard')->name('dokumen');
});

// Setelah login, /dashboard langsung masuk ke Main Page
Route::redirect('/dashboard', '/dashboard/dashboard')->name('dashboard');

// Manajemen akun (Breeze)
// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });
// jadwal
// Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal');                    // dashboard/jadwal -> mabu.jadwal
// Route::post('/jadwal', [ScheduleController::class, 'store'])->name('schedule.store');            // mabu.schedule.store
// Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('schedule.destroy'); // mabu.schedule.destroy
// Route::middleware('auth')->prefix('mabu')->name('mabu.')->group(function () {
//     Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal'); // nama sama seperti route lama, supaya link di menu tetap jalan
//     Route::post('/jadwal', [ScheduleController::class, 'store'])->name('schedule.store');
//     Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('schedule.destroy');
// });
require __DIR__ . '/auth.php';