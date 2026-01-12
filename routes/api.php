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

Route::post('/app/version-check', [\App\Http\Controllers\Api\AppVersionController::class, 'checkVersion']);

// Auth API
Route::prefix('auth')->group(function () {
    Route::post('/send-code', [\App\Http\Controllers\Api\AuthController::class, 'sendVerificationCode']);
    Route::post('/verify-code', [\App\Http\Controllers\Api\AuthController::class, 'verifyCodeAndAuth']);
    Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);
    Route::get('/google', [\App\Http\Controllers\Api\AuthController::class, 'redirectToGoogle']);
    Route::get('/google/callback', [\App\Http\Controllers\Api\AuthController::class, 'handleGoogleCallback']);
    Route::post('/google/mobile', [\App\Http\Controllers\Api\AuthController::class, 'mobileGoogle']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [\App\Http\Controllers\Api\AuthController::class, 'me']);
        Route::post('/update-profile', [\App\Http\Controllers\Api\AuthController::class, 'updateProfile']);
        Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
    });
});

// Orders + Payments (Sanctum user)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/home', \App\Http\Controllers\Api\HomeController::class);
    Route::post('/orders/{order}/pay', [\App\Http\Controllers\Api\PaymentController::class, 'initiate']);
    Route::get('/payments/{payment}/status', [\App\Http\Controllers\Api\PaymentController::class, 'status']);
    Route::post('/admin/payments/{payment}/vendor-payout', [\App\Http\Controllers\Api\PaymentController::class, 'triggerVendorPayout'])
        ->middleware('ensure.admin');

    Route::post('/orders', [\App\Http\Controllers\Api\UserOrderController::class, 'store']);
    Route::get('/orders', [\App\Http\Controllers\Api\UserOrderController::class, 'index']);
    Route::get('/orders/{id}', [\App\Http\Controllers\Api\UserOrderController::class, 'show'])->where('id','[0-9]+');
    Route::patch('/orders/{id}/cancel', [\App\Http\Controllers\Api\UserOrderController::class, 'cancel'])->where('id','[0-9]+');
    Route::get('/account/overview', [\App\Http\Controllers\Api\AccountOverviewController::class, 'overview']);
    Route::get('/notifications', [\App\Http\Controllers\Api\NotificationController::class, 'index']);
    Route::post('/notifications/mark-read', [\App\Http\Controllers\Api\NotificationController::class, 'markRead']);
    Route::post('/notification-device', [\App\Http\Controllers\Api\NotificationDeviceController::class, 'store']);
    Route::post('/notification-devices', [\App\Http\Controllers\Api\NotificationDeviceController::class, 'store']);
});

Route::post('/public/notification-device', [\App\Http\Controllers\Api\NotificationDeviceController::class, 'storeGuest']);

// MoMo callback (public)
Route::post('/momo/callback', [\App\Http\Controllers\Api\PaymentController::class, 'callback']);

// Public helpers
Route::get('/categories/landing', [\App\Http\Controllers\Api\PublicCategoryController::class, 'landing']);
Route::get('/categories/{slug}/featured', [\App\Http\Controllers\Api\PublicCategoryController::class, 'featured']);
Route::get('/public/vendors-simple', [\App\Http\Controllers\Api\PublicVendorController::class, 'simple']);
Route::get('/public/site-logo', [\App\Http\Controllers\Api\SiteLogoController::class, 'show']);

// Storefront (public)
Route::prefix('store')->group(function () {
    Route::get('/products', [\App\Http\Controllers\Api\StorefrontProductController::class, 'index']);
    Route::get('/products/{id}', [\App\Http\Controllers\Api\StorefrontProductController::class, 'show'])->where('id','[0-9]+');
    Route::get('/search/suggestions', [\App\Http\Controllers\Api\StorefrontProductController::class, 'suggestions']);
    Route::get('/offers', [\App\Http\Controllers\Api\StorefrontOfferController::class, 'index']);
    Route::post('/offers/{id}/redeem', [\App\Http\Controllers\Api\StorefrontOfferController::class, 'redeem'])
        ->where('id','[0-9]+')
        ->middleware('auth:sanctum');
});

