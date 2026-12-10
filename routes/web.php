<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KetersediaanController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PencarianVenueController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\VenueController;
use Illuminate\Support\Facades\Route;

Route::middleware('isLogin')->group(function (): void {
    Route::get('/', [BerandaController::class, 'index'])->name('home');
    Route::get('/venue', [PencarianVenueController::class, 'index'])->name('venue.index');
    Route::get('/venue/{venue}', [VenueController::class, 'show'])->name('venue.show');
    Route::get('/venue/{venue}/ketersediaan', [KetersediaanController::class, 'show'])->name('venue.ketersediaan');
    Route::get('/syarat', [TermsController::class, 'index'])->name('terms');
});

Route::get('/venue/{venue}/rating', [VenueController::class, 'rating'])->name('venue.rating');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/lupa-password', [PasswordResetController::class, 'forgot'])->name('password.request');
Route::post('/lupa-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.store');

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('cek.login')->name('logout');

Route::middleware('cek.login')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{transaksi}/batal', [TransaksiController::class, 'batal'])->name('transaksi.batal');

    Route::get('/transaksi/{transaksi}/bayar', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::post('/transaksi/{transaksi}/bayar', [PembayaranController::class, 'bayar'])->name('pembayaran.bayar');

    Route::post('/transaksi/{transaksi}/rating', [RatingController::class, 'store'])->name('rating.store');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/profil/password', [ProfilController::class, 'editPassword'])->name('profil.password.edit');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});

Route::middleware(['cek.login', 'cek.role:pemilik'])->prefix('owner')->name('owner.')->group(function (): void {
    Route::get('/', [Owner\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/venue', [Owner\VenueController::class, 'index'])->name('venue.index');
    Route::get('/venue/create', [Owner\VenueController::class, 'create'])->name('venue.create');
    Route::post('/venue', [Owner\VenueController::class, 'store'])->name('venue.store');
    Route::get('/venue/{venue}/edit', [Owner\VenueController::class, 'edit'])->name('venue.edit');
    Route::put('/venue/{venue}', [Owner\VenueController::class, 'update'])->name('venue.update');
    Route::delete('/venue/{venue}', [Owner\VenueController::class, 'destroy'])->name('venue.destroy');

    Route::get('/lapangan', [Owner\LapanganController::class, 'index'])->name('lapangan.index');
    Route::get('/lapangan/create', [Owner\LapanganController::class, 'create'])->name('lapangan.create');
    Route::post('/lapangan', [Owner\LapanganController::class, 'store'])->name('lapangan.store');
    Route::get('/lapangan/{lapangan}/edit', [Owner\LapanganController::class, 'edit'])->name('lapangan.edit');
    Route::put('/lapangan/{lapangan}', [Owner\LapanganController::class, 'update'])->name('lapangan.update');
    Route::delete('/lapangan/{lapangan}', [Owner\LapanganController::class, 'destroy'])->name('lapangan.destroy');

    Route::get('/jadwal', [Owner\JadwalController::class, 'index'])->name('jadwal.index');
    Route::put('/jadwal/{venue}', [Owner\JadwalController::class, 'update'])->name('jadwal.update');

    Route::get('/transaksi', [Owner\TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/create', [Owner\TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [Owner\TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/transaksi/{transaksi}', [Owner\TransaksiController::class, 'show'])->name('transaksi.show');
    Route::post('/transaksi/{transaksi}/lunas', [Owner\TransaksiController::class, 'lunas'])->name('transaksi.lunas');
    Route::post('/transaksi/{transaksi}/batal', [Owner\TransaksiController::class, 'batal'])->name('transaksi.batal');

    Route::get('/rating', [Owner\RatingController::class, 'index'])->name('rating.index');
});

Route::middleware(['cek.login', 'cek.role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [Admin\UsersController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/role', [Admin\UsersController::class, 'updateRole'])->name('users.role');

    Route::get('/venue', [Admin\VenueController::class, 'index'])->name('venue.index');
    Route::get('/venue/{venue}', [Admin\VenueController::class, 'show'])->name('venue.show');
    Route::post('/venue/{venue}/toggle', [Admin\VenueController::class, 'toggle'])->name('venue.toggle');

    Route::get('/jenis-lapangan', [Admin\JenisLapanganController::class, 'index'])->name('jenis.index');
    Route::post('/jenis-lapangan', [Admin\JenisLapanganController::class, 'store'])->name('jenis.store');
    Route::put('/jenis-lapangan/{jenis}', [Admin\JenisLapanganController::class, 'update'])->name('jenis.update');
    Route::delete('/jenis-lapangan/{jenis}', [Admin\JenisLapanganController::class, 'destroy'])->name('jenis.destroy');

    Route::get('/wilayah', [Admin\WilayahController::class, 'index'])->name('wilayah.index');
    Route::post('/wilayah/provinsi', [Admin\WilayahController::class, 'storeProvinsi'])->name('wilayah.provinsi');
    Route::put('/wilayah/provinsi/{provinsi}', [Admin\WilayahController::class, 'updateProvinsi'])->name('wilayah.provinsi.update');
    Route::delete('/wilayah/provinsi/{provinsi}', [Admin\WilayahController::class, 'destroyProvinsi'])->name('wilayah.provinsi.destroy');
    Route::post('/wilayah/kota', [Admin\WilayahController::class, 'storeKota'])->name('wilayah.kota');
    Route::put('/wilayah/kota/{kota}', [Admin\WilayahController::class, 'updateKota'])->name('wilayah.kota.update');
    Route::delete('/wilayah/kota/{kota}', [Admin\WilayahController::class, 'destroyKota'])->name('wilayah.kota.destroy');
    Route::post('/wilayah/kecamatan', [Admin\WilayahController::class, 'storeKecamatan'])->name('wilayah.kecamatan');
    Route::put('/wilayah/kecamatan/{kecamatan}', [Admin\WilayahController::class, 'updateKecamatan'])->name('wilayah.kecamatan.update');
    Route::delete('/wilayah/kecamatan/{kecamatan}', [Admin\WilayahController::class, 'destroyKecamatan'])->name('wilayah.kecamatan.destroy');

    Route::get('/laporan', [Admin\LaporanController::class, 'index'])->name('laporan.index');

    Route::get('/transaksi', [Admin\TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('/transaksi/{transaksi}', [Admin\TransaksiController::class, 'show'])->name('transaksi.show');

    Route::get('/pembayaran', [Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/rating', [Admin\RatingController::class, 'index'])->name('rating.index');
});
