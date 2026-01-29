<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MoMoTestController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\PartnerAuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\VendorAuthController;
use App\Http\Controllers\Auth\DriverAuthController;
use App\Http\Controllers\Auth\PasswordSetupController;
use App\Http\Controllers\Auth\SalesAuthController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\AccountantAuthController;
use App\Http\Controllers\Auth\AdsManagerAuthController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\TicketPurchaseController;
use App\Http\Controllers\AccountPaymentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Middleware\EnsureDriver;

Route::get('/', [PublicController::class, 'welcome']);

// Public Category Pages
Route::get('/categories/{slug}', [PublicController::class, 'categoryLanding'])->name('categories.show');
Route::get('/categories/{slug}/products', [PublicController::class, 'categoryProducts'])->name('categories.products');
Route::get('/subcategories/{slug}', [PublicController::class, 'subcategory']);

// Simple pay-with-toonga: landing form (public) + submit (auth)
Route::get('/pay/toonga/form', [\App\Http\Controllers\PublicPayController::class, 'showForm'])->name('pay.toonga.form');
Route::post('/pay/toonga', [\App\Http\Controllers\PublicPayController::class, 'pay'])->middleware('auth')->name('pay.toonga.submit');

// Public Reels Page
Route::get('/reels', [PublicController::class, 'reels']);
// Public offer landing (product or ticket attached to reel)
Route::get('/offers/{id}', [\App\Http\Controllers\PublicOfferController::class, 'show'])->whereNumber('id');
// Public ticket landing
Route::get('/tickets/{id}', [\App\Http\Controllers\PublicTicketController::class, 'show'])->whereNumber('id');
Route::post('/tickets/{ticket}/pay', [TicketPurchaseController::class, 'pay'])->middleware('auth')->name('tickets.pay');

// Simple session cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/add-ticket', [CartController::class, 'addTicket'])->name('cart.add.ticket');
Route::post('/cart/buy-now', [CartController::class, 'buyNow'])->name('cart.buy');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout flow
Route::post('/checkout/start', [CheckoutController::class, 'start'])->name('checkout.start');
Route::get('/checkout', [CheckoutController::class, 'index'])->middleware('auth')->name('checkout.index');
Route::post('/checkout/pay', [CheckoutController::class, 'pay'])->middleware('auth')->name('checkout.pay');
Route::get('/checkout/payments/{payment}', [CheckoutController::class, 'paymentStatus'])->middleware('auth')->name('checkout.payment-status');

Route::get('/vue', function () {
    return view('welcome-vue');
});


Route::get('/test-delete', function () {
    return view('test-product-delete');
});

