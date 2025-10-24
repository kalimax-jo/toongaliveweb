<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Currency;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currencies = [
            [
                'code' => 'RWF',
                'symbol' => 'RWF',
                'name' => 'Rwandan Franc',
                'exchange_rate' => 1.0000,
                'is_default' => true,
                'is_active' => true,
            ],
            [
                'code' => 'USD',
                'symbol' => '$',
                'name' => 'US Dollar',
                'exchange_rate' => 0.00074, // Approximate RWF to USD rate
                'is_default' => false,
                'is_active' => false, // Not active by default
            ],
            [
                'code' => 'EUR',
                'symbol' => '€',
                'name' => 'Euro',
                'exchange_rate' => 0.00068, // Approximate RWF to EUR rate
                'is_default' => false,
                'is_active' => false, // Not active by default
            ],
        ];

        foreach ($currencies as $currency) {
            Currency::create($currency);
        }
    }
}
