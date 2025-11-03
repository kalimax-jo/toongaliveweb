<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes (recreated cleanly)
|--------------------------------------------------------------------------
*/

// Default Sanctum user endpoint
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Auth API
Route::prefix('auth')->group(function () {
    Route::post('/send-code', [\App\Http\Controllers\Api\AuthController::class, 'sendVerificationCode']);
    Route::post('/verify-code', [\App\Http\Controllers\Api\AuthController::class, 'verifyCodeAndAuth']);
    Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::get('/google', [\App\Http\Controllers\Api\AuthController::class, 'redirectToGoogle']);
    Route::get('/google/callback', [\App\Http\Controllers\Api\AuthController::class, 'handleGoogleCallback']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [\App\Http\Controllers\Api\AuthController::class, 'me']);
        Route::post('/update-profile', [\App\Http\Controllers\Api\AuthController::class, 'updateProfile']);
        Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
    });
});

// Orders + Payments (Sanctum user)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/orders/{order}/pay', [\App\Http\Controllers\Api\PaymentController::class, 'initiate']);
    Route::get('/payments/{payment}/status', [\App\Http\Controllers\Api\PaymentController::class, 'status']);
    Route::post('/admin/payments/{payment}/vendor-payout', [\App\Http\Controllers\Api\PaymentController::class, 'triggerVendorPayout'])
        ->middleware('ensure.admin');

    Route::post('/orders', [\App\Http\Controllers\Api\UserOrderController::class, 'store']);
    Route::get('/orders', [\App\Http\Controllers\Api\UserOrderController::class, 'index']);
    Route::get('/orders/{id}', [\App\Http\Controllers\Api\UserOrderController::class, 'show'])->where('id','[0-9]+');
    Route::patch('/orders/{id}/cancel', [\App\Http\Controllers\Api\UserOrderController::class, 'cancel'])->where('id','[0-9]+');
});

// MoMo callback (public)
Route::post('/momo/callback', [\App\Http\Controllers\Api\PaymentController::class, 'callback']);

// Public helpers
Route::get('/categories/{slug}/featured', [\App\Http\Controllers\Api\PublicCategoryController::class, 'featured']);
Route::get('/public/vendors-simple', [\App\Http\Controllers\Api\PublicVendorController::class, 'simple']);

// Storefront (public)
Route::prefix('store')->group(function () {
    Route::get('/products', [\App\Http\Controllers\Api\StorefrontProductController::class, 'index']);
    Route::get('/products/{id}', [\App\Http\Controllers\Api\StorefrontProductController::class, 'show'])->where('id','[0-9]+');
    Route::get('/search/suggestions', [\App\Http\Controllers\Api\StorefrontProductController::class, 'suggestions']);
});

// Public Reels API
Route::prefix('public')->group(function () {
    Route::get('/reels/status', [\App\Http\Controllers\Api\PublicReelsController::class, 'checkStatus']);
    Route::get('/reels', [\App\Http\Controllers\Api\PublicReelsController::class, 'index']);
    Route::post('/reels/{id}/view', [\App\Http\Controllers\Api\PublicReelsController::class, 'view']);
    Route::get('/reels/{id}', [\App\Http\Controllers\Api\PublicReelsController::class, 'show']);
    Route::get('/reels/{id}/comments', [\App\Http\Controllers\Api\PublicReelsController::class, 'comments']);
    // Allow session-authenticated web users (Sanctum cookie) to perform actions
    Route::middleware(['web', 'auth:sanctum'])->group(function () {
        Route::post('/reels/{id}/like', [\App\Http\Controllers\Api\PublicReelsController::class, 'like']);
        Route::post('/reels/{id}/comments', [\App\Http\Controllers\Api\PublicReelsController::class, 'postComment']);
    });
});

