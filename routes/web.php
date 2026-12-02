<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'services'])->name('services');
Route::get('/dokter', [HomeController::class, 'doctors'])->name('doctors');
Route::get('/artikel', [HomeController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{article:slug}', [HomeController::class, 'articleShow'])->name('articles.show');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');

// Public Shop Catalog
Route::get('/toko', [ShopController::class, 'index'])->name('shop.index');
Route::get('/toko/produk/{product:slug}', [ShopController::class, 'show'])->name('shop.show');

// Authentication
Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
Route::post('/masuk', [AuthController::class, 'login'])->name('login.post');
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register'])->name('register.post');
Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
Route::get('/lupa-kata-sandi', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/lupa-kata-sandi', [AuthController::class, 'sendResetToken'])->name('password.email');
Route::get('/reset-kata-sandi/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-kata-sandi', [AuthController::class, 'resetPassword'])->name('password.update');

// Authenticated Common Routes (Notifications + Cart/Checkout/Orders)
Route::middleware('auth')->group(function () {
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifikasi/{notification}/baca', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifications.read.all');

    Route::get('/toko/pesanan/{order}/invoice', [ShopController::class, 'orderInvoice'])->name('shop.orders.invoice');

    // Reviews
    Route::post('/ulasan', [ReviewController::class, 'store'])->name('reviews.store');

    // Account Profile & Password Update (Admin/Owner/General)
    Route::get('/profil', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profil', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/kata-sandi', [AuthController::class, 'updatePassword'])->name('profile.password.update');

    // Unified Payment Gateway & Instruction Pages
    Route::get('/pembayaran/{type}/{id}', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/pembayaran/{type}/{id}/inisiasi', [PaymentController::class, 'initiate'])->name('payment.initiate');
    Route::post('/pembayaran/{type}/{id}/simulasi', [PaymentController::class, 'simulateGateway'])->name('payment.simulate');
});

// Customer-only Pet Shop Cart, Checkout, Orders & Wishlist
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/toko/keranjang', [ShopController::class, 'cart'])->name('shop.cart');
    Route::post('/toko/keranjang/{product}', [ShopController::class, 'addToCart'])->name('shop.cart.add');
    Route::patch('/toko/keranjang/{cartItem}', [ShopController::class, 'updateCart'])->name('shop.cart.update');
    Route::delete('/toko/keranjang/{cartItem}', [ShopController::class, 'removeFromCart'])->name('shop.cart.remove');
    Route::get('/toko/checkout', [ShopController::class, 'checkout'])->name('shop.checkout');
    Route::get('/ongkir/hitung', [ShopController::class, 'calculateDistanceFee'])->name('pricing.distance');
    Route::post('/toko/cek-promo', [ShopController::class, 'checkPromo'])->name('shop.promo.check');
    Route::post('/toko/checkout', [ShopController::class, 'processCheckout'])->name('shop.checkout.process');
    Route::get('/toko/pesanan', [ShopController::class, 'orders'])->name('shop.orders');
    Route::get('/toko/pesanan/{order}', [ShopController::class, 'showOrder'])->name('shop.orders.show');
    Route::post('/toko/pesanan/{order}/bayar', [ShopController::class, 'uploadPaymentProof'])->name('shop.orders.pay');
    Route::post('/toko/pesanan/{order}/terima', [ShopController::class, 'confirmReceived'])->name('shop.orders.receive');
    Route::post('/toko/pesanan/{order}/batal', [ShopController::class, 'cancelOrder'])->name('shop.orders.cancel');
    Route::get('/toko/wishlist', [ShopController::class, 'wishlistIndex'])->name('shop.wishlist');
    Route::post('/toko/wishlist/{product}', [ShopController::class, 'wishlistToggle'])->name('shop.wishlist.toggle');
});

// Midtrans / Gateway Webhook
Route::post('/api/webhook/midtrans', [PaymentController::class, 'midtransWebhook'])->name('payment.webhook.midtrans');

