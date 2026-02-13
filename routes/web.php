<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Semua rute web aplikasi didefinisikan di sini.
| Middleware 'auth' memastikan hanya pengguna login yang bisa mengakses rute tertentu.
*/

// Halaman utama (setelah login)
Route::get('/', [DashboardController::class, 'index'])->name('home')->middleware('auth');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::view('login', 'auth.login')->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute untuk user yang sudah login
Route::middleware('auth')->group(function () {
    // Profil (singleton)
    Route::singleton('profile', ProfileController::class);

    // Manajemen user (khusus admin)
    Route::resource('user', UserController::class)->middleware('can:admin');
});

// pelanggan
Route::middleware('auth')->group(function(){

    Route::resource('pelanggan', PelangganController::class);
});

// Kategori
Route::middleware('auth')->group(function(){

    Route::resource('kategori', KategoriController::class)->middleware('can:admin');
});

// produk
Route::middleware('auth')->group(function(){

    Route::resource('produk', ProdukController::class);
});

// stok
Route::middleware('auth')->group(function(){

    Route::get('stok/produk',[StokController::class,'produk'])->name('stok.produk');
    Route::resource('stok',StokController::class)->only('index','create','store','destroy');
});


// Transaksi
Route::middleware('auth')->group(function () {
    Route::get('transaksi/produk', [TransaksiController::class, 'produk'])
        ->name('transaksi.produk');

    Route::get('transaksi/pelanggan', [TransaksiController::class, 'pelanggan'])
        ->name('transaksi.pelanggan');
        
    Route::get('transaksi/{transaksi}/cetak', [TransaksiController::class, 'cetak'])
        ->name('transaksi.cetak');
        
    Route::post('transaksi/pelanggan', [TransaksiController::class, 'addPelanggan'])
        ->name('transaksi.pelanggan.add');

    Route::resource('transaksi', TransaksiController::class)->except('edit', 'update');

    Route::get('cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    
    Route::resource('cart', CartController::class)->except('create', 'show', 'edit')
        ->parameters(['cart' => 'hash']);
});


// Laporan
Route::middleware('auth')->group(function () {
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/harian', [LaporanController::class, 'harian'])->name('laporan.harian');
    Route::get('laporan/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
});


Route::get('/produk-terlaris', [App\Http\Controllers\TransaksiController::class, 'produkTerlaris'])
    ->name('produk.terlaris');




