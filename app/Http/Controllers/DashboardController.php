<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        // Get counts from database
        $totalRegistrations = DB::table('forms')->count();
        $totalHotels = DB::table('hotel_details')->count();
        $totalRoomFeatures = DB::table('room_features')->count();
        $registrationStatus = Storage::disk('local')->get('registration_status.txt') ?? 'open';

        return view('admin.dashboard', compact('totalRegistrations', 'totalHotels', 'totalRoomFeatures', 'registrationStatus'));
    }

    public function toggleRegistration(Request $request)
    {
        $currentStatus = Storage::disk('local')->get('registration_status.txt') ?? 'open';
        $newStatus = $currentStatus === 'open' ? 'closed' : 'open';
        Storage::disk('local')->put('registration_status.txt', $newStatus);
        
        return back()->with('success', 'Registration status updated successfully!');
    }
}
