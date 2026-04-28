<?php

use Illuminate\Support\Facades\Route;
// Import semua controller yang relevan
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController; 
use App\Http\Controllers\UserController; 
use App\Http\Controllers\KeranjangController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController; // <-- ALIAS INI HARUS ADA
use App\Http\Controllers\Admin\AdminDesignController; // Jika Anda punya ini

// Auth Controllers Anda (manual)
use App\Http\Controllers\Auth\LoginController; 
use App\Http\Controllers\Auth\RegisterController; 

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// ===================
// HALAMAN PUBLIK (Bisa diakses siapa saja - GUEST atau sudah LOGIN)
// ===================
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Halaman daftar produk - BISA DIAKSES GUEST (sekarang dihandle oleh ProductController@index)
Route::get('/produk', [ProductController::class, 'index'])->name('produk');

// =========================================================
// AUTENTIKASI PENGGUNA (MENGGUNAKAN CONTROLLER MANUAL ANDA)
// =========================================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
// Logout harus di dalam middleware auth karena hanya user yang login bisa logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); 

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);
Route::get('/cart/count', [KeranjangController::class, 'getCartCount'])->name('cart.count');
// =========================================================
// HALAMAN & PROSES YANG MEMERLUKAN AUTENTIKASI (WAJIB LOGIN)
// =========================================================
Route::middleware(['auth'])->group(function () {
    // 1. Halaman Detail Produk (Memerlukan login untuk melihat detail)
    Route::get('/produk/{product}', [ProductController::class, 'show'])->name('product.show');

    // 2. Proses Keranjang & Checkout (Memerlukan login)
    // showCart dan showCheckoutForm sudah ada di OrderController Anda
    Route::get('/keranjang', [OrderController::class, 'showCart'])->name('keranjang'); 
    Route::post('/keranjang/update', [OrderController::class, 'updateCartItem'])->name('keranjang.update'); 
    Route::post('/keranjang/remove', [OrderController::class, 'removeCartItem'])->name('keranjang.remove'); 
    Route::get('/cart/count', [KeranjangController::class, 'getCartCount'])->name('cart.count');
Route::post('/cart/add', [KeranjangController::class, 'addToCart'])->name('cart.add');
Route::delete('/cart/remove/{id}', [KeranjangController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/update', [KeranjangController::class, 'updateCart'])->name('cart.update');
    Route::get('/checkout', [OrderController::class, 'showCheckoutForm'])->name('checkout'); 
    Route::post('/checkout/process', [OrderController::class, 'processCheckout'])->name('checkout.process'); 
    Route::post('/order/store', [OrderController::class, 'store'])->name('order.store'); 

    // 3. Halaman Pengguna Lainnya (Memerlukan login)
    Route::get('/dashboard', function () {
        return view('pages.dashboard'); 
    })->name('dashboard');

    // Rute Profil pengguna, dihandle oleh UserController
    Route::get('/profil', [UserController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [UserController::class, 'updateProfil'])->name('profil.update');

    // Rute Riwayat Pesanan pengguna, dihandle oleh UserController
    Route::get('/riwayat', [UserController::class, 'riwayat'])->name('riwayat'); 

    // Rute untuk mengupload bukti pembayaran
    Route::post('/pesanan/{order}/upload-bukti', [OrderController::class, 'uploadBukti'])->name('upload.bukti');

    // Rute untuk Ganti Password
    Route::get('/password/edit', [UserController::class, 'editPassword'])->name('password.edit');
    Route::post('/password/update', [UserController::class, 'updatePassword'])->name('password.update');

    // Rute untuk Pembatalan Pesanan (jika diaktifkan)
    // Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancelOrder'])->name('cancel.order');
});

// =========================================================
// PANEL ADMIN (Wajib Login & Role Admin)
// =========================================================
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->name('admin.')->group(function () {
    // Rute untuk Dashboard Admin
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Rute untuk Manajemen Pesanan (Admin) - orders.*
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');
    // Rute untuk update status desain pada OrderItem
    Route::post('/order-items/{orderItem}/update-design-status', [AdminOrderController::class, 'updateDesignStatus'])->name('orders.updateDesignStatus');

    // Rute untuk Manajemen Produk (CRUD) - products.*
    Route::resource('products', AdminProductController::class); 

    // Rute untuk Manajemen Desain (Admin) - Jika Anda menggunakannya
    // Route::resource('designs', AdminDesignController::class); 
    // Route::get('/designs/{item}', [AdminDesignController::class, 'show'])->name('designs.show');
});