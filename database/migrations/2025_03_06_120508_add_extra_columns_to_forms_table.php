<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('forms', function (Blueprint $table) {
            $table->string('travel_type')->nullable()->after('present');
            $table->date('check_in_date')->nullable()->after('travel_type');
            $table->date('check_out_date')->nullable()->after('check_in_date');
            $table->time('check_in_time')->nullable()->after('check_out_date');
            $table->time('check_out_time')->nullable()->after('check_in_time');
        });
    }

    public function down()
    {
        Schema::table('forms', function (Blueprint $table) {
            $table->dropColumn([
                'travel_type',
                'check_in_date',
                'check_out_date',
                'check_in_time',
                'check_out_time',
            ]);
        });
    }
};