// Reels (generic controller used elsewhere)
Route::get('/reels', [\App\Http\Controllers\Api\ReelController::class, 'index']);
Route::get('/reels/{id}', [\App\Http\Controllers\Api\ReelController::class, 'show']);
Route::post('/reels/{id}/view', [\App\Http\Controllers\Api\ReelController::class, 'view']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/reels/{id}/like', [\App\Http\Controllers\Api\ReelController::class, 'like']);
    Route::post('/reels/{id}/comment', [\App\Http\Controllers\Api\ReelController::class, 'comment']);
    Route::post('/reels/{id}/save', [\App\Http\Controllers\Api\ReelController::class, 'save']);
});

// Vendor Portal (Sanctum + role) — add web for local stateful
Route::prefix('vendor')->middleware(['web','auth:sanctum','ensure.vendor'])->group(function () {
    Route::get('/me', [\App\Http\Controllers\Api\VendorPortalController::class, 'me']);
    Route::get('/overview', [\App\Http\Controllers\Api\VendorPortalController::class, 'overview']);
    Route::get('/profile', [\App\Http\Controllers\Api\VendorPortalController::class, 'profile']);
    Route::post('/profile', [\App\Http\Controllers\Api\VendorPortalController::class, 'updateProfile']);
    Route::get('/products', [\App\Http\Controllers\Api\VendorProductController::class, 'index']);
    Route::post('/products', [\App\Http\Controllers\Api\VendorProductController::class, 'store']);
    Route::get('/products/{id}', [\App\Http\Controllers\Api\VendorProductController::class, 'show'])->where('id','[0-9]+');
    Route::put('/products/{id}', [\App\Http\Controllers\Api\VendorProductController::class, 'update'])->where('id','[0-9]+');
    Route::delete('/products/{id}', [\App\Http\Controllers\Api\VendorProductController::class, 'destroy'])->where('id','[0-9]+');
    Route::get('/subcategories', [\App\Http\Controllers\Api\VendorPortalController::class, 'subcategories']);
    Route::get('/attributes', [\App\Http\Controllers\Api\VendorPortalController::class, 'attributes']);
    Route::get('/payments', [\App\Http\Controllers\Api\VendorPortalController::class, 'payments']);
    Route::get('/top-products', [\App\Http\Controllers\Api\VendorPortalController::class, 'topProducts']);
    Route::get('/orders/recent', [\App\Http\Controllers\Api\VendorPortalController::class, 'recentOrders']);
    Route::get('/orders', [\App\Http\Controllers\Api\VendorPortalController::class, 'allOrders']);
});

