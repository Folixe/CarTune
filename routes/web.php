<?php

use App\Http\Controllers\Admin\BankAccountController as AdminBankAccountController;
use App\Http\Controllers\Admin\BusinessSettingController as AdminBusinessSettingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryCategoryController as AdminGalleryCategoryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\OrderQuoteController as AdminOrderQuoteController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\ShopClosureController as AdminShopClosureController;
use App\Http\Controllers\Admin\VehicleTypeController as AdminVehicleTypeController;
use App\Http\Controllers\Admin\WorkshopController as AdminWorkshopController;
use App\Http\Controllers\Admin\WorkshopSlotController as AdminWorkshopSlotController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\CustomRequestController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InventoryCartController;
use App\Http\Controllers\InventoryCheckoutController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderQuoteController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Auth (Phase 1)
Route::middleware('guest')->group(function () {
    Route::post('/auth/google/{intent}', [GoogleAuthController::class, 'redirect'])
        ->whereIn('intent', ['register', 'login'])->middleware('throttle:10,1')->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->middleware('throttle:20,1')->name('google.callback');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::view('/forgot-password', 'auth.password-recovery')->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:6,1')->name('password.update');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Customer Cart, Checkout & Orders (Phase 3)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add-product', [CartController::class, 'addProduct'])->name('cart.add-product');
    Route::post('/cart/add-service', [CartController::class, 'addService'])->name('cart.add-service');
    Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Custom Request (Pemesanan Modifikasi Khusus)
    Route::get('/custom-request', [CustomRequestController::class, 'create'])->name('custom-request.create');
    Route::post('/custom-request/estimasi-boks', [CustomRequestController::class, 'estimateBox'])
        ->middleware('throttle:30,1')->name('custom-request.box-estimate');
    Route::post('/custom-request/estimasi-pemasangan', [CustomRequestController::class, 'estimateInstallation'])
        ->middleware('throttle:30,1')->name('custom-request.install-estimate');
    Route::post('/custom-request', [CustomRequestController::class, 'store'])->name('custom-request.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/document', [OrderController::class, 'downloadDocument'])->name('orders.document');
    Route::post('/orders/{order}/quotes/{quote}/accept', [OrderQuoteController::class, 'accept'])->name('orders.quotes.accept');
    Route::post('/orders/{order}/quotes/{quote}/reject', [OrderQuoteController::class, 'reject'])->name('orders.quotes.reject');

    // Payment (Phase 4: Transfer Bank & Cash)
    Route::get('/payment/{order}', [PaymentController::class, 'show'])->name('payment.show');
    Route::patch('/payment/{order}/method', [PaymentController::class, 'switchMethod'])->name('payment.method');
    Route::post('/payment/{order}/proof', [PaymentController::class, 'uploadProof'])->name('payment.proof');
});

// Inventory (Barang): public catalog, customer-only cart & pickup checkout
Route::get('/barang', [InventoryController::class, 'index'])->name('inventory.index');
Route::prefix('barang')->name('inventory.')->middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/keranjang', [InventoryCartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [InventoryCartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/{cartItem}', [InventoryCartController::class, 'update'])->whereNumber('cartItem')->name('cart.update');
    Route::delete('/keranjang/{cartItem}', [InventoryCartController::class, 'destroy'])->whereNumber('cartItem')->name('cart.destroy');
    Route::get('/checkout', [InventoryCheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [InventoryCheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
});

// Customer Area (Dashboard & Profile)
Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

// Public Services (Layanan Bengkel Audio)
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

// Legacy Catalog & Product Redirects
Route::redirect('/catalog', '/services', 301)->name('catalog');
Route::redirect('/products', '/services', 301)->name('products.index');
Route::get('/products/{product:slug}', fn () => redirect()->route('services.index', [], 301))->name('products.show');

// Gallery (Galeri Kegiatan Bengkel)
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{galleryItem:slug}', [GalleryController::class, 'show'])->name('gallery.show');

// Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard', [DashboardController::class, 'index']);

    // Orders Management
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::put('orders/{order}/harga-boks', [AdminOrderController::class, 'recordBoxPrice'])->name('orders.box-price');
    Route::post('orders/{order}/quotes', [AdminOrderQuoteController::class, 'store'])->name('orders.quotes.store');

    // Payments Management (Phase 4)
    Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::post('payments/{payment}/approve', [AdminPaymentController::class, 'approve'])->name('payments.approve');
    Route::post('payments/{payment}/reject', [AdminPaymentController::class, 'reject'])->name('payments.reject');

    // Bank Account Master Data Management (Phase 4 Revision)
    Route::patch('bank-accounts/{bankAccount}/toggle', [AdminBankAccountController::class, 'toggleActive'])->name('bank-accounts.toggle');
    Route::resource('bank-accounts', AdminBankAccountController::class)->except('show');

    Route::patch('categories/{category}/toggle', [AdminCategoryController::class, 'toggleActive'])->name('categories.toggle');
    Route::resource('categories', AdminCategoryController::class)->except('show');

    Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggleActive'])->name('products.toggle');
    Route::post('products/{product}/images/{image}/set-primary', [AdminProductController::class, 'setPrimaryImage'])->name('products.images.set-primary');
    Route::delete('product-images/{image}', [AdminProductController::class, 'deleteImage'])->name('products.images.destroy');
    Route::resource('products', AdminProductController::class);

    // Inventory pickup workshops (Bengkel)
    Route::patch('workshops/{workshop}/toggle', [AdminWorkshopController::class, 'toggleActive'])->name('workshops.toggle');
    Route::resource('workshops', AdminWorkshopController::class)->except('show');

    Route::patch('services/{service}/toggle', [AdminServiceController::class, 'toggleActive'])->name('services.toggle');
    Route::resource('services', AdminServiceController::class)->except('show');

    // Phase 5: Vehicle Types Master Data Management
    Route::patch('vehicle-types/{vehicleType}/toggle', [AdminVehicleTypeController::class, 'toggleActive'])->name('vehicle-types.toggle');
    Route::resource('vehicle-types', AdminVehicleTypeController::class)->except('show');

    // Phase 5: Shop Closures (Toko Libur / Tutup)
    Route::resource('shop-closures', AdminShopClosureController::class)->except('show');

    // Phase 5: Workshop Slots & Calendar Management
    Route::patch('workshop-slots/{workshopSlot}/toggle', [AdminWorkshopSlotController::class, 'toggleActive'])->name('workshop-slots.toggle');
    Route::resource('workshop-slots', AdminWorkshopSlotController::class)->except('show');

    // Gallery Activities CMS CRUD
    Route::patch('gallery-categories/{galleryCategory}/toggle', [AdminGalleryCategoryController::class, 'toggleActive'])->name('gallery-categories.toggle');
    Route::resource('gallery-categories', AdminGalleryCategoryController::class)->except('show');

    Route::patch('gallery/{galleryItem}/toggle', [AdminGalleryController::class, 'toggleActive'])->name('gallery.toggle');
    Route::resource('gallery', AdminGalleryController::class)->parameters(['gallery' => 'galleryItem']);

    // Phase 5: Business Information / Settings CMS
    Route::get('settings', [AdminBusinessSettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [AdminBusinessSettingController::class, 'update'])->name('settings.update');
});
