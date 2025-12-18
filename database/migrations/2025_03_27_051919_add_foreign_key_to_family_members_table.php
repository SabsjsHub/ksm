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
        Schema::table('family_members', function (Blueprint $table) {
            $table->unsignedBigInteger('family_id')->change();
            $table->foreign('family_id')->references('id')->on('family_booking')->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->dropForeign(['family_id']);
        });
    }
    
};