// Test PDF generation
Route::get('/test-pdf', function () {
    try {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML('<h1>Test PDF</h1><p>This is a test PDF generation.</p>');
        return $pdf->download('test.pdf');
    } catch (Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

Route::view('/privacy', 'legal.privacy')->name('privacy');
Route::view('/legal', 'legal.index')->name('legal');
Route::view('/terms', 'legal.terms')->name('terms');
Route::view('/cookies', 'legal.cookies')->name('cookies');
Route::view('/support', 'legal.support')->name('support');
Route::view('/help', 'legal.support')->name('help'); // Alias for /support
Route::view('/data-deletion', 'legal.delete-request')->name('data.deletion');

Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/faq', 'pages.faq')->name('faq');
Route::view('/team-access', 'pages.team-access')->name('team.access');

// OAuth routes that require session (web middleware)
Route::get('/auth/google', [ApiAuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [ApiAuthController::class, 'handleGoogleCallback']);

// Authentication Routes
// User login at /login
Route::get('/login', [UserAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserAuthController::class, 'login'])->name('login.submit');

// Register: serve classic lightweight Blade to avoid SPA blank screens
Route::get('/register', function () { return view('auth.register'); });
// Legacy profile URL → redirect to unified account dashboard
Route::get('/profile', function () { return redirect('/account'); });
Route::get('/build/login', function () { return redirect('/login'); });

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Password reset (forgot/reset)
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// Role-specific auth groups

Route::prefix('vendor')->group(function () {
    Route::get('/login', [VendorAuthController::class, 'showLoginForm'])->name('vendor.login');
    Route::post('/login', [VendorAuthController::class, 'login'])->name('vendor.login.submit');
    Route::post('/logout', [VendorAuthController::class, 'logout'])->name('vendor.logout');
    // Vendor dashboard (requires vendor role)
    Route::middleware(['ensure.vendor'])->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Vendor\VendorDashboardController::class, 'index'])->name('vendor.dashboard');
        Route::get('/products', function () {
            return view('vendor.products.index');
        })->name('vendor.products');
        Route::get('/products/create', function () {
            return view('vendor.products.create');
        })->name('vendor.products.create');
        Route::get('/products/{id}/edit', function ($id) {
            return view('vendor.products.edit', ['id' => $id]);
        })->where('id','[0-9]+')->name('vendor.products.edit');
        Route::get('/experience/dashboard', function () {
            return view('vendor.experience.dashboard');
        })->name('vendor.experience.dashboard');
        Route::get('/experiences', function () {
            return view('vendor.experience.experiences');
        })->name('vendor.experiences');
        Route::get('/experiences/create', function () {
            return view('vendor.experience.experience-form');
        })->name('vendor.experiences.create');
        Route::get('/experiences/{id}/edit', function ($id) {
            return view('vendor.experience.experience-form', compact('id'));
        })->where('id','[0-9]+')->name('vendor.experiences.edit');
        Route::get('/experience/categories', function () {
            return view('vendor.experience.categories');
        })->name('vendor.experience.categories');
        Route::get('/experience/slots', function () {
            return view('vendor.experience.slots');
        })->name('vendor.experience.slots');
        Route::get('/experience/addons', function () {
            return view('vendor.experience.addons');
        })->name('vendor.experience.addons');
        Route::get('/experience/policies', function () {
            return view('vendor.experience.policies');
        })->name('vendor.experience.policies');
        Route::get('/experience/venues', function () {
            return view('vendor.experience.venues');
        })->name('vendor.experience.venues');
        Route::get('/experience/tables', function () {
            return view('vendor.experience.tables');
        })->name('vendor.experience.tables');
        Route::get('/experience/slot-inventory', function () {
            return view('vendor.experience.slot-inventory');
        })->name('vendor.experience.slot-inventory');
        Route::get('/experience/bookings', function () {
            return view('vendor.experience.bookings');
        })->name('vendor.experience.bookings');
        Route::get('/experience/tickets', function () {
            return view('vendor.experience.tickets');
        })->name('vendor.experience.tickets');
        Route::get('/experience/types', function () {
            return view('vendor.experience.types');
        })->name('vendor.experience.types');
        Route::get('/experience/vibes', function () {
            return view('vendor.experience.vibes');
        })->name('vendor.experience.vibes');
        Route::get('/orders', function () {
            return view('vendor.orders.index');
        })->name('vendor.orders');

        Route::get('/profile', function () {
            return view('vendor.profile');
        })->name('vendor.profile');

        Route::get('/payments', function () {
            return view('vendor.payments');
        })->name('vendor.payments');

        Route::get('/analytics', function () {
            return view('vendor.analytics');
        })->name('vendor.analytics');

        Route::get('/reports', function () {
            return view('vendor.reports');
        })->name('vendor.reports');

        Route::get('/reels', function () {
            return view('vendor.reels');
        })->name('vendor.reels');

        Route::get('/rewards', function () {
            return view('vendor.rewards');
        })->name('vendor.rewards');

        Route::get('/reviews', function () {
            return view('vendor.reviews');
        })->name('vendor.reviews');

        Route::get('/support', function () {
            return view('vendor.support');
        })->name('vendor.support');

        Route::get('/restaurant-layout', function () {
            return view('vendor.restaurant-layout');
        })->name('vendor.restaurant-layout');
        Route::get('/media', function () {
            return view('vendor.media.index');
        })->name('vendor.media');
    });
});

Route::get('/media/{id}', [\App\Http\Controllers\MediaServeController::class, 'show'])->whereNumber('id');

