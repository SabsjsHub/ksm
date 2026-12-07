<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Form;
use App\Models\Post;
use App\Models\User;
use App\Services\RegistrationService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class OfficeCallingController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user->isReportViewer()) {
            return redirect()->route('admin.calling.report');
        }
        $event = Event::getActiveEvent();
        $allowedDepartments = $user->getAllowedDepartments();

        $baseQuery = Form::with(['event', 'cityName', 'stateName'])
            ->where('filled_by', 'OFFICE_STAFF');

        if ($event) {
            $baseQuery->where('event_id', $event->id);
        } elseif (!$user->isSuperAdmin()) {
            $baseQuery->whereRaw('1 = 0');
        }

        if ($user->isOfficeStaff()) {
            $baseQuery->where(function ($q) use ($user) {
                $q->where('created_by_user_id', $user->id)
                  ->orWhere('caller_name', $user->name);
            });
        } elseif (!$user->hasAllDepartments()) {
            $baseQuery->whereIn('department', $allowedDepartments);
        }

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'coming' => (clone $baseQuery)->where('attendance_status', 'COMING')->count(),
            'not_coming' => (clone $baseQuery)->where('attendance_status', 'NOT_COMING')->count(),
            'not_sure' => (clone $baseQuery)->where('attendance_status', 'NOT_SURE')->count(),
            'call_not_received' => (clone $baseQuery)->where('attendance_status', 'CALL_NOT_RECEIVED')->count(),
        ];

        $logsQuery = clone $baseQuery;
        if ($request->filled('attendance_status')) {
            $logsQuery->where('attendance_status', $request->attendance_status);
        }

        $callingLogs = $logsQuery->orderByDesc('id')->paginate(10)->appends($request->all());

        $departmentOptions = [];
        foreach ($allowedDepartments as $deptKey) {
            $departmentOptions[$deptKey] = User::ALL_DEPARTMENTS[$deptKey] ?? $deptKey;
        }

        $posts = Post::activeOrdered();

        return view('admin.calling.index', compact(
            'user',
            'event',
            'stats',
            'callingLogs',
            'departmentOptions',
            'posts'
        ));
    }

    public function store(Request $request, RegistrationService $registrationService)
    {
        $user = Auth::user();
        if ($user->isReportViewer()) {
            return response()->json(['message' => 'Access Denied for Registration & Calling Viewer.'], 403);
        }

        try {
            $result = $registrationService->submit($request, true, $user);

            return response()->json([
                'message' => $result['message'],
                'data' => $result['data'] ?? null,
            ], $result['status']);
        } catch (ValidationException $ve) {
            return response()->json([
                'message' => collect($ve->errors())->flatten()->first() ?: 'Validation error.',
                'errors' => $ve->errors(),
            ], 422);
        } catch (Exception $e) {
            Log::error('Office Calling Submission Error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Something went wrong while saving the calling entry.',
            ], 500);
        }
    }

    /**
     * Super Admin & Report Viewer: per-staff calling counts & detailed call outcomes
     * (including both direct OFFICE_STAFF calls and "Called, Already Registered" follow-ups).
     */
    public function report(Request $request)
    {
        $authUser = Auth::user();
        $isSuperAdmin = $authUser->isSuperAdmin();
        $activeEvent = Event::getActiveEvent();
        $events = $isSuperAdmin
            ? Event::orderByDesc('is_active')->orderByDesc('start_date')->orderByDesc('id')->get()
            : ($activeEvent ? collect([$activeEvent]) : collect());

        // Non-super-admins are locked strictly to current active event
        if (!$isSuperAdmin) {
            $selectedEventId = $activeEvent ? (string) $activeEvent->id : '-1';
        } else {
            $selectedEventId = $request->has('event_id')
                ? $request->input('event_id')
                : ($activeEvent ? (string) $activeEvent->id : '');
        }

        $baseQuery = Form::with(['event', 'creator', 'alreadyRegisteredCaller'])
            ->where(function ($q) {
                $q->where('filled_by', 'OFFICE_STAFF')
                  ->orWhere('called_already_registered', true);
            });

        if (!$authUser->hasAllDepartments()) {
            $baseQuery->whereIn('department', $authUser->getAllowedDepartments());
        }

        if ($selectedEventId === 'legacy') {
            $baseQuery->whereNull('event_id');
        } elseif ($selectedEventId !== '' && $selectedEventId !== 'all') {
            $baseQuery->where('event_id', $selectedEventId);
        }

        if ($request->filled('department')) {
            $baseQuery->where('department', $request->department);
        }

        if ($request->filled('from_date')) {
            $baseQuery->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $baseQuery->whereDate('created_at', '<=', $request->to_date);
        }

        $allMatching = (clone $baseQuery)->get();
        $usersById = User::all()->keyBy('id');

        // Build per-staff summary counting BOTH direct OFFICE_STAFF calls AND already-registered follow-up calls
        $staffBuckets = [];
        $pushToBucket = function (string $key, ?int $userId, string $name, Form $row, string $callKind) use (&$staffBuckets, $usersById) {
            if (!isset($staffBuckets[$key])) {
                $userObj = $userId ? ($usersById[$userId] ?? null) : null;
                $staffBuckets[$key] = [
                    'key' => $key,
                    'user_id' => $userId,
                    'caller_name' => $userObj?->name ?: ($name ?: 'Unknown Staff'),
                    'role_label' => $userObj?->roleLabel() ?? 'Staff',
                    'email' => $userObj?->email,
                    'total' => 0,
                    'new_calls' => 0,
                    'already_reg_calls' => 0,
                    'coming' => 0,
                    'not_coming' => 0,
                    'not_sure' => 0,
                    'call_not_received' => 0,
                    'companions' => 0,
                ];
            }

            $staffBuckets[$key]['total']++;
            if ($callKind === 'already_reg') {
                $staffBuckets[$key]['already_reg_calls']++;
            } else {
                $staffBuckets[$key]['new_calls']++;
            }

            $st = $row->resolvedAttendanceStatus();
            if ($st === 'COMING') {
                $staffBuckets[$key]['coming']++;
            } elseif ($st === 'NOT_COMING') {
                $staffBuckets[$key]['not_coming']++;
            } elseif ($st === 'NOT_SURE') {
                $staffBuckets[$key]['not_sure']++;
            } elseif ($st === 'CALL_NOT_RECEIVED') {
                $staffBuckets[$key]['call_not_received']++;
            }

            if ($callKind === 'direct') {
                $staffBuckets[$key]['companions'] += (int) ($row->accompanying_count ?? 0);
            }
        };

        foreach ($allMatching as $row) {
            if (($row->filled_by ?? 'SELF') === 'OFFICE_STAFF') {
                $dKey = $row->created_by_user_id
                    ? 'user_' . $row->created_by_user_id
                    : 'name_' . trim((string) ($row->caller_name ?: 'Unknown'));
                $pushToBucket($dKey, $row->created_by_user_id, (string) $row->caller_name, $row, 'direct');
            }

            if ($row->called_already_registered) {
                $aKey = $row->already_registered_called_by_user_id
                    ? 'user_' . $row->already_registered_called_by_user_id
                    : 'name_' . trim((string) ($row->already_registered_called_by ?: 'Unknown'));
                $pushToBucket($aKey, $row->already_registered_called_by_user_id, (string) $row->already_registered_called_by, $row, 'already_reg');
            }
        }

        $staffSummary = collect($staffBuckets)->sortByDesc('total')->values();

        $overall = [
            'total' => $allMatching->count(),
            'coming' => $allMatching->filter(fn ($r) => $r->resolvedAttendanceStatus() === 'COMING')->count(),
            'not_coming' => $allMatching->filter(fn ($r) => $r->resolvedAttendanceStatus() === 'NOT_COMING')->count(),
            'not_sure' => $allMatching->filter(fn ($r) => $r->resolvedAttendanceStatus() === 'NOT_SURE')->count(),
            'call_not_received' => $allMatching->filter(fn ($r) => $r->resolvedAttendanceStatus() === 'CALL_NOT_RECEIVED')->count(),
            'already_reg' => $allMatching->where('called_already_registered', true)->count(),
        ];

        $logsQuery = clone $baseQuery;
        if ($request->filled('staff_key')) {
            $staffKey = $request->staff_key;
            if (str_starts_with($staffKey, 'user_')) {
                $uid = (int) substr($staffKey, 5);
                $logsQuery->where(function ($q) use ($uid) {
                    $q->where('created_by_user_id', $uid)
                      ->orWhere('already_registered_called_by_user_id', $uid);
                });
            } elseif (str_starts_with($staffKey, 'name_')) {
                $nameVal = substr($staffKey, 5);
                $logsQuery->where(function ($q) use ($nameVal) {
                    $q->where(function ($s) use ($nameVal) {
                        $s->whereNull('created_by_user_id')->where('caller_name', $nameVal);
                    })->orWhere(function ($s) use ($nameVal) {
                        $s->whereNull('already_registered_called_by_user_id')->where('already_registered_called_by', $nameVal);
                    });
                });
            }
        }
        if ($request->filled('attendance_status')) {
            $logsQuery->where('attendance_status', $request->attendance_status);
        }

        $callingLogs = $logsQuery->orderByDesc('id')->paginate(15)->appends($request->all());

        return view('admin.calling.report', compact(
            'events',
            'activeEvent',
            'selectedEventId',
            'isSuperAdmin',
            'staffSummary',
            'overall',
            'callingLogs'
        ));
    }
}
