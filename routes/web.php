<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\MabuDashboardController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Perusahaan\PerusahaanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Landing Page)
Route::get('/', function () {
    return view('home');
})->name('home');

// Dashboard MABU - POV Pelamar / Jobseeker (butuh login & role jobseeker)
Route::middleware(['auth', 'role:jobseeker'])->prefix('dashboard')->name('mabu.')->group(function () {
    Route::get('/dashboard', MabuDashboardController::class)->name('dashboard');

    // Jadwal (pakai controller)
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal');
    Route::post('/jadwal', [ScheduleController::class, 'store'])->name('schedule.store');
    Route::put('/jadwal/{schedule}', [ScheduleController::class, 'update'])->name('schedule.update');
    Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('schedule.destroy');

    // Profil Pelamar
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/profil/data-diri', [ProfilController::class, 'dataDiri'])->name('profil.data-diri');
    Route::put('/profil/data-diri', [ProfilController::class, 'updateDataDiri'])->name('profil.data-diri.update');
    Route::get('/profil/pengalaman', [ProfilController::class, 'pengalaman'])->name('profil.pengalaman');
    Route::put('/profil/pengalaman', [ProfilController::class, 'updatePengalaman'])->name('profil.pengalaman.update');

    // Lowongan & Lamaran
    Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan');
    Route::get('/lowongan/search', [LowonganController::class, 'index'])->name('lowongan.search');
    Route::get('/lowongan/{jobPosting}', [LowonganController::class, 'show'])->name('lowongan.detail');
    Route::post('/lowongan/{jobPosting}/lamar', [JobApplicationController::class, 'store'])->name('lowongan.lamar');
    Route::delete('/lamaran/{jobApplication}', [JobApplicationController::class, 'destroy'])->name('lamaran.destroy');

    // API JSON untuk pencarian lowongan, filter jenis pekerjaan & filter lokasi
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/lowongan', [LowonganController::class, 'apiIndex'])->name('lowongan');
        Route::get('/jenis-pekerjaan', [LowonganController::class, 'apiJobTypes'])->name('jenis-pekerjaan');
        Route::get('/lokasi/provinsi', [LowonganController::class, 'apiProvinces'])->name('lokasi.provinsi');
        Route::get('/lokasi/kota', [LowonganController::class, 'apiCities'])->name('lokasi.kota');
        Route::get('/lokasi/kecamatan', [LowonganController::class, 'apiDistricts'])->name('lokasi.kecamatan');
        Route::get('/lokasi/desa', [LowonganController::class, 'apiVillages'])->name('lokasi.desa');
        Route::get('/notifikasi', [NotifikasiController::class, 'apiIndex'])->name('notifikasi');
        Route::get('/dokumen', [DokumenController::class, 'apiIndex'])->name('dokumen');
    });

    // Notifikasi Pelamar
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
    Route::patch('/notifikasi/read-all', [NotifikasiController::class, 'markAllAsRead'])->name('notifikasi.read-all');
    Route::patch('/notifikasi/{notification}/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');

    // Redirect sementara untuk route yang file view-nya belum lengkap
    Route::get('/rekomendasi', RekomendasiController::class)->name('rekomendasi');
    Route::get('/lamaran', [JobApplicationController::class, 'index'])->name('lamaran');
    Route::get('/cv', [CvController::class, 'index'])->name('cv');
    Route::get('/generate-cv', [CvController::class, 'index'])->name('generate-cv');
    Route::post('/cv/generate', [CvController::class, 'generate'])->name('cv.generate');
    Route::get('/cv/download', [CvController::class, 'download'])->name('cv.download');
    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen');
    Route::post('/dokumen', [DokumenController::class, 'store'])->name('dokumen.store');
    Route::post('/dokumen/{userDocument}/send', [DokumenController::class, 'send'])->name('dokumen.send');
    Route::delete('/dokumen/{userDocument}', [DokumenController::class, 'destroy'])->name('dokumen.destroy');
});