Route::prefix('driver')->group(function () {
    Route::get('/', function () {
        return redirect('/driver/dashboard');
    });
    Route::get('/login', [DriverAuthController::class, 'showLoginForm'])->name('driver.login');
    Route::post('/login', [DriverAuthController::class, 'login'])->name('driver.login.submit');
    Route::post('/logout', [DriverAuthController::class, 'logout'])->name('driver.logout');

    Route::middleware([EnsureDriver::class])->group(function () {
        Route::get('/dashboard', function () {
            return view('driver.dashboard');
        })->name('driver.dashboard');
        Route::get('/deliveries', function () {
            return view('driver.deliveries');
        })->name('driver.deliveries');
        Route::get('/support', function () {
            return view('driver.support');
        })->name('driver.support');
        Route::get('/profile', function () {
            return view('driver.profile');
        })->name('driver.profile');

        Route::get('/confirm/{token}', function (string $token) {
            return view('driver.confirm', compact('token'));
        })->name('driver.confirm');
    });
});

// Public contract routes (token-based access for vendors)
Route::get('/contract/{token}', [ContractController::class, 'showContract'])->name('contract.show');
Route::get('/contract/{token}/download-pdf', [ContractController::class, 'downloadPdf'])->name('contract.download-pdf');
Route::post('/contract/{token}/accept-terms', [ContractController::class, 'acceptTerms'])->name('contract.accept-terms');
Route::post('/contract/{token}/upload-signed', [ContractController::class, 'uploadSignedContract'])->name('contract.upload-signed');
Route::post('/contract/{token}/submit-for-review', [ContractController::class, 'submitForReview'])->name('contract.submit-for-review');

// One-time password setup links for vendors
Route::get('/vendor/password/setup/{token}', [PasswordSetupController::class, 'show'])->name('vendor.password.setup');
Route::post('/vendor/password/setup/{token}', [PasswordSetupController::class, 'store']);

Route::prefix('sales')->group(function () {
    Route::get('/login', [SalesAuthController::class, 'showLoginForm'])->name('sales.login');
    Route::post('/login', [SalesAuthController::class, 'login'])->name('sales.login.submit');
    Route::post('/logout', [SalesAuthController::class, 'logout'])->name('sales.logout');

    // Sales dashboard (protected)
    Route::middleware(['auth', 'ensure.sales'])->group(function () {
      Route::get('/dashboard', function () {
          return view('sales.dashboard');
      })->name('sales.dashboard');

      // Optional dedicated pages using the same dashboard component for now
          Route::get('/toonga-stock', function () { return view('sales.toonga-stock.index'); })->name('sales.toonga-stock');
          Route::get('/vendors', function () { return view('sales.vendors.index'); })->name('sales.vendors');
          Route::get('/vendors/create', function () { return view('sales.vendors.create'); })->name('sales.vendors.create');
          Route::get('/partners/create', function () { return view('sales.partners.create'); })->name('sales.partners.create');
          Route::get('/products', function () { return view('sales.products.index'); })->name('sales.products');
          Route::get('/orders', function () { return view('sales.orders.index'); })->name('sales.orders');
          Route::get('/deliveries', function () { return view('sales.deliveries.index'); })->name('sales.deliveries');
          Route::get('/payments', function () { return view('sales.payments.index'); })->name('sales.payments');
          Route::get('/analytics', function () { return view('sales.analytics.index'); })->name('sales.analytics');
          Route::get('/reports', function () { return view('sales.reports.index'); })->name('sales.reports');
          Route::get('/tickets', function () { return view('sales.tickets.index'); })->name('sales.tickets');
          Route::get('/exports/{token}/{format}', \App\Http\Controllers\SalesExportDownloadController::class)
            ->name('sales.exports.download');
          Route::get('/reels', function () { return view('sales.reels.create'); })->name('sales.reels.create');
          Route::get('/reels/{id}/preview', [\App\Http\Controllers\Admin\ReelAdminPageController::class, 'preview'])
              ->where('id','[0-9]+')
              ->name('sales.reels.preview');
          Route::get('/offers', function () { return view('sales.offers.index'); })->name('sales.offers');
          Route::get('/contracts', function () { return view('sales.contracts.index'); })->name('sales.contracts');
      Route::get('/settings', function () { return view('sales.settings'); })->name('sales.settings');
      Route::get('/users', function () { return view('sales.users'); })->name('sales.users');
      Route::get('/media', function () { return view('sales.media.index'); })->name('sales.media');

        // Sales: download signed contract (approved only)
        Route::get('/contracts/{id}/download', [\App\Http\Controllers\ContractController::class, 'downloadSignedContractForSales'])
            ->where('id','[0-9]+')
            ->name('sales.contracts.download');

        Route::get('/orders/{order}/invoice', [InvoiceController::class, 'downloadForSales'])
            ->whereNumber('order')
            ->name('sales.orders.invoice');
    });
});

