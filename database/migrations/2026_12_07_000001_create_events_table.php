<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('location')->nullable();
            $table->string('display_date')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->date('reg_min_date');
            $table->date('reg_max_date');
            $table->boolean('is_active')->default(false);
            $table->boolean('is_registration_open')->default(true);

            // Admin-editable popup modal details on /form
            $table->string('modal_title')->nullable();
            $table->string('modal_subtitle')->nullable();
            $table->string('modal_greeting')->nullable();
            $table->string('modal_poster_image')->nullable();
            $table->boolean('show_modal_poster')->default(true);
            $table->string('modal_schedule_heading')->nullable();
            $table->string('modal_schedule_badge')->nullable();
            $table->longText('modal_schedule_days')->nullable();
            $table->longText('modal_extra_html')->nullable();
            $table->text('modal_notice_text')->nullable();
            $table->string('modal_button_text')->nullable();

            // Optional top notice text on registration form
            $table->text('form_top_notice')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
