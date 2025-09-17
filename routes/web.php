<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotifikasiController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Kernel;

Route::get('/', function () {
    return redirect('/home');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
// Halaman beranda yang sama untuk semua role
Route::get('/home', [HomeController::class, 'index'])->middleware('auth')->name('home');

// Customer
Route::middleware(['auth', 'role:Customer'])->group(function () {
    Route::post('/pesan/{id}', [TransaksiController::class, 'beli'])->name('customer.beli');
    Route::post('/bayar/{id}', [TransaksiController::class, 'bayar'])->name('transaksi.bayar');
    Route::get('/transaksi/keranjang', [TransaksiController::class, 'keranjang'])->name('transaksi.keranjang');
    Route::post('/batal/{id}', [TransaksiController::class, 'batalkan'])->name('transaksi.batalkan');
    Route::post('/beli/{id}', [TransaksiController::class, 'store'])->name('beli');
    Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang.show');

    // 🔥 Route histori customer
    Route::get('/riwayat', [TransaksiController::class, 'historiCustomer'])->name('transaksi.historiCustomer');
});

// Petani
Route::middleware(['auth', 'role:Petani'])->group(function () {
    //Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::resource('barang', BarangController::class);
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/{id}/baca', [NotifikasiController::class, 'tandaiDibaca'])->name('notifikasi.baca');

    // 🔥 Route histori petani
    Route::get('/histori', [TransaksiController::class, 'historiPetani'])->name('transaksi.historiPetani');
});

// Admin
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin/transaksi', [TransaksiController::class, 'semuaTransaksi'])->name('admin.transaksi');

    // 🔥 Route histori admin
    Route::get('/admin/histori', [TransaksiController::class, 'historiAdmin'])->name('transaksi.historiAdmin');
});

// Route beli di luar middleware customer (bisa dihapus karena sudah dicover)
Route::post('/transaksi/beli/{id}', [TransaksiController::class, 'beli'])->name('transaksi.beli');
Route::post('/transaksi/batalkan/{id}', [TransaksiController::class, 'batalkan'])->name('transaksi.batalkan');
