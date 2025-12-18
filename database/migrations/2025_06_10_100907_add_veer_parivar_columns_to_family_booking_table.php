<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('family_booking', function (Blueprint $table) {
        $table->boolean('is_veer_parivar')->default(false);
        $table->string('veer_relation')->nullable();
    });
}

public function down()
{
    Schema::table('family_booking', function (Blueprint $table) {
        $table->dropColumn('is_veer_parivar');
        $table->dropColumn('veer_relation');
    });
}

};
