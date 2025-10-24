<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add value_json column when missing
        Schema::table('product_attribute_values', function (Blueprint $table) {
            if (!Schema::hasColumn('product_attribute_values', 'value_json')) {
                $table->json('value_json')->nullable()->after('value');
            }
        });

        // Best-effort backfill: if existing rows store arrays as stringified JSON in `value`,
        // migrate them into value_json and clear value (keeps scalar values in `value`).
        try {
            // Only attempt when column exists
            if (Schema::hasColumn('product_attribute_values', 'value_json')) {
                $rows = DB::table('product_attribute_values')
                    ->select('id', 'value', 'value_json')
                    ->whereNull('value_json')
                    ->whereNotNull('value')
                    ->get();

                foreach ($rows as $row) {
                    $decoded = null;
                    if (is_string($row->value)) {
                        $decoded = json_decode($row->value, true);
                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            DB::table('product_attribute_values')
                                ->where('id', $row->id)
                                ->update([
                                    'value_json' => $decoded,
                                    // keep original `value` as-is in case other code reads it; do not clear
                                ]);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            // Non-fatal; leave existing data as-is if anything goes wrong
            \Log::warning('value_json backfill skipped', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_attribute_values', function (Blueprint $table) {
            if (Schema::hasColumn('product_attribute_values', 'value_json')) {
                $table->dropColumn('value_json');
            }
        });
    }
};