// Customer Dashboard
Route::middleware(['auth', 'role:customer'])->prefix('pelanggan')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');

    // Pets CRUD
    Route::get('/hewan', [CustomerController::class, 'petsIndex'])->name('pets');
    Route::get('/hewan/tambah', [CustomerController::class, 'petsCreate'])->name('pets.create');
    Route::post('/hewan', [CustomerController::class, 'petsStore'])->name('pets.store');
    Route::get('/hewan/{pet}', [CustomerController::class, 'petsShow'])->name('pets.show');
    Route::get('/hewan/{pet}/kartu-vaksin', [CustomerController::class, 'petVaccineCard'])->name('pets.vaccine-card');
    Route::get('/hewan/{pet}/edit', [CustomerController::class, 'petsEdit'])->name('pets.edit');
    Route::put('/hewan/{pet}', [CustomerController::class, 'petsUpdate'])->name('pets.update');
    Route::delete('/hewan/{pet}', [CustomerController::class, 'petsDestroy'])->name('pets.destroy');

    // Medical History
    Route::get('/rekam-medis', [CustomerController::class, 'medicalHistory'])->name('medical.history');
    Route::get('/rekam-medis/{medicalRecord}/resep', [CustomerController::class, 'prescriptionPrint'])->name('medical.prescription');

    // Appointments (Pemeriksaan, Vaksinasi, Steril, Scaling)
    Route::get('/janji-temu', [CustomerController::class, 'appointmentsIndex'])->name('appointments');
    Route::get('/dokter-tersedia', [CustomerController::class, 'availableDoctors'])->name('doctors.available');
    Route::get('/janji-temu/cek-slot', [CustomerController::class, 'checkDoctorSlots'])->name('appointments.slots');
    Route::get('/janji-temu/buat', [CustomerController::class, 'appointmentsCreate'])->name('appointments.create');
    Route::post('/janji-temu', [CustomerController::class, 'appointmentsStore'])->name('appointments.store');
    Route::post('/janji-temu/{appointment}/batal', [CustomerController::class, 'appointmentsCancel'])->name('appointments.cancel');

    // Grooming
    Route::get('/grooming', [CustomerController::class, 'groomingIndex'])->name('grooming');
    Route::get('/grooming/buat', [CustomerController::class, 'groomingCreate'])->name('grooming.create');
    Route::post('/grooming', [CustomerController::class, 'groomingStore'])->name('grooming.store');
    Route::post('/grooming/{grooming}/batal', [CustomerController::class, 'groomingCancel'])->name('grooming.cancel');

    // Pet Hotel
    Route::get('/pet-hotel', [CustomerController::class, 'hotelIndex'])->name('hotel');
    Route::get('/pet-hotel/cek-kamar', [CustomerController::class, 'hotelAvailability'])->name('hotel.availability');
    Route::get('/pet-hotel/buat', [CustomerController::class, 'hotelCreate'])->name('hotel.create');
    Route::post('/pet-hotel', [CustomerController::class, 'hotelStore'])->name('hotel.store');
    Route::post('/pet-hotel/{petHotel}/batal', [CustomerController::class, 'hotelCancel'])->name('hotel.cancel');

    // Homecare
    Route::get('/homecare', [CustomerController::class, 'homecaresIndex'])->name('homecares');
    Route::get('/homecare/buat', [CustomerController::class, 'homecaresCreate'])->name('homecares.create');
    Route::post('/homecare', [CustomerController::class, 'homecaresStore'])->name('homecares.store');
    Route::post('/homecare/{homecare}/batal', [CustomerController::class, 'homecaresCancel'])->name('homecares.cancel');

    // Consultations & Chat
    Route::get('/konsultasi', [CustomerController::class, 'consultationsIndex'])->name('consultations');
    Route::get('/konsultasi/mulai', [CustomerController::class, 'consultationsCreate'])->name('consultations.create');
    Route::post('/konsultasi', [CustomerController::class, 'consultationsStore'])->name('consultations.store');
    Route::get('/konsultasi/{consultation}', [CustomerController::class, 'consultationsChat'])->name('consultations.chat');
    Route::get('/konsultasi/{consultation}/pesan', [CustomerController::class, 'consultationsMessages'])->name('consultations.messages');
    Route::post('/konsultasi/{consultation}/kirim', [CustomerController::class, 'consultationsSendMessage'])->name('consultations.send');
    Route::post('/konsultasi/{consultation}/selesai', [CustomerController::class, 'consultationsFinish'])->name('consultations.finish');

    // Unified History & Profile
    Route::get('/riwayat', [CustomerController::class, 'history'])->name('history');
    Route::post('/pembayaran-layanan/{type}/{id}', [CustomerController::class, 'payBooking'])->name('booking.pay');
    Route::post('/reschedule/{type}/{id}', [CustomerController::class, 'rescheduleBooking'])->name('booking.reschedule');
    Route::get('/bukti-booking/{type}/{id}', [CustomerController::class, 'bookingReceipt'])->name('booking.receipt');
    Route::get('/profil', [CustomerController::class, 'profile'])->name('profile');
    Route::put('/profil', [CustomerController::class, 'profileUpdate'])->name('profile.update');
});

