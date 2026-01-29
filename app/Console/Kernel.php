<?php

namespace App\Console;

use App\Console\Commands\CheckVendorPayoutReadiness;
use App\Console\Commands\CleanExperienceFeedExposures;
use App\Console\Commands\ExpireExperienceHolds;
use App\Console\Commands\GenerateDeliveryReconciliationReports;
use App\Console\Commands\GenerateToongaStockReports;
use App\Console\Commands\UpdateExperiencePopularityDaily;
use App\Console\Commands\UpdateExperiencePreferenceProfiles;
use App\Services\MomoTokenService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array<int, class-string>
     */
    protected $commands = [
        CheckVendorPayoutReadiness::class,
        CleanExperienceFeedExposures::class,
        ExpireExperienceHolds::class,
        GenerateDeliveryReconciliationReports::class,
        GenerateToongaStockReports::class,
        UpdateExperiencePopularityDaily::class,
        UpdateExperiencePreferenceProfiles::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            app(MomoTokenService::class)->warmTokens();
        })->hourly()->name('momo-token-warmup');

        $schedule->command('deliveries:reconciliation --period=weekly')
            ->weeklyOn(1, '02:00')
            ->name('delivery-reconciliation-weekly');

        $schedule->command('deliveries:reconciliation --period=monthly')
            ->monthlyOn(1, '02:30')
            ->name('delivery-reconciliation-monthly');

        $schedule->command('toonga-stock:reconciliation --period=weekly')
            ->weeklyOn(1, '03:00')
            ->name('toonga-stock-reconciliation-weekly');

        $schedule->command('toonga-stock:reconciliation --period=monthly')
            ->monthlyOn(1, '03:30')
            ->name('toonga-stock-reconciliation-monthly');

        $schedule->command('experience:expire-holds')
            ->everyFiveMinutes()
            ->name('experience-expire-holds');

        $schedule->command('experience:update-popularity')
            ->dailyAt('01:15')
            ->name('experience-update-popularity');

        $schedule->command('experience:update-preferences')
            ->hourly()
            ->name('experience-update-preferences');

        $schedule->command('experience:clean-exposures')
            ->dailyAt('02:10')
            ->name('experience-clean-exposures');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
