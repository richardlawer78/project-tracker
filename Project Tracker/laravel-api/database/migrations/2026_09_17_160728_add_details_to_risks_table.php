<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('risks')) {
            return;
        }

        if (! Schema::hasColumn('risks', 'description')) {
            Schema::table('risks', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }

        if (! Schema::hasColumn('risks', 'mitigation')) {
            Schema::table('risks', function (Blueprint $table) {
                $table->text('mitigation')->nullable();
            });
        }

        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // The earlier migration already created this table.  Upgrade it in
        // place so existing risk records are retained.
        Schema::table('risks', function (Blueprint $table) {
            $table->string('category')->nullable()->change();
            $table->foreignId('owner_id')->nullable()->change();
        });

        // Remove the old enum check before converting values it rejects.
        $this->dropStatusConstraint();
        DB::table('risks')->where('status', 'mitigating')->update(['status' => 'mitigated']);
        DB::statement("ALTER TABLE risks ALTER COLUMN status SET DEFAULT 'open'");
        DB::statement("ALTER TABLE risks ADD CONSTRAINT risks_status_check CHECK (status IN ('open', 'mitigated', 'closed'))");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql' || ! Schema::hasTable('risks')) {
            return;
        }

        // Restore the prior status vocabulary. Keep the added nullable fields
        // and widened nullability so rollback cannot discard data or fail on
        // values written since this migration ran.
        $this->dropStatusConstraint();
        DB::table('risks')->where('status', 'mitigated')->update(['status' => 'mitigating']);
        DB::statement("ALTER TABLE risks ALTER COLUMN status SET DEFAULT 'open'");
        DB::statement("ALTER TABLE risks ADD CONSTRAINT risks_status_check CHECK (status IN ('open', 'mitigating', 'closed'))");
    }

    private function dropStatusConstraint(): void
    {
        DB::unprepared(<<<'SQL'
            DO $$
            DECLARE constraint_name text;
            BEGIN
                SELECT conname INTO constraint_name
                FROM pg_constraint
                WHERE conrelid = 'risks'::regclass
                  AND contype = 'c'
                  AND pg_get_constraintdef(oid) LIKE '%status%'
                LIMIT 1;

                IF constraint_name IS NOT NULL THEN
                    EXECUTE format('ALTER TABLE risks DROP CONSTRAINT %I', constraint_name);
                END IF;
            END $$;
        SQL);
    }
};
