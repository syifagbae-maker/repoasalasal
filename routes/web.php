<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\MidtransNotificationController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ShipmentController;
use App\Http\Controllers\Admin\ReturnController;

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\BestSellerController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA CUSTOMER
|--------------------------------------------------------------------------
*/

Route::get('/', [StoreController::class, 'index'])
    ->name('home');

Route::get('/produk/{id}', [StoreController::class, 'show'])
    ->name('products.show');

// KATALOG CUSTOMER: kategori dan brand dari database Admin
Route::get('/kategori/{id}', [StoreController::class, 'category'])
    ->whereNumber('id')
    ->name('categories.show');

Route::get('/best-sellers', [StoreController::class, 'bestSellers'])
    ->name('bestsellers');

Route::get('/brands', [StoreController::class, 'brands'])
    ->name('brands.index');

Route::get('/brands/{slug}', [StoreController::class, 'brand'])
    ->name('brands.show');


/*
|--------------------------------------------------------------------------
| LOGIN DAN REGISTRASI CUSTOMER
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});


/*
|--------------------------------------------------------------------------
| LOGIN ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])
    ->name('admin.login.process');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| MIDTRANS NOTIFICATION
|--------------------------------------------------------------------------
|
| Endpoint ini harus berada di luar middleware auth.
| Midtrans mengirim notifikasi langsung ke server Laravel.
|
*/

Route::post(
    '/midtrans/notification',
    [MidtransNotificationController::class, 'handle']
)->name('midtrans.notification');


/*
|--------------------------------------------------------------------------
| AREA CUSTOMER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | KERANJANG
    |--------------------------------------------------------------------------
    */

    Route::get('/keranjang', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/keranjang', [CartController::class, 'store'])
        ->name('cart.store');

    Route::patch('/keranjang/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/keranjang/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');


    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');


    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI CUSTOMER
    |--------------------------------------------------------------------------
    */

    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'read'])
        ->name('notifications.read');

    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'readAll'])
        ->name('notifications.readAll');


    /*
    |--------------------------------------------------------------------------
    | PESANAN CUSTOMER
    |--------------------------------------------------------------------------
    */

    Route::get('/pesanan-saya', [CustomerOrderController::class, 'index'])
        ->name('customer.orders.index');

    Route::get('/pesanan-saya/{id}', [CustomerOrderController::class, 'show'])
        ->whereNumber('id')
        ->name('customer.orders.show');

});


