<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('family_booking', function (Blueprint $table) {
            if (!Schema::hasColumn('family_booking', 'updated_at')) {
                $table->timestamps(); // created_at & updated_at जोड़ने के लिए
            }
        });
    }

    public function down()
    {
        Schema::table('family_booking', function (Blueprint $table) {
            $table->dropTimestamps(); // created_at & updated_at हटाने के लिए
        });
    }
};
 