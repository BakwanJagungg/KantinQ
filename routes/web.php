<?php

use App\Http\Controllers\AkunSellerController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboardSeller;
use App\Http\Controllers\ProfilCustomerController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CustomerAuthController;

// =====================================================================
// HALAMAN PUBLIK (Bisa Diakses Siapa Saja)
// =====================================================================

Route::get('/', [LandingController::class, 'index']);

// Halaman Menu bisa diakses siapa saja (termasuk tamu / belum login)
Route::get('/menu', [LandingController::class, 'menu'])->name('customer.customer-menu.menu');

// search menu produk
Route::get('/SearchProduk', [ProdukController::class, 'SearchProduk']);


// =====================================================================
// AUTH CUSTOMER (Hanya Bisa Diakses Tamu / Belum Login)
// =====================================================================

Route::middleware('guest')->group(function () {
    // Registrasi
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'processRegistration']);

    // Login Customer
    Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login']);
});

// Logout Customer (harus sudah login)
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout')->middleware('auth');


// =====================================================================
// FITUR CUSTOMER (Harus Login sebagai Customer - default guard)
// =====================================================================

Route::middleware(['auth'])->group(function () {
    // Profil Customer
    Route::get('/profil-customer', [ProfilCustomerController::class, 'index'])->name('profil-customer.index');
    Route::get('/profil-customer/edit', [ProfilCustomerController::class, 'edit'])->name('profil-customer.edit');
    Route::post('/profil-customer/update', [ProfilCustomerController::class, 'updateProfil'])->name('profil-customer.update');

    // Keranjang
    Route::get('/keranjang', [KeranjangController::class, 'tampilkanKeranjang'])->name('keranjang');
    Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'tambahKeKeranjang'])->name('tambahKeKeranjang');
    Route::post('/keranjang/update-jumlah/{id}', [KeranjangController::class, 'updateJumlah'])->name('keranjang.updateJumlah');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'hapusItem'])->name('hapusKeranjang');

    // Checkout & Pembayaran
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/proses', [CheckoutController::class, 'store'])->name('checkout.proses');
    Route::get('/checkout/sukses', [CheckoutController::class, 'sukses'])->name('checkout.sukses');
    Route::get('/checkout/gagal', [CheckoutController::class, 'gagal'])->name('checkout.gagal');
    Route::get('/checkout/menunggu/{order_id}', [CheckoutController::class, 'menunggu'])->name('checkout.menunggu');

    // Favorit
    Route::get('/favorites', [FavoritesController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/toggle/{id_produk}', [FavoritesController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::delete('/favorites/{id}', [FavoritesController::class, 'destroy'])->name('favorites.destroy');

    // Riwayat Pesanan
    Route::get('/history', [OrderController::class, 'historyCustomer'])->name('customer.history');
    Route::post('/pesan-lagi/{id}', [OrderController::class, 'pesanLagi'])->name('customer.pesan-lagi');
    Route::get('/invoice/{id}', [OrderController::class, 'downloadInvoice'])->name('customer.invoice');

    // Rating & Ulasan
    Route::get('/rating/{id}', [RatingController::class, 'create'])->name('rating.create');
    Route::post('/rating/store', [RatingController::class, 'store'])->name('ratings.store');
});


// =====================================================================
// AUTH SELLER (Hanya Bisa Diakses Tamu Seller / Belum Login Seller)
// =====================================================================

Route::middleware('guest:seller')->controller(AkunSellerController::class)->group(function () {
    Route::get('/seller-login', 'sellerLogin')->name('login-seller');
    Route::post('/seller-login', 'sellerLogins');
});

// Logout Seller
Route::post('/seller-logout', [AkunSellerController::class, 'sellerLogout'])->name('seller.logout');


// =====================================================================
// FITUR SELLER (Harus Login sebagai Seller)
// =====================================================================

Route::middleware('auth:seller')->controller(AkunSellerController::class)->group(function () {

    // Dashboard Seller
    Route::get('/seller', [dashboardSeller::class, 'index'])->name('master');
    Route::post('/dashboard-seller/toggle-status', [dashboardSeller::class, 'toggleStatus'])->name('seller.toggle-status');

    // Real-time Antrean
    Route::get('/seller/orders/data', [dashboardSeller::class, 'getOrderData'])->name('seller.orders.data');
    Route::post('/seller/orders/{id}/status', [dashboardSeller::class, 'updateOrderStatus'])->name('seller.orders.status');
    Route::get('/seller/orders/check-new', [dashboardSeller::class, 'checkIncomingOrders'])->name('seller.orders.checkNew');

    // Profil Seller
    Route::get('/seller/profil', 'indexProfil')->name('profil-seller.index');
    Route::get('/seller/profil/edit', 'editProfil')->name('profil-seller.edit');
    Route::put('/seller/profil/update', 'updateProfil')->name('profil-seller.update');

    // Produk Seller
    Route::get('/seller-produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/seller-tambah-produk', [ProdukController::class, 'create'])->name('produk.create');
    Route::get('/seller-edit-produk/{id}', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::post('/seller-update-produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::post('/seller-simpan-produk', [ProdukController::class, 'simpan'])->name('produk.simpan');
    Route::delete('/seller-hapus-produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
});


// =====================================================================
// MIDTRANS PAYMENT GATEWAY CALLBACK (Tidak Perlu Auth)
// =====================================================================

Route::post('/midtrans/callback', [CheckoutController::class, 'callback']);
