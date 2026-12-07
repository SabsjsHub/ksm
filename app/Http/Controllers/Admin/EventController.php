<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::withCount('forms')
            ->orderByDesc('is_active')
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->get();

        $legacyCount = Form::whereNull('event_id')->count();
        $totalRegistrations = Form::count();

        return view('admin.events.index', compact('events', 'legacyCount', 'totalRegistrations'));
    }

    public function create()
    {
        $defaults = Event::defaultTemplateAttributes();
        $hasExistingEvents = Event::count() > 0;
        $event = new Event([
            'is_active' => !$hasExistingEvents,
            'is_registration_open' => !$hasExistingEvents,
            'modal_title' => $defaults['modal_title'],
            'modal_greeting' => $defaults['modal_greeting'],
            'modal_poster_image' => $defaults['modal_poster_image'],
            'show_modal_poster' => true,
            'modal_schedule_heading' => $defaults['modal_schedule_heading'],
            'modal_schedule_badge' => 'अधिवेशन ' . date('Y'),
            'modal_schedule_days' => [
                [
                    'day_badge' => 'दिन 1',
                    'header_title' => '',
                    'header_style' => 'maroon',
                    'col_class' => 'col-12',
                    'sessions' => [
                        [
                            'title' => '',
                            'details' => '',
                            'accent' => 'danger',
                        ],
                    ],
                ],
            ],
            'modal_notice_text' => $defaults['modal_notice_text'],
            'modal_button_text' => $defaults['modal_button_text'],
            'home_live_badge' => $defaults['home_live_badge'],
            'home_hero_title' => $defaults['home_hero_title'],
            'home_hero_description' => $defaults['home_hero_description'],
            'home_card1_label' => $defaults['home_card1_label'],
            'home_card1_value' => $defaults['home_card1_value'],
            'home_card2_label' => $defaults['home_card2_label'],
            'home_card2_value' => $defaults['home_card2_value'],
            'home_card3_label' => $defaults['home_card3_label'],
            'home_card3_value' => $defaults['home_card3_value'],
            'home_cta_text' => $defaults['home_cta_text'],
            'home_cta_subtext' => $defaults['home_cta_subtext'],
            'home_banner_1' => $defaults['home_banner_1'],
            'home_banner_1_title' => $defaults['home_banner_1_title'],
            'show_home_banner_1' => true,
            'home_banner_2' => $defaults['home_banner_2'],
            'home_banner_2_heading' => $defaults['home_banner_2_heading'],
            'home_banner_2_badge' => $defaults['home_banner_2_badge'],
            'show_home_banner_2' => true,
            'home_banner_3' => $defaults['home_banner_3'],
            'home_banner_3_heading' => $defaults['home_banner_3_heading'],
            'show_home_banner_3' => true,
            'form_banner_image' => $defaults['form_banner_image'],
            'show_form_banner' => true,
        ]);

        return view('admin.events.form', [
            'event' => $event,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateEvent($request);
        $data = $this->prepareEventData($request, $validated);

        if ($data['is_registration_open']) {
            $data['is_active'] = true;
        }

        $event = DB::transaction(function () use ($data) {
            if ($data['is_registration_open']) {
                Event::query()->update([
                    'is_active' => false,
                    'is_registration_open' => false,
                ]);
            } elseif ($data['is_active']) {
                Event::query()->update([
                    'is_active' => false,
                    'is_registration_open' => false,
                ]);
            }

            return Event::create($data);
        });

        if ($event->is_active) {
            $this->syncRegistrationStatusFile($event->is_registration_open);
        }

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event "' . $event->title . '" created successfully!');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);

        return view('admin.events.form', [
            'event' => $event,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $validated = $this->validateEvent($request);
        $data = $this->prepareEventData($request, $validated, $event);

        if ($data['is_registration_open']) {
            $data['is_active'] = true;
        }

        DB::transaction(function () use ($event, $data) {
            if ($data['is_registration_open'] || $data['is_active']) {
                Event::where('id', '!=', $event->id)->update([
                    'is_active' => false,
                    'is_registration_open' => false,
                ]);
            }

            $event->update($data);
        });

        $fresh = $event->fresh();
        if ($fresh->is_active) {
            $this->syncRegistrationStatusFile($fresh->is_registration_open);
        }

        return redirect()
            ->route('admin.events.edit', $event->id)
            ->with('success', 'Event & modal details updated successfully!');
    }

    public function activate($id)
    {
        $event = Event::findOrFail($id);

        DB::transaction(function () use ($event) {
            Event::where('id', '!=', $event->id)->update([
                'is_active' => false,
                'is_registration_open' => false,
            ]);
            $event->update(['is_active' => true]);
        });

        $this->syncRegistrationStatusFile($event->fresh()->is_registration_open);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event "' . $event->title . '" is now the ACTIVE event!');
    }

    public function toggleRegistration($id)
    {
        $event = Event::findOrFail($id);
        $willOpen = !$event->is_registration_open;

        DB::transaction(function () use ($event, $willOpen) {
            if ($willOpen) {
                Event::where('id', '!=', $event->id)->update([
                    'is_registration_open' => false,
                    'is_active' => false,
                ]);
                $event->is_registration_open = true;
                $event->is_active = true;
                $event->save();
            } else {
                $event->is_registration_open = false;
                $event->save();
            }
        });

        if ($willOpen || $event->fresh()->is_active) {
            $this->syncRegistrationStatusFile($willOpen);
        }

        $msg = $willOpen
            ? 'Registration OPENED for "' . $event->title . '" (all other events automatically closed & this event set Active).'
            : 'Registration CLOSED for "' . $event->title . '".';

        return redirect()
            ->back()
            ->with('success', $msg);
    }

    public function destroy($id)
    {
        $event = Event::withCount('forms')->findOrFail($id);

        if ($event->forms_count > 0) {
            return redirect()
                ->route('admin.events.index')
                ->with('error', 'Cannot delete "' . $event->title . '" because it has ' . $event->forms_count . ' saved registration(s).');
        }

        $wasActive = $event->is_active;
        $event->delete();

        if ($wasActive) {
            $fallback = Event::latest('id')->first();
            if ($fallback) {
                $fallback->update(['is_active' => true]);
                $this->syncRegistrationStatusFile($fallback->is_registration_open);
            }
        }

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event deleted successfully.');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'display_date' => 'nullable|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reg_min_date' => 'required|date',
            'reg_max_date' => 'required|date|after_or_equal:reg_min_date',
            'modal_title' => 'nullable|string|max:255',
            'modal_subtitle' => 'nullable|string|max:255',
            'modal_greeting' => 'nullable|string|max:255',
            'modal_poster_image_file' => 'nullable|image|max:4096',
            'modal_poster_image_path' => 'nullable|string|max:255',
            'modal_schedule_heading' => 'nullable|string|max:255',
            'modal_schedule_badge' => 'nullable|string|max:255',
            'modal_extra_html' => 'nullable|string',
            'modal_notice_text' => 'nullable|string',
            'modal_button_text' => 'nullable|string|max:255',
            'form_top_notice' => 'nullable|string',
            'schedule_days' => 'nullable|array',
            'home_live_badge' => 'nullable|string|max:255',
            'home_hero_title' => 'nullable|string|max:255',
            'home_hero_description' => 'nullable|string',
            'home_card1_label' => 'nullable|string|max:255',
            'home_card1_value' => 'nullable|string|max:255',
            'home_card2_label' => 'nullable|string|max:255',
            'home_card2_value' => 'nullable|string|max:255',
            'home_card3_label' => 'nullable|string|max:255',
            'home_card3_value' => 'nullable|string|max:255',
            'home_cta_text' => 'nullable|string|max:255',
            'home_cta_subtext' => 'nullable|string|max:255',
            'home_banner_1_file' => 'nullable|image|max:4096',
            'home_banner_1_path' => 'nullable|string|max:255',
            'home_banner_1_title' => 'nullable|string|max:255',
            'home_banner_2_file' => 'nullable|image|max:4096',
            'home_banner_2_path' => 'nullable|string|max:255',
            'home_banner_2_heading' => 'nullable|string|max:255',
            'home_banner_2_badge' => 'nullable|string|max:255',
            'home_banner_3_file' => 'nullable|image|max:4096',
            'home_banner_3_path' => 'nullable|string|max:255',
            'home_banner_3_heading' => 'nullable|string|max:255',
            'form_banner_image_file' => 'nullable|image|max:4096',
            'form_banner_image_path' => 'nullable|string|max:255',
        ]);
    }

    private function resolveImageField(
        Request $request,
        string $fileInput,
        string $pathInput,
        string $removeInput,
        ?string $existingValue = null
    ): ?string {
        $path = $request->input($pathInput);
        if ($existingValue !== null && $path === null) {
            $path = $existingValue;
        }

        if ($request->boolean($removeInput)) {
            $path = null;
        }

        if ($request->hasFile($fileInput)) {
            $uploadDir = public_path('uploads/events');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $file = $request->file($fileInput);
            $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file->getClientOriginalName());
            $file->move($uploadDir, $filename);
            $path = 'uploads/events/' . $filename;
        }

        return $path ? trim($path) : null;
    }

    private function prepareEventData(Request $request, array $validated, ?Event $existing = null): array
    {
        $posterPath = $this->resolveImageField(
            $request,
            'modal_poster_image_file',
            'modal_poster_image_path',
            'remove_poster',
            $existing?->modal_poster_image
        );
        $homeBanner1 = $this->resolveImageField(
            $request,
            'home_banner_1_file',
            'home_banner_1_path',
            'remove_home_banner_1',
            $existing?->home_banner_1
        );
        $homeBanner2 = $this->resolveImageField(
            $request,
            'home_banner_2_file',
            'home_banner_2_path',
            'remove_home_banner_2',
            $existing?->home_banner_2
        );
        $homeBanner3 = $this->resolveImageField(
            $request,
            'home_banner_3_file',
            'home_banner_3_path',
            'remove_home_banner_3',
            $existing?->home_banner_3
        );
        $formBannerImage = $this->resolveImageField(
            $request,
            'form_banner_image_file',
            'form_banner_image_path',
            'remove_form_banner_image',
            $existing?->form_banner_image
        );

        $scheduleDays = $this->parseScheduleDays($request->input('schedule_days', []));

        return [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'location' => $validated['location'] ?? null,
            'display_date' => $validated['display_date'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reg_min_date' => $validated['reg_min_date'],
            'reg_max_date' => $validated['reg_max_date'],
            'is_active' => $request->boolean('is_active'),
            'is_registration_open' => $request->boolean('is_registration_open'),
            'modal_title' => $validated['modal_title'] ?? null,
            'modal_subtitle' => $validated['modal_subtitle'] ?? null,
            'modal_greeting' => $validated['modal_greeting'] ?? null,
            'modal_poster_image' => $posterPath,
            'show_modal_poster' => $request->boolean('show_modal_poster'),
            'modal_schedule_heading' => $validated['modal_schedule_heading'] ?? null,
            'modal_schedule_badge' => $validated['modal_schedule_badge'] ?? null,
            'modal_schedule_days' => $scheduleDays,
            'modal_extra_html' => $validated['modal_extra_html'] ?? null,
            'modal_notice_text' => $validated['modal_notice_text'] ?? null,
            'modal_button_text' => $validated['modal_button_text'] ?? null,
            'form_top_notice' => $validated['form_top_notice'] ?? null,
            'home_live_badge' => $validated['home_live_badge'] ?? null,
            'home_hero_title' => $validated['home_hero_title'] ?? null,
            'home_hero_description' => $validated['home_hero_description'] ?? null,
            'home_card1_label' => $validated['home_card1_label'] ?? null,
            'home_card1_value' => $validated['home_card1_value'] ?? null,
            'home_card2_label' => $validated['home_card2_label'] ?? null,
            'home_card2_value' => $validated['home_card2_value'] ?? null,
            'home_card3_label' => $validated['home_card3_label'] ?? null,
            'home_card3_value' => $validated['home_card3_value'] ?? null,
            'home_cta_text' => $validated['home_cta_text'] ?? null,
            'home_cta_subtext' => $validated['home_cta_subtext'] ?? null,
            'home_banner_1' => $homeBanner1,
            'home_banner_1_title' => $validated['home_banner_1_title'] ?? null,
            'show_home_banner_1' => $request->boolean('show_home_banner_1'),
            'home_banner_2' => $homeBanner2,
            'home_banner_2_heading' => $validated['home_banner_2_heading'] ?? null,
            'home_banner_2_badge' => $validated['home_banner_2_badge'] ?? null,
            'show_home_banner_2' => $request->boolean('show_home_banner_2'),
            'home_banner_3' => $homeBanner3,
            'home_banner_3_heading' => $validated['home_banner_3_heading'] ?? null,
            'show_home_banner_3' => $request->boolean('show_home_banner_3'),
            'form_banner_image' => $formBannerImage,
            'show_form_banner' => $request->boolean('show_form_banner'),
        ];
    }

    private function parseScheduleDays(array $rawDays): array
    {
        $allowedHeaders = ['maroon', 'dark', 'primary', 'success'];
        $allowedCols = ['col-12', 'col-md-6'];
        $allowedAccents = ['danger', 'warning', 'primary', 'dark', 'success', 'info'];

        $days = [];
        foreach ($rawDays as $day) {
            if (!is_array($day)) {
                continue;
            }

            $sessions = [];
            foreach (($day['sessions'] ?? []) as $session) {
                if (!is_array($session)) {
                    continue;
                }
                $title = trim((string) ($session['title'] ?? ''));
                $details = trim((string) ($session['details'] ?? ''));
                if ($title === '' && $details === '') {
                    continue;
                }
                $accent = in_array($session['accent'] ?? '', $allowedAccents, true)
                    ? $session['accent']
                    : 'danger';

                $sessions[] = [
                    'title' => $title,
                    'details' => $details,
                    'accent' => $accent,
                ];
            }

            $headerTitle = trim((string) ($day['header_title'] ?? ''));
            $dayBadge = trim((string) ($day['day_badge'] ?? ''));

            if ($headerTitle === '' && $dayBadge === '' && empty($sessions)) {
                continue;
            }

            $days[] = [
                'day_badge' => $dayBadge,
                'header_title' => $headerTitle,
                'header_style' => in_array($day['header_style'] ?? '', $allowedHeaders, true) ? $day['header_style'] : 'maroon',
                'col_class' => in_array($day['col_class'] ?? '', $allowedCols, true) ? $day['col_class'] : 'col-12',
                'sessions' => $sessions,
            ];
        }

        return $days;
    }

    private function syncRegistrationStatusFile(bool $isOpen): void
    {
        Storage::disk('local')->put('registration_status.txt', $isOpen ? 'open' : 'closed');
    }
}