// Public Reels API
Route::prefix('public')->group(function () {
    Route::get('/reels/status', [\App\Http\Controllers\Api\PublicReelsController::class, 'checkStatus']);
    Route::get('/reels', [\App\Http\Controllers\Api\PublicReelsController::class, 'index']);
    Route::post('/reels/{id}/view', [\App\Http\Controllers\Api\PublicReelsController::class, 'view']);
    Route::get('/reels/{id}', [\App\Http\Controllers\Api\PublicReelsController::class, 'show']);
    Route::get('/reels/{id}/comments', [\App\Http\Controllers\Api\PublicReelsController::class, 'comments']);
    Route::middleware('web')->get('/vendors/{vendor}/follow', [\App\Http\Controllers\Api\VendorFollowController::class, 'status']);
    // Allow session-authenticated web users (Sanctum cookie) to perform actions
    Route::middleware(['web', 'auth:sanctum'])->group(function () {
        Route::post('/reels/{id}/like', [\App\Http\Controllers\Api\PublicReelsController::class, 'like']);
        Route::post('/reels/{id}/comments', [\App\Http\Controllers\Api\PublicReelsController::class, 'postComment']);
        Route::post('/reels/{id}/save', [\App\Http\Controllers\Api\ReelController::class, 'save'])->whereNumber('id');
        Route::post('/vendors/{vendor}/follow', [\App\Http\Controllers\Api\VendorFollowController::class, 'follow']);
        Route::delete('/vendors/{vendor}/follow', [\App\Http\Controllers\Api\VendorFollowController::class, 'unfollow']);
    });
});

// Reels (generic controller used elsewhere)
Route::get('/reels', [\App\Http\Controllers\Api\ReelController::class, 'index']);
Route::middleware('auth:sanctum')->get('/reels/saved', [\App\Http\Controllers\Api\ReelController::class, 'saved']);
Route::get('/reels/{id}', [\App\Http\Controllers\Api\ReelController::class, 'show'])->whereNumber('id');
Route::post('/reels/{id}/view', [\App\Http\Controllers\Api\ReelController::class, 'view'])->whereNumber('id');
Route::post('/reels/{id}/comments', [\App\Http\Controllers\Api\PublicReelsController::class, 'postComment'])->middleware('auth:sanctum')->whereNumber('id');
Route::post('/reels/{id}/like', [\App\Http\Controllers\Api\PublicReelsController::class, 'like'])->middleware('auth:sanctum')->whereNumber('id');
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/reels/{id}/save', [\App\Http\Controllers\Api\ReelController::class, 'save'])->whereNumber('id');
});

// Vendor Portal (session vendor guard + role) — include web for session + CSRF
Route::prefix('vendor')->middleware(['web','ensure.vendor'])->group(function () {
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
      Route::get('/analytics', [\App\Http\Controllers\Api\VendorPortalController::class, 'analytics']);
      Route::get('/reels/insights', [\App\Http\Controllers\Api\VendorPortalController::class, 'reelInsights']);
      Route::get('/rewards', [\App\Http\Controllers\Api\VendorPortalController::class, 'rewards']);
      Route::get('/reviews', [\App\Http\Controllers\Api\VendorPortalController::class, 'reviews']);
      Route::get('/support/tickets', [\App\Http\Controllers\Api\VendorPortalController::class, 'supportTickets']);
      Route::post('/support/tickets', [\App\Http\Controllers\Api\VendorPortalController::class, 'storeSupportTicket']);
      Route::post('/support/tickets/{ticket}/comments', [\App\Http\Controllers\Api\VendorPortalController::class, 'addSupportComment'])->whereNumber('ticket');
      Route::get('/reports/download', [\App\Http\Controllers\Api\VendorPortalController::class, 'downloadReport']);
  });

// Driver Portal API (session-based, role-restricted)
Route::prefix('driver')->middleware(['web','ensure.driver'])->group(function () {
    Route::get('/me', [\App\Http\Controllers\Api\DriverPortalController::class, 'me']);
    Route::get('/orders', [\App\Http\Controllers\Api\DriverPortalController::class, 'orders']);
    Route::post('/orders/confirm', [\App\Http\Controllers\Api\DriverPortalController::class, 'confirmByToken']);
    Route::post('/orders/{order}/confirm-delivery', [\App\Http\Controllers\Api\DriverPortalController::class, 'confirmDelivered']);
    Route::put('/profile', [\App\Http\Controllers\Api\DriverPortalController::class, 'updateProfile']);
    Route::get('/support/tickets', [\App\Http\Controllers\Api\DriverPortalController::class, 'supportTickets']);
    Route::post('/support/tickets', [\App\Http\Controllers\Api\DriverPortalController::class, 'storeTicket']);
    Route::post('/support/tickets/{ticket}/comment', [\App\Http\Controllers\Api\DriverPortalController::class, 'addTicketComment'])
        ->whereNumber('ticket');
});

