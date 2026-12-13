<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('milestones', 'date') && Schema::hasColumn('milestones', 'due_date')) {
            DB::statement('UPDATE milestones SET due_date = date WHERE due_date IS NULL');
        }
    }

    public function down(): void
    {
        // This migration only fills missing due_date values from date. Do not
        // clear them on rollback: due_date may have been independently edited
        // after the copy. The earlier schema migration owns the column.
    }
};
