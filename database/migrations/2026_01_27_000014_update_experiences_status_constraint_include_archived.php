<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('experiences')) {
            return;
        }

        $row = DB::selectOne(
            "select conname
             from pg_constraint
             where conrelid = 'experiences'::regclass
               and contype = 'c'
               and pg_get_constraintdef(oid) like '%status%'"
        );

        if ($row && isset($row->conname)) {
            DB::statement("alter table experiences drop constraint {$row->conname}");
        }

        DB::statement(
            "alter table experiences add constraint experiences_status_check
             check (status in ('draft','pending_approval','published','paused','rejected','archived'))"
        );
    }

    public function down(): void
    {
        if (!Schema::hasTable('experiences')) {
            return;
        }

        $row = DB::selectOne(
            "select conname
             from pg_constraint
             where conrelid = 'experiences'::regclass
               and contype = 'c'
               and pg_get_constraintdef(oid) like '%status%'"
        );

        if ($row && isset($row->conname)) {
            DB::statement("alter table experiences drop constraint {$row->conname}");
        }

        DB::statement(
            "alter table experiences add constraint experiences_status_check
             check (status in ('draft','pending_approval','published','paused','rejected'))"
        );
    }
};