// Admin API (Sanctum + admin role)
Route::prefix('admin')->middleware(['web','auth:sanctum','ensure.admin'])->group(function () {
    // Admin dashboard + current user
    Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard']);
    Route::get('/user', [\App\Http\Controllers\Admin\AdminController::class, 'user']);

    // Products
    Route::get('/products', [\App\Http\Controllers\Api\ProductController::class, 'index']);
    Route::get('/products/{id}', [\App\Http\Controllers\Api\ProductController::class, 'show'])->where('id','[0-9]+');
    Route::post('/products', [\App\Http\Controllers\Api\ProductController::class, 'store']);
    Route::put('/products/{id}', [\App\Http\Controllers\Api\ProductController::class, 'update'])->where('id','[0-9]+');
    Route::put('/products/{id}/status', [\App\Http\Controllers\Api\ProductController::class, 'updateStatus'])->where('id','[0-9]+');
    Route::put('/products/{id}/storefront-status', [\App\Http\Controllers\Api\ProductController::class, 'updateStorefrontStatus'])->where('id','[0-9]+');
    Route::delete('/products/{id}', [\App\Http\Controllers\Api\ProductController::class, 'destroy'])->where('id','[0-9]+');
    Route::post('/products/{id}/images', [\App\Http\Controllers\Api\ProductController::class, 'addImages'])->where('id','[0-9]+');
    Route::post('/products/bulk', [\App\Http\Controllers\Api\ProductController::class, 'bulkAction']);

    // Settings & terms
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'getSettings']);
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'updateSettings']);
    Route::post('/settings/reset', [\App\Http\Controllers\Admin\SettingsController::class, 'resetSettings']);
    Route::get('/terms', [\App\Http\Controllers\TermsController::class, 'index']);
    Route::post('/terms', [\App\Http\Controllers\TermsController::class, 'update']);
    Route::put('/terms', [\App\Http\Controllers\TermsController::class, 'update']);

    // Categories
    Route::get('/categories', [\App\Http\Controllers\Admin\AdminController::class, 'categories']);
    Route::post('/categories', [\App\Http\Controllers\Admin\AdminController::class, 'storeCategory']);
    Route::put('/categories/{category}', [\App\Http\Controllers\Admin\AdminController::class, 'updateCategory'])->where('category','[0-9]+');
    Route::get('/subcategories', [\App\Http\Controllers\Admin\AdminController::class, 'subcategories']);
    Route::post('/subcategories', [\App\Http\Controllers\Admin\AdminController::class, 'storeSubcategory']);
    Route::put('/subcategories/{subcategory}', [\App\Http\Controllers\Admin\AdminController::class, 'updateSubcategory']);
    Route::delete('/subcategories/{subcategory}', [\App\Http\Controllers\Admin\AdminController::class, 'destroySubcategory']);
    Route::get('/attributes', [\App\Http\Controllers\Admin\AdminController::class, 'attributes']);
    Route::post('/attributes', [\App\Http\Controllers\Admin\AdminController::class, 'storeAttribute']);
    Route::put('/attributes/{category_attribute}', [\App\Http\Controllers\Admin\AdminController::class, 'updateAttribute']);
    Route::delete('/attributes/{category_attribute}', [\App\Http\Controllers\Admin\AdminController::class, 'destroyAttribute']);

    // Vendors
    Route::get('/vendors-simple', [\App\Http\Controllers\Admin\AdminController::class, 'vendorsSimple']);
    Route::post('/vendors', [\App\Http\Controllers\Admin\VendorController::class, 'store']);
    Route::get('/vendors/{id}', [\App\Http\Controllers\Admin\VendorController::class, 'show'])->where('id','[0-9]+');
    Route::put('/vendors/{id}', [\App\Http\Controllers\Admin\VendorController::class, 'update'])->where('id','[0-9]+');
    Route::get('/vendors/{id}/payout-account', [\App\Http\Controllers\Admin\VendorController::class, 'getPayoutAccount'])->where('id','[0-9]+');
    Route::post('/vendors/{id}/payout-account', [\App\Http\Controllers\Admin\VendorController::class, 'setPayoutAccount'])->where('id','[0-9]+');
    Route::put('/vendors/{vendor}/approve', [\App\Http\Controllers\Admin\AdminController::class, 'approveVendor']);
    Route::put('/vendors/{vendor}/reject', [\App\Http\Controllers\Admin\AdminController::class, 'rejectVendor']);
    Route::delete('/vendors/{vendor}', [\App\Http\Controllers\Admin\AdminController::class, 'deleteVendor']);

    // Category Landing configuration
    Route::get('/category-landing/categories', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'categories']);
    Route::get('/category-landing/{slug}', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'show']);
    Route::post('/category-landing/{slug}', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'store']);
    Route::put('/category-landing/{slug}/{id}', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'update'])->where('id','[0-9]+');
    Route::delete('/category-landing/{slug}/{id}', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'destroy'])->where('id','[0-9]+');

    // Contracts
    Route::get('/contracts', [\App\Http\Controllers\ContractController::class, 'adminIndex']);
    Route::put('/contracts/{contract}/approve', [\App\Http\Controllers\ContractController::class, 'approveContract']);
    Route::put('/contracts/{contract}/reject', [\App\Http\Controllers\ContractController::class, 'rejectContract']);

    // Orders (admin)
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index']);
    Route::get('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show']);
    Route::put('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'update']);
    Route::delete('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'destroy']);

    // Partners & Offers
    Route::get('/partners', [\App\Http\Controllers\Admin\PartnerController::class, 'getPartners']);
    Route::get('/partners/{id}', [\App\Http\Controllers\Admin\PartnerController::class, 'show'])->where('id','[0-9]+');
    Route::post('/partners', [\App\Http\Controllers\Admin\PartnerController::class, 'store']);
    Route::post('/partners/{id}', [\App\Http\Controllers\Admin\PartnerController::class, 'update'])->where('id','[0-9]+');
    Route::post('/partners/{id}/approve', [\App\Http\Controllers\Admin\PartnerController::class, 'approve'])->where('id','[0-9]+');
    Route::get('/partners/statistics', [\App\Http\Controllers\Admin\PartnerController::class, 'getStatistics']);

    Route::get('/offers', [\App\Http\Controllers\Admin\OfferController::class, 'getOffers']);
    Route::get('/offers/history', [\App\Http\Controllers\Admin\OfferController::class, 'getOfferHistory']);
    Route::get('/offers/analytics', [\App\Http\Controllers\Admin\OfferController::class, 'getOfferAnalytics']);
    Route::get('/offers/export', [\App\Http\Controllers\Admin\OfferController::class, 'exportOfferReport']);
    Route::get('/offers/popular', [\App\Http\Controllers\Admin\OfferController::class, 'getPopularOffers']);
    Route::get('/offers/{id}', [\App\Http\Controllers\Admin\OfferController::class, 'show']);
    Route::post('/offers', [\App\Http\Controllers\Admin\OfferController::class, 'store']);
    Route::post('/offers/{id}', [\App\Http\Controllers\Admin\OfferController::class, 'update']);
    Route::delete('/offers/{id}', [\App\Http\Controllers\Admin\OfferController::class, 'destroy']);
    Route::post('/offers/bulk-activate', [\App\Http\Controllers\Admin\OfferController::class, 'bulkActivate']);

    // Payments (admin)
    Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'getPayments']);
    Route::get('/payments/analytics', [\App\Http\Controllers\Admin\PaymentController::class, 'getAnalytics']);
    Route::get('/payments/{id}', [\App\Http\Controllers\Admin\PaymentController::class, 'show']);
    Route::post('/payments/{id}/process', [\App\Http\Controllers\Admin\PaymentController::class, 'processPayment']);
    Route::post('/payments/{id}/cancel', [\App\Http\Controllers\Admin\PaymentController::class, 'cancelPayment']);
    Route::post('/payments/bulk-process', [\App\Http\Controllers\Admin\PaymentController::class, 'bulkProcessPayments']);
    Route::post('/payments/cashback', [\App\Http\Controllers\Admin\PaymentController::class, 'createCashbackPayment']);
    Route::post('/payments/commission', [\App\Http\Controllers\Admin\PaymentController::class, 'createCommissionPayment']);
    Route::post('/payments/vendor-share', [\App\Http\Controllers\Admin\PaymentController::class, 'createVendorSharePayment']);

    // Rewards (admin)
    Route::get('/rewards/settings', [\App\Http\Controllers\Admin\RewardsController::class, 'getSettings']);
    Route::post('/rewards/settings', [\App\Http\Controllers\Admin\RewardsController::class, 'updateSettings']);
    Route::get('/rewards/analytics', [\App\Http\Controllers\Admin\RewardsController::class, 'getAnalytics']);
    Route::get('/rewards/users', [\App\Http\Controllers\Admin\RewardsController::class, 'getUsersWithMiles']);
    Route::get('/rewards/users-summary', [\App\Http\Controllers\Admin\RewardsController::class, 'getUsersMilesSummary']);
    Route::get('/users', [\App\Http\Controllers\Admin\RewardsController::class, 'getAllUsers']);
    Route::post('/rewards/add-miles', [\App\Http\Controllers\Admin\RewardsController::class, 'addMiles']);
    Route::post('/rewards/deduct-miles', [\App\Http\Controllers\Admin\RewardsController::class, 'deductMiles']);
    Route::get('/rewards/transactions', [\App\Http\Controllers\Admin\RewardsController::class, 'getTransactions']);
    Route::get('/rewards/mile-batches', [\App\Http\Controllers\Admin\RewardsController::class, 'getUserMileBatches']);
    Route::post('/rewards/expire-miles', [\App\Http\Controllers\Admin\RewardsController::class, 'expireMiles']);

    // Social media (admin)
    Route::get('/social-media', [\App\Http\Controllers\Admin\SocialMediaController::class, 'index']);
    Route::post('/social-media', [\App\Http\Controllers\Admin\SocialMediaController::class, 'store']);
    Route::put('/social-media/{id}', [\App\Http\Controllers\Admin\SocialMediaController::class, 'update']);
    Route::delete('/social-media/{id}', [\App\Http\Controllers\Admin\SocialMediaController::class, 'destroy']);

    // Reels admin
    Route::get('/reels', [\App\Http\Controllers\Admin\ReelAdminController::class, 'index']);
    Route::post('/reels', [\App\Http\Controllers\Admin\ReelAdminController::class, 'store']);
    Route::put('/reels/{id}', [\App\Http\Controllers\Admin\ReelAdminController::class, 'update']);
    Route::put('/reels/{id}/toggle-status', [\App\Http\Controllers\Admin\ReelAdminController::class, 'toggleStatus']);
    Route::post('/reels/{id}/approve', [\App\Http\Controllers\Admin\ReelAdminController::class, 'approve']);
    Route::post('/reels/preview', [\App\Http\Controllers\Admin\ReelAdminController::class, 'preview']);
    Route::post('/reels/{id}/reject', [\App\Http\Controllers\Admin\ReelAdminController::class, 'reject']);
    Route::post('/reels/{id}/feature', [\App\Http\Controllers\Admin\ReelAdminController::class, 'feature']);
    Route::post('/reels/{id}/unfeature', [\App\Http\Controllers\Admin\ReelAdminController::class, 'unfeature']);
    Route::delete('/reels/{id}', [\App\Http\Controllers\Admin\ReelAdminController::class, 'destroy']);

    // Users (admin)
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'list']);
    Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store']);
    Route::get('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->where('id','[0-9]+');
    Route::put('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->where('id','[0-9]+');
    Route::delete('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->where('id','[0-9]+');
    Route::put('/users/{id}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->where('id','[0-9]+');
});

// Public simple endpoints
Route::get('/categories', [\App\Http\Controllers\Api\CategoryController::class, 'index']);
Route::get('/vendors', [\App\Http\Controllers\Api\VendorController::class, 'index']);

// Sales Portal API (session-based, role-restricted)
// Use standard session auth since Sales uses web login
Route::prefix('sales')->middleware(['web','auth','ensure.sales'])->group(function () {
    Route::get('/me', [\App\Http\Controllers\Api\SalesPortalController::class, 'me']);
    Route::get('/overview', [\App\Http\Controllers\Api\SalesPortalController::class, 'overview']);
    // Products
    Route::get('/products', [\App\Http\Controllers\Api\SalesPortalController::class, 'products']);
    Route::post('/products', [\App\Http\Controllers\Api\SalesPortalController::class, 'storeProduct']);
    // Vendors
    Route::get('/vendors', [\App\Http\Controllers\Api\SalesPortalController::class, 'vendors']);
    Route::post('/vendors', [\App\Http\Controllers\Api\SalesPortalController::class, 'storeVendor']);
    // Orders / Payments / Contracts
    Route::get('/orders', [\App\Http\Controllers\Api\SalesPortalController::class, 'orders']);
    Route::get('/payments', [\App\Http\Controllers\Api\SalesPortalController::class, 'payments']);
    Route::get('/contracts/signed', [\App\Http\Controllers\Api\SalesPortalController::class, 'contractsSigned']);
});

