<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
// Admin Controller
use App\Http\Controllers\Admin\WargaController as AdminWargaController;
use App\Http\Controllers\Admin\PetugasController as AdminPetugasController;
use App\Http\Controllers\Admin\SampahController as AdminSampahController;
use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\TentangKamiController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TransaksiController as AdminTransaksiController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;

// Petugas Controller
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\TransaksiController as PetugasTransaksiController;
use App\Http\Controllers\Petugas\WargaController as PetugasWargaController;

// Feedback Controller
use App\Http\Controllers\FeedbackController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/artikel', [\App\Http\Controllers\ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{id}', [\App\Http\Controllers\ArtikelController::class, 'show'])->name('artikel.show');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware(['auth', 'checkRole:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Route dashboard untuk AJAX pie chart
    Route::get('/dashboard/pie-data', [AdminDashboardController::class, 'pieData'])->name('admin.dashboard.pieData');

    // Data Master
    Route::resource('/data-warga', AdminWargaController::class)
        ->names('admin.warga')
        ->parameters(['data-warga' => 'warga']);
    Route::resource('/data-petugas', AdminPetugasController::class)
        ->names('admin.petugas')
        ->parameters(['data-petugas' => 'petugas_id']);
    Route::resource('/data-sampah', AdminSampahController::class)
        ->names('admin.sampah')
        ->parameters(['data-sampah' => 'sampah']);

    // Manajemen Konten
    Route::resource('/data-artikel', AdminArtikelController::class)->names('admin.artikel');

    // Transaksi
    Route::resource('/transaksi', AdminTransaksiController::class)->names('admin.transaksi');
    Route::get('/transaksi/print/{transaksi}', [AdminTransaksiController::class, 'print'])->name('admin.transaksi.print');



    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('/laporan/print', [AdminLaporanController::class, 'print'])->name('admin.laporan.print');
    // Route::get('', 'AdminTransaksiController@print')->name('admin.transaksi.print');

    // Pengaturan
    Route::get('/tentang-kami', [TentangKamiController::class, 'index'])->name('admin.tentang_kami.index');
    Route::post('/tentang-kami', [TentangKamiController::class, 'store'])->name('admin.tentang_kami.store');
    Route::put('/tentang-kami/update/{id}', [TentangKamiController::class, 'update'])->name('admin.tentang_kami.update');

    // Feedback
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('admin.feedback.index');
    Route::delete('/feedback/{id}', [FeedbackController::class, 'destroy'])->name('admin.feedback.destroy');
});

Route::middleware(['auth', 'checkRole:petugas'])->prefix('petugas')->group(function () {
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('petugas.dashboard');

    // Data Master
    Route::resource('/data-warga', PetugasWargaController::class)->names('petugas.warga');
    // Transaksi
    Route::resource('/transaksi', PetugasTransaksiController::class)->names('petugas.transaksi');
    Route::get('/transaksi/print/{transaksi}', [PetugasTransaksiController::class, 'print'])->name('petugas.transaksi.print');
});

// Route untuk kepala desa
Route::middleware(['auth', 'checkRole:kepala_desa'])->prefix('kepala-desa')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\KepalaDesa\DashboardController::class, 'index'])->name('kepala_desa.dashboard');
    Route::get('/dashboard/pie-data', [App\Http\Controllers\KepalaDesa\DashboardController::class, 'pieData'])->name('kepala_desa.dashboard.pieData');
    Route::get('/laporan', [App\Http\Controllers\KepalaDesa\LaporanController::class, 'index'])->name('kepala_desa.laporan');
    Route::get('/laporan/print', [App\Http\Controllers\KepalaDesa\LaporanController::class, 'print'])->name('kepala_desa.laporan.print');
});

Route::middleware(['auth', 'checkRole:admin,petugas'])->prefix('admin/pengaturan')->name('admin.pengaturan.')->group(function () {
    Route::get('edit-profil', [\App\Http\Controllers\Admin\PengaturanController::class, 'editProfil'])->name('edit_profil');
    Route::put('edit-profil', [\App\Http\Controllers\Admin\PengaturanController::class, 'updateProfil'])->name('update_profil');
    Route::get('edit-lokasi', [\App\Http\Controllers\Admin\LokasiKamiController::class, 'edit'])->name('edit_lokasi');
    Route::put('edit-lokasi', [\App\Http\Controllers\Admin\LokasiKamiController::class, 'update'])->name('update_lokasi');
    Route::get('edit-tentang-kami', [\App\Http\Controllers\Admin\TentangKamiController::class, 'index'])->name('edit_tentang_kami');
    Route::post('edit-tentang-kami', [\App\Http\Controllers\Admin\TentangKamiController::class, 'store'])->name('store_tentang_kami');
    Route::put('edit-tentang-kami/{id}', [\App\Http\Controllers\Admin\TentangKamiController::class, 'update'])->name('update_tentang_kami');
});

// Pengaturan/Edit Profil
Route::middleware(['auth'])->group(function () {
    Route::get('/pengaturan/edit-profil', [\App\Http\Controllers\Admin\PengaturanController::class, 'editProfil'])->name('admin.pengaturan.edit_profil');
    Route::put('/pengaturan/edit-profil', [\App\Http\Controllers\Admin\PengaturanController::class, 'updateProfil'])->name('admin.pengaturan.update_profil');
});

// Feedback (Frontend, tanpa login)
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/feedback', function() {
    return view('pages.feedback');
})->name('feedback.form');

/*
Route::middleware(['auth', 'checkRole:admin'])->prefix('admin')->group(function () {
    // Feedback
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('admin.feedback.index');
    Route::delete('/feedback/{id}', [FeedbackController::class, 'destroy'])->name('admin.feedback.destroy');
});
*/

Route::post('logout', [AuthController::class, 'logout'])->name('logout');
