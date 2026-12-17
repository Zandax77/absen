<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BkController;
use App\Http\Controllers\Kendali;
use App\Http\Controllers\PushSubscriptionController;

// Home & Umum
Route::get('', [Kendali::class, 'index']);
Route::get('logout', [Kendali::class, 'logout']);
Route::get('info', [Kendali::class, 'info']);
Route::view('petunjuk', 'petunjuk');
Route::redirect('rekapAbsen', '/rekapAbsen/');

// Petugas Absensi Kelas
Route::get('loginKelas', [Kendali::class, 'loginKelas']);
Route::post('prosesLoginKelas', [Kendali::class, 'prosesLoginKelas']);
Route::get('regPetugasKelas', [Kendali::class, 'regPetugasKelas']);
Route::post('simpanPetugasKelas', [Kendali::class, 'simpanPetugasKelas']);
Route::get('cek-kode-akun', [Kendali::class, 'cekKodeAkun']);
Route::get('absenKelas', [Kendali::class, 'absenKelas']);
Route::post('simpanAbsenKelas', [Kendali::class, 'simpanAbsenKelas']);
Route::post('laporAbsenNihil', [Kendali::class, 'laporAbsenNihil'])->name('petugas.laporNihil');
Route::post('petugas/password', [Kendali::class, 'updatePetugasPassword'])->name('petugas.password.update');

// Wali Kelas
Route::get('wali', [Kendali::class, 'loginWali']);
Route::post('prosesLoginWali', [Kendali::class, 'prosesLoginWali']);
Route::get('logoutWali', [Kendali::class, 'logoutWali']);
Route::get('regWaliKelas', [Kendali::class, 'regWali']);
Route::post('simpanWali', [Kendali::class, 'simpanWali']);
Route::get('infoWali', [Kendali::class, 'infoWali']);
Route::post('simpanAbsenKelasWali', [Kendali::class, 'simpanAbsenKelasWali']);
Route::get('hapusAbsen/{id}', [Kendali::class, 'hapusAbsen']);
Route::get('editAbsen/{id}', [Kendali::class, 'editAbsen']);
Route::post('updateAbsen/{id}', [Kendali::class, 'ubahAbsen']);
Route::post('wali/password', [Kendali::class, 'updateWaliPassword'])->name('wali.password.update');

// Guru BK
Route::get('bk', [BkController::class, 'loginForm']);
Route::post('prosesLoginBk', [BkController::class, 'login']);
Route::get('logoutBk', [BkController::class, 'logout']);
Route::get('infoBk', [BkController::class, 'dashboard']);
Route::post('simpanAbsenBk', [BkController::class, 'simpanAbsen']);
Route::post('updateAbsenBk/{id}', [BkController::class, 'updateAbsen']);
Route::get('hapusAbsenBk/{id}', [BkController::class, 'hapusAbsen']);
Route::post('bk/password', [BkController::class, 'updatePassword'])->name('bk.password.update');

// Web Push Notification (Wali Kelas & Guru BK)
Route::post('push/subscribe', [PushSubscriptionController::class, 'store'])->name('push.subscribe');
Route::post('push/unsubscribe', [PushSubscriptionController::class, 'destroy'])->name('push.unsubscribe');
Route::post('push/test', [PushSubscriptionController::class, 'test'])->name('push.test');

// Rekap Harian
Route::post('rekapHarian', [Kendali::class, 'rekapHarian']);
Route::get('rekapHarian', [Kendali::class, 'rekapHarian']);
Route::get('generalAbsen', [Kendali::class, 'detailAbsen']);

