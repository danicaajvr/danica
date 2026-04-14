<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// 1. ROUTE HALAMAN AWAL (WELCOME)
Route::get('/', [LandingController::class, 'welcome'])->name('welcome');

// 2. ROUTE HALAMAN UTAMA (HOME)
Route::get('/home', [LandingController::class, 'index'])->name('home');

// 3. ROUTE PRODUK
Route::get('/brand/rohani', [LandingController::class, 'rohani'])->name('brand.rohani');
Route::get('/brand/sari-rasa', [LandingController::class, 'sariRasa'])->name('brand.sarirasa');
Route::get('/brand/rudi', [LandingController::class, 'rudi'])->name('brand.rudi');
Route::get('/brand/sinar-makmur', [LandingController::class, 'sinarMakmur'])->name('brand.sinarmakmur');
Route::get('/brand/sanan-choir', [LandingController::class, 'sananChoir'])->name('brand.sananchoir');
Route::get('/brand/deny', [LandingController::class, 'deny'])->name('brand.deny');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup.form');
Route::post('/signup', [AuthController::class, 'processSignup'])->name('signup');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/brand/rohani/bestseller', [LandingController::class, 'bestsellerRohani'])->name('brand.rohani.bestseller');
Route::get('/brand/rohani/promo', [LandingController::class, 'promoRohani'])->name('brand.rohani.promo');
// Route Best Seller & Promo Sari Rasa
Route::get('/brand/sari-rasa/bestseller', [LandingController::class, 'bestsellerSariRasa'])->name('brand.sarirasa.bestseller');
Route::get('/brand/sari-rasa/promo', [LandingController::class, 'promoSariRasa'])->name('brand.sarirasa.promo');
// Route untuk Brand Rudi
Route::get('/brand/rudi/bestseller', [LandingController::class, 'bestsellerRudi'])->name('brand.rudi.bestseller');
Route::get('/brand/rudi/promo', [LandingController::class, 'promoRudi'])->name('brand.rudi.promo');
// Route untuk Brand Sinar Makmur
Route::get('/brand/sinar-makmur/bestseller', [LandingController::class, 'bestsellerSinarMakmur'])->name('brand.sinarmakmur.bestseller');
Route::get('/brand/sinar-makmur/promo', [LandingController::class, 'promoSinarMakmur'])->name('brand.sinarmakmur.promo');
// Route untuk Brand Sanan Choir
Route::get('/brand/sanan-choir/bestseller', [LandingController::class, 'bestsellerSananChoir'])->name('brand.sananchoir.bestseller');
Route::get('/brand/sanan-choir/promo', [LandingController::class, 'promoSananChoir'])->name('brand.sananchoir.promo');
// Route untuk Brand Denny
Route::get('/brand/deny/bestseller', [LandingController::class, 'bestsellerDeny'])->name('brand.deny.bestseller');
Route::get('/brand/deny/promo', [LandingController::class, 'promoDeny'])->name('brand.deny.promo');
// Tambah ke Keranjang
Route::post('/cart/add/{id}', [LandingController::class, 'addToCart'])->name('cart.add');

// Halaman Checkout
Route::get('/checkout', [LandingController::class, 'checkout'])->name('checkout');

// Proses Pesanan (Hapus Keranjang & Tampilkan Sukses)
Route::post('/checkout/process', [LandingController::class, 'processCheckout'])->name('checkout.process');
Route::patch('/cart/update', [LandingController::class, 'updateCart'])->name('cart.update');
Route::delete('/cart/remove', [LandingController::class, 'removeCart'])->name('cart.remove');
Route::get('/payment/pending', [LandingController::class, 'paymentPending'])->name('payment.pending');
Route::get('/payment/success', [LandingController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/my-orders', [LandingController::class, 'myOrders'])->name('orders.index');
// halaman Tentang Kami
Route::get('/about', [LandingController::class, 'about'])->name('about');
// Halaman Profil
Route::get('/profile', [LandingController::class, 'profile'])->name('profile');
Route::put('/profile/update', [LandingController::class, 'updateProfile'])->name('profile.update');

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
// Dashboard
Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
// Produk
Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
Route::get('/products/create', [AdminController::class, 'productCreate'])->name('admin.products.create');
Route::post('/products', [AdminController::class, 'productStore'])->name('admin.products.store');
Route::get('/products/{id}/edit', [AdminController::class, 'productEdit'])->name('admin.products.edit');
Route::put('/products/{id}', [AdminController::class, 'productUpdate'])->name('admin.products.update');
Route::delete('/products/{id}', [AdminController::class, 'productDestroy'])->name('admin.products.destroy');

// Orders
Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
Route::patch('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
});