// Doctor Dashboard
Route::middleware(['auth', 'role:doctor'])->prefix('dokter')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
    Route::get('/konsultasi', [DoctorController::class, 'consultationsIndex'])->name('consultations');
    Route::get('/konsultasi/{consultation}', [DoctorController::class, 'consultationsChat'])->name('consultations.chat');
    Route::get('/konsultasi/{consultation}/pesan', [DoctorController::class, 'consultationsMessages'])->name('consultations.messages');
    Route::post('/konsultasi/{consultation}/kirim', [DoctorController::class, 'consultationsSendMessage'])->name('consultations.send');
    Route::post('/konsultasi/{consultation}/selesai', [DoctorController::class, 'consultationsFinish'])->name('consultations.finish');

    Route::get('/janji-temu', [DoctorController::class, 'appointmentsIndex'])->name('appointments');
    Route::get('/antrean', [DoctorController::class, 'queue'])->name('queue');
    Route::patch('/janji-temu/{appointment}/status', [DoctorController::class, 'appointmentsUpdateStatus'])->name('appointments.status');

    Route::get('/homecare', [DoctorController::class, 'homecaresIndex'])->name('homecares');
    Route::patch('/homecare/{homecare}/status', [DoctorController::class, 'homecaresUpdateStatus'])->name('homecares.status');

    Route::get('/pasien', [DoctorController::class, 'patientsIndex'])->name('patients');
    Route::get('/pasien/{pet}/rekam-medis/tambah', [DoctorController::class, 'patientsCreateRecord'])->name('patients.record.create');
    Route::post('/pasien/{pet}/rekam-medis', [DoctorController::class, 'patientsStoreRecord'])->name('patients.record.store');

    Route::get('/profil', [DoctorController::class, 'profile'])->name('profile');
    Route::put('/profil', [DoctorController::class, 'profileUpdate'])->name('profile.update');
});