// Autentikasi Admin (Guest)
Route::get('admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::get('admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::post('admin/logout', [AdminController::class, 'logout']);

// Area Khusus Administrator (Protected Middleware)
Route::middleware(['admin'])->group(function () {
    Route::get('admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('admin/dashboard', [AdminController::class, 'dashboard']);

    // Persetujuan & Manajemen Petugas Kelas (diarahkan ke Dashboard)
    Route::get('operator', [Kendali::class, 'operator'])->name('admin.operator');
    Route::get('dataWali', [Kendali::class, 'dataWali'])->name('admin.dataWali');
    Route::get('setujui/{kode}', [Kendali::class, 'setujuiUser']);
    Route::get('blokir/{kode}', [Kendali::class, 'blokirUser']);
    Route::get('hapus/{kode}', [Kendali::class, 'hapusUser']);

    // Manajemen Akun Petugas Kelas & Wali Kelas (CRUD di Dashboard)
    Route::post('admin/petugas', [AdminController::class, 'storePetugas'])->name('admin.petugas.store');
    Route::post('admin/petugas/{id}/update', [AdminController::class, 'updatePetugas'])->name('admin.petugas.update');
    Route::post('admin/wali', [AdminController::class, 'storeWali'])->name('admin.wali.store');
    Route::post('admin/wali/{id}/update', [AdminController::class, 'updateWali'])->name('admin.wali.update');
    Route::get('admin/wali/{id}/delete', [AdminController::class, 'destroyWali'])->name('admin.wali.destroy');

    // Manajemen Akun Guru BK (CRUD & Import di Dashboard)
    Route::post('admin/bk', [AdminController::class, 'storeBk'])->name('admin.bk.store');
    Route::post('admin/bk/{id}/update', [AdminController::class, 'updateBk'])->name('admin.bk.update');
    Route::get('admin/bk/{id}/delete', [AdminController::class, 'destroyBk'])->name('admin.bk.destroy');
    Route::post('admin/bk/import', [AdminController::class, 'importBk'])->name('admin.bk.import');
    Route::get('admin/template/bk', [AdminController::class, 'downloadTemplateBk'])->name('admin.template.bk');
    Route::post('admin/bk/{id}/reset-password', [AdminController::class, 'resetBkPassword'])->name('admin.bk.resetPassword');
    Route::post('admin/bk/{id}/generate-share', [AdminController::class, 'generateBkSharePassword'])->name('admin.bk.generateShare');

    // Manajemen Siswa (CRUD)
    Route::post('admin/siswa', [AdminController::class, 'storeSiswa'])->name('admin.siswa.store');
    Route::post('admin/siswa/{id}/update', [AdminController::class, 'updateSiswa'])->name('admin.siswa.update');
    Route::get('admin/siswa/{id}/delete', [AdminController::class, 'destroySiswa'])->name('admin.siswa.destroy');
    Route::post('admin/siswa/delete-all', [AdminController::class, 'destroyAllSiswa'])->name('admin.siswa.destroyAll');

    // Import Data & Unduh Template (Excel & CSV)
    Route::post('admin/wali/import', [AdminController::class, 'importWali'])->name('admin.wali.import');
    Route::post('admin/siswa/import', [AdminController::class, 'importSiswa'])->name('admin.siswa.import');
    Route::get('admin/template/siswa/xlsx', [AdminController::class, 'downloadTemplateSiswaXlsx'])->name('admin.template.siswa.xlsx');
    Route::get('admin/template/wali/xlsx', [AdminController::class, 'downloadTemplateWaliXlsx'])->name('admin.template.wali.xlsx');
    Route::get('admin/template/siswa', [AdminController::class, 'downloadTemplateSiswa'])->name('admin.template.siswa');
    Route::get('admin/template/wali', [AdminController::class, 'downloadTemplateWali'])->name('admin.template.wali');
    // Pengaturan Nama & Logo Sekolah
    Route::post('admin/settings', [AdminController::class, 'updateSettings'])->name('admin.settings.update');

    // Ubah Password Admin & Reset Password Pengguna
    Route::post('admin/password', [AdminController::class, 'updatePassword'])->name('admin.password.update');
    Route::post('admin/petugas/{id}/reset-password', [AdminController::class, 'resetPetugasPassword'])->name('admin.petugas.resetPassword');
    Route::post('admin/petugas/{id}/generate-share', [AdminController::class, 'generatePetugasSharePassword'])->name('admin.petugas.generateShare');
    Route::post('admin/wali/{id}/reset-password', [AdminController::class, 'resetWaliPassword'])->name('admin.wali.resetPassword');
    Route::post('admin/wali/{id}/generate-share', [AdminController::class, 'generateWaliSharePassword'])->name('admin.wali.generateShare');
});
