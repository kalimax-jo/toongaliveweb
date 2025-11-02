<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentController as MoMoPaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserOrderController;
use App\Http\Controllers\Api\StorefrontProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\VendorController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ReelController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication Routes
Route::prefix('auth')->group(function () {
    // Email verification
    Route::post('/send-code', [AuthController::class, 'sendVerificationCode']);
    Route::post('/verify-code', [AuthController::class, 'verifyCodeAndAuth']);
    
    // Traditional login
    Route::post('/login', [AuthController::class, 'login']);
    
    // Google OAuth
    Route::get('/google', [AuthController::class, 'redirectToGoogle']);
    Route::get('/google/callback', [AuthController::class, 'handleGoogleCallback']);
    
    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/update-profile', [AuthController::class, 'updateProfile']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/orders/{order}/pay', [MoMoPaymentController::class, 'initiate']);
    Route::get('/payments/{payment}/status', [MoMoPaymentController::class, 'status']);
    Route::post('/admin/payments/{payment}/vendor-payout', [MoMoPaymentController::class, 'triggerVendorPayout'])
        ->middleware('ensure.admin');
    // User order tracking (mobile/web API)
    Route::post('/orders', [UserOrderController::class, 'store']);
    Route::get('/orders', [UserOrderController::class, 'index']);
    Route::get('/orders/{id}', [UserOrderController::class, 'show'])->where('id', '[0-9]+');
    Route::patch('/orders/{id}/cancel', [UserOrderController::class, 'cancel'])->where('id', '[0-9]+');
});

Route::post('/momo/callback', [MoMoPaymentController::class, 'callback']);

// Public Category Featured for landing pages
Route::get('/categories/{slug}/featured', [\App\Http\Controllers\Api\PublicCategoryController::class, 'featured']);
// Public vendors for pay-with-toonga selector
Route::get('/public/vendors-simple', [\App\Http\Controllers\Api\PublicVendorController::class, 'simple']);

// Storefront (public) product listing & detail
Route::prefix('store')->group(function () {
    Route::get('/products', [StorefrontProductController::class, 'index']);
    Route::get('/products/{id}', [StorefrontProductController::class, 'show'])->where('id', '[0-9]+');
    Route::get('/search/suggestions', [StorefrontProductController::class, 'suggestions']);
});

// (removed) Unprotected admin endpoints were here. Use the secured group below.

// Vendor API routes
Route::prefix('vendor')->middleware(['auth:sanctum', 'ensure.vendor'])->group(function() {
    Route::get('/products', [VendorController::class, 'products']);
    Route::post('/products', [VendorController::class, 'createProduct']);
    Route::put('/products/{id}', [VendorController::class, 'updateProduct']);
    Route::delete('/products/{id}', [VendorController::class, 'deleteProduct']);
    Route::get('/products/{id}', [VendorController::class, 'getProduct']);
});

