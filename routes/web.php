<?php

use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// Admin Controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CurrencyController;
use App\Http\Controllers\Admin\FilterController;
use App\Http\Controllers\Admin\FilterValueController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WalletCreditController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\StripeController;
use App\Http\Controllers\Front\AccountController;
// Front Controllers
use App\Http\Controllers\Front\IndexController;
use App\Http\Controllers\Front\SubscriptionController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CouponController as FrontCouponController;
use App\Http\Controllers\Front\CurrencySwitchController;
use App\Http\Controllers\Front\PostcodeLookupController;
use App\Http\Controllers\Front\ProductController as FrontProductController;
use App\Http\Controllers\Front\ReviewController as FrontReviewController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\WalletController;

use App\Http\Controllers\Front\PageController as FrontPageController;
use App\Http\Controllers\Front\StripeController as FrontStripeController;
use App\Http\Controllers\Front\PayPalController as FrontPayPalController;

// Models
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Currency;
use App\Models\Product;
use App\Models\WalletCredit;



// Image Route
Route::get('product-image/{size}/{filename}', function ($size, $filename) {
    $sizes = config('image_sizes.product');
    if (!isset($sizes[$size])) {
        abort(404, 'Invalid size.');
    }
    $width = $sizes[$size]['width'];
    $height = $sizes[$size]['height'];
    $path = public_path('front/images/products/' . $filename);
    if (!file_exists($path)) {
        abort(404, 'Image not found.');
    }
    $manager = new ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
    $image = $manager->read($path)->resize($width, $height, function ($constraint) {
        $constraint->aspectRatio();
        $constraint->upsize();
    });
    $binary = $image->toJpeg(85);
    return Response::make($binary)->header('Content-Type', 'image/jpeg');
})->name('product-image');

// Currency Switch
Route::post('/currency/switch', [CurrencySwitchController::class, 'switch'])->name('currency.switch');

