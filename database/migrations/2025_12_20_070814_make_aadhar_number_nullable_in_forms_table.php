<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Changes already applied manually:
        // - aadhar_number column is now nullable
        // - unique constraint has been removed
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            // Revert back to required and unique
            $table->string('aadhar_number', 12)->nullable(false)->unique()->change();
        });
    }
};
