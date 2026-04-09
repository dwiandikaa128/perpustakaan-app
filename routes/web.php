<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BukuController as AdminBukuController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\DendaController as AdminDendaController;
use App\Http\Controllers\Admin\InformationController as AdminInformationController;
use App\Http\Controllers\Admin\KelasJurusanController as AdminKelasJurusanController;
use App\Http\Controllers\Admin\KunjunganController as AdminKunjunganController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\BukuController as SiswaBukuController;
use App\Http\Controllers\Siswa\PeminjamanController as SiswaPeminjamanController;
use App\Http\Controllers\Siswa\ProfileController as SiswaProfileController;

use App\Http\Controllers\Admin\TrashController as AdminTrashController;

// Public
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isAdmin()
            ? redirect('/admin/dashboard')
            : redirect('/siswa/dashboard');
    }
    return view('landing');
})->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('login.admin');
Route::post('/login/siswa', [AuthController::class, 'loginSiswa'])->name('login.siswa');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [AdminKategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');
    Route::post('/kategori/{id}/restore', [AdminKategoriController::class, 'restore'])->name('kategori.restore');
    Route::delete('/kategori/{id}/force', [AdminKategoriController::class, 'forceDelete'])->name('kategori.forceDelete');

    Route::get('/buku/check-duplicate', [AdminBukuController::class, 'checkDuplicate'])->name('buku.checkDuplicate');
    Route::get('/buku', [AdminBukuController::class, 'index'])->name('buku.index');
    Route::post('/buku', [AdminBukuController::class, 'store'])->name('buku.store');
    Route::put('/buku/{buku}', [AdminBukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{buku}', [AdminBukuController::class, 'destroy'])->name('buku.destroy');
    Route::post('/buku/{id}/restore', [AdminBukuController::class, 'restore'])->name('buku.restore');
    Route::delete('/buku/{id}/force', [AdminBukuController::class, 'forceDelete'])->name('buku.forceDelete');

    Route::get('/siswa', [AdminSiswaController::class, 'index'])->name('siswa.index');
    Route::post('/siswa', [AdminSiswaController::class, 'store'])->name('siswa.store');
    Route::put('/siswa/{siswa}', [AdminSiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{siswa}', [AdminSiswaController::class, 'destroy'])->name('siswa.destroy');
    Route::post('/siswa/{id}/restore', [AdminSiswaController::class, 'restore'])->name('siswa.restore');
    Route::delete('/siswa/{id}/force', [AdminSiswaController::class, 'forceDelete'])->name('siswa.forceDelete');
    Route::post('/siswa/{siswa}/reset-password', [AdminSiswaController::class, 'resetPassword'])->name('siswa.resetPassword');

    Route::get('/kelas-jurusan', [AdminKelasJurusanController::class, 'index'])->name('kelas-jurusan.index');
    Route::post('/kelas', [AdminKelasJurusanController::class, 'storeKelas'])->name('kelas.store');
    Route::put('/kelas/{kela}', [AdminKelasJurusanController::class, 'updateKelas'])->name('kelas.update');
    Route::delete('/kelas/{kela}', [AdminKelasJurusanController::class, 'destroyKelas'])->name('kelas.destroy');
    Route::post('/kelas/{id}/restore', [AdminKelasJurusanController::class, 'restoreKelas'])->name('kelas.restore');
    Route::delete('/kelas/{id}/force', [AdminKelasJurusanController::class, 'forceDeleteKelas'])->name('kelas.forceDelete');
    
    Route::post('/jurusan', [AdminKelasJurusanController::class, 'storeJurusan'])->name('jurusan.store');
    Route::put('/jurusan/{jurusan}', [AdminKelasJurusanController::class, 'updateJurusan'])->name('jurusan.update');
    Route::delete('/jurusan/{jurusan}', [AdminKelasJurusanController::class, 'destroyJurusan'])->name('jurusan.destroy');
    Route::post('/jurusan/{id}/restore', [AdminKelasJurusanController::class, 'restoreJurusan'])->name('jurusan.restore');
    Route::delete('/jurusan/{id}/force', [AdminKelasJurusanController::class, 'forceDeleteJurusan'])->name('jurusan.forceDelete');

    Route::get('/peminjaman', [AdminPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/export-pdf', [AdminPeminjamanController::class, 'exportPdf'])->name('peminjaman.exportPdf');
    Route::get('/peminjaman/export-excel', [AdminPeminjamanController::class, 'exportExcel'])->name('peminjaman.exportExcel');
    Route::post('/peminjaman/{peminjaman}/approve', [AdminPeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::post('/peminjaman/{peminjaman}/reject', [AdminPeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::post('/peminjaman/{peminjaman}/return', [AdminPeminjamanController::class, 'returnBook'])->name('peminjaman.return');

    Route::post('/peminjaman/{peminjaman}/resolve-lost-verify', [AdminPeminjamanController::class, 'resolveLostVerify'])->name('peminjaman.resolveLostVerify');
    Route::post('/peminjaman/{peminjaman}/resolve-lost-fine', [AdminPeminjamanController::class, 'resolveLostFine'])->name('peminjaman.resolveLostFine');
    Route::post('/peminjaman/{peminjaman}/approve-extension', [AdminPeminjamanController::class, 'approveExtension'])->name('peminjaman.approveExtension');
    Route::post('/peminjaman/{peminjaman}/reject-extension', [AdminPeminjamanController::class, 'rejectExtension'])->name('peminjaman.rejectExtension');
    Route::post('/peminjaman/{peminjaman}/inspect-damage', [AdminPeminjamanController::class, 'inspectDamage'])->name('peminjaman.inspectDamage');
    Route::post('/peminjaman/{peminjaman}/send-overdue-notification', [AdminPeminjamanController::class, 'sendOverdueNotification'])->name('peminjaman.sendOverdueNotification');
    Route::post('/peminjaman/{peminjaman}/mark-no-damage', [AdminPeminjamanController::class, 'markNoDamage'])->name('peminjaman.markNoDamage');

    Route::get('/denda', [AdminDendaController::class, 'index'])->name('denda.index');
    Route::put('/denda/{peminjaman}/confirm-payment', [AdminDendaController::class, 'confirmPayment'])->name('denda.confirmPayment');
    Route::get('/denda/export-pdf', [AdminDendaController::class, 'exportPdf'])->name('denda.exportPdf');
    Route::get('/denda/export-excel', [AdminDendaController::class, 'exportExcel'])->name('denda.exportExcel');

    Route::put('/information', [AdminInformationController::class, 'update'])->name('information.update');

    Route::get('/kunjungan', [AdminKunjunganController::class, 'index'])->name('kunjungan.index');
    Route::post('/kunjungan', [AdminKunjunganController::class, 'store'])->name('kunjungan.store');

    Route::get('/activity-log', [AdminActivityLogController::class, 'index'])->name('activity-log.index');

    Route::get('/trash', [AdminTrashController::class, 'index'])->name('trash.index');
});

// Siswa
Route::prefix('siswa')->middleware(['auth', 'role:siswa'])->name('siswa.')->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/buku', [SiswaBukuController::class, 'index'])->name('buku.index');
    Route::post('/buku/pinjam', [SiswaBukuController::class, 'pinjam'])->name('buku.pinjam');
    Route::get('/peminjaman', [SiswaPeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/profile', [SiswaProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [SiswaProfileController::class, 'update'])->name('profile.update');
    Route::post('/peminjaman/{peminjaman}/report-lost', [SiswaPeminjamanController::class, 'reportLost'])->name('peminjaman.report-lost');
    Route::post('/peminjaman/{peminjaman}/extend', [SiswaPeminjamanController::class, 'requestExtension'])->name('peminjaman.extend');
});