// Admin API routes
// Ensure session cookies are available to Sanctum by running 'web' middleware before 'auth:sanctum'
Route::prefix('admin')->middleware(['web', 'auth:sanctum', 'ensure.admin'])->group(function () {
    // Products
    Route::group(['prefix' => 'products'], function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::get('/{id}', [ProductController::class, 'show']);
        Route::post('/', [ProductController::class, 'store']);
        Route::put('/{id}', [ProductController::class, 'update']);
        Route::put('/{id}/status', [ProductController::class, 'updateStatus']);
        Route::put('/{id}/storefront-status', [ProductController::class, 'updateStorefrontStatus']);
        Route::delete('/{id}', [ProductController::class, 'destroy']);
        Route::post('/{id}/images', [ProductController::class, 'addImages']);
    });
    Route::post('/products/bulk', [ProductController::class, 'bulkAction']);
    // Dashboard + current user
    Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard']);
    Route::get('/user', [\App\Http\Controllers\Admin\AdminController::class, 'user']);

    // Admin settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'getSettings']);
    Route::post('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'updateSettings']);
    Route::post('/settings/reset', [\App\Http\Controllers\Admin\SettingsController::class, 'resetSettings']);

    // Terms & Conditions (admin)
    Route::get('/terms', [\App\Http\Controllers\TermsController::class, 'index']);
    Route::post('/terms', [\App\Http\Controllers\TermsController::class, 'update']);
    Route::put('/terms', [\App\Http\Controllers\TermsController::class, 'update']);

    // Categories (for dashboard toggles)
    Route::get('/categories', [\App\Http\Controllers\Admin\AdminController::class, 'categories']);
    Route::put('/categories/{category}', [\App\Http\Controllers\Admin\AdminController::class, 'updateCategory']);
    Route::post('/categories', [\App\Http\Controllers\Admin\AdminController::class, 'storeCategory']);

    // Subcategories
    Route::get('/subcategories', [\App\Http\Controllers\Admin\AdminController::class, 'subcategories']);
    Route::post('/subcategories', [\App\Http\Controllers\Admin\AdminController::class, 'storeSubcategory']);
    Route::put('/subcategories/{subcategory}', [\App\Http\Controllers\Admin\AdminController::class, 'updateSubcategory']);
    Route::delete('/subcategories/{subcategory}', [\App\Http\Controllers\Admin\AdminController::class, 'destroySubcategory']);

    // Attributes
    Route::get('/attributes', [\App\Http\Controllers\Admin\AdminController::class, 'attributes']);
    Route::post('/attributes', [\App\Http\Controllers\Admin\AdminController::class, 'storeAttribute']);
    Route::put('/attributes/{category_attribute}', [\App\Http\Controllers\Admin\AdminController::class, 'updateAttribute']);
    Route::delete('/attributes/{category_attribute}', [\App\Http\Controllers\Admin\AdminController::class, 'destroyAttribute']);

    // Vendors simple list (used by Ads forms)
    Route::get('/vendors-simple', [\App\Http\Controllers\Admin\AdminController::class, 'vendorsSimple']);
    // Vendors CRUD (admin)
    Route::post('/vendors', [\App\Http\Controllers\Admin\VendorController::class, 'store']);
    Route::get('/vendors/{id}', [\App\Http\Controllers\Admin\VendorController::class, 'show'])->where('id','[0-9]+');
    Route::put('/vendors/{id}', [\App\Http\Controllers\Admin\VendorController::class, 'update'])->where('id','[0-9]+');
    // Vendor payout wallet management
    Route::get('/vendors/{id}/payout-account', [\App\Http\Controllers\Admin\VendorController::class, 'getPayoutAccount'])->where('id','[0-9]+');
    Route::post('/vendors/{id}/payout-account', [\App\Http\Controllers\Admin\VendorController::class, 'setPayoutAccount'])->where('id','[0-9]+');

    // Category Landing (admin)
    Route::get('/category-landing/categories', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'categories']);
    Route::get('/category-landing/{slug}', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'show']);
    Route::post('/category-landing/{slug}', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'store']);
    Route::put('/category-landing/{slug}/{id}', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'update'])->where('id','[0-9]+');
    Route::delete('/category-landing/{slug}/{id}', [\App\Http\Controllers\Admin\CategoryLandingApiController::class, 'destroy'])->where('id','[0-9]+');
    // Vendor moderation actions (used by VendorManagementNew.vue)
    Route::put('/vendors/{vendor}/approve', [\App\Http\Controllers\Admin\AdminController::class, 'approveVendor']);
    Route::put('/vendors/{vendor}/reject', [\App\Http\Controllers\Admin\AdminController::class, 'rejectVendor']);
    Route::delete('/vendors/{vendor}', [\App\Http\Controllers\Admin\AdminController::class, 'deleteVendor']);

    // Contracts
    Route::get('/contracts', [\App\Http\Controllers\ContractController::class, 'adminIndex']);
    Route::put('/contracts/{contract}/approve', [\App\Http\Controllers\ContractController::class, 'approveContract']);
    Route::put('/contracts/{contract}/reject', [\App\Http\Controllers\ContractController::class, 'rejectContract']);
    
    // Orders Management
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index']);
    Route::get('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show']);
    Route::put('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'update']);
    Route::delete('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'destroy']);
    
    // Product endpoints
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    // Create product (admin create uses API controller store logic)
    Route::post('/products', [\App\Http\Controllers\Api\ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::put('/products/{id}/status', [ProductController::class, 'updateStatus']);
    Route::post('/products/{id}/images', [ProductController::class, 'addImages']);
    Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    Route::post('/products/bulk', [ProductController::class, 'bulkAction']);
    // Orders Management (admin)
    Route::get('/orders', [\App\Http\Controllers\Admin\OrderController::class, 'index']);
    Route::get('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'show']);
    Route::put('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'update']);
    Route::delete('/orders/{id}', [\App\Http\Controllers\Admin\OrderController::class, 'destroy']);
    
    // Partner endpoints
    Route::get('/partners', [\App\Http\Controllers\Admin\PartnerController::class, 'getPartners']);
    Route::get('/partners/{id}', [\App\Http\Controllers\Admin\PartnerController::class, 'show'])->where('id', '[0-9]+');
    Route::post('/partners', [\App\Http\Controllers\Admin\PartnerController::class, 'store']);
    Route::post('/partners/{id}', [\App\Http\Controllers\Admin\PartnerController::class, 'update'])->where('id', '[0-9]+');
    Route::post('/partners/{id}/approve', [\App\Http\Controllers\Admin\PartnerController::class, 'approve'])->where('id', '[0-9]+');
    Route::get('/partners/statistics', [\App\Http\Controllers\Admin\PartnerController::class, 'getStatistics']);
    
    // Offer endpoints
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
    
    // Payment endpoints
    Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'getPayments']);
    Route::get('/payments/analytics', [\App\Http\Controllers\Admin\PaymentController::class, 'getAnalytics']);
    Route::get('/payments/{id}', [\App\Http\Controllers\Admin\PaymentController::class, 'show']);
    Route::post('/payments/{id}/process', [\App\Http\Controllers\Admin\PaymentController::class, 'processPayment']);
    Route::post('/payments/{id}/cancel', [\App\Http\Controllers\Admin\PaymentController::class, 'cancelPayment']);
    Route::post('/payments/bulk-process', [\App\Http\Controllers\Admin\PaymentController::class, 'bulkProcessPayments']);
    
    // Rewards endpoints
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
    Route::post('/payments/cashback', [\App\Http\Controllers\Admin\PaymentController::class, 'createCashbackPayment']);
    Route::post('/payments/commission', [\App\Http\Controllers\Admin\PaymentController::class, 'createCommissionPayment']);
    Route::post('/payments/vendor-share', [\App\Http\Controllers\Admin\PaymentController::class, 'createVendorSharePayment']);
    
    // Social media CRUD for admin
    Route::get('/social-media', [\App\Http\Controllers\Admin\SocialMediaController::class, 'index']);
    Route::post('/social-media', [\App\Http\Controllers\Admin\SocialMediaController::class, 'store']);
    Route::put('/social-media/{id}', [\App\Http\Controllers\Admin\SocialMediaController::class, 'update']);
    Route::delete('/social-media/{id}', [\App\Http\Controllers\Admin\SocialMediaController::class, 'destroy']);

    // Nightlife / Reels admin endpoints
    Route::get('/reels', [\App\Http\Controllers\Admin\ReelAdminController::class, 'index']);
    // create and update endpoints for admin UI
    Route::post('/reels', [\App\Http\Controllers\Admin\ReelAdminController::class, 'store']);
    Route::put('/reels/{id}', [\App\Http\Controllers\Admin\ReelAdminController::class, 'update']);
    Route::put('/reels/{id}/toggle-status', [\App\Http\Controllers\Admin\ReelAdminController::class, 'toggleStatus']);
    Route::post('/reels/{id}/approve', [\App\Http\Controllers\Admin\ReelAdminController::class, 'approve']);
    // preview detection endpoint (no create)
    Route::post('/reels/preview', [\App\Http\Controllers\Admin\ReelAdminController::class, 'preview']);
    Route::post('/reels/{id}/reject', [\App\Http\Controllers\Admin\ReelAdminController::class, 'reject']);
    Route::post('/reels/{id}/feature', [\App\Http\Controllers\Admin\ReelAdminController::class, 'feature']);
    Route::post('/reels/{id}/unfeature', [\App\Http\Controllers\Admin\ReelAdminController::class, 'unfeature']);
    Route::delete('/reels/{id}', [\App\Http\Controllers\Admin\ReelAdminController::class, 'destroy']);

    // Users management endpoints for admin
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'list']);
    Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store']);
    Route::get('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->where('id', '[0-9]+');
    Route::put('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->where('id', '[0-9]+');
    Route::delete('/users/{id}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->where('id', '[0-9]+');
    Route::put('/users/{id}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->where('id', '[0-9]+');
});

// Dedicated endpoint for product categories (outside admin prefix)
Route::get('/product-categories', [App\Http\Controllers\Api\ProductCategoriesController::class, 'index']);

// Public API endpoints
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/vendors', [VendorController::class, 'index']);

// Public Reels API (paths used by existing frontend)
Route::prefix('public')->group(function () {
    Route::get('/reels/status', [\App\Http\Controllers\Api\PublicReelsController::class, 'checkStatus']);
    Route::get('/reels', [\App\Http\Controllers\Api\PublicReelsController::class, 'index']);
    // Public view endpoints
    Route::post('/reels/{id}/view', [\App\Http\Controllers\Api\PublicReelsController::class, 'view']);
    Route::get('/reels/{id}', [\App\Http\Controllers\Api\PublicReelsController::class, 'show']);
    Route::get('/reels/{id}/comments', [\App\Http\Controllers\Api\PublicReelsController::class, 'comments']);
    // Actions require authentication
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/reels/{id}/like', [\App\Http\Controllers\Api\PublicReelsController::class, 'like']);
        Route::post('/reels/{id}/comments', [\App\Http\Controllers\Api\PublicReelsController::class, 'postComment']);
    });
});

// Remove ad-hoc debug logging and direct-categories helper.

// Debug/test endpoints (local/testing only)
if (app()->environment(['local', 'testing'])) {
    Route::get('/debug/products', function() {
        try {
            $products = \App\Models\Product::with(['category', 'vendor'])->get();
            return [
                'count' => $products->count(),
                'products' => $products->map(function($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'status' => $product->status,
                        'category' => $product->category ? $product->category->name : null,
                        'vendor' => $product->vendor ? $product->vendor->business_name : null
                    ];
                })
            ];
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ];
        }
    });

    Route::get('/debug/categories', function() {
        try {
            $categories = \App\Models\Category::all();
            return [
                'count' => $categories->count(),
                'categories' => $categories
            ];
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ];
        }
    });

    Route::get('/test/admin-products', function() {
        try {
            $products = \App\Models\Product::with(['category', 'vendor'])->get();
            return response()->json([
                'data' => $products->map(function($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'status' => $product->status,
                        'category' => $product->category ? $product->category->name : null,
                        'vendor' => $product->vendor ? $product->vendor->business_name : null
                    ];
                }),
                'total' => $products->count(),
                'per_page' => $products->count(),
                'current_page' => 1,
                'last_page' => 1
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    });
}

Route::get('/reels', [ReelController::class, 'index']);
Route::get('/reels/{id}', [ReelController::class, 'show']);
// record a view after 3s watched (public)
Route::post('/reels/{id}/view', [ReelController::class, 'view']);
// actions require authentication
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/reels/{id}/like', [ReelController::class, 'like']);
    Route::post('/reels/{id}/comment', [ReelController::class, 'comment']);
    Route::post('/reels/{id}/save', [ReelController::class, 'save']);
});