// Admin Routes
Route::prefix('admin')->group(function () {
    // Login Routes
    Route::get('login', [AdminController::class, 'create'])->name('admin.login');
    Route::post('login', [AdminController::class, 'store'])->name('admin.login.request');

    // Protected Admin Routes
    Route::group(['middleware' => ['admin']], function () {
        // Dashboard
        Route::resource('dashboard', AdminController::class)->only(['index']);

        // Admin Profile Management
        Route::get('update-password', [AdminController::class, 'edit'])->name('admin.update-password');
        Route::post('verify-password', [AdminController::class, 'verifyPassword'])->name('admin.verify-password');
        Route::post('admin/update-password', [AdminController::class, 'updatePasswordRequest'])->name('admin.update-password.request');
        Route::get('update-details', [AdminController::class, 'editDetails'])->name('admin.update-details');
        Route::post('update-details', [AdminController::class, 'updateDetails'])->name('admin.update-details.request');
        Route::post('delete-profile-image', [AdminController::class, 'deleteProfileImage']);

        // Subadmins Management
        Route::get('subadmins', [AdminController::class, 'subadmins']);
        Route::post('update-subadmin-status', [AdminController::class, 'updateSubadminStatus']);
        Route::get('add-edit-subadmin/{id?}', [AdminController::class, 'addEditSubadmin']);
        Route::post('add-edit-subadmin.request', [AdminController::class, 'addEditSubadminRequest']);
        Route::get('delete-subadmin/{id}', [AdminController::class, 'deleteSubadmin']);
        Route::get('/update-role/{id}', [AdminController::class, 'updateRole']);
        Route::post('/update-role/request', [AdminController::class, 'updateRoleRequest']);

        // Categories
        Route::resource('categories', CategoryController::class);
        Route::post('update-category-status', [CategoryController::class, 'updateCategoryStatus']);
        Route::post('delete-category-image', [CategoryController::class, 'deleteCategoryImage']);
        Route::post('delete-sizechart-image', [CategoryController::class, 'deleteSizeChartImage']);

        // Products
        Route::resource('products', ProductController::class);
        Route::post('update-product-status', [ProductController::class, 'updateProductStatus']);

        // Product Images
        Route::post('/product/upload-image', [ProductController::class, 'uploadImage'])->name('product.upload.image');
        Route::post('/product/upload-images', [ProductController::class, 'uploadImages'])->name('product.upload.images');
        Route::post('/product/delete-temp-image', [ProductController::class, 'deleteTempImage'])->name('product.delete.temp.image');
        Route::get('delete-product-image/{id?}', [ProductController::class, 'deleteProductImage']);
        Route::delete('delete-product-main-image/{id}', [ProductController::class, 'deleteProductMainImage'])->name('admin.delete.product.main.image');
        Route::post('/products/update-image-sorting', [ProductController::class, 'updateImageSorting'])->name('admin.products.update-image-sorting');
        Route::post('/products/delete-dropzone-image', [ProductController::class, 'deleteDropzoneImage'])->name('admin.products.delete-image');
        Route::post('/products/delete-temp-image', [ProductController::class, 'deleteTempProductImage'])->name('product.delete.temp.altimage');

        // Product Videos
        Route::post('/product/upload-video', [ProductController::class, 'uploadVideo'])->name('product.upload.video');
        Route::delete('products/delete-video/{id}', [ProductController::class, 'deleteVideo'])->name('admin.products.delete-video');
        Route::post('/products/delete-temp-video', [ProductController::class, 'deleteTempProductVideo'])->name('product.delete.temp.video');

        // Product Attributes
        Route::post('update-attribute-status', [ProductController::class, 'updateAttributeStatus']);
        Route::delete('delete-product-attribute/{id}', [ProductController::class, 'deleteProductAttribute'])->name('admin.delete.product.attribute');

        // Filters
        Route::resource('filters', FilterController::class);
        Route::post('update-filter-status', [FilterController::class, 'updateFilterStatus'])->name('filters.UpdateStatus');

        Route::prefix('filters/{filter}')->group(function () {
            Route::resource('filter-values', FilterValueController::class)->parameters(['filter-values' => 'value']);
        });

        // Brands
        Route::resource('brands', BrandController::class);
        Route::post('update-brand-status', [BrandController::class, 'updateBrandStatus']);

        // Banners
        Route::resource('banners', BannerController::class);
        Route::post('update-banner-status', [BannerController::class, 'updateBannerStatus']);
        Route::get('delete-banner/{id}', [BannerController::class, 'deleteBanner']);

        // Coupons
        Route::resource('coupons', CouponController::class);
        Route::post('update-coupon-status', [CouponController::class, 'updateCouponStatus']);

        // Users
        Route::prefix('users')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('admin.users.index');
            Route::get('/create', [UserController::class, 'create'])->name('admin.users.create');
            Route::post('/store', [UserController::class, 'store'])->name('admin.users.store');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
            Route::put('/{id}', [UserController::class, 'update'])->name('admin.users.update');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
            Route::post('update-status', [UserController::class, 'updateUserStatus']);
        });

        // Currencies
        Route::resource('currencies', CurrencyController::class)->names([
            'index' => 'admin.currencies.index',
            'create' => 'admin.currencies.create',
            'store' => 'admin.currencies.store',
            'show' => 'admin.currencies.show',
            'edit' => 'admin.currencies.edit',
            'update' => 'admin.currencies.update',
            'destroy' => 'admin.currencies.destroy'
        ]);

        // Reviews
        Route::resource('reviews', ReviewController::class);
        Route::post('update-review-status', [ReviewController::class, 'updateReviewStatus']);

        // Wallet Management

        // CMS Pages
        Route::resource('pages', PageController::class);

        // Stripe settings management
        Route::resource('stripe-settings', StripeController::class)->except(['show']);

        // Subscribers management
        Route::resource('subscribers', SubscriberController::class)->only(['index','edit','update','destroy']);

        Route::get('wallet-credits/get-user-balance', [WalletCreditController::class, 'getUserBalance'])
            ->name('wallet-credits.get-user-balance');
        // Order Management 
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index'); // Cambiado a 'orders.index'
        Route::get('/orders/statistics', [AdminOrderController::class, 'statistics'])->name('orders.statistics');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::put('/orders/{order}/payment-status', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.update-payment-status');
        Route::post('/orders/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
        Route::delete('/orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');
        Route::get('/orders/{order}/invoice', [AdminOrderController::class, 'generateInvoice'])->name('orders.generate-invoice');

        // Inventory Management
        Route::get('/inventory', [App\Http\Controllers\Admin\InventoryController::class, 'index'])->name('admin.inventory.index');
        Route::get('/inventory/{id}/edit', [App\Http\Controllers\Admin\InventoryController::class, 'edit'])->name('admin.inventory.edit');
        Route::put('/inventory/{id}', [App\Http\Controllers\Admin\InventoryController::class, 'update'])->name('admin.inventory.update');
        Route::post('/inventory/bulk-update', [App\Http\Controllers\Admin\InventoryController::class, 'bulkUpdate'])->name('admin.inventory.bulk-update');
        Route::get('/inventory/export', [App\Http\Controllers\Admin\InventoryController::class, 'export'])->name('admin.inventory.export');
        Route::post('/inventory/import', [App\Http\Controllers\Admin\InventoryController::class, 'import'])->name('admin.inventory.import');
        Route::get('/inventory/template', [App\Http\Controllers\Admin\InventoryController::class, 'downloadTemplate'])->name('admin.inventory.template');

        // Rutas resource de wallet-credits
        Route::resource('wallet-credits', WalletCreditController::class);
        // En routes/web.php

        // Ruta de prueba directa
        // Route::get('/admin/debug-balance/{userId}', [WalletCreditController::class, 'getUserBalanceDebug']);
        // Column Visibility
        Route::post('/save-column-visibility', [AdminController::class, 'saveColumnVisibility']);

        // Logout
        Route::get('logout', [AdminController::class, 'destroy'])->name('admin.logout');
    });
});