// Admin API (Sanctum + admin role)
Route::prefix('admin')->middleware(['web','auth:sanctum','ensure.admin'])->group(function () {
    // Admin dashboard + current user
    Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard']);
    Route::get('/user', [\App\Http\Controllers\Admin\AdminController::class, 'user']);
    Route::post('/send-push', [\App\Http\Controllers\Admin\PushNotificationController::class, 'send']);
    Route::post('/site-logo', [\App\Http\Controllers\Api\SiteLogoController::class, 'update']);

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

    // Delivery desk
    Route::get('/deliveries', [\App\Http\Controllers\Api\DeliveryDeskController::class, 'index']);
    Route::get('/deliveries/drivers', [\App\Http\Controllers\Api\DeliveryDeskController::class, 'drivers']);
    Route::put('/deliveries/{order}', [\App\Http\Controllers\Api\DeliveryDeskController::class, 'update'])->whereNumber('order');

    // Ticket management
    Route::get('/tickets', [\App\Http\Controllers\Admin\TicketController::class, 'index']);
    Route::get('/tickets/{ticket}', [\App\Http\Controllers\Admin\TicketController::class, 'show']);
    Route::post('/tickets', [\App\Http\Controllers\Admin\TicketController::class, 'store']);
    Route::put('/tickets/{ticket}', [\App\Http\Controllers\Admin\TicketController::class, 'update']);
    Route::delete('/tickets/{ticket}', [\App\Http\Controllers\Admin\TicketController::class, 'destroy']);

    // Ticket seats
    Route::get('/tickets/{ticket}/seats', [\App\Http\Controllers\Admin\TicketSeatController::class, 'index']);
    Route::post('/tickets/{ticket}/seats', [\App\Http\Controllers\Admin\TicketSeatController::class, 'store']);
    Route::delete('/tickets/{ticket}/seats/{seat}', [\App\Http\Controllers\Admin\TicketSeatController::class, 'destroy']);
    Route::post('/tickets/{ticket}/seats/{seat}/reserve', [\App\Http\Controllers\Admin\TicketSeatController::class, 'reserve']);
    Route::post('/tickets/{ticket}/seats/{seat}/release', [\App\Http\Controllers\Admin\TicketSeatController::class, 'release']);
    Route::post('/tickets/{ticket}/seats/{seat}/sell', [\App\Http\Controllers\Admin\TicketSeatController::class, 'sell']);
    Route::post('/tickets/{ticket}/seats/import', [\App\Http\Controllers\Admin\TicketSeatController::class, 'import']);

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

    // Reel products
    Route::get('/reel-products/by-reel/{reel}', [\App\Http\Controllers\Admin\ReelProductController::class, 'byReel'])->where('reel','[0-9]+');
    Route::apiResource('reel-products', \App\Http\Controllers\Admin\ReelProductController::class)->except(['create','edit']);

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
Route::get('/offers', function () {
    return \App\Models\PartnerOffer::where('status', 'active')->orderBy('created_at', 'desc')->get();
});
Route::get('/rewards', function () {
    return \App\Models\PartnerOffer::where('status', 'active')->orderBy('created_at', 'desc')->get();
});
Route::get('/special-offers', function () {
    return \App\Models\PartnerOffer::where('status', 'active')->orderBy('created_at', 'desc')->get();
});
Route::get('/miles/offers', function () {
    return \App\Models\PartnerOffer::where('status', 'active')->whereNotNull('miles_required')->orderBy('created_at', 'desc')->get();
});
Route::get('/vendors', [\App\Http\Controllers\Api\VendorController::class, 'index']);

// Sales Portal API (session-based, role-restricted)
// Use standard session auth since Sales uses web login
  Route::prefix('sales')->name('sales.')->middleware(['web','auth','ensure.sales'])->group(function () {
      Route::get('/me', [\App\Http\Controllers\Api\SalesPortalController::class, 'me']);
      Route::get('/overview', [\App\Http\Controllers\Api\SalesPortalController::class, 'overview']);
      Route::get('/profile', [\App\Http\Controllers\Api\SalesPortalController::class, 'profile']);
      Route::post('/profile', [\App\Http\Controllers\Api\SalesPortalController::class, 'updateProfile']);
      // Sales user management (partner/vendor/driver)
      Route::get('/users', [\App\Http\Controllers\Api\SalesUserController::class, 'index']);
      Route::post('/users', [\App\Http\Controllers\Api\SalesUserController::class, 'store']);
      Route::put('/users/{id}', [\App\Http\Controllers\Api\SalesUserController::class, 'update'])->where('id','[0-9]+');
      Route::delete('/users/{id}', [\App\Http\Controllers\Api\SalesUserController::class, 'destroy'])->where('id','[0-9]+');
      Route::put('/users/{id}/toggle-status', [\App\Http\Controllers\Api\SalesUserController::class, 'toggleStatus'])->where('id','[0-9]+');
      // Products
      Route::get('/products', [\App\Http\Controllers\Api\SalesPortalController::class, 'products']);
      Route::post('/products', [\App\Http\Controllers\Api\SalesPortalController::class, 'storeProduct']);
      Route::post('/product-reviews', [\App\Http\Controllers\Api\SalesPortalController::class, 'storeProductReview']);
      Route::get('/categories', [\App\Http\Controllers\Api\SalesPortalController::class, 'categories']);
      // Vendors
      Route::get('/vendors', [\App\Http\Controllers\Api\SalesPortalController::class, 'vendors']);
      Route::post('/vendors', [\App\Http\Controllers\Api\SalesPortalController::class, 'storeVendor']);
      Route::get('/vendors-simple', [\App\Http\Controllers\Api\SalesPortalController::class, 'vendorsSimple']);
      // Partners
      Route::get('/partners', [\App\Http\Controllers\Api\SalesPortalController::class, 'partners']);
      Route::post('/partners', [\App\Http\Controllers\Api\SalesPortalController::class, 'storePartner']);
      Route::get('/offers', [\App\Http\Controllers\Api\SalesPortalController::class, 'offers']);
      // Orders / Payments / Contracts
      Route::get('/orders', [\App\Http\Controllers\Api\SalesPortalController::class, 'orders']);
      Route::get('/deliveries', [\App\Http\Controllers\Api\DeliveryDeskController::class, 'index']);
      Route::get('/deliveries/drivers', [\App\Http\Controllers\Api\DeliveryDeskController::class, 'drivers']);
      Route::put('/deliveries/{order}', [\App\Http\Controllers\Api\DeliveryDeskController::class, 'update'])->whereNumber('order');
      Route::get('/payments', [\App\Http\Controllers\Api\SalesPortalController::class, 'payments']);
      Route::get('/contracts/signed', [\App\Http\Controllers\Api\SalesPortalController::class, 'contractsSigned']);
      Route::get('/reels', [\App\Http\Controllers\Api\SalesPortalController::class, 'reels']);
      Route::post('/reels', [\App\Http\Controllers\Api\SalesPortalController::class, 'storeReel']);
      Route::post('/reels/preview', [\App\Http\Controllers\Api\SalesPortalController::class, 'previewReel']);
      Route::put('/reels/{id}', [\App\Http\Controllers\Api\SalesPortalController::class, 'updateReel']);
      Route::delete('/reels/{id}', [\App\Http\Controllers\Api\SalesPortalController::class, 'deleteReel']);
      Route::get('/reel-products/by-reel/{reel}', [\App\Http\Controllers\Api\SalesReelProductController::class, 'byReel'])->where('reel','[0-9]+');
      Route::apiResource('reel-products', \App\Http\Controllers\Api\SalesReelProductController::class)->except(['create','edit']);
  });

Route::prefix('partner')->middleware(['web','auth','ensure.partner'])->group(function () {
    Route::get('/overview', [\App\Http\Controllers\Api\PartnerPortalController::class, 'overview']);
    Route::get('/offers', [\App\Http\Controllers\Api\PartnerPortalController::class, 'offers']);
    Route::post('/offers', [\App\Http\Controllers\Api\PartnerPortalController::class, 'storeOffer']);
    Route::put('/offers/{offer}', [\App\Http\Controllers\Api\PartnerPortalController::class, 'updateOffer'])->where('offer','[0-9]+');
    Route::get('/ads/reports', [\App\Http\Controllers\Api\PartnerPortalController::class, 'adReports']);
});

Route::prefix('accountant')->middleware(['web','auth','ensure.accountant'])->group(function () {
    Route::get('/approval-status', [\App\Http\Controllers\Api\AccountantPortalController::class, 'approvalStatus']);
    Route::post('/request-approval', [\App\Http\Controllers\Api\AccountantPortalController::class, 'requestApproval']);
    Route::get('/overview', [\App\Http\Controllers\Api\AccountantPortalController::class, 'overview']);
    Route::get('/payments', [\App\Http\Controllers\Api\AccountantPortalController::class, 'payments']);
});

// Legacy mobile category product endpoint
Route::get('/categories/{slug}/products', [\App\Http\Controllers\PublicController::class, 'categoryProductsJson']);
