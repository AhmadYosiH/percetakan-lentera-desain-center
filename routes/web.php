<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\AdminLayananController;
use App\Http\Controllers\AdminPesananController;
use App\Http\Controllers\HistoryHargaController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminTransaksiController;
use App\Http\Controllers\LaporanTransaksiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Homepage (public)
Route::get('/', [HomepageController::class, 'index'])->name('home');

// Notifikasi (public)
Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
Route::get('/notifikasi/unread', [NotifikasiController::class, 'countUnread'])->name('notifikasi.unread');
Route::get('/notifikasi/data', [NotifikasiController::class, 'getData'])->name('notifikasi.data');
Route::post('/notifikasi/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');

// Layanan (public)
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');

// Kontak (public)
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

// Login & Register (public)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Register (public)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Verifikasi Email (public)
Route::get('/verifikasi-email', [OtpController::class, 'showForm'])->name('otp.form');
Route::post('/verifikasi-email', [OtpController::class, 'verifyOtp'])->name('otp.verify');
Route::post('/verifikasi-email/resend', [OtpController::class, 'resendOtp'])->name('otp.resend');

// Semua route yang butuh login
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile user
    Route::get('/profile', function () {return view('profile');})->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Order (user)
    Route::get('/pesanan/create/{id}', [PesananController::class, 'create'])->name('pesanan.create');
    Route::post('/pesanan/store', [PesananController::class, 'store'])->name('pesanan.store');

    // Keranjang
    Route::get('/keranjang', [PesananController::class, 'keranjang'])->name('user.keranjang');
    Route::get('/keranjang/detail/{id}', [PesananController::class, 'detailJson']);
    Route::post('/keranjang/bayar', [PesananController::class, 'bayar'])->name('user.bayar');
    Route::delete('/keranjang/{id}', [PesananController::class, 'destroy'])->name('user.destroy');
    Route::post('/bayar', [PesananController::class, 'checkout'])->name('user.bayar');
    Route::get('/bayar', function() {
        return redirect()->route('user.keranjang');
    });

    // Halaman Status Pesanan (riwayat pesanan, nanti bisa diisi)
    Route::get('/history', [PesananController::class, 'historyPesanan'])->name('user.history');
    Route::get('/history/receipt/{orderId}', [PesananController::class, 'downloadReceipt'])->name('history.receipt');

    //Callback Midtrans
    Route::post('/midtrans/callback', [PesananController::class, 'handleCallback']);
    Route::get('/transaksi/kirim-struk/{orderId}', [PesananController::class, 'kirimStruk']);
});

// Semua route yang butuh login + role admin
Route::middleware(['auth', 'role:2'])->prefix('dashboard')->group(function () {
    // Dashboard user
    // Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Layanan
    Route::get('/layanan', [AdminLayananController::class, 'index'])->name('admin.layanan.index');
    Route::get('/layanan/create', [AdminLayananController::class, 'create'])->name('admin.layanan.create');
    Route::post('/layanan/store', [AdminLayananController::class, 'store'])->name('admin.layanan.store');
    Route::patch('/layanan/{id}/toggle', [AdminLayananController::class, 'toggle'])->name('admin.layanan.toggle');
    Route::get('/layanan/{id}/edit', [AdminLayananController::class, 'edit'])->name('admin.layanan.edit');
    Route::put('/layanan/{id}', [AdminLayananController::class, 'update'])->name('admin.layanan.update');
    Route::delete('/layanan/{id}', [AdminLayananController::class, 'destroy'])->name('admin.layanan.destroy');

    //  History Harga Layanan
    Route::get('/history', [HistoryHargaController::class, 'index'])->name('admin.history.index');
    
    // Pesanan
    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('admin.pesanan.index');
    Route::get('/pesanan/pending', [AdminPesananController::class, 'pesananPending'])->name('admin.pesanan.pending');
    Route::get('/pesanan/dalam-pengerjaan', [AdminPesananController::class, 'pesananDalamPengerjaan'])->name('admin.pesanan.dalamPengerjaan');
    Route::get('/pesanan/selesai', [AdminPesananController::class, 'pesananSelesai'])->name('admin.pesanan.selesai');
    //Route::patch('/pesanan/{id}/update-status', [AdminPesananController::class, 'updateStatus'])->name('admin.pesanan.updateStatus');
    Route::post('/pesanan/{id}/ubah-status', [AdminPesananController::class, 'ubahStatus'])->name('admin.pesanan.ubahStatus');
    Route::get('/pesanan/{id}/edit', [AdminPesananController::class, 'edit'])->name('admin.pesanan.edit');
    Route::patch('/pesanan/{id}/update-detail', [AdminPesananController::class, 'updateDetail'])->name('admin.pesanan.updateDetail');
    Route::delete('/pesanan/{id}', [AdminPesananController::class, 'destroy'])->name('admin.pesanan.destroy');

    // Riwayat Transaksi
    Route::get('/pembayaran', [AdminTransaksiController::class, 'index'])->name('admin.pembayaran.index');
    Route::get('/pembayaran/{id}', [AdminTransaksiController::class, 'show'])->name('admin.pembayaran.show');
    Route::get('/pembayaran/{order_id_midtrans}/export', [AdminTransaksiController::class, 'exportPdfAdmin'])->name('admin.transaksi.export');

    // Bayar di Tempat (Admin)
    Route::get('/bayar-di-tempat', [PesananController::class, 'formBayarDiTempat'])->name('admin.bayar_di_tempat');
    Route::post('/bayar-di-tempat', [PesananController::class, 'prosesBayarDiTempat'])->name('admin.bayar_di_tempat.proses');

    // Notifikasi
    Route::get('/pesanan/{id}/notifikasi', [AdminPesananController::class, 'notifikasiForm'])->name('admin.pesanan.notifikasi.form');
    Route::post('/pesanan/{id}/notifikasi', [AdminPesananController::class, 'kirimNotifikasi'])->name('admin.pesanan.notifikasi.kirim');

    // Admin User
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('admin.users.update');

    //Admin Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('/laporan/cari', [LaporanController::class, 'cari'])->name('admin.laporan.cari');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('admin.laporan.cetak');
    Route::get('laporan-transaksi', [LaporanTransaksiController::class, 'index'])->name('admin.laporan_transaksi.index');
    Route::get('laporan-transaksi/cari', [LaporanTransaksiController::class, 'cari'])->name('admin.laporan_transaksi.cari');
    Route::get('laporan-transaksi/cetak', [LaporanTransaksiController::class, 'cetak'])->name('admin.laporan_transaksi.cetak');
});
