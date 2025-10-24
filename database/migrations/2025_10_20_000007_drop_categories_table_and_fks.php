<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Drop any foreign keys in other tables that reference categories(id)
        try {
            $dbName = DB::getDatabaseName();
            $refs = DB::select(
                'SELECT TABLE_NAME, CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE REFERENCED_TABLE_SCHEMA = ? AND REFERENCED_TABLE_NAME = ? AND REFERENCED_COLUMN_NAME = ?',
                [$dbName, 'categories', 'id']
            );

            foreach ($refs as $ref) {
                $table = $ref->TABLE_NAME;
                $constraint = $ref->CONSTRAINT_NAME;
                if ($table && $constraint) {
                    // Avoid attempting to drop constraints on categories table itself here
                    if ($table === 'categories') continue;
                    DB::statement("ALTER TABLE `" . $table . "` DROP FOREIGN KEY `" . $constraint . "`");
                }
            }
        } catch (\Exception $e) {
            logger()->warning('Failed to drop FK refs to categories: ' . $e->getMessage());
        }

        // 2) Now drop the categories table
        Schema::disableForeignKeyConstraints();
        if (Schema::hasTable('categories')) {
            Schema::drop('categories');
        }
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Recreate categories table (best-effort; original defaults restored)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('color', 7)->nullable();
            $table->string('icon')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->decimal('default_commission_rate', 5, 2)->default(15.00);
            $table->enum('default_reward_type', ['miles', 'cashback', 'none'])->default('miles');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->longText('settings')->nullable();
            $table->timestamps();
        });

        // Note: foreign keys removed from other tables will need to be recreated manually if required.
    }
};
