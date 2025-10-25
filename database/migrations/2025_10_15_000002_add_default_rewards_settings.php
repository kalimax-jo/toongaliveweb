<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('settings')->insert([
            [
                'key' => 'default_miles_reward',
                'value' => '0',
                'label' => 'Default Miles Reward',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'miles_reward_enabled',
                'value' => 'false',
                'label' => 'Enable Miles Rewards',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')
            ->whereIn('key', ['default_miles_reward', 'miles_reward_enabled'])
            ->delete();
    }
};
