<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $defaults = [
            [
                'key' => 'delivery_bonus_base_amount',
                'value' => '0',
                'type' => 'float',
                'category' => 'delivery_bonus',
                'label' => 'Delivery bonus base amount',
                'description' => 'Default bonus amount per delivery.',
                'is_public' => false,
            ],
            [
                'key' => 'delivery_bonus_max_minutes',
                'value' => '0',
                'type' => 'integer',
                'category' => 'delivery_bonus',
                'label' => 'Delivery bonus max minutes',
                'description' => 'Minutes before deductions begin.',
                'is_public' => false,
            ],
            [
                'key' => 'delivery_bonus_deduct_interval_minutes',
                'value' => '10',
                'type' => 'integer',
                'category' => 'delivery_bonus',
                'label' => 'Delivery bonus deduction interval',
                'description' => 'Minutes between bonus deductions.',
                'is_public' => false,
            ],
            [
                'key' => 'delivery_bonus_deduct_amount',
                'value' => '0',
                'type' => 'float',
                'category' => 'delivery_bonus',
                'label' => 'Delivery bonus deduction amount',
                'description' => 'Amount deducted each interval.',
                'is_public' => false,
            ],
        ];

        foreach ($defaults as $setting) {
            $exists = DB::table('settings')->where('key', $setting['key'])->exists();
            if (!$exists) {
                DB::table('settings')->insert($setting);
            }
        }
    }

    public function down(): void
    {
        DB::table('settings')->whereIn('key', [
            'delivery_bonus_base_amount',
            'delivery_bonus_max_minutes',
            'delivery_bonus_deduct_interval_minutes',
            'delivery_bonus_deduct_amount',
        ])->delete();
    }
};
