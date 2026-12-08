<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\Event;
use App\Models\Post;
use App\Models\User;
use App\Services\RegistrationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Exception;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FormsExport;
use Maatwebsite\Excel\Excel as ExcelFormat;
use App\Models\Hotel;
use App\Models\RoomCategory;
use App\Models\HotelDetails;
use App\Models\BookedRoom;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class FormController extends Controller 
{


public function showBookings()
    {
        // Assuming you're fetching bookings and hotel details
        $bookings = Form::paginate(10);
    
        // For each booking, fetch hotel details
        $hotels = HotelDetails::all();
    
        return view('admin.forms', compact('bookings', 'hotels'));
    }





   
public function index(Request $request)
{
    $authUser = Auth::user();
    $activeEvent = Event::getActiveEvent();
    $isSuperAdmin = $authUser ? $authUser->isSuperAdmin() : false;
    $query = Form::with(['cityName', 'stateName', 'aanchalName', 'event']);

    if ($authUser && !$authUser->hasAllDepartments()) {
        $query->whereIn('department', $authUser->getAllowedDepartments());
    }

    // Non-super-admins can ONLY view the current active event's registrations
    if (!$isSuperAdmin) {
        if ($activeEvent) {
            $query->where('event_id', $activeEvent->id);
        } else {
            $query->whereRaw('1 = 0');
        }
    } else {
        // Super Admin can filter across all events and legacy data
        if ($request->input('event_id') === 'legacy') {
            $query->whereNull('event_id');
        } elseif ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
    }
    
    // Filter by Name
    if ($request->filled('name')) {
        $query->where('name', 'like', '%' . $request->name . '%');
    }
    
    // Filter by Phone
    if ($request->filled('phone')) {
        $query->where('phone', 'like', '%' . $request->phone . '%');
    }
    
    
    // Filter by Department
    if ($request->filled('department')) {
        $query->where('department', $request->department);
    }
    
    // Filter by Post
    if ($request->filled('post')) {
        $query->where('post', $request->post);
    }
    
    // Filter by Coming Status
    if ($request->filled('is_coming')) {
        $query->where('is_coming', $request->is_coming);
    }

    // Filter by Filled By (Self vs Office Calling Staff)
    if ($request->filled('filled_by')) {
        if ($request->filled_by === 'SELF') {
            $query->where(function ($q) {
                $q->where('filled_by', 'SELF')->orWhereNull('filled_by');
            });
        } else {
            $query->where('filled_by', $request->filled_by);
        }
    }

    // Filter by Attendance / Call Status
    if ($request->filled('attendance_status')) {
        $statusFilter = $request->attendance_status;
        if ($statusFilter === 'COMING') {
            $query->where(function ($q) {
                $q->where('attendance_status', 'COMING')
                  ->orWhere(function ($sub) {
                      $sub->whereNull('attendance_status')->where('is_coming', 1);
                  });
            });
        } elseif ($statusFilter === 'NOT_COMING') {
            $query->where(function ($q) {
                $q->where('attendance_status', 'NOT_COMING')
                  ->orWhere(function ($sub) {
                      $sub->whereNull('attendance_status')->where('is_coming', 0);
                  });
            });
        } else {
            $query->where('attendance_status', $statusFilter);
        }
    }
    
    // Filter by Called (Already Registered) Flag
    if ($request->filled('called_already_registered')) {
        if ($request->called_already_registered === '1') {
            $query->where('called_already_registered', true);
        } elseif ($request->called_already_registered === '0') {
            $query->where(function ($q) {
                $q->where('called_already_registered', false)->orWhereNull('called_already_registered');
            });
        }
    }

    // Filter by Accommodation
    if ($request->filled('accommodation')) {
        $query->where('stay_arrangement', $request->accommodation);
    }
    
    // Filter by Check-in Date
    if ($request->filled('check_in_date')) {
        $query->whereDate('check_in_date', '>=', $request->check_in_date);
    }
    
    // Filter by Check-out Date
    if ($request->filled('check_out_date')) {
        $query->whereDate('check_out_date', '<=', $request->check_out_date);
    }
    
    $forms = $query->orderByDesc('id')->paginate(7)->appends($request->all());
    $events = $isSuperAdmin
        ? Event::orderByDesc('is_active')->orderByDesc('start_date')->orderByDesc('id')->get()
        : ($activeEvent ? collect([$activeEvent]) : collect());
    $legacyCount = $isSuperAdmin ? Form::whereNull('event_id')->count() : 0;
    $allowedDepartments = $authUser ? $authUser->getAllowedDepartments() : array_keys(User::ALL_DEPARTMENTS);
    $posts = Post::orderBy('sort_order')->orderBy('id')->get();
    
    $authUser = Auth::user();
    $canEditForms = $authUser ? !$authUser->isReportViewer() : false;

    return view('admin.forms', compact('forms', 'events', 'legacyCount', 'allowedDepartments', 'posts', 'isSuperAdmin', 'activeEvent', 'canEditForms'));
}



    // ✅ Show form for editing
    public function edit(Request $request, $id) 
    {
        $form = Form::with('event')->findOrFail($id);
        $user = Auth::user();
        if ($user && !$user->canEditForm($form)) {
            abort(403, 'Access denied: you do not have permission to edit this registration.');
        }

        $posts = Post::activeOrdered();
        $allowedDepartments = $user ? $user->getAllowedDepartments() : array_keys(User::ALL_DEPARTMENTS);
        $fromCalling = $request->boolean('from_calling');
        $event = $form->event ?? Event::getActiveEvent();

        return view('admin.edit_form', compact('form', 'posts', 'allowedDepartments', 'fromCalling', 'event'));
    }

    
    
    // ✅ Store new form data (AJAX Supported)


public function store(Request $request, RegistrationService $registrationService)
{
    try {
        $result = $registrationService->submit($request, false, null);

        return response()->json([
            'message' => $result['message'],
            'data' => $result['data'] ?? null,
        ], $result['status']);
    } catch (ValidationException $ve) {
        $errorPayload = [
            'message' => collect($ve->errors())->flatten()->first() ?: 'Validation failed.',
            'errors' => $ve->errors(),
        ];

        if (array_key_exists('phone', $ve->errors())) {
            $eventId = $request->filled('event_id')
                ? (int) $request->input('event_id')
                : Event::getActiveEvent()?->id;
            $phone = trim((string) $request->input('phone', ''));
            $match = $phone !== '' ? $registrationService->findMatchingFormByPhoneInEvent($eventId, $phone) : null;
            if ($match) {
                $errorPayload['already_registered_info'] = $this->buildPublicRegistrationSummary($match, $phone);
            }
        }

        return response()->json($errorPayload, 422);
    } catch (Exception $e) {
        Log::error('Form Submission Error: ' . $e->getMessage());

        return response()->json([
            'message' => 'Something went wrong!',
        ], 500);
    }
}




    public function checkDuplicate(Request $request)
{
    $eventId = $request->filled('event_id')
        ? $request->event_id
        : Event::getActiveEvent()?->id;

    $query = Form::where('aadhar_number', $request->aadhar_number);
    if ($eventId) {
        $query->where('event_id', $eventId);
    } else {
        $query->whereNull('event_id');
    }

    $exists = $query->exists();

    return response()->json(['exists' => $exists]);
}

    public function checkDuplicatePhone(Request $request, RegistrationService $registrationService)
    {
        $phone = trim((string) $request->input('phone', ''));
        if (strlen($phone) !== 10 || !ctype_digit($phone)) {
            return response()->json(['exists' => false]);
        }

        $eventId = $request->filled('event_id')
            ? (int) $request->input('event_id')
            : Event::getActiveEvent()?->id;

        $excludeFormId = null;
        if (Auth::check() && $request->filled('exclude_form_id')) {
            $candidateForm = Form::find((int) $request->input('exclude_form_id'));
            if ($candidateForm && Auth::user()->canEditForm($candidateForm)) {
                $excludeFormId = $candidateForm->id;
            }
        }

        $dups = $registrationService->findDuplicatePhonesInEvent($eventId, [$phone], $excludeFormId);
        $exists = in_array($phone, $dups, true);

        $response = [
            'exists' => $exists,
            'message' => $exists
                ? "मोबाइल नंबर {$phone} इस इवेंट में पहले से पंजीकृत है!"
                : null,
        ];

        if ($exists) {
            $match = $registrationService->findMatchingFormByPhoneInEvent($eventId, $phone);
            if ($match) {
                $response['already_registered_info'] = $this->buildPublicRegistrationSummary($match, $phone);
                if (($match->filled_by ?? 'SELF') === 'OFFICE_STAFF') {
                    $response['message'] = "मोबाइल नंबर {$phone} की एंट्री कार्यालय द्वारा कॉलिंग के माध्यम से पहले ही की जा चुकी है!";
                }

                // Only expose admin edit link/summary to authenticated staff who can edit
                if (Auth::check() && Auth::user()->canEditForm($match)) {
                    $response['existing_form_id'] = $match->id;
                    $response['edit_url'] = route('forms.edit', ['id' => $match->id, 'from_calling' => 1]);
                    $response['existing_summary'] = [
                        'id' => $match->id,
                        'name' => $match->name,
                        'phone' => $match->phone,
                        'department' => $match->department,
                        'attendance_status' => $match->resolvedAttendanceStatus(),
                        'filled_by' => $match->filled_by ?? 'SELF',
                        'called_already_registered' => (bool) $match->called_already_registered,
                        'already_registered_called_by' => $match->already_registered_called_by,
                    ];
                }
            }
        }

        return response()->json($response);
    }

    /**
     * Build a safe, non-sensitive summary of an existing registration for on-screen display.
     */
    private function buildPublicRegistrationSummary(Form $match, string $searchedPhone = ''): array
    {
        $status = $match->resolvedAttendanceStatus();
        $statusLabels = [
            'COMING' => 'हाँ, आ रहे हैं (Coming)',
            'NOT_COMING' => 'नहीं आ रहे हैं (Not Coming)',
            'NOT_SURE' => 'निश्चित नहीं है (Not Sure)',
            'CALL_NOT_RECEIVED' => 'कॉल रिसीव नहीं हुआ (Call Not Received)',
        ];

        $isOfficeEntry = ($match->filled_by ?? 'SELF') === 'OFFICE_STAFF';
        $departmentLabel = $match->department
            ? (User::ALL_DEPARTMENTS[$match->department] ?? $match->department)
            : null;

        return [
            'filled_by' => $match->filled_by ?? 'SELF',
            'is_office_entry' => $isOfficeEntry,
            'matched_as' => ($searchedPhone !== '' && $match->phone !== $searchedPhone) ? 'companion' : 'main',
            'headline' => $isOfficeEntry
                ? 'कार्यालय कॉलिंग द्वारा आपकी एंट्री पहले से हो चुकी है!'
                : 'आपकी एंट्री इस इवेंट में पहले से हो चुकी है!',
            'edit_notice' => 'यदि विवरण में कोई बदलाव (Edit) करना है, तो एडिट करने के लिए कार्यालय पर संपर्क करें।',
            'name' => $match->name,
            'father_name' => $match->father_name,
            'phone' => $match->phone,
            'mid' => $match->mid,
            'department' => $departmentLabel,
            'post' => $match->post,
            'attendance_status' => $status,
            'attendance_label' => $statusLabels[$status] ?? $status,
            'non_attendance_reason' => $match->non_attendance_reason,
            'stay_arrangement' => $match->stay_arrangement,
            'travel_type' => $match->travel_type,
            'train_number' => $match->train_number,
            'return_train_number' => $match->return_train_number,
            'check_in_date' => $match->check_in_date ? \Carbon\Carbon::parse($match->check_in_date)->format('d-m-Y') : null,
            'check_out_date' => $match->check_out_date ? \Carbon\Carbon::parse($match->check_out_date)->format('d-m-Y') : null,
            'accompanying_count' => (int) ($match->accompanying_count ?? 0),
            'accompanying_summary' => ((int) ($match->accompanying_count ?? 0)) > 0 ? $match->accompanyingSummary() : null,
            'remarks' => $match->remarks,
            'registered_at' => $match->created_at ? $match->created_at->format('d M Y, h:i A') : null,
        ];
    }

    
public function update(Request $request, $id, RegistrationService $registrationService) 
{
    $form = Form::findOrFail($id);
    $user = Auth::user();
    if ($user && !$user->canEditForm($form)) {
        abort(403, 'Access denied: you do not have permission to edit this registration.');
    }

    if ($request->post === 'OTHER' && $request->filled('other_post_text')) {
        $request->merge(['post' => $request->other_post_text]);
    }

    $attendanceStatus = $request->input('attendance_status');
    if (!$attendanceStatus) {
        $attendanceStatus = $request->boolean('is_coming') ? 'COMING' : 'NOT_COMING';
    }
    $isComing = $attendanceStatus === 'COMING' ? 1 : 0;

    $allowedDepartments = $user ? $user->getAllowedDepartments() : array_keys(User::ALL_DEPARTMENTS);
    $departmentRules = [
        $attendanceStatus === 'CALL_NOT_RECEIVED' ? 'nullable' : 'required',
        'string',
        'max:255',
    ];
    if ($user && !$user->hasAllDepartments()) {
        $departmentRules[] = Rule::in($allowedDepartments);
    }

    $accompanyingCount = $attendanceStatus === 'COMING'
        ? max(0, (int) $request->input('accompanying_count', 0))
        : 0;

    $rules = [
        'name' => 'required|string|max:255',
        'father_name' => 'nullable|string|max:255',
        'phone' => 'required|digits:10',
        'mid' => 'nullable|string|max:255',
        'aadhar_number' => [
            'nullable',
            'digits:12',
            Rule::unique('forms', 'aadhar_number')
                ->where(fn ($q) => $form->event_id ? $q->where('event_id', $form->event_id) : $q->whereNull('event_id'))
                ->ignore($form->id),
        ],
        'department' => $departmentRules,
        'post' => ($attendanceStatus === 'CALL_NOT_RECEIVED' ? 'nullable' : 'required') . '|string|max:255',
        'attendance_status' => 'required|in:COMING,NOT_COMING,NOT_SURE,CALL_NOT_RECEIVED',
        'non_attendance_reason' => 'required_unless:attendance_status,COMING|nullable|string|max:1000',
        'stay_arrangement' => 'nullable|string|max:255',
        'travel_type' => 'nullable|string|max:50',
        'train_number' => 'nullable|string|max:50',
        'return_train_number' => 'nullable|string|max:50',
        'check_in_date' => 'nullable|date',
        'check_in_time' => 'nullable',
        'check_out_date' => 'nullable|date',
        'check_out_time' => 'nullable',
        'remarks' => 'nullable|string|max:1000',
        'accompanying_count' => 'nullable|integer|min:0|max:50',
        'already_registered_call_note' => 'nullable|string|max:1000',
    ];

    if ($accompanyingCount > 0) {
        $rules['accompanying_members'] = 'required|array|size:' . $accompanyingCount;
        $rules['accompanying_members.*.name'] = 'required|string|max:255';
        $rules['accompanying_members.*.phone'] = 'nullable|digits:10';
    }

    $request->validate($rules);

    $registrationService->validateUniquePhonesInEvent(
        $form->event_id,
        (string) $request->input('phone'),
        $accompanyingCount > 0 ? $request->input('accompanying_members', []) : [],
        $form->id
    );

    $accompanyingMembers = null;
    if ($accompanyingCount > 0) {
        $accompanyingMembers = [];
        foreach ($request->input('accompanying_members', []) as $member) {
            $accompanyingMembers[] = [
                'name' => trim((string) ($member['name'] ?? '')),
                'phone' => !empty($member['phone']) ? trim((string) $member['phone']) : null,
            ];
        }
    }

    $updateData = [
        'name' => $request->input('name'),
        'father_name' => $request->input('father_name'),
        'phone' => $request->input('phone'),
        'mid' => $request->input('mid'),
        'aadhar_number' => $request->input('aadhar_number'),
        'department' => $request->input('department'),
        'post' => $request->input('post'),
        'attendance_status' => $attendanceStatus,
        'is_coming' => $isComing,
        'non_attendance_reason' => $attendanceStatus === 'COMING' ? null : $request->input('non_attendance_reason'),
        'accompanying_count' => $accompanyingCount,
        'accompanying_members' => $accompanyingMembers,
        'remarks' => $request->input('remarks'),
    ];

    if ($isComing === 1) {
        $updateData['stay_arrangement'] = $request->input('stay_arrangement');
        if ($request->input('stay_arrangement') === 'SANGH KI VYAVASTA') {
            $updateData['travel_type'] = $request->input('travel_type');
            $updateData['train_number'] = $request->input('train_number');
            $updateData['return_train_number'] = $request->input('return_train_number');
            $updateData['check_in_date'] = $request->input('check_in_date');
            $updateData['check_in_time'] = $request->input('check_in_time');
            $updateData['check_out_date'] = $request->input('check_out_date');
            $updateData['check_out_time'] = $request->input('check_out_time');
        } else {
            $updateData['travel_type'] = null;
            $updateData['train_number'] = null;
            $updateData['return_train_number'] = null;
            $updateData['check_in_date'] = null;
            $updateData['check_in_time'] = null;
            $updateData['check_out_date'] = null;
            $updateData['check_out_time'] = null;
        }
    } else {
        $updateData['stay_arrangement'] = null;
        $updateData['travel_type'] = null;
        $updateData['train_number'] = null;
        $updateData['return_train_number'] = null;
        $updateData['check_in_date'] = null;
        $updateData['check_in_time'] = null;
        $updateData['check_out_date'] = null;
        $updateData['check_out_time'] = null;
    }

    if ($request->boolean('called_already_registered')) {
        $updateData['called_already_registered'] = true;
        $updateData['already_registered_called_by'] = $user?->name ?: ($form->already_registered_called_by ?: 'Staff');
        $updateData['already_registered_called_by_user_id'] = $user?->id ?: $form->already_registered_called_by_user_id;
        $updateData['already_registered_called_at'] = $form->already_registered_called_at ?? now();
        $updateData['already_registered_call_note'] = $request->input('already_registered_call_note');
    } else {
        $updateData['called_already_registered'] = false;
        $updateData['already_registered_called_by'] = null;
        $updateData['already_registered_called_by_user_id'] = null;
        $updateData['already_registered_called_at'] = null;
        $updateData['already_registered_call_note'] = null;
    }

    $form->update($updateData);

    $msg = $request->boolean('called_already_registered')
        ? 'Details updated & marked as "Called (Already Registered)"!'
        : 'Registration updated successfully!';

    if ($request->input('redirect_to') === 'calling') {
        return redirect()->route('admin.calling.index')->with('success', $msg);
    }

    return redirect()->route('forms.index')->with('success', $msg);
}

    // ✅ Delete form
    public function destroy($id) 
    {
        $form = Form::findOrFail($id);
        $user = Auth::user();
        if ($user && !$user->canEditForm($form)) {
            abort(403, 'Access denied for this registration.');
        }
        $form->delete();

        return redirect()->route('forms.index')->with('success', 'Form deleted successfully!');
    }

    

public function exportForms(Request $request)
{
    $filters = $request->only(['event_id', 'filled_by', 'attendance_status', 'called_already_registered', 'name', 'phone', 'department', 'post', 'is_coming', 'accommodation', 'check_in_date', 'check_out_date']);
    $user = Auth::user();
    if ($user && !$user->isSuperAdmin()) {
        $filters['event_id'] = Event::getActiveEvent()?->id ?? -1;
    }
    if ($user && !$user->hasAllDepartments()) {
        $filters['allowed_departments'] = $user->getAllowedDepartments();
    }
    return Excel::download(new FormsExport($filters), 'forms.xlsx', ExcelFormat::XLSX);
}

public function exportFormsDetail(Request $request)
{
    $filters = $request->only(['event_id', 'filled_by', 'attendance_status', 'called_already_registered', 'name', 'phone', 'department', 'post', 'is_coming', 'accommodation', 'check_in_date', 'check_out_date']);
    $user = Auth::user();
    if ($user && !$user->isSuperAdmin()) {
        $filters['event_id'] = Event::getActiveEvent()?->id ?? -1;
    }
    if ($user && !$user->hasAllDepartments()) {
        $filters['allowed_departments'] = $user->getAllowedDepartments();
    }
    return Excel::download(new \App\Exports\FormsExportDetail($filters), 'forms-detail.xlsx', ExcelFormat::XLSX);
}

public function checkout($id)
{
    // 1. Delete booked room entries for this VIP booking
    BookedRoom::where('booking_id', $id)
              ->where('booking_type', 'vip')
              ->delete();

    // 2. Update status of the booking in forms table
    \App\Models\Form::where('id', $id)->update(['status' => 'checkout']);

    return redirect()->back()->with('success', 'VIP Check-out successful. Room removed and status updated.');
}


}



