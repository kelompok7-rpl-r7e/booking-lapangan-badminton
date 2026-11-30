<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Pelanggan\BookingController as PelangganBookingController;
use App\Http\Controllers\Pelanggan\CheckoutController as PelangganCheckoutController;
use App\Http\Controllers\Pelanggan\RiwayatController as PelangganRiwayatController;
use App\Http\Controllers\Pelanggan\NotifikasiController as PelangganNotifikasiController;

use App\Http\Controllers\Pengelola\DashboardController as PengelolaDashboardController;
use App\Http\Controllers\Pengelola\VerifikasiController as PengelolaVerifikasiController;
use App\Http\Controllers\Pengelola\KelolaLapanganController as PengelolaKelolaLapanganController;
use App\Http\Controllers\Pengelola\LaporanController as PengelolaLaporanController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\GlobalLapanganController as AdminGlobalLapanganController;
use App\Http\Controllers\Admin\TransaksiController as AdminTransaksiController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Booking Lapangan Badminton
|--------------------------------------------------------------------------
*/

// Halaman Beranda / Katalog Awal (Landing Page)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rute Autentikasi Tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Rute Keluar (Logout)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// RUTE ROLE: PELANGGAN (Figma Hal 3, 4, 5, 6)
// ==========================================
Route::middleware(['auth', 'role:pelanggan'])->prefix('pelanggan')->name('pelanggan.')->group(function () {
    // Dashboard & Jadwal Real-time (Figma Hal 3)
    Route::get('/dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');
    Route::get('/api/slots', [PelangganBookingController::class, 'getSlots'])->name('slots');
    Route::post('/booking', [PelangganBookingController::class, 'store'])->name('booking.store');

    // Checkout & Pembayaran (Figma Hal 4)
    Route::get('/checkout/{id}', [PelangganCheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout/{id}/transfer', [PelangganCheckoutController::class, 'uploadTransfer'])->name('checkout.transfer');
    Route::post('/checkout/{id}/digital', [PelangganCheckoutController::class, 'payOnline'])->name('checkout.digital');
    Route::post('/checkout/{id}/online', [PelangganCheckoutController::class, 'payOnline'])->name('checkout.online');
    Route::get('/checkout/{id}/online', fn ($id) => redirect()->route('pelanggan.checkout', $id));

    // Riwayat Booking, Cancel, Reschedule (Figma Hal 5)
    Route::get('/riwayat', [PelangganRiwayatController::class, 'index'])->name('riwayat');
    Route::post('/riwayat/{id}/cancel', [PelangganRiwayatController::class, 'cancel'])->name('riwayat.cancel');
    Route::post('/riwayat/{id}/reschedule', [PelangganRiwayatController::class, 'reschedule'])->name('riwayat.reschedule');

    // Notifikasi (Figma Hal 6)
    Route::get('/notifikasi', [PelangganNotifikasiController::class, 'index'])->name('notifikasi');
    Route::post('/notifikasi/read-all', [PelangganNotifikasiController::class, 'markAllAsRead'])->name('notifikasi.readAll');
});

// ==========================================
// RUTE ROLE: PENGELOLA (Figma Hal 7, 8, 9)
// ==========================================
Route::middleware(['auth', 'role:pengelola'])->prefix('pengelola')->name('pengelola.')->group(function () {
    Route::get('/dashboard', [PengelolaDashboardController::class, 'index'])->name('dashboard');

    // Verifikasi Pembayaran (Figma Hal 8)
    Route::get('/verifikasi', [PengelolaVerifikasiController::class, 'index'])->name('verifikasi');
    Route::post('/verifikasi/{id}/setujui', [PengelolaVerifikasiController::class, 'setujui'])->name('verifikasi.setujui');
    Route::post('/verifikasi/{id}/tolak', [PengelolaVerifikasiController::class, 'tolak'])->name('verifikasi.tolak');

    // Kelola Lapangan (Figma Hal 7)
    Route::get('/lapangan', [PengelolaKelolaLapanganController::class, 'index'])->name('lapangan');
    Route::post('/lapangan', [PengelolaKelolaLapanganController::class, 'store'])->name('lapangan.store');
    Route::put('/lapangan/{id}', [PengelolaKelolaLapanganController::class, 'update'])->name('lapangan.update');
    Route::delete('/lapangan/{id}', [PengelolaKelolaLapanganController::class, 'destroy'])->name('lapangan.destroy');

    // Laporan & Statistik (Figma Hal 9)
    Route::get('/laporan', [PengelolaLaporanController::class, 'index'])->name('laporan');
});

// ==========================================
// RUTE ROLE: ADMIN (Figma Hal 10, 11, 12)
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Kelola Pengguna (Figma Hal 10)
    Route::get('/users', [AdminUserController::class, 'index'])->name('users');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{id}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggleActive');

    // Semua Lapangan (Figma Hal 11)
    Route::get('/lapangan', [AdminGlobalLapanganController::class, 'index'])->name('lapangan');

    // Transaksi Sistem (Figma Hal 12)
    Route::get('/transaksi', [AdminTransaksiController::class, 'index'])->name('transaksi');
});