Route::prefix('user')->group(function () {
    Route::get('/login', [UserAuthController::class, 'showLoginForm'])->name('user.login');
    Route::post('/login', [UserAuthController::class, 'login'])->name('user.login.submit');
    Route::post('/logout', [UserAuthController::class, 'logout'])->name('user.logout');
});

// Authenticated user dashboard (role-restricted)
Route::middleware(['auth', \App\Http\Middleware\EnsureUser::class])->group(function () {
    Route::get('/account', function () {
        // Detect mobile device and serve appropriate dashboard view
        $userAgent = request()->header('User-Agent');
        $isMobile = preg_match('/(android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini)/i', $userAgent);
        
        // Allow forcing desktop view
        if (request()->has('force_desktop')) {
            return view('user.dashboard');
        }
        
        // Serve mobile dashboard for mobile devices
        if ($isMobile && !request()->has('force_desktop')) {
            return view('user.dashboard-mobile');
        }
        
        // Serve responsive desktop dashboard (works on all screen sizes)
        return view('user.dashboard');
    })->name('user.account');

    // User Orders page: redirect to account tab (dashboard will render orders inline)
    Route::get('/orders', function () {
        return redirect('/account?tab=orders');
    })->name('orders.index');

    // Redirect miles and saved-reels to account tabs so dashboard renders them inline
    Route::get('/miles', function () {
        return redirect('/account?tab=miles');
    })->name('miles.index');

    Route::get('/saved-reels', function () {
        return redirect('/account?tab=saved-reels');
    })->name('saved.reels');

    // Redirect deliveries to dashboard tab
    Route::get('/deliveries', function () {
        return redirect('/account?tab=deliveries');
    })->name('deliveries.index');

    // Account payment methods
    Route::get('/account/payment-methods', [AccountPaymentController::class, 'index'])->name('account.payment.index');
Route::post('/account/payment-methods', [AccountPaymentController::class, 'save'])->name('account.payment.save');
Route::post('/account/payment-methods/{id}/default', [AccountPaymentController::class, 'setDefault'])->name('account.payment.default');
Route::post('/account/payment-methods/{id}/cashback-default', [AccountPaymentController::class, 'setCashbackDefault'])->name('account.payment.cashback-default');
Route::delete('/account/payment-methods/{id}', [AccountPaymentController::class, 'destroy'])->name('account.payment.delete');

    // Address management (handled inline by dashboard tabs)
    Route::post('/account/address', [\App\Http\Controllers\UserAddressController::class, 'store'])->name('account.address.store');
    Route::put('/account/address/{id}', [\App\Http\Controllers\UserAddressController::class, 'update'])->name('account.address.update');
    Route::delete('/account/address/{id}', [\App\Http\Controllers\UserAddressController::class, 'destroy'])->name('account.address.delete');
    Route::delete('/account/address/{id}', [\App\Http\Controllers\UserAddressController::class, 'destroy'])->name('account.address.destroy');
    Route::post('/account/address/{id}/default', [\App\Http\Controllers\UserAddressController::class, 'setDefault'])->name('account.address.default');

    // Preserve legacy direct address route by redirecting to dashboard address tab
    Route::get('/account/address', function () {
        return redirect('/account?tab=address');
    })->name('account.address');

    // Account password update (from dashboard reset tab)
    Route::post('/account/password', [\App\Http\Controllers\AccountPasswordController::class, 'update'])->name('account.password.update');

    // User invoice download
    Route::get('/account/orders/{order}/invoice', [InvoiceController::class, 'downloadForUser'])
        ->whereNumber('order')
        ->name('account.orders.invoice');
});

Route::prefix('accountant')->group(function () {
    Route::get('/login', [AccountantAuthController::class, 'showLoginForm'])->name('accountant.login');
    Route::post('/login', [AccountantAuthController::class, 'login'])->name('accountant.login.submit');
    Route::post('/logout', [AccountantAuthController::class, 'logout'])->name('accountant.logout');

    Route::middleware(['auth', 'ensure.accountant'])->group(function () {
        Route::get('/dashboard', function () {
            return view('accountant.dashboard');
        })->name('accountant.dashboard');
    });
});

