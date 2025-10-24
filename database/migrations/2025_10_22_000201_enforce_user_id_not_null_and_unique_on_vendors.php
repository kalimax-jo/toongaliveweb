<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('vendors')) return;

        // Backfill NULL user_id by linking or creating a user per vendor
        try {
            $vendors = DB::table('vendors')->whereNull('user_id')->get();
            foreach ($vendors as $v) {
                // Try link by email if a user exists
                $user = null;
                if (!empty($v->email)) {
                    $user = DB::table('users')->where('email', $v->email)->first();
                }

                if (!$user) {
                    // Create a new vendor user
                    $name = $v->contact_name ?: ($v->business_name ?: 'Vendor User');
                    $emailBase = $v->email ?: (Str::slug($v->business_name ?: ('vendor-'.$v->id)) . '@example.local');

                    // Ensure unique email
                    $email = $emailBase;
                    $i = 2;
                    while (DB::table('users')->where('email', $email)->exists()) {
                        $parts = explode('@', $emailBase);
                        $email = $parts[0] . '-' . $i . '@' . ($parts[1] ?? 'example.local');
                        $i++;
                        if ($i > 1000) break;
                    }

                    $userId = DB::table('users')->insertGetId([
                        'name' => $name,
                        'email' => $email,
                        'password' => bcrypt(Str::random(16)),
                        'role' => 'vendor',
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $userId = $user->id;
                    // Ensure role vendor
                    DB::table('users')->where('id', $userId)->update([
                        'role' => 'vendor',
                        'updated_at' => now(),
                    ]);
                }

                DB::table('vendors')->where('id', $v->id)->update([
                    'user_id' => $userId,
                    'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            \Log::warning('Backfill user_id for vendors failed', ['error' => $e->getMessage()]);
        }

        // Enforce NOT NULL and UNIQUE (one user per vendor)
        Schema::table('vendors', function (Blueprint $table) {
            try {
                // Make user_id not nullable
                if (Schema::hasColumn('vendors', 'user_id')) {
                    // MariaDB requires MODIFY
                    DB::statement('ALTER TABLE vendors MODIFY user_id BIGINT UNSIGNED NOT NULL');
                }
            } catch (\Throwable $e) {
                \Log::warning('Failed to make vendors.user_id NOT NULL', ['error' => $e->getMessage()]);
            }

            try {
                // Add unique index to ensure 1-1 mapping
                $dbName = DB::getDatabaseName();
                $exists = DB::selectOne(
                    'SELECT 1 FROM information_schema.statistics WHERE table_schema = ? AND table_name = ? AND index_name = ? LIMIT 1',
                    [$dbName, 'vendors', 'vendors_user_id_unique']
                );
                if (!$exists) {
                    $table->unique('user_id', 'vendors_user_id_unique');
                }
            } catch (\Throwable $e) {
                \Log::warning('Failed to add unique index on vendors.user_id', ['error' => $e->getMessage()]);
            }

            // Optional FK (best-effort)
            try {
                DB::statement('ALTER TABLE vendors ADD CONSTRAINT vendors_user_id_fk FOREIGN KEY (user_id) REFERENCES users(id)');
            } catch (\Throwable $e) {
                \Log::info('Skipping FK vendors.user_id -> users.id', ['error' => $e->getMessage()]);
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('vendors')) return;
        try { DB::statement('ALTER TABLE vendors DROP FOREIGN KEY vendors_user_id_fk'); } catch (\Throwable $e) {}
        Schema::table('vendors', function (Blueprint $table) {
            try { $table->dropUnique('vendors_user_id_unique'); } catch (\Throwable $e) {}
            try { DB::statement('ALTER TABLE vendors MODIFY user_id BIGINT UNSIGNED NULL'); } catch (\Throwable $e) {}
        });
    }
};