// Admin Dashboard (also accessible by super_admin)
Route::middleware(['auth', 'role:admin,super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/antrean', [AdminController::class, 'queue'])->name('queue');

    Route::get('/janji-temu', [AdminController::class, 'appointments'])->name('appointments');
    Route::patch('/janji-temu/{appointment}/status', [AdminController::class, 'appointmentUpdateStatus'])->name('appointments.status');

    Route::get('/grooming', [AdminController::class, 'groomings'])->name('groomings');
    Route::patch('/grooming/{grooming}/status', [AdminController::class, 'groomingUpdateStatus'])->name('groomings.status');
    Route::post('/grooming/{grooming}/laporan', [AdminController::class, 'groomingUpdateReport'])->name('groomings.report');

    Route::get('/pet-hotel', [AdminController::class, 'petHotels'])->name('hotels');
    Route::patch('/pet-hotel/{petHotel}/status', [AdminController::class, 'petHotelUpdateStatus'])->name('hotels.status');
    Route::post('/pet-hotel/{petHotel}/update', [AdminController::class, 'petHotelAddUpdate'])->name('hotels.update');

    Route::get('/homecare', [AdminController::class, 'homecares'])->name('homecares');
    Route::patch('/homecare/{homecare}/status', [AdminController::class, 'homecareUpdateStatus'])->name('homecares.status');

    // Khusus Admin Operasional (tidak tersedia di Owner)
    Route::middleware('role:admin')->group(function () {
        Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
        Route::patch('/pesanan/{order}/status', [AdminController::class, 'orderUpdateStatus'])->name('orders.status');

        // Pusat Verifikasi Pembayaran & Refund
        Route::get('/pembayaran', [PaymentController::class, 'adminCenter'])->name('payments');
        Route::get('/pembayaran/csv', [PaymentController::class, 'exportCsv'])->name('payments.csv');
        Route::post('/pembayaran/{type}/{id}/setujui', [PaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/pembayaran/{type}/{id}/tolak', [PaymentController::class, 'reject'])->name('payments.reject');
        Route::post('/pembayaran/{type}/{id}/refund', [PaymentController::class, 'refund'])->name('payments.refund');
    });

    Route::get('/produk', [AdminController::class, 'products'])->name('products');
    Route::get('/produk/tambah', [AdminController::class, 'productsCreate'])->name('products.create');
    Route::post('/produk', [AdminController::class, 'productsStore'])->name('products.store');
    Route::get('/produk/{product}/edit', [AdminController::class, 'productsEdit'])->name('products.edit');
    Route::put('/produk/{product}', [AdminController::class, 'productsUpdate'])->name('products.update');
    Route::delete('/produk/{product}', [AdminController::class, 'productsDestroy'])->name('products.destroy');

    Route::get('/layanan', [AdminController::class, 'services'])->name('services');
    Route::post('/layanan', [AdminController::class, 'servicesStore'])->name('services.store');
    Route::delete('/layanan/{service}', [AdminController::class, 'servicesDestroy'])->name('services.destroy');

    Route::get('/promo', [AdminController::class, 'promotions'])->name('promotions');
    Route::post('/promo', [AdminController::class, 'promotionsStore'])->name('promotions.store');
    Route::patch('/promo/{promotion}/toggle', [AdminController::class, 'promotionsToggle'])->name('promotions.toggle');
    Route::delete('/promo/{promotion}', [AdminController::class, 'promotionsDestroy'])->name('promotions.destroy');

    Route::get('/artikel', [AdminController::class, 'articles'])->name('articles');
    Route::post('/artikel', [AdminController::class, 'articlesStore'])->name('articles.store');
    Route::delete('/artikel/{article}', [AdminController::class, 'articlesDestroy'])->name('articles.destroy');
});

// Super Admin Dashboard
Route::middleware(['auth', 'role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengguna', [SuperAdminController::class, 'users'])->name('users');
    Route::get('/pengguna/tambah', [SuperAdminController::class, 'usersCreate'])->name('users.create');
    Route::post('/pengguna', [SuperAdminController::class, 'usersStore'])->name('users.store');
    Route::get('/pengguna/{user}/edit', [SuperAdminController::class, 'usersEdit'])->name('users.edit');
    Route::put('/pengguna/{user}', [SuperAdminController::class, 'usersUpdate'])->name('users.update');
    Route::delete('/pengguna/{user}', [SuperAdminController::class, 'usersDestroy'])->name('users.destroy');
    Route::get('/laporan', [SuperAdminController::class, 'reports'])->name('reports');
    Route::get('/laporan/csv', [SuperAdminController::class, 'exportReportsCsv'])->name('reports.csv');
    Route::get('/log-aktivitas', [SuperAdminController::class, 'activityLogs'])->name('logs');
    Route::get('/pengaturan', [SuperAdminController::class, 'settings'])->name('settings');
    Route::put('/pengaturan', [SuperAdminController::class, 'settingsUpdate'])->name('settings.update');
});
