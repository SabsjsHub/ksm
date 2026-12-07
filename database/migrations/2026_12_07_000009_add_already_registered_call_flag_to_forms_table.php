<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            if (!Schema::hasColumn('forms', 'called_already_registered')) {
                $table->boolean('called_already_registered')->default(false)->after('non_attendance_reason');
            }
            if (!Schema::hasColumn('forms', 'already_registered_called_by')) {
                $table->string('already_registered_called_by')->nullable()->after('called_already_registered');
            }
            if (!Schema::hasColumn('forms', 'already_registered_called_by_user_id')) {
                $table->unsignedBigInteger('already_registered_called_by_user_id')->nullable()->after('already_registered_called_by');
                $table->index('already_registered_called_by_user_id');
            }
            if (!Schema::hasColumn('forms', 'already_registered_called_at')) {
                $table->timestamp('already_registered_called_at')->nullable()->after('already_registered_called_by_user_id');
            }
            if (!Schema::hasColumn('forms', 'already_registered_call_note')) {
                $table->text('already_registered_call_note')->nullable()->after('already_registered_called_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            if (Schema::hasColumn('forms', 'already_registered_called_by_user_id')) {
                $table->dropIndex(['already_registered_called_by_user_id']);
            }
            $cols = array_filter([
                Schema::hasColumn('forms', 'called_already_registered') ? 'called_already_registered' : null,
                Schema::hasColumn('forms', 'already_registered_called_by') ? 'already_registered_called_by' : null,
                Schema::hasColumn('forms', 'already_registered_called_by_user_id') ? 'already_registered_called_by_user_id' : null,
                Schema::hasColumn('forms', 'already_registered_called_at') ? 'already_registered_called_at' : null,
                Schema::hasColumn('forms', 'already_registered_call_note') ? 'already_registered_call_note' : null,
            ]);
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
