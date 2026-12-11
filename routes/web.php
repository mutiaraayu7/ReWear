<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\berandacontroller;
use App\Http\Controllers\BiteshipWebhookController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\daftarcontroler;
use App\Http\Controllers\dashboardcontroller;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', [berandacontroller::class, 'tampilBeranda'])->name('beranda');

Route::get('/katalog', [KatalogController::class, 'index'])->name('catalog');
Route::get('/donasi', [DonasiController::class, 'index'])->name('donation');
Route::get('/bantuan', [PengaduanController::class, 'index'])->name('help');
Route::post('/webhooks/midtrans', MidtransWebhookController::class)->name('webhooks.midtrans');
Route::post('/webhooks/biteship', BiteshipWebhookController::class)->name('webhooks.biteship');

Route::get('/barang/{barang}', [BarangController::class, 'show'])
    ->whereNumber('barang')
    ->name('barang.show');

Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/{barang}', [WishlistController::class, 'store'])
    ->whereNumber('barang')
    ->name('wishlist.store');
Route::delete('/wishlist/{barang}', [WishlistController::class, 'destroy'])
    ->whereNumber('barang')
    ->name('wishlist.destroy');

Route::middleware('guest')->group(function () {
    Route::get('/login', [loginController::class, 'tampilLogin'])->name('login');
    Route::post('/login', [loginController::class, 'prosesLogin'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    Route::get('/daftar', [daftarcontroler::class, 'index'])->name('daftar');
    Route::post('/daftar', [daftarcontroler::class, 'store'])->name('daftar.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [dashboardcontroller::class, 'tampilDashboard'])->name('dashboard');
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/logout', [loginController::class, 'logout'])->name('logout');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])
        ->whereNumber('barang')
        ->name('barang.destroy');
    Route::post('/barang/{barang}/pengajuan', [BarangController::class, 'storePengajuan'])
        ->whereNumber('barang')
        ->name('pengajuan.store');
    Route::post('/barang/{barang}/chat', [ChatController::class, 'startForBarang'])
        ->whereNumber('barang')
        ->name('barang.chat.store');
    Route::get('/chat/{chat}', [ChatController::class, 'showDirect'])
        ->whereNumber('chat')
        ->name('chat.show');
    Route::post('/chat/{chat}', [ChatController::class, 'storeDirect'])
        ->whereNumber('chat')
        ->middleware('throttle:30,1')
        ->name('chat.store');
    Route::post('/pengajuan/{pengajuan}/deal', [dashboardcontroller::class, 'deal'])
        ->whereNumber('pengajuan')
        ->name('pengajuan.deal');
    Route::get('/pengajuan/{pengajuan}/chat', [ChatController::class, 'show'])
        ->whereNumber('pengajuan')
        ->name('pengajuan.chat.show');
    Route::post('/pengajuan/{pengajuan}/chat', [ChatController::class, 'store'])
        ->whereNumber('pengajuan')
        ->middleware('throttle:30,1')
        ->name('pengajuan.chat.store');
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi');
    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])
        ->whereNumber('transaksi')
        ->name('transaksi.show');
    Route::get('/pengajuan/{pengajuan}/checkout', [TransaksiController::class, 'checkout'])
        ->whereNumber('pengajuan')
        ->name('transaksi.checkout');
    Route::post('/pengajuan/{pengajuan}/checkout', [TransaksiController::class, 'store'])
        ->whereNumber('pengajuan')
        ->name('transaksi.store');
    Route::post('/pengajuan/{pengajuan}/checkout/ongkir', [TransaksiController::class, 'quote'])
        ->whereNumber('pengajuan')
        ->middleware('throttle:10,1')
        ->name('transaksi.quote');
    Route::post('/transaksi/{transaksi}/pembayaran', [TransaksiController::class, 'startPayment'])
        ->whereNumber('transaksi')
        ->middleware('throttle:5,1')
        ->name('transaksi.payment');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/pengguna', [AdminController::class, 'pengguna'])->name('pengguna');
        Route::patch('/pengguna/{pengguna}/status', [AdminController::class, 'updatePenggunaStatus'])
            ->name('pengguna.status');
        Route::get('/barang', [AdminController::class, 'barang'])->name('barang');
        Route::delete('/barang/{barang}', [AdminController::class, 'destroyBarang'])
            ->name('barang.destroy');
        Route::get('/transaksi', [AdminController::class, 'transaksi'])->name('transaksi');
        Route::patch('/transaksi/{transaksi}/status', [AdminController::class, 'updateTransaksiStatus'])
            ->name('transaksi.status');
        Route::post('/pengiriman/{pengiriman}/retry', [AdminController::class, 'retryPengiriman'])
            ->whereNumber('pengiriman')
            ->name('pengiriman.retry');
        Route::get('/donasi', [AdminController::class, 'donasi'])->name('donasi');
        Route::patch('/donasi/{donasi}/status', [AdminController::class, 'updateDonasiStatus'])
            ->name('donasi.status');
        Route::get('/pengaduan', [AdminController::class, 'pengaduan'])->name('pengaduan');
        Route::patch('/pengaduan/{pengaduan}/status', [AdminController::class, 'updatePengaduanStatus'])
            ->name('pengaduan.status');
    });
