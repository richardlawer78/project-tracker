<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('milestones', 'date')) {
            return;
        }

        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            Schema::table('milestones', function (Blueprint $table) {
                $table->date('date')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'pgsql'
            || ! Schema::hasTable('milestones')
            || ! Schema::hasColumn('milestones', 'date')) {
            return;
        }

        // A nullable date can contain real data states. Keep it nullable if
        // tightening the column would reject existing rows.
        if (DB::table('milestones')->whereNull('date')->exists()) {
            return;
        }

        Schema::table('milestones', function (Blueprint $table) {
            $table->date('date')->nullable(false)->change();
        });
    }
};
