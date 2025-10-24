<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Setting;

class SetupRewardSettings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rewards:setup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup default reward settings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $settings = [
            ['key' => 'miles_conversion_rate', 'value' => '1000.00', 'category' => 'rewards', 'type' => 'number', 'label' => 'Currency to Miles Conversion', 'description' => 'Amount in RWF required to earn 1 mile', 'is_public' => false],
            ['key' => 'cashback_percentage', 'value' => '2.0', 'category' => 'rewards', 'type' => 'number', 'label' => 'Cashback Percentage', 'description' => 'Default cashback percentage for purchases', 'is_public' => false],
            ['key' => 'miles_to_currency_rate', 'value' => '10.00', 'category' => 'rewards', 'type' => 'number', 'label' => 'Miles To Currency Rate', 'description' => 'Value of 1 mile in RWF', 'is_public' => false],
            ['key' => 'minimum_redemption_miles', 'value' => '100', 'category' => 'rewards', 'type' => 'number', 'label' => 'Minimum Redemption Miles', 'description' => 'Minimum miles required for redemption', 'is_public' => false],
            ['key' => 'maximum_cashback_percentage', 'value' => '10.0', 'category' => 'rewards', 'type' => 'number', 'label' => 'Maximum Cashback Percentage', 'description' => 'Maximum allowed cashback percentage', 'is_public' => false],
            ['key' => 'partner_commission_rate', 'value' => '5.0', 'category' => 'rewards', 'type' => 'number', 'label' => 'Partner Commission Rate', 'description' => 'Commission rate for partners', 'is_public' => false],
            ['key' => 'vendor_commission_rate', 'value' => '3.0', 'category' => 'rewards', 'type' => 'number', 'label' => 'Vendor Commission Rate', 'description' => 'Commission rate for vendors', 'is_public' => false],
            ['key' => 'reward_expiry_days', 'value' => '365', 'category' => 'rewards', 'type' => 'number', 'label' => 'Reward Expiry Days', 'description' => 'Number of days before earned miles expire', 'is_public' => false]
        ];

        $this->info('Setting up reward settings...');

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
            $this->info("Created/updated setting: {$setting['key']}");
        }

        $this->info('Reward settings setup completed successfully!');
        return 0;
    }
}