/*
|--------------------------------------------------------------------------
| AREA ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super_admin,admin,staff'])
    ->prefix('admin')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');


        /*
        |--------------------------------------------------------------------------
        | PRODUK
        |--------------------------------------------------------------------------
        */

        Route::get('/products', [ProductController::class, 'index'])
            ->name('admin.products.index');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('admin.products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('admin.products.store');


        /*
        |--------------------------------------------------------------------------
        | KELOLA BEST SELLER
        |--------------------------------------------------------------------------
        */

        Route::get('/best-sellers', [BestSellerController::class, 'index'])
            ->name('admin.best-sellers.index');

        Route::patch('/best-sellers/{id}/toggle', [BestSellerController::class, 'toggle'])
            ->whereNumber('id')
            ->name('admin.best-sellers.toggle');


        /*
        |--------------------------------------------------------------------------
        | KATEGORI
        |--------------------------------------------------------------------------
        */

        Route::resource('/categories', CategoryController::class)
            ->names('admin.categories')
            ->except(['show']);


        /*
        |--------------------------------------------------------------------------
        | BRAND
        |--------------------------------------------------------------------------
        */

        Route::resource('/brands', BrandController::class)
            ->names('admin.brands')
            ->except(['show']);


        /*
        |--------------------------------------------------------------------------
        | BANNER
        |--------------------------------------------------------------------------
        */

        Route::resource('/banners', BannerController::class)
            ->names('admin.banners')
            ->except(['show']);


        /*
        |--------------------------------------------------------------------------
        | PESANAN ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('admin.orders.index');

        Route::get('/orders/{id}', [OrderController::class, 'show'])
            ->name('admin.orders.show');

        Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])
            ->name('admin.orders.updateStatus');


        /*
        |--------------------------------------------------------------------------
        | PEMBAYARAN ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('admin.payments.index');

        Route::get('/payments/{id}', [PaymentController::class, 'show'])
            ->name('admin.payments.show');

        Route::patch('/payments/{id}/status', [PaymentController::class, 'updateStatus'])
            ->name('admin.payments.updateStatus');


        /*
        |--------------------------------------------------------------------------
        | PENGIRIMAN ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/shipments', [ShipmentController::class, 'index'])
            ->name('admin.shipments.index');

        Route::get('/shipments/{id}', [ShipmentController::class, 'show'])
            ->name('admin.shipments.show');

        Route::patch('/shipments/{id}/status', [ShipmentController::class, 'updateStatus'])
            ->name('admin.shipments.updateStatus');


        /*
        |--------------------------------------------------------------------------
        | RETUR ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/returns', [ReturnController::class, 'index'])
            ->name('admin.returns.index');

        Route::get('/returns/{id}', [ReturnController::class, 'show'])
            ->name('admin.returns.show');

        Route::patch('/returns/{id}/status', [ReturnController::class, 'updateStatus'])
            ->name('admin.returns.updateStatus');


        /*
        |--------------------------------------------------------------------------
        | PENGELOLAAN PELANGGAN
        |--------------------------------------------------------------------------
        */

        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('admin.customers.index');

        Route::get('/customers/{id}', [CustomerController::class, 'show'])
            ->name('admin.customers.show');

        Route::patch('/customers/{id}/status', [CustomerController::class, 'updateStatus'])
            ->name('admin.customers.updateStatus');


        /*
        |--------------------------------------------------------------------------
        | PENGELOLAAN ULASAN
        |--------------------------------------------------------------------------
        */

        Route::get('/reviews', [ReviewController::class, 'index'])
            ->name('admin.reviews.index');

        Route::get('/reviews/{id}', [ReviewController::class, 'show'])
            ->name('admin.reviews.show');

        Route::patch('/reviews/{id}/approval', [ReviewController::class, 'updateApproval'])
            ->name('admin.reviews.updateApproval');

        Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])
            ->name('admin.reviews.destroy');


        /*
        |--------------------------------------------------------------------------
        | PENGELOLAAN STOK
        |--------------------------------------------------------------------------
        */

        Route::get('/inventory', [InventoryController::class, 'index'])
            ->name('admin.inventory.index');

        Route::get('/inventory/history', [InventoryController::class, 'history'])
            ->name('admin.inventory.history');

        Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit'])
            ->whereNumber('id')
            ->name('admin.inventory.edit');

        Route::patch('/inventory/{id}', [InventoryController::class, 'update'])
            ->name('admin.inventory.update');


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/notifications', [AdminNotificationController::class, 'index'])
            ->name('admin.notifications.index');

        Route::get('/notifications/create', [AdminNotificationController::class, 'create'])
            ->name('admin.notifications.create');

        Route::post('/notifications', [AdminNotificationController::class, 'store'])
            ->name('admin.notifications.store');

        Route::patch('/notifications/{id}/read', [AdminNotificationController::class, 'markAsRead'])
            ->name('admin.notifications.markAsRead');

        Route::delete('/notifications/{id}', [AdminNotificationController::class, 'destroy'])
            ->name('admin.notifications.destroy');


        /*
        |--------------------------------------------------------------------------
        | KUPON & VOUCHER
        |--------------------------------------------------------------------------
        */

        Route::get('/coupons', [CouponController::class, 'index'])
            ->name('admin.coupons.index');

        Route::get('/coupons/create', [CouponController::class, 'create'])
            ->name('admin.coupons.create');

        Route::post('/coupons', [CouponController::class, 'store'])
            ->name('admin.coupons.store');

        Route::get('/coupons/{id}/edit', [CouponController::class, 'edit'])
            ->whereNumber('id')
            ->name('admin.coupons.edit');

        Route::put('/coupons/{id}', [CouponController::class, 'update'])
            ->name('admin.coupons.update');

        Route::patch('/coupons/{id}/toggle', [CouponController::class, 'toggle'])
            ->name('admin.coupons.toggle');

        Route::delete('/coupons/{id}', [CouponController::class, 'destroy'])
            ->name('admin.coupons.destroy');


        /*
        |--------------------------------------------------------------------------
        | FLASH SALE
        |--------------------------------------------------------------------------
        */

        Route::get('/flash-sales', [FlashSaleController::class, 'index'])
            ->name('admin.flash-sales.index');

        Route::post('/flash-sales', [FlashSaleController::class, 'store'])
            ->name('admin.flash-sales.store');

        Route::get('/flash-sales/{id}', [FlashSaleController::class, 'show'])
            ->whereNumber('id')
            ->name('admin.flash-sales.show');

        Route::patch('/flash-sales/{id}/toggle', [FlashSaleController::class, 'toggle'])
            ->name('admin.flash-sales.toggle');

        Route::delete('/flash-sales/{id}', [FlashSaleController::class, 'destroy'])
            ->name('admin.flash-sales.destroy');

    });


/*
|--------------------------------------------------------------------------
| HALAMAN PROMO
|--------------------------------------------------------------------------
*/

Route::get('/promo', function () {
    return view('store.catalog.promo');
})->name('promo');

/*
|--------------------------------------------------------------------------
| HALAMAN MAKEUP
|--------------------------------------------------------------------------
*/

Route::get('/makeup', [StoreController::class, 'makeup'])
    ->name('makeup');

/*
|--------------------------------------------------------------------------
| HALAMAN SKINCARE
|--------------------------------------------------------------------------
*/

Route::get('/skincare', [StoreController::class, 'skincare'])
    ->name('skincare');