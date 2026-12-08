<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\Student\BerandaController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Root URL diarahkan sesuai status autentikasi
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : (Auth::user()->hasCompletedOnboarding() ? 'beranda' : 'onboarding'))
        : redirect()->route('login');
});


// Fallback route untuk melayani file storage secara langsung di Windows tanpa symlink
Route::get('/storage/{path}', function ($path) {
    $publicPath = public_path('storage/' . $path);
    if (file_exists($publicPath)) {
        return response()->file($publicPath);
    }
    $storagePath = storage_path('app/public/' . $path);
    if (file_exists($storagePath)) {
        return response()->file($storagePath);
    }
    abort(404);
})->where('path', '.*');

// 1. OTENTIKASI (LOGIN & REGISTER - GUEST)
Route::middleware('guest')->group(function () {
    // Langkah 1: Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    // Langkah 2: Register
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// 2. HALAMAN PENGGUNA TERAUTENTIKASI (AUTH)
Route::middleware('auth')->group(function () {
    // Langkah 3: Onboarding Siswa (Pilih Kelas & Rombel)
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    // Beranda Siswa
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

    // Materi Pembelajaran Siswa
    Route::get('/materi-kelas-10', [MateriController::class, 'kelas10'])->name('materi.kelas10');
    Route::get('/materi-kelas-11', [MateriController::class, 'kelas11'])->name('materi.kelas11');
    Route::get('/materi/kelas-{kelas}/bab-{bab}', [MateriController::class, 'show'])->name('materi.show');

    // Profil Pengguna & Portofolio Karya Siswa
    Route::get('/profil', [\App\Http\Controllers\Student\ProfileController::class, 'index'])->name('profil');
    Route::post('/profil/foto', [\App\Http\Controllers\Student\ProfileController::class, 'updatePhoto'])->name('profil.foto.update');
    Route::post('/profil/foto/hapus', [\App\Http\Controllers\Student\ProfileController::class, 'removePhoto'])->name('profil.foto.remove');
    Route::post('/profil/portfolio', [\App\Http\Controllers\Student\ProfileController::class, 'storePortfolio'])->name('profil.portfolio.store');
    Route::put('/profil/portfolio/{portfolio}', [\App\Http\Controllers\Student\ProfileController::class, 'updatePortfolio'])->name('profil.portfolio.update');
    Route::delete('/profil/portfolio/{portfolio}', [\App\Http\Controllers\Student\ProfileController::class, 'destroyPortfolio'])->name('profil.portfolio.destroy');

    // Ujian Pemantapan Siswa (UTS / UAS - DB::transaction & Timer)
    Route::get('/ujian', [\App\Http\Controllers\Student\ExamController::class, 'index'])->name('ujian.index');
    Route::get('/ujian/{exam}', [\App\Http\Controllers\Student\ExamController::class, 'show'])->name('ujian.show');
    Route::post('/ujian/{exam}/submit', [\App\Http\Controllers\Student\ExamController::class, 'submit'])->name('ujian.submit');
    Route::get('/ujian/hasil/{session}', [\App\Http\Controllers\Student\ExamController::class, 'result'])->name('ujian.result');
    Route::post('/ujian/remedial/{session}', [\App\Http\Controllers\Student\ExamController::class, 'startRemedial'])->name('ujian.remedial.start');
});

// 3. HALAMAN KHUSUS ADMIN
Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    // Langkah 1: Dashboard Ringkasan
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Langkah 2: Kelola Ujian Pemantapan & Sakelar Kontrol
    Route::get('/ujian', [\App\Http\Controllers\Admin\ExamControlController::class, 'index'])->name('ujian.index');
    Route::post('/ujian', [\App\Http\Controllers\Admin\ExamControlController::class, 'storeExam'])->name('ujian.store');
    Route::put('/ujian/{exam}', [\App\Http\Controllers\Admin\ExamControlController::class, 'updateExam'])->name('ujian.update');
    Route::delete('/ujian/{exam}', [\App\Http\Controllers\Admin\ExamControlController::class, 'destroyExam'])->name('ujian.destroy');
    Route::post('/ujian/{exam}/toggle', [\App\Http\Controllers\Admin\ExamControlController::class, 'toggle'])->name('ujian.toggle');

    // Kelola Bank Soal per Ujian
    Route::get('/ujian/{exam}/soal', [\App\Http\Controllers\Admin\ExamControlController::class, 'questions'])->name('ujian.soal.index');
    Route::post('/ujian/{exam}/soal', [\App\Http\Controllers\Admin\ExamControlController::class, 'storeQuestion'])->name('ujian.soal.store');
    Route::put('/ujian/soal/{question}', [\App\Http\Controllers\Admin\ExamControlController::class, 'updateQuestion'])->name('ujian.soal.update');
    Route::delete('/ujian/soal/{question}', [\App\Http\Controllers\Admin\ExamControlController::class, 'destroyQuestion'])->name('ujian.soal.destroy');

    // Penugasan Remedial oleh Guru
    Route::post('/ujian/session/{session}/remedial', [\App\Http\Controllers\Admin\ExamControlController::class, 'grantRemedial'])->name('ujian.session.remedial');
    Route::post('/ujian/session/{session}/reset', [\App\Http\Controllers\Admin\ExamControlController::class, 'resetSession'])->name('ujian.session.reset');

    // Langkah 3: CRUD Master Data Rombel
    Route::resource('rombel', \App\Http\Controllers\Admin\RombelController::class)->except(['create', 'edit']);

    // Kelola Tautan Google Form Per Bab
    Route::resource('materi-link', \App\Http\Controllers\Admin\MateriLinkController::class)->only(['index', 'update', 'destroy']);

    // Langkah 4: Grafik Statistik Nilai (Chart.js)
    Route::get('/statistik', [\App\Http\Controllers\Admin\StatistikController::class, 'index'])->name('statistik');

    // Rekapitulasi & Laporan Cetak Format A4 Resmi, Export PDF & Excel
    Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/cetak-a4', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakA4'])->name('laporan.cetak-a4');
    Route::get('/laporan/export-pdf', [\App\Http\Controllers\Admin\LaporanController::class, 'exportPdf'])->name('laporan.export-pdf');
    Route::get('/laporan/export-excel', [\App\Http\Controllers\Admin\LaporanController::class, 'exportExcel'])->name('laporan.export-excel');
    Route::get('/laporan/export-csv', [\App\Http\Controllers\Admin\LaporanController::class, 'exportCsv'])->name('laporan.export-csv');
});
