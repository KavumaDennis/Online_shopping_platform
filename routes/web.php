<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FlutterwaveController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Google Login
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

    // Password Reset
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [ProfileController::class, 'index'])->name('dashboard');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout Routes
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Admin Routes
    Route::middleware([\App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Product Routes
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
        Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
        Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.destroy');

        Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
        Route::get('/categories/create', [AdminController::class, 'createCategory'])->name('categories.create');
        Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
        Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('categories.edit');
        Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.destroy');

        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');

        // Support Tickets
        Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
        Route::patch('/tickets/{ticket}/status', [AdminController::class, 'updateTicketStatus'])->name('tickets.update-status');

        // Return Inquiries
        Route::get('/returns', [AdminController::class, 'returns'])->name('returns');
        Route::patch('/returns/{return}/status', [AdminController::class, 'updateReturnStatus'])->name('returns.update-status');

        // User Management
        Route::get('/users', [AdminController::class, 'users'])->name('users');

        // Gift Cards
        Route::get('/gift-cards', [AdminController::class, 'giftCards'])->name('gift-cards.index');
        Route::post('/gift-cards/generate', [AdminController::class, 'generateGiftCards'])->name('gift-cards.generate');

        // Product Utilities
        Route::post('/products/{product}/toggle-featured', [AdminController::class, 'toggleFeatured'])->name('products.toggle-featured');
    });

    // Wishlist Routes
    Route::get('/wishlist', [\App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [\App\Http\Controllers\WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Like Routes
    Route::post('/products/{product}/like', [\App\Http\Controllers\LikeController::class, 'toggle'])->name('products.like');

    // Review Routes
    Route::post('/products/{product}/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');

    // Address Routes
    Route::post('/addresses', [\App\Http\Controllers\AddressController::class, 'store'])->name('addresses.store');
    Route::delete('/addresses/{address}', [\App\Http\Controllers\AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::post('/addresses/{address}/default', [\App\Http\Controllers\AddressController::class, 'makeDefault'])->name('addresses.default');

    // Support Ticket Routes
    Route::post('/support/tickets', [\App\Http\Controllers\SupportTicketController::class, 'store'])->name('support.tickets.store');

    // Return Inquiry Routes
    Route::post('/return-inquiries', [\App\Http\Controllers\ReturnInquiryController::class, 'store'])->name('return-inquiries.store');

    // Wallet Routes
    Route::post('/wallet/deposit', [\App\Http\Controllers\WalletController::class, 'deposit'])->name('wallet.deposit');

    // Gift Cards
    Route::post('/gift-cards/redeem', [\App\Http\Controllers\GiftCardController::class, 'redeem'])->name('gift-cards.redeem');
    Route::post('/gift-cards/purchase', [\App\Http\Controllers\GiftCardController::class, 'purchase'])->name('gift-cards.purchase');
    Route::get('/gift-cards/claim/{code}', [\App\Http\Controllers\GiftCardController::class, 'claim'])->name('gift-cards.claim');

    // Direct Checkout
    Route::post('/checkout/direct/{product}', [\App\Http\Controllers\CheckoutController::class, 'direct'])->name('checkout.direct');

    // Flutterwave Routes
    Route::get('/payment/flutterwave/pay', [FlutterwaveController::class, 'pay'])->name('flutterwave.pay');
    Route::get('/payment/flutterwave/callback', [FlutterwaveController::class, 'callback'])->name('flutterwave.callback');

    // Vendor/Sell with us Routes
    Route::get('/sell-with-us', function() { return redirect()->route('dashboard', ['tab' => 'sell']); })->name('products.sell');
    Route::post('/sell-with-us', [ProductController::class, 'storeProduct'])->name('products.store-vendor');
    Route::get('/my-products', function() { return redirect()->route('dashboard', ['tab' => 'my-products']); })->name('products.my');
});
