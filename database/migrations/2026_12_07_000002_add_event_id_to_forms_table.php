<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE events ENGINE = InnoDB');
        }

        if (!Schema::hasColumn('forms', 'event_id')) {
            Schema::table('forms', function (Blueprint $table) {
                $table->unsignedBigInteger('event_id')->nullable()->after('id');
                $table->index('event_id');
            });
        }

        $hasForeignKey = false;
        if (DB::getDriverName() === 'mysql') {
            $fk = DB::select("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'forms'
                  AND COLUMN_NAME = 'event_id'
                  AND REFERENCED_TABLE_NAME = 'events'
            ");
            $hasForeignKey = !empty($fk);
        }

        if (!$hasForeignKey) {
            Schema::table('forms', function (Blueprint $table) {
                $table->foreign('event_id')
                    ->references('id')
                    ->on('events')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('forms', 'event_id')) {
            Schema::table('forms', function (Blueprint $table) {
                try {
                    $table->dropForeign(['event_id']);
                } catch (\Throwable $e) {
                }
                try {
                    $table->dropIndex(['event_id']);
                } catch (\Throwable $e) {
                }
                $table->dropColumn('event_id');
            });
        }
    }
};
