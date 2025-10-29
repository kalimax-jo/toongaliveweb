<?php

namespace App\Providers;

use App\Events\VendorPayoutCompleted;
use App\Events\VendorPayoutFailed;
use App\Listeners\LogVendorPayout;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(VendorPayoutCompleted::class, [LogVendorPayout::class, 'handleVendorPayoutCompleted']);
        Event::listen(VendorPayoutFailed::class, [LogVendorPayout::class, 'handleVendorPayoutFailed']);
    }
}