Route::prefix('ads')->group(function () {
    Route::get('/login', [AdsManagerAuthController::class, 'showLoginForm'])->name('ads.login');
    Route::post('/login', [AdsManagerAuthController::class, 'login'])->name('ads.login.submit');
    Route::post('/logout', [AdsManagerAuthController::class, 'logout'])->name('ads.logout');

    // Ads Manager dashboard (protected)
    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', function () {
            $user = auth()->user();
            abort_unless($user && $user->role === 'ads_manager', 403);
            return view('ads.dashboard');
        })->name('ads.dashboard');
    });
});

// Admin Login (separate from user login)
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Partner Login
Route::prefix('partner')->group(function () {
    Route::get('/login', [PartnerAuthController::class, 'showLoginForm'])->name('partner.login');
    Route::post('/login', [PartnerAuthController::class, 'login'])->name('partner.login.submit');
    Route::post('/logout', [PartnerAuthController::class, 'logout'])->name('partner.logout');

    // Partner dashboard (protected)
    Route::middleware(['auth', 'ensure.partner'])->group(function () {
        Route::get('/dashboard', function () {
            return view('partner.dashboard');
        })->name('partner.dashboard');
    });
});

// Protected Admin Routes
Route::middleware(['auth', 'ensure.admin', 'track.admin'])->group(function () {
    Route::get('/admin', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.dashboard', compact('siteSettings'));
    })->name('admin.dashboard');
    Route::get('/admin/toonga-stock', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.toonga-stock.index', compact('siteSettings'));
    })->name('admin.toonga-stock');

    Route::get('/admin/media', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.media.index', compact('siteSettings'));
    })->name('admin.media');

    Route::get('/admin/categories', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.categories', compact('siteSettings'));
    })->name('admin.categories');

    // Placeholder routes for other admin sections
    Route::get('/admin/vendors', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.vendors-new', compact('siteSettings'));
    })->name('admin.vendors');

    Route::get('/admin/vendors/create', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.vendor-form', compact('siteSettings'));
    })->name('admin.vendors.create');

    Route::get('/admin/vendors/{id}/edit', function ($id) {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.vendor-form', compact('siteSettings', 'id'));
    })->name('admin.vendors.edit');

    Route::get('/admin/vendors-new', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.vendors-new', compact('siteSettings'));
    })->name('admin.vendors-new');

    // Product Management Routes
    Route::get('/admin/products', function () {
        return view('admin.products.management-vue');
    })->name('admin.products');

    Route::get('/admin/tools/momo-test', [MoMoTestController::class, 'index'])->name('admin.momo-test');
    Route::post('/admin/tools/momo-test/token', [MoMoTestController::class, 'token'])->name('admin.momo-test.token');
    Route::post('/admin/tools/momo-test/request', [MoMoTestController::class, 'requestToPay'])->name('admin.momo-test.request');
    Route::post('/admin/tools/momo-test/status', [MoMoTestController::class, 'requestStatus'])->name('admin.momo-test.status');
    Route::post('/admin/tools/momo-test/disbursement', [MoMoTestController::class, 'transfer'])->name('admin.momo-test.disbursement');
    Route::post('/admin/tools/momo-test/disbursement/status', [MoMoTestController::class, 'transferStatus'])->name('admin.momo-test.disbursement.status');

    Route::get('/admin/tools/momo-simulator', [\App\Http\Controllers\Admin\PaymentSimulatorController::class, 'index'])->name('admin.momo-simulator');
    Route::post('/admin/tools/momo-simulator', [\App\Http\Controllers\Admin\PaymentSimulatorController::class, 'simulate'])->name('admin.momo-simulator.run');

    Route::get('/admin/products/create', function () {
        return view('admin.products.create-vue');
    })->name('admin.products.create');
    
    Route::get('/admin/products/{id}/edit', function ($id) {
        return view('admin.products.edit-vue', ['id' => $id]);
    })->name('admin.products.edit');

    Route::get('/admin/products/approval', function () {
        return view('admin.products.approval');
    })->name('admin.products.approval');

    // Experience admin (placeholders until full module UI is built)
    Route::get('/admin/experience', function () {
        return view('admin.placeholder', ['title' => 'Experience', 'description' => 'Experience module overview']);
    })->name('admin.experience');
    Route::get('/admin/experience/dashboard', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.dashboard', compact('siteSettings'));
    })->name('admin.experience.dashboard');
    Route::get('/admin/experience/experiences', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.experiences', compact('siteSettings'));
    })->name('admin.experience.experiences');
    Route::get('/admin/experience/experiences/create', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.experience-form', compact('siteSettings'));
    })->name('admin.experience.experiences.create');
    Route::get('/admin/experience/experiences/{id}/edit', function ($id) {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.experience-form', compact('siteSettings', 'id'));
    })->name('admin.experience.experiences.edit');
    Route::get('/admin/experience/experiences/{id}', function ($id) {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.experience-detail', compact('siteSettings', 'id'));
    })->name('admin.experience.experiences.show');
    Route::get('/admin/experience/pending', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.pending', compact('siteSettings'));
    })->name('admin.experience.pending');
    Route::get('/admin/experience/categories', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.categories', compact('siteSettings'));
    })->name('admin.experience.categories');
    Route::get('/admin/experience/categories-tags', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.categories', compact('siteSettings'));
    })->name('admin.experience.categories-tags');
    Route::get('/admin/experience/slots', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.slots', compact('siteSettings'));
    })->name('admin.experience.slots');
    Route::get('/admin/experience/addons', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.addons', compact('siteSettings'));
    })->name('admin.experience.addons');
    Route::get('/admin/experience/policies', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.policies', compact('siteSettings'));
    })->name('admin.experience.policies');
    Route::get('/admin/experience/bookings', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.bookings', compact('siteSettings'));
    })->name('admin.experience.bookings');
    Route::get('/admin/experience/bookings/{id}', function ($id) {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.booking-detail', compact('siteSettings', 'id'));
    })->name('admin.experience.bookings.show');
    Route::get('/admin/experience/bookings/{id}/pdf', [\App\Http\Controllers\Admin\ExperienceController::class, 'bookingPdf'])
        ->name('admin.experience.bookings.pdf');
    Route::get('/admin/experience/tickets', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.tickets', compact('siteSettings'));
    })->name('admin.experience.tickets');
    Route::get('/admin/experience/table-management/venues', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.table-venues', compact('siteSettings'));
    })->name('admin.experience.table.venues');
    Route::get('/admin/experience/table-management/tables', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.table-tables', compact('siteSettings'));
    })->name('admin.experience.table.tables');
    Route::get('/admin/experience/table-management/slot-inventory', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.table-slot-inventory', compact('siteSettings'));
    })->name('admin.experience.table.slot-inventory');
    Route::get('/admin/experience/table-management/table-holds', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.table-holds', compact('siteSettings'));
    })->name('admin.experience.table.holds');
    Route::get('/admin/experience/table-management/booking-tables', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.table-booking-tables', compact('siteSettings'));
    })->name('admin.experience.table.booking-tables');
    Route::get('/admin/experience/preferences/questions', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.preference-questions', compact('siteSettings'));
    })->name('admin.experience.preferences.questions');
    Route::get('/admin/experience/preferences/options', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.preference-options', compact('siteSettings'));
    })->name('admin.experience.preferences.options');
    Route::get('/admin/experience/preferences/answers', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.preference-answers', compact('siteSettings'));
    })->name('admin.experience.preferences.answers');
    Route::get('/admin/experience/types', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.types', compact('siteSettings'));
    })->name('admin.experience.types');
    Route::get('/admin/experience/vibes', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience.vibes', compact('siteSettings'));
    })->name('admin.experience.vibes');

    // Category dedicated pages (create / edit)
    Route::get('/admin/categories/create', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.categories.create', compact('siteSettings'));
    })->name('admin.categories.create');

    Route::get('/admin/categories/{id}/edit', function ($id) {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.categories.edit', compact('siteSettings', 'id'));
    })->name('admin.categories.edit');

    Route::get('/admin/subcategories', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.subcategories', compact('siteSettings'));
    })->name('admin.subcategories');

    Route::get('/admin/attributes', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.attributes', compact('siteSettings'));
    })->name('admin.attributes');
    
    // Frontend product routes
    Route::get('/products/{slug}', [App\Http\Controllers\ProductController::class, 'show'])->name('product.show');

    Route::get('/admin/partners', [App\Http\Controllers\Admin\PartnerController::class, 'index'])->name('admin.partners');
    Route::get('/admin/partners/create', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.partner-create', compact('siteSettings'));
    })->name('admin.partners.create');

    Route::get('/admin/offers', [App\Http\Controllers\Admin\OfferController::class, 'index'])->name('admin.offers');
    Route::get('/admin/offers/create', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.offer-create', compact('siteSettings'));
    })->name('admin.offers.create');
    Route::get('/admin/offers/history', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.offer-history', compact('siteSettings'));
    })->name('admin.offers.history');
    Route::get('/admin/offers/{id}/edit', function ($id) {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.offer-edit', compact('siteSettings', 'id'));
    })->name('admin.offers.edit');

    Route::get('/admin/payments', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.payments', compact('siteSettings'));
    })->name('admin.payments');

    Route::get('/admin/orders', function () {
        return view('admin.orders.index');
    })->name('admin.orders');
    Route::get('/admin/deliveries', function () {
        return view('admin.deliveries.index');
    })->name('admin.deliveries');
    // Data endpoints for the admin orders page (session auth only)
    Route::get('/admin/orders/data', [\App\Http\Controllers\Admin\SimpleOrderController::class, 'index'])->middleware('ensure.admin');
    Route::get('/admin/orders/{id}/data', [\App\Http\Controllers\Admin\SimpleOrderController::class, 'show'])->middleware('ensure.admin');
    Route::get('/admin/orders/{order}/invoice', [InvoiceController::class, 'downloadForAdmin'])
        ->whereNumber('order')
        ->name('admin.orders.invoice');

    Route::get('/admin/contracts', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.contracts', compact('siteSettings'));
    })->name('admin.contracts');

    // Ads management page
    Route::get('/admin/ads', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.ads', compact('siteSettings'));
    })->name('admin.ads');

    // Nightlife management (placeholder)
    Route::get('/admin/nightlife', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.nightlife', compact('siteSettings'));
    })->name('admin.nightlife');
    Route::get('/admin/nightlife/offers', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.nightlife-offers', compact('siteSettings'));
    })->name('admin.nightlife.offers');
    Route::get('/admin/nightlife/tickets', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.nightlife-tickets', compact('siteSettings'));
    })->name('admin.nightlife.tickets');

    // Admin login route moved above and no longer redirects

    // Admin reel preview page
    Route::get('/admin/reels/{id}/preview', [\App\Http\Controllers\Admin\ReelAdminPageController::class, 'preview'])->name('admin.reels.preview');
    // Admin reel offer management page
    Route::get('/admin/reels/{id}/offers', function ($id) {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.reel-offer', ['reelId' => $id, 'siteSettings' => $siteSettings]);
    })->name('admin.reels.offers');

    // Dedicated pages for creating and editing ads (page-based forms)
    Route::get('/admin/ads/create', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.ads-create', compact('siteSettings'));
    })->name('admin.ads.create');

    Route::get('/admin/ads/{id}/edit', function ($id) {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.ads-edit', compact('siteSettings', 'id'));
    })->name('admin.ads.edit');
    // Accept PUT from admin page for toggling ads (same controller as API)
    Route::put('/admin/ads/{ad}', [\App\Http\Controllers\Admin\AdsController::class, 'update']);

    Route::get('/admin/notifications', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.notifications', compact('siteSettings'));
    })->name('admin.notifications');

    // Admin route to download signed contracts
    Route::get('/admin/download-signed-contract/{id}', [App\Http\Controllers\ContractController::class, 'downloadSignedContractById'])->name('admin.download-signed-contract');

    // Category landing management
    Route::get('/admin/categories/landing', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.categories.landing', compact('siteSettings'));
    })->name('admin.categories.landing.index');
    Route::get('/admin/experience-landing', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.experience-landing', compact('siteSettings'));
    })->name('admin.experience-landing');
    Route::get('/admin/restaurants', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.restaurants', compact('siteSettings'));
    })->name('admin.restaurants');
    Route::get('/admin/categories/{slug}/landing', [\App\Http\Controllers\Admin\CategoryLandingController::class, 'showCategory'])->name('admin.categories.landing.show');
    Route::post('/admin/categories/{slug}/landing', [\App\Http\Controllers\Admin\CategoryLandingController::class, 'store'])->name('admin.categories.landing.store');
    Route::post('/admin/categories/{slug}/landing/{item}', [\App\Http\Controllers\Admin\CategoryLandingController::class, 'update'])->name('admin.categories.landing.update');
    Route::delete('/admin/categories/{slug}/landing/{item}', [\App\Http\Controllers\Admin\CategoryLandingController::class, 'destroy'])->name('admin.categories.landing.destroy');
    
    // Debug route to check contract
    Route::get('/admin/debug-contract/{id}', function($id) {
        try {
            $contract = \App\Models\VendorContract::find($id);
            if (!$contract) {
                return response()->json(['error' => "Contract {$id} not found"]);
            }
            
            $data = [
                'id' => $contract->id,
                'status' => $contract->status,
                'signed_pdf_path' => $contract->signed_pdf_path,
                'vendor_id' => $contract->vendor_id,
                'vendor_name' => $contract->vendor ? $contract->vendor->business_name : 'No vendor'
            ];
            
            if ($contract->signed_pdf_path) {
                $fullPath = storage_path('app/' . $contract->signed_pdf_path);
                $data['full_path'] = $fullPath;
                $data['file_exists'] = file_exists($fullPath);
                if (file_exists($fullPath)) {
                    $data['file_size'] = filesize($fullPath);
                }
            }
            
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    });

    Route::get('/admin/contract-settings', function () {
        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.contract-settings', compact('siteSettings'));
    })->name('admin.contract-settings');

    Route::get('/admin/terms', [App\Http\Controllers\TermsController::class, 'show'])->name('admin.terms');

    Route::get('/admin/rewards', [App\Http\Controllers\Admin\RewardsController::class, 'index'])->name('admin.rewards');

    Route::get('/admin/analytics', function () {
        return view('admin.placeholder', ['title' => 'Analytics & Reports', 'description' => 'View detailed analytics and generate reports']);
    })->name('admin.analytics');

    Route::get('/admin/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users');

    Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings');

    Route::get('/admin/sales', [App\Http\Controllers\Admin\SalesController::class, 'index'])->name('admin.sales');

    // Admin utility: test email sending
    Route::get('/admin/test-email', function (\Illuminate\Http\Request $request) {
        $to = $request->query('to', auth()->user()->email ?? env('MAIL_FROM_ADDRESS'));
        try {
            \Illuminate\Support\Facades\Mail::raw('This is a test email from Toonga at ' . now()->toDateTimeString(), function ($message) use ($to) {
                $message->to($to)->subject('Toonga Email Test');
            });
            return response()->json(['success' => true, 'to' => $to]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    })->name('admin.test-email');

    // Admin utility: test VendorContractMail using latest vendor+contract
    Route::get('/admin/test-vendor-contract-email', function(\Illuminate\Http\Request $request) {
        $to = $request->query('to');
        $vendorId = $request->query('vendor_id');
        $vendor = $vendorId ? \App\Models\Vendor::with('contracts')->find($vendorId) : \App\Models\Vendor::with('contracts')->latest()->first();
        if (!$vendor) {
            return response()->json(['success' => false, 'error' => 'No vendor found']);
        }
        $contract = $vendor->contracts()->latest()->first();
        if (!$contract) {
            // Create a temporary contract if missing
            $contract = $vendor->contracts()->create([
                'contract_token' => \Illuminate\Support\Str::random(64),
                'status' => 'pending',
                'expires_at' => now()->addDays(7),
            ]);
        }
        try {
            \Illuminate\Support\Facades\Mail::to($to ?: $vendor->email)
                ->send(new \App\Mail\VendorContractMail($vendor, $contract));
            return response()->json(['success' => true, 'to' => $to ?: $vendor->email, 'vendor_id' => $vendor->id, 'contract_id' => $contract->id]);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    })->name('admin.test-vendor-contract-email');

    // Admin API Routes
    
    
    // Add standalone route for product deletion outside the prefix group
});


// Categories SPA (serves Vue router for /categories/*)
Route::get('/categories/{any?}', function () {
    return view('spa');
})->where('any', '.*');
