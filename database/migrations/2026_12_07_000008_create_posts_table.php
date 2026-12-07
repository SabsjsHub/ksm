<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('name');
            $table->string('value')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        $defaults = [
            ['name' => 'PST', 'value' => 'PST', 'sort_order' => 1],
            ['name' => 'Ex-PST', 'value' => 'Ex-PST', 'sort_order' => 2],
            ['name' => 'शिखर सदस्य', 'value' => 'SIKHAR SADASYA', 'sort_order' => 3],
            ['name' => 'महाप्रभावक सदस्य', 'value' => 'MAHAPRABHAVAK SADASYA', 'sort_order' => 4],
            ['name' => 'नियामक परिषद', 'value' => 'NIYAMAK PARISHAD', 'sort_order' => 5],
            ['name' => 'राष्ट्रीय प्रभारी (युवा संघ)', 'value' => 'RASHTRIYA PRABHARI', 'sort_order' => 6],
            ['name' => 'संभाग प्रमुखा (महिला समिति)', 'value' => 'SANBHAG PRAMUKHA', 'sort_order' => 7],
            ['name' => 'उपाध्यक्ष/मंत्री', 'value' => 'UPADHYAKSH/MANTRI', 'sort_order' => 8],
            ['name' => 'कार्यसमिति सदस्य', 'value' => 'KARYASAMITI SADASYA', 'sort_order' => 9],
            ['name' => 'प्रवृत्ति संयोजिका / संयोजक/ संयोजन मण्डल सदस्य', 'value' => 'PRAVARTI SANYOJIKA/SANYOJAK/SANYOJAN MANDAL SADASYA', 'sort_order' => 10],
            ['name' => 'विशेष आमंत्रित', 'value' => 'VISESH AAMANTRIT', 'sort_order' => 11],
        ];

        foreach ($defaults as $row) {
            DB::table('posts')->insert([
                'name' => $row['name'],
                'value' => $row['value'],
                'sort_order' => $row['sort_order'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
