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
        Schema::table('categories', function (Blueprint $table) {
            // nullable self-referencing parent id for hierarchical categories
            $table->foreignId('parent_id')->nullable()->after('icon')->constrained('categories')->nullOnDelete();
        });

        // Migrate any existing parent_id values stored inside settings JSON into the new column
        try {
            $categories = DB::table('categories')->select('id', 'settings')->get();
            foreach ($categories as $cat) {
                if (empty($cat->settings)) continue;
                $settings = null;
                // settings may be stored as JSON string
                if (is_string($cat->settings)) {
                    $settings = json_decode($cat->settings, true);
                } else {
                    $settings = (array) $cat->settings;
                }
                if (is_array($settings) && array_key_exists('parent_id', $settings) && $settings['parent_id']) {
                    DB::table('categories')->where('id', $cat->id)->update(['parent_id' => (int) $settings['parent_id']]);
                }
            }
        } catch (\Exception $e) {
            // Don't fail migration if something unexpected happens; log and continue
            \Log::warning('categories parent_id migration skipped: ' . $e->getMessage());
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // drop foreign key first then column
            if (Schema::hasColumn('categories', 'parent_id')) {
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $doctrineTable = $sm->listTableDetails(Schema::getConnection()->getTablePrefix() . 'categories');
                if ($doctrineTable->hasColumn('parent_id')) {
                    $table->dropForeign(['parent_id']);
                    $table->dropColumn('parent_id');
                }
            }
        });
    }
};