// Dashboard MABU - POV Perusahaan / Employer (butuh login & role employer)
Route::middleware(['auth', 'role:employer'])->prefix('perusahaan')->name('perusahaan.')->group(function () {
    Route::get('/dashboard', [PerusahaanController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [PerusahaanController::class, 'profil'])->name('profil');
    Route::get('/informasi-perusahaan', [PerusahaanController::class, 'informasiPerusahaan'])->name('informasi-perusahaan');
    Route::put('/informasi-perusahaan', [PerusahaanController::class, 'updateInformasiPerusahaan'])->name('informasi-perusahaan.update');
    Route::get('/lowongan', [PerusahaanController::class, 'lowonganIndex'])->name('lowongan.index');
    Route::get('/lowongan/create', [PerusahaanController::class, 'lowonganCreate'])->name('lowongan.create');
    Route::post('/lowongan', [PerusahaanController::class, 'lowonganStore'])->name('lowongan.store');
    Route::patch('/lowongan/{jobPosting}', [PerusahaanController::class, 'lowonganUpdate'])->name('lowongan.update');
    Route::delete('/lowongan/{jobPosting}', [PerusahaanController::class, 'lowonganDestroy'])->name('lowongan.destroy');
    Route::get('/pelamar', fn () => redirect()->to(route('perusahaan.dashboard') . '#daftar-pelamar'))->name('pelamar.index');
    Route::patch('/pelamar/{jobApplication}/status', [PerusahaanController::class, 'updateApplicationStatus'])->name('pelamar.status');
    Route::get('/pelamar/{jobApplication}/cv', [PerusahaanController::class, 'downloadApplicantCv'])->name('pelamar.cv');

    // API JSON wilayah.id untuk form alamat perusahaan & lowongan
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/lokasi/provinsi', [PerusahaanController::class, 'apiProvinces'])->name('lokasi.provinsi');
        Route::get('/lokasi/kota', [PerusahaanController::class, 'apiCities'])->name('lokasi.kota');
        Route::get('/notifikasi', [NotifikasiController::class, 'apiIndex'])->name('notifikasi');
        Route::get('/surat-masuk', [PerusahaanController::class, 'apiIncomingDocuments'])->name('surat-masuk');
    });
    Route::get('/kontrak', [PerusahaanController::class, 'kontrakIndex'])->name('kontrak.index');
    Route::post('/kontrak', [PerusahaanController::class, 'kontrakStore'])->name('kontrak.store');
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
    Route::patch('/notifikasi/read-all', [NotifikasiController::class, 'markAllAsRead'])->name('notifikasi.read-all');
    Route::patch('/notifikasi/{notification}/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');
});

// Dashboard MABU - POV Admin (butuh login & role admin; siap untuk Laravel Filament)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('main');
    Route::get('/kelola-user', [AdminController::class, 'kelolaUser'])->name('kelola-user');
    Route::put('/kelola-user/{user}', [AdminController::class, 'updateUser'])->name('kelola-user.update');
    Route::delete('/kelola-user/{user}', [AdminController::class, 'destroyUser'])->name('kelola-user.destroy');
    Route::get('/kelola-perusahaan', [AdminController::class, 'kelolaPerusahaan'])->name('kelola-perusahaan');
    Route::put('/kelola-perusahaan/{user}', [AdminController::class, 'updatePerusahaan'])->name('kelola-perusahaan.update');
    Route::delete('/kelola-perusahaan/{user}', [AdminController::class, 'destroyPerusahaan'])->name('kelola-perusahaan.destroy');
    Route::get('/profil', [AdminController::class, 'profil'])->name('profil');
});

// Setelah login, /dashboard diarahkan sesuai role user
Route::middleware('auth')->get('/dashboard', function (Request $request) {
    return redirect($request->user()->dashboardRoute());
})->name('dashboard');

// Manajemen akun (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
