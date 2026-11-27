<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminProdukController;
use App\Http\Controllers\AdminTransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AdminAuthController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login/do', [AdminAuthController::class, 'doLogin'])->middleware('guest');
Route::get('logout', [AdminAuthController::class, 'logout'])->middleware('auth');

Route::get('/', function () {
    $user = auth()->user();
    if ($user && $user->email === 'admin@gmail.com') {
        return redirect('/admin/dashboard');
    }
    return redirect('/user/dashboard');
})->middleware('auth');

Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->middleware('auth');

Route::prefix('/admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('/user', AdminUserController::class);
    Route::resource('/kategori', AdminKategoriController::class);
    Route::resource('/produk', AdminProdukController::class);
    Route::resource('transaksi', AdminTransaksiController::class);

    // Tambahan route transaksi detail, selesai, & struk
    Route::post('/transaksi/detail/tambah', [AdminTransaksiController::class, 'tambahDetail']);
    Route::post('/transaksi/detail/hapus/{id}', [AdminTransaksiController::class, 'hapusDetail']);
    Route::post('/transaksi/selesai/{id}', [AdminTransaksiController::class, 'selesai']);
    Route::get('/transaksi/{id}/struk', [AdminTransaksiController::class, 'struk']);
});