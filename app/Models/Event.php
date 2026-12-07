<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'title',
        'subtitle',
        'location',
        'display_date',
        'start_date',
        'end_date',
        'reg_min_date',
        'reg_max_date',
        'is_active',
        'is_registration_open',
        'modal_title',
        'modal_subtitle',
        'modal_greeting',
        'modal_poster_image',
        'show_modal_poster',
        'modal_schedule_heading',
        'modal_schedule_badge',
        'modal_schedule_days',
        'modal_extra_html',
        'modal_notice_text',
        'modal_button_text',
        'form_top_notice',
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
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'reg_min_date' => 'date',
        'reg_max_date' => 'date',
        'is_active' => 'boolean',
        'is_registration_open' => 'boolean',
        'show_modal_poster' => 'boolean',
        'show_home_banner_1' => 'boolean',
        'show_home_banner_2' => 'boolean',
        'show_home_banner_3' => 'boolean',
        'show_form_banner' => 'boolean',
        'modal_schedule_days' => 'array',
    ];

    public function forms()
    {
        return $this->hasMany(Form::class, 'event_id');
    }

    /**
     * Get the currently active event for registration and home display.
     */
    public static function getActiveEvent(): ?self
    {
        return static::where('is_active', true)->latest('id')->first()
            ?? static::latest('id')->first();
    }

    /**
     * Default schedule structure matching the existing event modal layout.
     */
    public static function defaultScheduleDays(): array
    {
        return [
            [
                'day_badge' => 'दिन 1',
                'header_title' => '📅 11 अक्टूबर 2026 (रविवार) - कार्यसमिति बैठकें एवं आम सभा',
                'header_style' => 'maroon',
                'col_class' => 'col-12',
                'sessions' => [
                    [
                        'title' => '🚩 श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ (कार्यसमिति बैठक):',
                        'details' => "• कार्यसमिति बैठक सत्र - 1: सुबह 11:55 बजे से\n• कार्यसमिति बैठक सत्र - 2: शाम 07:30 बजे से",
                        'accent' => 'danger',
                    ],
                    [
                        'title' => '🌸 श्री अ.भा. साधुमार्गी जैन महिला समिति:',
                        'details' => "• कार्यसमिति बैठक: सुबह 11:55 बजे से\n• आम सभा: शाम 07:30 बजे से",
                        'accent' => 'warning',
                    ],
                    [
                        'title' => '⚡ श्री अ.भा. साधुमार्गी जैन समता युवा संघ:',
                        'details' => "• कार्यसमिति बैठक: सुबह 11:55 बजे से\n• आम सभा: शाम 07:30 बजे से",
                        'accent' => 'primary',
                    ],
                ],
            ],
            [
                'day_badge' => 'दिन 2',
                'header_title' => '📅 12 अक्टूबर 2026 (सोमवार)',
                'header_style' => 'dark',
                'col_class' => 'col-md-6',
                'sessions' => [
                    [
                        'title' => '🏛️ वार्षिक अधिवेशन (सत्र - 1):',
                        'details' => 'सुबह 11:55 बजे से',
                        'accent' => 'dark',
                    ],
                    [
                        'title' => '🤝 संयुक्त आम सभा:',
                        'details' => 'शाम 07:30 बजे से',
                        'accent' => 'success',
                    ],
                ],
            ],
            [
                'day_badge' => 'दिन 3',
                'header_title' => '📅 13 अक्टूबर 2026 (मंगलवार)',
                'header_style' => 'dark',
                'col_class' => 'col-md-6',
                'sessions' => [
                    [
                        'title' => '🏁 वार्षिक अधिवेशन (समापन सत्र / सत्र - 2):',
                        'details' => 'सुबह 11:55 बजे से',
                        'accent' => 'danger',
                    ],
                ],
            ],
        ];
    }

    /**
     * Default values for creating a new event or fallback rendering.
     */
    public static function defaultTemplateAttributes(): array
    {
        return [
            'title' => 'कार्यसमिति बैठक (सत्र 2025-2027)',
            'subtitle' => 'सत्र 2025-2027',
            'location' => 'बीकानेर (राजस्थान)',
            'display_date' => '11 - 13 अक्टूबर 2026',
            'start_date' => '2026-10-11',
            'end_date' => '2026-10-13',
            'reg_min_date' => '2026-10-10',
            'reg_max_date' => '2026-10-13',
            'is_active' => true,
            'is_registration_open' => true,
            'modal_title' => '📌 विशेष सूचना एवं कार्यक्रम विवरण',
            'modal_subtitle' => '📍 स्थान: बीकानेर (राजस्थान) | सत्र 2025-2027',
            'modal_greeting' => '🙏 जय गुरु नाना | जय गुरु राम 🙏',
            'modal_poster_image' => 'images/ksm2.png',
            'show_modal_poster' => true,
            'modal_schedule_heading' => '🗓️ कार्यक्रम विवरण (Schedule & Sessions)',
            'modal_schedule_badge' => 'अधिवेशन 2026',
            'modal_schedule_days' => static::defaultScheduleDays(),
            'modal_extra_html' => null,
            'modal_notice_text' => 'कृपया अपने आगमन एवं प्रस्थान की सटीक जानकारी फॉर्म में दर्ज करें ताकि आवास-निवास की समुचित व्यवस्था की जा सके।',
            'modal_button_text' => '✍️ पंजीकरण फॉर्म भरें / Proceed to Form',
            'form_top_notice' => null,
            'home_live_badge' => 'ऑनलाइन पंजीकरण प्रारंभ • 📍 बीकानेर (राजस्थान) • 📅 11-13 अक्टूबर 2026',
            'home_hero_title' => 'कार्यसमिति बैठक (सत्र 2025-2027)',
            'home_hero_description' => 'श्री अखिल भारतवर्षीय साधुमार्गी जैन संघ द्वारा बीकानेर में आयोजित कार्यसमिति बैठक एवं अधिवेशन में भाग लेने हेतु सभी आमंत्रित प्रतिनिधि कृपया अपना ऑनलाइन पंजीकरण पूर्ण करें।',
            'home_card1_label' => 'आयोजन स्थल',
            'home_card1_value' => 'बीकानेर (राजस्थान)',
            'home_card2_label' => 'आयोजन तिथि',
            'home_card2_value' => '11 - 13 अक्टूबर 2026',
            'home_card3_label' => 'डिजिटल प्रक्रिया',
            'home_card3_value' => 'त्वरित फॉर्म & पुष्टि',
            'home_cta_text' => 'पंजीकरण करें',
            'home_cta_subtext' => '🔒 अधिकृत साधुमार्गी ऑनलाइन पंजीकरण',
            'home_banner_1' => 'images/ksm1.png',
            'home_banner_1_title' => 'संघ समर्पणा महोत्सव एवं वार्षिक अधिवेशन',
            'show_home_banner_1' => true,
            'home_banner_2' => 'images/ksm2.png',
            'home_banner_2_heading' => 'विशेष सूचना एवं कार्यक्रम विवरण',
            'home_banner_2_badge' => 'महत्वपूर्ण',
            'show_home_banner_2' => true,
            'home_banner_3' => 'images/ksm3.png',
            'home_banner_3_heading' => 'आयोजक एवं निवेदक',
            'show_home_banner_3' => true,
            'form_banner_image' => 'images/ksm1.png',
            'show_form_banner' => true,
        ];
    }
}
