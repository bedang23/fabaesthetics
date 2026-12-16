<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Lead management for contact (contacts) and landing page (forms) enquiries:
 *  - status: new / contacted / booked / not_interested / spam. Existing rows stay NULL ("not set"),
 *    so the clinic isn't shown 1,400+ old enquiries as "new"; every new enquiry defaults to 'new'.
 *  - notes, status_changed_at
 *  - created_at gets a database default, so an enquiry can never again be saved without a date
 *    (the previous website saved 24 landing page enquiries with no date).
 */
return new class extends Migration
{
    private array $tables = ['contacts', 'forms'];

    public function up(): void
    {
        foreach ($this->tables as $t) {
            if (!Schema::hasTable($t)) continue;
            Schema::table($t, function (Blueprint $table) use ($t) {
                if (!Schema::hasColumn($t, 'status')) $table->string('status', 20)->nullable()->index();
                if (!Schema::hasColumn($t, 'notes')) $table->text('notes')->nullable();
                if (!Schema::hasColumn($t, 'status_changed_at')) $table->timestamp('status_changed_at')->nullable();
            });
            $driver = DB::getDriverName();
            if (in_array($driver, ['mysql', 'mariadb', 'pgsql'])) {
                // default for new rows only (existing rows keep NULL)
                DB::statement("ALTER TABLE {$t} ALTER COLUMN status SET DEFAULT 'new'");
                if ($driver === 'pgsql') {
                    DB::statement("ALTER TABLE {$t} ALTER COLUMN created_at SET DEFAULT CURRENT_TIMESTAMP");
                } else {
                    DB::statement("ALTER TABLE {$t} MODIFY created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP");
                }
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $t) {
            if (!Schema::hasTable($t)) continue;
            $driver = DB::getDriverName();
            if ($driver === 'pgsql') {
                DB::statement("ALTER TABLE {$t} ALTER COLUMN created_at DROP DEFAULT");
            } elseif (in_array($driver, ['mysql', 'mariadb'])) {
                DB::statement("ALTER TABLE {$t} MODIFY created_at TIMESTAMP NULL DEFAULT NULL");
            }
            Schema::table($t, function (Blueprint $table) use ($t) {
                foreach (['status', 'notes', 'status_changed_at'] as $c) {
                    if (Schema::hasColumn($t, $c)) $table->dropColumn($c);
                }
            });
        }
    }
};
