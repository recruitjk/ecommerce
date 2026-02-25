<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthPetugasAdminController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\CartController;

Route::prefix('petugas')->group(function () {

    Route::get('/kelola-pesanan', [PesananController::class, 'index'])
        ->name('petugas.pesanan.index');

    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])
        ->name('petugas.pesanan.show');

    Route::put('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])
        ->name('petugas.pesanan.updateStatus');

    Route::get('/kelola-produk', [ProdukController::class, 'index'])
        ->name('petugas.produk.index');

    Route::post('/produk', [ProdukController::class, 'store'])
        ->name('petugas.produk.store');

    Route::put('/produk/{produk}', [ProdukController::class, 'update'])
        ->name('petugas.produk.update');

    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])
        ->name('petugas.produk.destroy');

    Route::get('/kelola-laporan', [LaporanController::class, 'index'])
        ->name('petugas.laporan.index');

    Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])
        ->name('petugas.laporan.show');

    Route::put('/laporan/{laporan}/status', [LaporanController::class, 'updateStatus'])
        ->name('petugas.laporan.updateStatus');

    Route::post('/laporan/{laporan}/tanggapan', [TanggapanController::class, 'store'])
        ->name('petugas.tanggapan.store');

});

Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index']);

// Route handled by ProdukController@index which provides `$produks`

Route::get('/dashboard-admin', function () {
 return view('dashboard-admin');
});

Route::get('/kelola-petugas', function () {
 return view('kelola-petugas');
});

// Cart routes (user)
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/keranjang/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
// Checkout page (placeholder)
Route::get('/keranjang/checkout', [CartController::class, 'checkoutPage'])->name('cart.checkout.page');

// login page
Route::get('/login-petugas-admin', [AuthPetugasAdminController::class, 'index']);

// proses login
Route::post('/login-petugas-admin', [AuthPetugasAdminController::class, 'login']);

// logout
Route::get('/logout-petugas-admin', [AuthPetugasAdminController::class, 'logout']);



Route::get('/dashboard', function () {
    if (!session('user_login')) {
        return redirect('/login');
    }
    return view('dashboard');
})->name('dashboard');

Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'loginProcess']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/forgot-password', [ForgotPasswordController::class, 'viewForgot']);
Route::post('/forgot-password', [ForgotPasswordController::class, 'checkUser']);

Route::get('/reset-password/{id}', [ForgotPasswordController::class, 'viewReset']);
Route::post('/reset-password', [ForgotPasswordController::class, 'updatePassword']);
Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/', function () {
    return view('welcome');
});
