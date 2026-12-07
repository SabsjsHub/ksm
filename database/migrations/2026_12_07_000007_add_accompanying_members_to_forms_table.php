<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            if (!Schema::hasColumn('forms', 'accompanying_count')) {
                $table->unsignedInteger('accompanying_count')->default(0)->after('is_coming');
            }
            if (!Schema::hasColumn('forms', 'accompanying_members')) {
                $table->longText('accompanying_members')->nullable()->after('accompanying_count');
            }
        });
    }

    public function down(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('forms', 'accompanying_count') ? 'accompanying_count' : null,
                Schema::hasColumn('forms', 'accompanying_members') ? 'accompanying_members' : null,
            ]);
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
