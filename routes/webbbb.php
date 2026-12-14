<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ShopController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;

/* Route::get('/', function () {
    return view('dashboard');
}); */

// routes/web.php




// Routes principales
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/categories/{slug}/products', [CategoryController::class, 'productsByCategory'])->name('categories.products');

// Routes pour les pages supplémentaires
Route::get('/refill', [HomeController::class, 'refill'])->name('refill');
Route::get('/warranty', [HomeController::class, 'warranty'])->name('warranty');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/shipping-info', [HomeController::class, 'shippingInfo'])->name('shipping.info');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('/terms-of-service', [HomeController::class, 'termsOfService'])->name('terms.service');
Route::get('/return-refund', [HomeController::class, 'returnRefund'])->name('return.refund');

// Routes pour les produits
Route::get('/products', [HomeController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [HomeController::class, 'show'])->name('products.show');




// Routes du panier
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::put('/update/{cartItem}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{cartItem}', [CartController::class, 'destroy'])->name('remove');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
});

Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', function () {
        return view('client.checkout.index');
    })->name('index');

    Route::post('/process', function () {
        // Logique de traitement
        return redirect()->route('checkout.success');
    })->name('process');

    Route::get('/success', function () {
        return view('client.checkout.success');
    })->name('success');
});

Route::get('/customer/login', [CustomerLoginController::class, 'showLoginForm'])->name('customer.login');
    Route::post('/customer/login', [CustomerLoginController::class, 'login']);
    Route::get('/customer/register', [CustomerRegisterController::class, 'showRegistrationForm'])->name('customer.register');
    Route::post('/customer/register', [CustomerRegisterController::class, 'register']);
    Route::post('/customer/logout', [CustomerLoginController::class, 'logout'])->name('customer.logout');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin', function () {
        return view('dashboard');
    })->name('dashboard');

    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        // Users management
        Route::resource('users', UserController::class);

        // Articles management
        Route::resource('articles', ArticleController::class);

        // Products management
        Route::resource('products', ProductController::class);
        Route::post('products/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])
            ->name('products.toggle-featured');

        // Orders management
        Route::resource('orders', OrderController::class);
        Route::post('orders/{order}/update-status', [OrderController::class, 'updateStatus'])
            ->name('orders.update-status');

        Route::resource('shops', ShopController::class);
        Route::post('shops/geocode', [ShopController::class, 'geocode'])->name('shops.geocode');
        Route::get('shops/map', [ShopController::class, 'map'])->name('shops.map');
    });
});

Auth::routes();

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
