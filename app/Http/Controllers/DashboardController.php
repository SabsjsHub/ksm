<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Get counts from database
        $totalRegistrations = DB::table('forms')->count();
        $totalHotels = DB::table('hotel_details')->count();
        $totalRoomFeatures = DB::table('room_features')->count();

        return view('admin.dashboard', compact('totalRegistrations', 'totalHotels', 'totalRoomFeatures'));
    }
}
