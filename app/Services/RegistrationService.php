<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Form;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RegistrationService
{
    /**
     * Create a registration record for either public self-registration or admin office calling.
     *
     * @return array{ok: bool, status: int, message: string, data?: Form}
     */
    public function submit(Request $request, bool $isOfficeCalling = false, ?User $staffUser = null): array
    {
        if ($request->post === 'OTHER' && $request->filled('other_post_text')) {
            $request->merge(['post' => $request->other_post_text]);
        }

        $targetEvent = $request->filled('event_id')
            ? Event::find($request->event_id)
            : Event::getActiveEvent();

        $status = Storage::disk('local')->get('registration_status.txt') ?? 'open';
        if ($status === 'closed' || !$targetEvent || !$targetEvent->is_active || !$targetEvent->is_registration_open) {
            return [
                'ok' => false,
                'status' => 403,
                'message' => 'Registration is currently closed for this event.',
            ];
        }

        $eventId = $targetEvent->id;
        $filledBy = $isOfficeCalling ? 'OFFICE_STAFF' : 'SELF';

        $attendanceStatus = $request->input('attendance_status');
        if (!$attendanceStatus) {
            $attendanceStatus = $request->boolean('is_coming') ? 'COMING' : 'NOT_COMING';
        }
        if (!$isOfficeCalling && $attendanceStatus === 'CALL_NOT_RECEIVED') {
            $attendanceStatus = 'NOT_SURE';
        }

        $request->merge([
            'filled_by' => $filledBy,
            'attendance_status' => $attendanceStatus,
            'is_coming' => $attendanceStatus === 'COMING' ? 1 : 0,
        ]);

        $allowedDepartments = $staffUser ? $staffUser->getAllowedDepartments() : array_keys(User::ALL_DEPARTMENTS);

        $departmentRules = [
            $attendanceStatus === 'CALL_NOT_RECEIVED' ? 'nullable' : 'required',
            'string',
            'max:255',
        ];
        if ($staffUser && !$staffUser->hasAllDepartments()) {
            $departmentRules[] = Rule::in($allowedDepartments);
        }

        $accompanyingCount = $attendanceStatus === 'COMING'
            ? max(0, (int) $request->input('accompanying_count', 0))
            : 0;

        $rules = [
            'event_id' => 'nullable|exists:events,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|digits:10',
            'mid' => 'nullable|string|max:255',
            'aadhar_number' => [
                'nullable',
                'digits:12',
                Rule::unique('forms', 'aadhar_number')->where(function ($query) use ($eventId) {
                    return $eventId
                        ? $query->where('event_id', $eventId)
                        : $query->whereNull('event_id');
                }),
            ],
            'department' => $departmentRules,
            'is_coming' => 'required|boolean',
            'accompanying_count' => 'nullable|integer|min:0|max:50',
            'attendance_status' => 'required|in:COMING,NOT_COMING,NOT_SURE,CALL_NOT_RECEIVED',
            'non_attendance_reason' => 'required_unless:attendance_status,COMING|nullable|string|max:1000',
            'train_number' => 'nullable|string|max:50',
            'remarks' => 'nullable|string|max:1000',
        ];

        if ($accompanyingCount > 0) {
            $rules['accompanying_members'] = 'required|array|size:' . $accompanyingCount;
            $rules['accompanying_members.*.name'] = 'required|string|max:255';
            $rules['accompanying_members.*.phone'] = 'nullable|digits:10';
        }

        $request->validate($rules);

        $this->validateUniquePhonesInEvent(
            $eventId,
            (string) $request->input('phone'),
            $accompanyingCount > 0 ? $request->input('accompanying_members', []) : []
        );

        $accompanyingMembers = null;
        if ($accompanyingCount > 0) {
            $rawMembers = $request->input('accompanying_members', []);
            $accompanyingMembers = [];
            foreach ($rawMembers as $member) {
                $accompanyingMembers[] = [
                    'name' => trim((string) ($member['name'] ?? '')),
                    'phone' => !empty($member['phone']) ? trim((string) $member['phone']) : null,
                ];
            }
        }

        $payload = $request->all();
        $payload['event_id'] = $eventId;
        $payload['filled_by'] = $filledBy;
        $payload['caller_name'] = $isOfficeCalling ? ($staffUser?->name ?? $request->input('caller_name')) : null;
        $payload['created_by_user_id'] = $isOfficeCalling ? $staffUser?->id : null;
        $payload['attendance_status'] = $attendanceStatus;
        $payload['is_coming'] = $attendanceStatus === 'COMING' ? 1 : 0;
        $payload['accompanying_count'] = $accompanyingCount;
        $payload['accompanying_members'] = $accompanyingMembers;
        $payload['non_attendance_reason'] = $attendanceStatus === 'COMING' ? null : $request->input('non_attendance_reason');

        if ($attendanceStatus !== 'COMING') {
            $payload['stay_arrangement'] = null;
            $payload['travel_type'] = null;
            $payload['train_number'] = null;
            $payload['return_train_number'] = null;
            $payload['check_in_date'] = null;
            $payload['check_in_time'] = null;
            $payload['check_out_date'] = null;
            $payload['check_out_time'] = null;
        }

        $form = Form::create($payload);

        if ($attendanceStatus === 'COMING' || $filledBy === 'SELF') {
            $customBookingId = 100 + $form->id;
            $date = now()->format('d-m-Y');
            $message = "JJ, JGR Booking ID: $customBookingId  Date: $date Your registration has been successfully completed. SABSJS";
            $this->sendSms($form->phone, $message);
        }

        return [
            'ok' => true,
            'status' => 201,
            'message' => $isOfficeCalling
                ? 'Office calling record saved successfully!'
                : 'Form submitted successfully!',
            'data' => $form,
        ];
    }

    /**
     * Find which of the given 10-digit phone numbers already exist in the given event
     * (checking both main `phone` column and `accompanying_members` JSON list).
     *
     * @return array<int, string>
     */
    public function findDuplicatePhonesInEvent(?int $eventId, array $phones, ?int $excludeFormId = null): array
    {
        $cleanPhones = array_values(array_unique(array_filter(array_map(
            fn ($p) => trim((string) $p),
            $phones
        ))));

        if (empty($cleanPhones)) {
            return [];
        }

        $baseQuery = Form::query();
        if ($eventId) {
            $baseQuery->where('event_id', $eventId);
        } else {
            $baseQuery->whereNull('event_id');
        }
        if ($excludeFormId) {
            $baseQuery->where('id', '!=', $excludeFormId);
        }

        $existingMain = (clone $baseQuery)
            ->whereIn('phone', $cleanPhones)
            ->pluck('phone')
            ->all();

        $existingCompanion = [];
        $formsWithCompanions = (clone $baseQuery)
            ->where('accompanying_count', '>', 0)
            ->whereNotNull('accompanying_members')
            ->get(['accompanying_members']);

        foreach ($formsWithCompanions as $row) {
            foreach (($row->accompanying_members ?? []) as $member) {
                $mPhone = trim((string) ($member['phone'] ?? ''));
                if ($mPhone !== '' && in_array($mPhone, $cleanPhones, true)) {
                    $existingCompanion[] = $mPhone;
                }
            }
        }

        return array_values(array_unique(array_merge($existingMain, $existingCompanion)));
    }

    public function findMatchingFormByPhoneInEvent(?int $eventId, string $phone): ?Form
    {
        $phone = trim($phone);
        if ($phone === '') {
            return null;
        }

        $baseQuery = Form::query();
        if ($eventId) {
            $baseQuery->where('event_id', $eventId);
        } else {
            $baseQuery->whereNull('event_id');
        }

        $direct = (clone $baseQuery)->where('phone', $phone)->first();
        if ($direct) {
            return $direct;
        }

        $withCompanions = (clone $baseQuery)
            ->where('accompanying_count', '>', 0)
            ->whereNotNull('accompanying_members')
            ->get();

        foreach ($withCompanions as $row) {
            foreach (($row->accompanying_members ?? []) as $member) {
                if (trim((string) ($member['phone'] ?? '')) === $phone) {
                    return $row;
                }
            }
        }

        return null;
    }

    public function validateUniquePhonesInEvent(?int $eventId, string $mainPhone, array $accompanyingMembers, ?int $excludeFormId = null): void
    {
        $mainPhone = trim($mainPhone);
        $errors = [];
        $seenInRequest = [$mainPhone => 'main'];
        $phonesToCheck = [$mainPhone];

        foreach ($accompanyingMembers as $idx => $member) {
            $compPhone = trim((string) ($member['phone'] ?? ''));
            if ($compPhone === '') {
                continue;
            }

            if (isset($seenInRequest[$compPhone])) {
                $num = $idx + 1;
                $errors["accompanying_members.{$idx}.phone"] = [
                    "सदस्य {$num} का मोबाइल नंबर ({$compPhone}) पहले ही इसी फॉर्म में दर्ज किया जा चुका है।",
                ];
                continue;
            }

            $seenInRequest[$compPhone] = "companion_{$idx}";
            $phonesToCheck[] = $compPhone;
        }

        $existingInEvent = $this->findDuplicatePhonesInEvent($eventId, $phonesToCheck, $excludeFormId);

        if (in_array($mainPhone, $existingInEvent, true)) {
            $errors['phone'] = [
                "मोबाइल नंबर {$mainPhone} इस इवेंट में पहले से पंजीकृत है! कृपया डुप्लीकेट एंट्री न करें।",
            ];
        }

        foreach ($accompanyingMembers as $idx => $member) {
            $compPhone = trim((string) ($member['phone'] ?? ''));
            if ($compPhone !== '' && in_array($compPhone, $existingInEvent, true)) {
                $num = $idx + 1;
                $errors["accompanying_members.{$idx}.phone"] = [
                    "सदस्य {$num} का मोबाइल नंबर ({$compPhone}) इस इवेंट में पहले से पंजीकृत है!",
                ];
            }
        }

        if (!empty($errors)) {
            throw \Illuminate\Validation\ValidationException::withMessages($errors);
        }
    }

    public function sendSms($number, $message, $dlttempid = 1007932841660700100)
    {
        $params = [
            'user' => 'JainSangh',
            'password' => 'Jain@12',
            'senderid' => 'ABSJHO',
            'channel' => 'trans',
            'DCS' => '0',
            'flashsms' => '0',
            'number' => $number,
            'text' => $message,
            'route' => '4',
            'PEID' => '1001071123690830532',
            'DLTTemplateId' => $dlttempid,
        ];

        $url = 'http://www.bulksms.saakshisoftware.in/api/mt/SendSMS?' . http_build_query($params);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }
}
