<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $formsQuery = Form::query();
        if ($user && !$user->hasAllDepartments()) {
            $formsQuery->whereIn('department', $user->getAllowedDepartments());
        }

        $isSuperAdmin = $user ? $user->isSuperAdmin() : false;
        $activeEvent = Event::getActiveEvent();
        $totalEvents = Event::count();
        $activeEventRegistrations = $activeEvent
            ? (clone $formsQuery)->where('event_id', $activeEvent->id)->count()
            : 0;

        // Non-super-admins only see current active event's registrations count
        $totalRegistrations = $isSuperAdmin
            ? (clone $formsQuery)->count()
            : $activeEventRegistrations;

        $totalHotels = DB::table('hotel_details')->count();
        $totalRoomFeatures = DB::table('room_features')->count();
        $registrationStatus = Storage::disk('local')->get('registration_status.txt') ?? 'open';

        $officeCallingCount = Form::where(function ($q) {
                $q->where('filled_by', 'OFFICE_STAFF')
                  ->orWhere('called_already_registered', true);
            })
            ->when(!$isSuperAdmin, function ($q) use ($activeEvent) {
                if ($activeEvent) {
                    $q->where('event_id', $activeEvent->id);
                } else {
                    $q->whereRaw('1 = 0');
                }
            })
            ->when($user && $user->isOfficeStaff(), function ($q) use ($user) {
                $q->where(function ($sub) use ($user) {
                    $sub->where('created_by_user_id', $user->id)
                        ->orWhere('already_registered_called_by_user_id', $user->id);
                });
            })
            ->when($user && !$user->isOfficeStaff() && !$user->hasAllDepartments(), fn ($q) => $q->whereIn('department', $user->getAllowedDepartments()))
            ->count();

        return view('admin.dashboard', compact(
            'user',
            'isSuperAdmin',
            'totalRegistrations',
            'totalHotels',
            'totalRoomFeatures',
            'registrationStatus',
            'activeEvent',
            'totalEvents',
            'activeEventRegistrations',
            'officeCallingCount'
        ));
    }

    public function toggleRegistration(Request $request)
    {
        $currentStatus = Storage::disk('local')->get('registration_status.txt') ?? 'open';
        $newStatus = $currentStatus === 'open' ? 'closed' : 'open';
        Storage::disk('local')->put('registration_status.txt', $newStatus);

        $activeEvent = Event::getActiveEvent();
        if ($newStatus === 'open') {
            Event::query()->update(['is_registration_open' => false]);
            if ($activeEvent) {
                $activeEvent->update(['is_registration_open' => true, 'is_active' => true]);
            }
        } else {
            Event::query()->update(['is_registration_open' => false]);
        }
        
        return back()->with('success', 'Registration status updated successfully!');
    }
}