// Frontend Routes
Route::namespace('App\Http\Controllers\Front')->group(function () {
    // Home
    Route::get('/', [IndexController::class, 'index']);

    // Subscription
    Route::post('/subscribe', [SubscriptionController::class, 'store'])->name('subscribe');

    // Stripe endpoints
    Route::get('/stripe/key', [FrontStripeController::class, 'key'])->name('stripe.key');
    Route::post('/stripe/create-payment-intent', [FrontStripeController::class, 'createPaymentIntent'])->name('stripe.create');
    Route::post('/stripe/webhook', [FrontStripeController::class, 'webhook'])->name('stripe.webhook');
    // PayPal endpoints
    Route::get('/paypal/config', [FrontPayPalController::class, 'config'])->name('paypal.config');
    Route::post('/paypal/create-order', [FrontPayPalController::class, 'create'])->name('paypal.create');
    Route::post('/paypal/capture', [FrontPayPalController::class, 'capture'])->name('paypal.capture');
    Route::post('/paypal/webhook', [FrontPayPalController::class, 'webhook'])->name('paypal.webhook');

    // CMS Page
    Route::get('/page/{url}', [FrontPageController::class, 'show'])->name('page.show');

    // Product Listing
    if (Schema::hasTable('categories')) {
        try {
            $catUrls = Category::where('status', 1)->pluck('url')->toArray();
            foreach ($catUrls as $url) {
                Route::get("/$url", [FrontProductController::class, 'index']);
            }
        } catch (\Throwable $th) {
            // Handle exception
        }
    }

    // Product Details
    Route::get('/product/{product_url}', [FrontProductController::class, 'detail'])->name('product.detail');
    Route::post('/get-productprice', [FrontProductController::class, 'getProductPrice']);
    Route::get('search-products', [FrontProductController::class, 'ajaxSearch'])->name('search.products');

    // Cart Routes
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/cart/refresh', [CartController::class, 'refresh'])->name('cart.refresh');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');

    // Coupon Routes
    Route::post('/cart/apply-coupon', [FrontCouponController::class, 'apply'])->name('cart.apply-coupon');
    Route::post('/cart/remove-coupon', [FrontCouponController::class, 'remove'])->name('cart.remove.coupon');
    // Wallet Routes
    Route::post('/cart/apply-wallet', [WalletController::class, 'apply'])->name('cart.apply-wallet');
    Route::post('/cart/remove-wallet', [WalletController::class, 'remove'])->name('cart.remove-wallet');
    // En routes/web.php
    Route::get('/cart/wallet/balance', [WalletController::class, 'getBalance'])->name('cart.wallet.balance');


    Route::prefix('user')->name('user.')->group(function () {
        // Guest Routes
        Route::middleware('guest')->group(function () {
            Route::get('login', [AuthController::class, 'showLogin'])->name('login');
            Route::post('login', [AuthController::class, 'login'])->name('login.post');
            Route::get('register', [AuthController::class, 'showRegister'])->name('register');
            Route::post('register', [AuthController::class, 'register'])->name('register.post');

            // Forgot Password
            Route::get('password/forgot', [AuthController::class, 'showForgotForm'])->name('password.forgot');
            Route::post('password/forgot', [AuthController::class, 'sendResetLink'])->name('password.forgot.post');

            // Reset Password - PARA TU FRONTEND
            Route::get('password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
            Route::post('password/reset', [AuthController::class, 'resetPassword'])->name('password.reset.post');
        });
        // Postcode lookup
        Route::get('postcode-lookup/{postcode}', [PostcodeLookupController::class, 'lookup'])->name('postcode.lookup');
        // Routes only for authenticated users
        Route::middleware('auth')->group(function () {
            Route::get('user/account', [AccountController::class, 'showAccount'])->name('user.account');
            // Account routes - usando nombre más específico
            Route::get('account', [AccountController::class, 'showAccount'])->name('account');
            Route::put('account', [AccountController::class, 'updateAccount'])->name('account.update');
            // En routes/web.php
            Route::get('change-password', [AccountController::class, 'showChangePassword'])->name('user.change.password');
            Route::post('change-password', [AccountController::class, 'changePassword'])->name('user.change.password.post');


            // Checkout routes - COPIA ESTO EXACTAMENTE
            Route::get('checkout', [CheckoutController::class, 'index'])->name('checkout.index');
            Route::post('checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place.order');

            // Address routes - COPIA ESTO EXACTAMENTE
            Route::get('/order/confirmation/{order_id}', [CheckoutController::class, 'orderConfirmation'])->name('checkout.confirmation');
            Route::post('checkout/add-address', [CheckoutController::class, 'addAddress'])->name('checkout.add.address');
            Route::get('checkout/edit-address/{address}', [CheckoutController::class, 'editAddress'])->name('checkout.edit.address');
            Route::put('checkout/update-address/{address}', [CheckoutController::class, 'updateAddress'])->name('checkout.update.address');
            Route::delete('checkout/delete-address/{address}', [CheckoutController::class, 'deleteAddress'])->name('checkout.delete.address');
            Route::post('checkout/set-default-address/{address}', [CheckoutController::class, 'setDefaultAddress'])->name('checkout.set.default.address');
            Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
            // User Order Detail Route
            Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
            // Pay existing order (used by Stripe client flow)
            Route::post('orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
            // Page to pay an existing order with card
            Route::get('orders/{order}/pay', [FrontStripeController::class, 'payPage'])->name('orders.pay.page');
            Route::delete('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
            Route::post('orders/{order}/upload-proof', [OrderController::class, 'uploadProof'])->name('orders.upload.proof');
            // Logout
            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        });
    });

    // --- Rutas alias SOLO si necesitas compatibilidad ---
    Route::get('reset-password/{token}', [AuthController::class, 'showResetForm'])
        ->name('password.reset'); // NOMBRE DIFERENTE

    Route::post('reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update-alias'); // NOMBRE DIFERENTE



    Route::post('/product-review', [FrontReviewController::class, 'store'])->name('product.review.store');
});

// Stripe webhook (no CSRF)
Route::post('/stripe/webhook', [App\Http\Controllers\Api\StripeWebhookController::class, 'handle']);
