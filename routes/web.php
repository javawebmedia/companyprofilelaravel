<?php

use Illuminate\Support\Facades\Route;
// login controller
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\DasborController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KonfigurasiController;
use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AksesLevelController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\UnitKerjaController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\PanduanController;
use App\Http\Controllers\Admin\KategoriDownloadController;
use App\Http\Controllers\Admin\JenisUnitKerjaController;

// Homepage front end
Route::get('/', [LoginController::class, 'index']);
// routes login
Route::get('/login', [LoginController::class, 'index']);
Route::post('proses-login', [LoginController::class, 'proses']);
Route::get('login/logout', [LoginController::class, 'logout']);
Route::get('logout', [LoginController::class, 'logout']);
Route::get('reset', [LoginController::class, 'reset']);
Route::post('login/proses-reset', [LoginController::class, 'prosesReset']);
Route::get('ganti-password/{token}', [LoginController::class, 'gantiPassword'])->name('reset.password');
Route::post('proses-ganti-password', [LoginController::class, 'prosesGantiPassword']);
Route::post('refresh-chaptcha', [LoginController::class, 'refreshChaptcha']);

// admin
Route::middleware(['checklogin'])->prefix('admin')->group(function () {
    // admin dasbor
    Route::get('dasbor', [DasborController::class, 'index']);
    // galeri
    Route::get('galeri', [GaleriController::class, 'index']);
    Route::post('galeri/proses-tambah', [GaleriController::class, 'prosesTambah']);
    Route::get('galeri/activate/{id}', [GaleriController::class, 'activate']);
    Route::post('galeri/proses-edit', [GaleriController::class, 'prosesEdit']);
    Route::get('galeri/delete/{id}', [GaleriController::class, 'delete']);
    // panduan
    Route::get('panduan', [PanduanController::class, 'index']);
    Route::get('panduan/unduh/{id}', [PanduanController::class, 'unduh']);
    // unit-kerja
    Route::get('jenis-unit-kerja', [JenisUnitKerjaController::class, 'index']);
    Route::post('jenis-unit-kerja/proses-tambah', [JenisUnitKerjaController::class, 'prosesTambah']);
    Route::get('jenis-unit-kerja/activate/{id}', [JenisUnitKerjaController::class, 'activate']);
    Route::post('jenis-unit-kerja/proses-edit', [JenisUnitKerjaController::class, 'prosesEdit']);
    Route::get('jenis-unit-kerja/delete/{id}', [JenisUnitKerjaController::class, 'delete']);
    // unit-kerja
    Route::get('unit-kerja', [UnitKerjaController::class, 'index']);
    Route::post('unit-kerja/proses-tambah', [UnitKerjaController::class, 'prosesTambah']);
    Route::get('unit-kerja/edit/{id}', [UnitKerjaController::class, 'edit']);
    Route::get('unit-kerja/activate/{id}', [UnitKerjaController::class, 'activate']);
    Route::post('unit-kerja/proses-edit', [UnitKerjaController::class, 'prosesEdit']);
    Route::get('unit-kerja/delete/{id}', [UnitKerjaController::class, 'delete']);
    // download
    Route::get('download', [DownloadController::class, 'index']);
    Route::post('download/proses-tambah', [DownloadController::class, 'prosesTambah']);
    Route::get('download/unduh/{id}', [DownloadController::class, 'unduh']);
    Route::get('download/kategori-download/{id}', [DownloadController::class, 'kategoriDownload']);
    Route::get('download/edit/{id}', [DownloadController::class, 'edit']);
    Route::post('download/proses-edit', [DownloadController::class, 'prosesEdit']);
    Route::get('download/delete/{id}', [DownloadController::class, 'delete']);
     // akun
    Route::get('akun', [AkunController::class, 'index']);
    Route::post('akun/proses', [AkunController::class, 'proses']);
    Route::post('akun/update-foto', [AkunController::class, 'updateFoto']);
    Route::get('akun/login-as', [AkunController::class, 'loginAs']);
    Route::get('akun/logs', [AkunController::class, 'logs']);
     // berita
    Route::get('berita', [BeritaController::class, 'index']);
    Route::get('berita/tambah', [BeritaController::class, 'tambah']);
    Route::get('berita/media', [BeritaController::class, 'media']);
    Route::post('berita/proses-tambah', [BeritaController::class, 'prosesTambah']);
    Route::get('berita/edit/{id}', [BeritaController::class, 'edit']);
    Route::get('berita/activate/{id}', [BeritaController::class, 'activate']);
    Route::post('berita/proses-edit', [BeritaController::class, 'prosesEdit']);
    Route::post('berita/proses', [BeritaController::class, 'proses']);
    Route::get('berita/delete/{id}', [BeritaController::class, 'delete']);
    Route::post('berita/proses-unggah', [BeritaController::class, 'prosesUnggah']);
    Route::delete('berita/delete-media/{id}', [BeritaController::class, 'deleteMedia']);
    // kategori
    Route::get('kategori', [KategoriController::class, 'index']);
    Route::post('kategori/proses-tambah', [KategoriController::class, 'prosesTambah']);
    Route::get('kategori/activate/{id}', [KategoriController::class, 'activate']);
    Route::post('kategori/proses-edit', [KategoriController::class, 'prosesEdit']);
    Route::get('kategori/delete/{id}', [KategoriController::class, 'delete']);
    // akses-level
    Route::get('akses-level', [AksesLevelController::class, 'index']);
    Route::get('akses-level/urutkan', [AksesLevelController::class, 'urutkan']);
    Route::post('akses-level/update-urutan', [AksesLevelController::class, 'updateUrutan']);
    Route::post('akses-level/proses-tambah', [AksesLevelController::class, 'prosesTambah']);
    Route::get('akses-level/edit/{id}', [AksesLevelController::class, 'edit']);
    Route::post('akses-level/proses-edit', [AksesLevelController::class, 'prosesEdit']);
    Route::get('akses-level/delete/{id}', [AksesLevelController::class, 'delete']);
    Route::get('akses-level/menu/{id}', [AksesLevelController::class, 'menu']);
    Route::post('akses-level/update-menu', [AksesLevelController::class, 'updateMenu']);
    // menu
    Route::get('menu', [MenuController::class, 'index']);
    Route::get('menu/urutkan', [MenuController::class, 'urutkan']);
    Route::post('menu/update-urutan', [MenuController::class, 'updateUrutan']);
    Route::post('menu/proses-tambah', [MenuController::class, 'prosesTambah']);
    Route::get('menu/edit/{id}', [MenuController::class, 'edit']);
    Route::get('menu/activate/{id}', [MenuController::class, 'activate']);
    Route::get('menu/urutan/{id}', [MenuController::class, 'urutan']);
    Route::post('menu/proses-edit/{id} ', [MenuController::class, 'prosesEdit']);
    Route::get('menu/delete/{id}', [MenuController::class, 'delete']);
    Route::post('menu/proses', [MenuController::class, 'proses']);
    // user
    Route::get('user', [UserController::class, 'index']);
    Route::post('user/proses', [UserController::class, 'proses']);
    Route::post('user/proses-tambah', [UserController::class, 'prosesTambah']);
    Route::get('user/edit/{id}', [UserController::class, 'edit']);
    Route::get('user/login-as/{id}', [UserController::class, 'loginAs']);
    Route::get('user/activate/{id}', [UserController::class, 'activate']);
    Route::post('user/proses-edit', [UserController::class, 'prosesEdit']);
    Route::get('user/delete/{id}', [UserController::class, 'delete']);
     // konfigurasi
    Route::get('konfigurasi', [KonfigurasiController::class, 'index']);
    Route::post('konfigurasi/proses', [KonfigurasiController::class, 'proses']);
    Route::get('konfigurasi/email', [KonfigurasiController::class, 'email']);
    Route::post('konfigurasi/proses-email', [KonfigurasiController::class, 'prosesEmail']);
    Route::get('konfigurasi/pesan', [KonfigurasiController::class, 'pesan']);
    Route::post('konfigurasi/proses-pesan', [KonfigurasiController::class, 'prosesPesan']);
    Route::get('konfigurasi/logo', [KonfigurasiController::class, 'logo']);
    Route::post('konfigurasi/proses-logo', [KonfigurasiController::class, 'prosesLogo']);
    Route::get('konfigurasi/icon', [KonfigurasiController::class, 'icon']);
    Route::post('konfigurasi/proses-icon', [KonfigurasiController::class, 'prosesIcon']);
    Route::get('konfigurasi/banner', [KonfigurasiController::class, 'banner']);
    Route::post('konfigurasi/proses-banner', [KonfigurasiController::class, 'prosesBanner']);
    Route::get('konfigurasi/logo-laporan', [KonfigurasiController::class, 'logoLaporan']);
    Route::post('konfigurasi/proses-logo-laporan', [KonfigurasiController::class, 'prosesLogoLaporan']);
});