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
// HALAMAN PUBLIK
// =====================================================================

Route::get('/', [LandingController::class, 'index']);
Route::get('/menu', [LandingController::class, 'menu'])->name('customer.customer-menu.menu');
Route::get('/SearchProduk', [ProdukController::class, 'SearchProduk']);

Route::get('/seller/search-pesanan', [dashboardSeller::class, 'searchPesanan'])
    ->name('seller.search.pesanan');

// =====================================================================
// AUTH CUSTOMER & SELLER (TAMBAHKAN POST DISINI)
// =====================================================================
Route::middleware('guest')->group(function () {
    Route::get('/login', function() { return view('auth.unified-auth'); })->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login']); 
    
    Route::get('/register', function() { return view('auth.unified-auth'); })->name('register');
    Route::post('/register', [RegisterController::class, 'processRegistration']); 
    
    Route::get('/seller-login', function() { return view('auth.unified-auth'); })->name('login-seller');
    Route::post('/seller-login', [AkunSellerController::class, 'sellerLogins']); 
});

Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout')->middleware('auth');

// =====================================================================
// FITUR CUSTOMER
// =====================================================================
Route::middleware(['auth'])->group(function () {
    Route::get('/profil-customer', [ProfilCustomerController::class, 'index'])->name('profil-customer.index');
    Route::get('/profil-customer/edit', [ProfilCustomerController::class, 'edit'])->name('profil-customer.edit');
    Route::post('/profil-customer/update', [ProfilCustomerController::class, 'updateProfil'])->name('profil-customer.update');
    
    Route::get('/keranjang', [KeranjangController::class, 'tampilkanKeranjang'])->name('keranjang');
    Route::post('/keranjang/tambah/{id}', [KeranjangController::class, 'tambahKeKeranjang'])->name('tambahKeKeranjang');
    Route::post('/keranjang/update-jumlah/{id}', [KeranjangController::class, 'updateJumlah'])->name('keranjang.updateJumlah');
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'hapusItem'])->name('hapusKeranjang');
    
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/proses', [CheckoutController::class, 'store'])->name('checkout.proses');
    Route::get('/checkout/sukses', [CheckoutController::class, 'sukses'])->name('checkout.sukses');
    Route::get('/checkout/gagal', [CheckoutController::class, 'gagal'])->name('checkout.gagal');
    Route::get('/checkout/menunggu/{order_id}', [CheckoutController::class, 'menunggu'])->name('checkout.menunggu');
    
    Route::get('/favorites', [FavoritesController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/toggle/{id_produk}', [FavoritesController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::delete('/favorites/{id}', [FavoritesController::class, 'destroy'])->name('favorites.destroy');
    
    Route::get('/history', [OrderController::class, 'historyCustomer'])->name('customer.history');
    Route::post('/pesan-lagi/{id}', [OrderController::class, 'pesanLagi'])->name('customer.pesan-lagi');
    Route::get('/invoice/{id}', [OrderController::class, 'downloadInvoice'])->name('customer.invoice');
    
    Route::get('/rating/{id}', [RatingController::class, 'create'])->name('rating.create');
    Route::post('/rating/store', [RatingController::class, 'store'])->name('ratings.store');
});

// Logout Seller
Route::post('/seller-logout', [AkunSellerController::class, 'sellerLogout'])->name('seller.logout');

// =====================================================================
// FITUR SELLER
// =====================================================================
Route::middleware('auth:seller')->controller(AkunSellerController::class)->group(function () {
    Route::get('/seller', [dashboardSeller::class, 'index'])->name('master');
    
    // rute cetak PDF khusus dashboard agar sesuai dengan view dashboard kamu
    Route::get('/seller/dashboard/unduh-pdf', [dashboardSeller::class, 'unduhLaporanPDF'])->name('seller.seller-dashboard.cetak-pdf');

    Route::post('/dashboard-seller/toggle-status', [dashboardSeller::class, 'toggleStatus'])->name('seller.toggle-status');
    Route::post('/seller/toggle-status', [App\Http\Controllers\AkunSellerController::class, 'toggleStatus'])->name('seller.toggle-status');
    Route::get('/seller/orders/data', [dashboardSeller::class, 'getOrderData'])->name('seller.orders.data');
    Route::post('/seller/orders/{id}/status', [dashboardSeller::class, 'updateOrderStatus'])->name('seller.orders.status');
    Route::get('/seller/orders/check-new', [dashboardSeller::class, 'checkIncomingOrders'])->name('seller.orders.checkNew');
    Route::get('/seller/profil', 'indexProfil')->name('profil-seller.index');
    Route::get('/seller/profil/edit', 'editProfil')->name('profil-seller.edit');
    Route::put('/seller/profil/update', 'updateProfil')->name('profil-seller.update');
    Route::get('/seller-produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/seller-tambah-produk', [ProdukController::class, 'create'])->name('produk.create');
    Route::get('/seller-edit-produk/{id}', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::get('/seller/dashboard', [App\Http\Controllers\AkunSellerController::class, 'sellerMain'])->name('master');
    Route::get('/seller/invoice', [App\Http\Controllers\AkunSellerController::class, 'invoice'])->name('seller.invoice');
    Route::post('/seller-update-produk/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::post('/seller-simpan-produk', [ProdukController::class, 'simpan'])->name('produk.simpan');
    Route::delete('/seller-hapus-produk/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::post('/seller/pesanan/{id}/update-status', [App\Http\Controllers\OrderController::class, 'updateStatus'])->name('seller.pesanan.update_status');
    Route::get('/seller/laporan', [AkunSellerController::class, 'laporanPenjualan'])->name('seller.laporan');
    Route::get('/seller/laporan/pdf', [AkunSellerController::class, 'unduhPDF'])->name('seller.laporan.pdf');
    Route::post('/seller/invoice/{id}/kirim', [AkunSellerController::class, 'kirimInvoice'])->name('seller.invoice.kirim');
});

Route::get('/checkout/sukses', [CheckoutController::class, 'sukses'])->name('checkout.sukses');
Route::get('/checkout/menunggu', [CheckoutController::class, 'menunggu'])->name('checkout.menunggu');
Route::get('/checkout/gagal', [CheckoutController::class, 'gagal'])->name('checkout.gagal');

Route::post('/midtrans/callback', [CheckoutController::class, 'callback']);