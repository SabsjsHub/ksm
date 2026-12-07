<?php

use App\Models\Event;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('home_live_badge')->nullable()->after('form_top_notice');
            $table->string('home_hero_title')->nullable()->after('home_live_badge');
            $table->text('home_hero_description')->nullable()->after('home_hero_title');
            $table->string('home_card1_label')->nullable()->after('home_hero_description');
            $table->string('home_card1_value')->nullable()->after('home_card1_label');
            $table->string('home_card2_label')->nullable()->after('home_card1_value');
            $table->string('home_card2_value')->nullable()->after('home_card2_label');
            $table->string('home_card3_label')->nullable()->after('home_card2_value');
            $table->string('home_card3_value')->nullable()->after('home_card3_label');
            $table->string('home_cta_text')->nullable()->after('home_card3_value');
            $table->string('home_cta_subtext')->nullable()->after('home_cta_text');

            $table->string('home_banner_1')->nullable()->after('home_cta_subtext');
            $table->string('home_banner_1_title')->nullable()->after('home_banner_1');
            $table->boolean('show_home_banner_1')->default(true)->after('home_banner_1_title');

            $table->string('home_banner_2')->nullable()->after('show_home_banner_1');
            $table->string('home_banner_2_heading')->nullable()->after('home_banner_2');
            $table->string('home_banner_2_badge')->nullable()->after('home_banner_2_heading');
            $table->boolean('show_home_banner_2')->default(true)->after('home_banner_2_badge');

            $table->string('home_banner_3')->nullable()->after('show_home_banner_2');
            $table->string('home_banner_3_heading')->nullable()->after('home_banner_3');
            $table->boolean('show_home_banner_3')->default(true)->after('home_banner_3_heading');

            $table->string('form_banner_image')->nullable()->after('show_home_banner_3');
            $table->boolean('show_form_banner')->default(true)->after('form_banner_image');
        });

        // Backfill existing events with current site defaults
        $defaults = Event::defaultTemplateAttributes();
        Event::query()->each(function (Event $event) use ($defaults) {
            $event->update([
                'home_live_badge' => $event->home_live_badge ?? $defaults['home_live_badge'],
                'home_hero_title' => $event->home_hero_title ?? ($event->title ?: $defaults['home_hero_title']),
                'home_hero_description' => $event->home_hero_description ?? $defaults['home_hero_description'],
                'home_card1_label' => $event->home_card1_label ?? $defaults['home_card1_label'],
                'home_card1_value' => $event->home_card1_value ?? ($event->location ?: $defaults['home_card1_value']),
                'home_card2_label' => $event->home_card2_label ?? $defaults['home_card2_label'],
                'home_card2_value' => $event->home_card2_value ?? ($event->display_date ?: $defaults['home_card2_value']),
                'home_card3_label' => $event->home_card3_label ?? $defaults['home_card3_label'],
                'home_card3_value' => $event->home_card3_value ?? $defaults['home_card3_value'],
                'home_cta_text' => $event->home_cta_text ?? $defaults['home_cta_text'],
                'home_cta_subtext' => $event->home_cta_subtext ?? $defaults['home_cta_subtext'],
                'home_banner_1' => $event->home_banner_1 ?? $defaults['home_banner_1'],
                'home_banner_1_title' => $event->home_banner_1_title ?? $defaults['home_banner_1_title'],
                'home_banner_2' => $event->home_banner_2 ?? $defaults['home_banner_2'],
                'home_banner_2_heading' => $event->home_banner_2_heading ?? $defaults['home_banner_2_heading'],
                'home_banner_2_badge' => $event->home_banner_2_badge ?? $defaults['home_banner_2_badge'],
                'home_banner_3' => $event->home_banner_3 ?? $defaults['home_banner_3'],
                'home_banner_3_heading' => $event->home_banner_3_heading ?? $defaults['home_banner_3_heading'],
                'form_banner_image' => $event->form_banner_image ?? $defaults['form_banner_image'],
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'home_live_badge',
                'home_hero_title',
                'home_hero_description',
                'home_card1_label',
                'home_card1_value',
                'home_card2_label',
                'home_card2_value',
                'home_card3_label',
                'home_card3_value',
                'home_cta_text',
                'home_cta_subtext',
                'home_banner_1',
                'home_banner_1_title',
                'show_home_banner_1',
                'home_banner_2',
                'home_banner_2_heading',
                'home_banner_2_badge',
                'show_home_banner_2',
                'home_banner_3',
                'home_banner_3_heading',
                'show_home_banner_3',
                'form_banner_image',
                'show_form_banner',
            ]);
        });
    }
};
