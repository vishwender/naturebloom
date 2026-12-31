<?php

// use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CartEnquiryController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StorefrontController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
// use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\HomeController;
// use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductController;
// use App\Http\Controllers\RazorpayController;
// use App\Http\Controllers\RazorpayWebhookController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Homepage
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::view('/about', 'about')->name('about');
Route::view('/terms-and-conditions', 'terms-and-conditions')->name('terms');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy');
Route::view('/shipping', 'shipping')->name('shipping');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1,contact')->name('contact.store');

/*
|--------------------------------------------------------------------------
| Shop
|--------------------------------------------------------------------------
*/

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');

/*
|--------------------------------------------------------------------------
| Categories
|--------------------------------------------------------------------------
*/

Route::get('/categories', [ShopController::class, 'categories'])->name('shop.categories');
Route::permanentRedirect('/category/outdoor-landscaping-plants', '/category/outdoor-plants');
Route::get('/category/{category:slug}', [ShopController::class, 'category'])->name('shop.category');

/*
|--------------------------------------------------------------------------
| Products
|--------------------------------------------------------------------------
*/

Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {

        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:6,1,admin-login')->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function () {

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::patch('categories/featured/order', [AdminCategoryController::class, 'updateFeaturedOrder'])->name('categories.featured.order');
        Route::resource('categories', AdminCategoryController::class)->except('show');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::patch('/products/{product}/images/{image}/primary', [AdminProductController::class, 'setPrimaryImage'])->name('products.images.primary');
        Route::delete('/products/{product}/images/{image}', [AdminProductController::class, 'deleteImage'])->name('products.images.destroy');
        Route::post('/products/{product}/images', [AdminProductController::class, 'uploadPhoto'])->name('products.images.store');
        Route::post('/products/{product}/images/sort', [AdminProductController::class, 'sortImages'])->name('products.images.sort');
        Route::get('/storefront', [StorefrontController::class, 'edit'])->name('storefront.edit');
        Route::put('/storefront', [StorefrontController::class, 'update'])->name('storefront.update');
        Route::get('/enquiries', [CartEnquiryController::class, 'index'])->name('enquiries.index');
        Route::patch('/enquiries/{enquiry}', [CartEnquiryController::class, 'update'])->name('enquiries.update');
        Route::get('/enquiries/{enquiry}/order', [AdminOrderController::class, 'create'])->name('enquiries.convert');
        Route::post('/enquiries/{enquiry}/order', [AdminOrderController::class, 'store'])->name('enquiries.order');
        Route::get('/orders/create', [AdminOrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [AdminOrderController::class, 'store'])->name('orders.store');
        Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/contact-messages', [AdminContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.payment-status');
    });
});

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/enquiry', [CartController::class, 'enquire'])->middleware('throttle:10,1')->name('cart.enquire');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{key}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/checkout/success/{token}', [CheckoutController::class, 'success'])->name('checkout.success');

/* Razorpay payments are not enabled yet.
Route::get('/payment/razorpay/{token}', [RazorpayController::class, 'pay'])->name('razorpay.pay');
Route::post('/payment/razorpay/{token}/verify', [RazorpayController::class, 'verify'])->name('razorpay.verify');
Route::post('/webhooks/razorpay', [RazorpayWebhookController::class, 'handle'])->name('razorpay.webhook');
*/

/* Customer accounts are temporarily disabled.
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'login'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'authenticate'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [CustomerAuthController::class, 'register'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'store'])->middleware('throttle:6,1')->name('register.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::patch('/account', [AccountController::class, 'update'])->name('account.update');
    Route::put('/account/password', [AccountController::class, 'password'])->middleware('throttle:6,1')->name('account.password');
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
});
*/