// Vendor Portal API (session-based SPA) — require Sanctum + role
Route::prefix('vendor')->middleware(['web', 'auth:sanctum', 'ensure.vendor'])->group(function () {
    Route::get('/me', [\App\Http\Controllers\Api\VendorPortalController::class, 'me']);
    Route::get('/overview', [\App\Http\Controllers\Api\VendorPortalController::class, 'overview']);
    // Vendor profile
    Route::get('/profile', [\App\Http\Controllers\Api\VendorPortalController::class, 'profile']);
    Route::post('/profile', [\App\Http\Controllers\Api\VendorPortalController::class, 'updateProfile']);
    Route::get('/products', [\App\Http\Controllers\Api\VendorProductController::class, 'index']);
    // Vendor helper endpoints for cascading selects
    Route::get('/subcategories', [\App\Http\Controllers\Api\VendorPortalController::class, 'subcategories']);
    Route::get('/attributes', [\App\Http\Controllers\Api\VendorPortalController::class, 'attributes']);
    // Full CRUD for vendor products
    Route::post('/products', [\App\Http\Controllers\Api\VendorProductController::class, 'store']);
    Route::get('/products/{id}', [\App\Http\Controllers\Api\VendorProductController::class, 'show'])->where('id','[0-9]+');
    Route::put('/products/{id}', [\App\Http\Controllers\Api\VendorProductController::class, 'update'])->where('id','[0-9]+');
    Route::delete('/products/{id}', [\App\Http\Controllers\Api\VendorProductController::class, 'destroy'])->where('id','[0-9]+');
    // Dashboard extras
    Route::get('/payments', [\App\Http\Controllers\Api\VendorPortalController::class, 'payments']);
    Route::get('/top-products', [\App\Http\Controllers\Api\VendorPortalController::class, 'topProducts']);
    Route::get('/orders/recent', [\App\Http\Controllers\Api\VendorPortalController::class, 'recentOrders']);
    Route::get('/orders', [\App\Http\Controllers\Api\VendorPortalController::class, 'allOrders']);
});
// Sales Portal API (session-based, role-restricted)
Route::prefix('sales')->middleware(['web', 'auth', 'ensure.sales'])->group(function () {
    Route::get('/me', [\\App\\Http\\Controllers\\Api\\SalesPortalController::class, 'me']);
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







