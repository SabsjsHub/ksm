<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            if (!Schema::hasColumn('forms', 'filled_by')) {
                $table->string('filled_by', 30)->default('SELF')->after('event_id');
            }
            if (!Schema::hasColumn('forms', 'caller_name')) {
                $table->string('caller_name')->nullable()->after('filled_by');
            }
            if (!Schema::hasColumn('forms', 'attendance_status')) {
                $table->string('attendance_status', 40)->nullable()->after('is_coming');
            }
            if (!Schema::hasColumn('forms', 'non_attendance_reason')) {
                $table->text('non_attendance_reason')->nullable()->after('attendance_status');
            }

            // Allow nullable city/state/department for Call Not Received logs when full details are unavailable
            $table->string('city')->nullable()->change();
            $table->string('state')->nullable()->change();
            $table->string('department')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('forms', 'filled_by') ? 'filled_by' : null,
                Schema::hasColumn('forms', 'caller_name') ? 'caller_name' : null,
                Schema::hasColumn('forms', 'attendance_status') ? 'attendance_status' : null,
                Schema::hasColumn('forms', 'non_attendance_reason') ? 'non_attendance_reason' : null,
            ]);
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
