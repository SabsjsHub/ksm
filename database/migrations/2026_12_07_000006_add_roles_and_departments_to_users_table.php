<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->default('office_staff')->after('email');
            }
            if (!Schema::hasColumn('users', 'allowed_departments')) {
                $table->text('allowed_departments')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('allowed_departments');
            }
        });

        Schema::table('forms', function (Blueprint $table) {
            if (!Schema::hasColumn('forms', 'created_by_user_id')) {
                $table->unsignedBigInteger('created_by_user_id')->nullable()->after('caller_name');
                $table->index('created_by_user_id');
            }
        });

        // Keep all pre-existing admin users as super_admin with all 3 departments
        DB::table('users')->update([
            'role' => 'super_admin',
            'allowed_departments' => json_encode(['SHRI SANGH', 'MAHILA SAMITI', 'YUVA SANGH']),
            'is_active' => true,
        ]);
    }

    public function down(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            if (Schema::hasColumn('forms', 'created_by_user_id')) {
                $table->dropIndex(['created_by_user_id']);
                $table->dropColumn('created_by_user_id');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('users', 'role') ? 'role' : null,
                Schema::hasColumn('users', 'allowed_departments') ? 'allowed_departments' : null,
                Schema::hasColumn('users', 'is_active') ? 'is_active' : null,
            ]);
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
