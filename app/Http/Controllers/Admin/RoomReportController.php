<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BookedRoom;
use App\Models\Form;
use App\Models\FamilyBooking;
use App\Models\GroupBooking;
use App\Models\HotelDetail;
use App\Models\HotelDetails;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RoomReportExport;
use Maatwebsite\Excel\Excel as ExcelFormat;

class RoomReportController extends Controller
{
public function index(Request $request)
{
    $filters = $request->only(['room_number', 'hotel_name', 'booking_type', 'name', 'check_out_date']);

    $query = BookedRoom::query();

    // Filter by room_number
    if (!empty($filters['room_number'])) {
        $query->where('room_number', 'like', '%' . $filters['room_number'] . '%');
    }

    // Filter by booking_type
    if (!empty($filters['booking_type'])) {
        $query->where('booking_type', $filters['booking_type']);
    }

    // Filter by hotel_name (via relation)
    if (!empty($filters['hotel_name'])) {
        $query->whereHas('hotel', function ($q) use ($filters) {
            $q->where('hotel_name', 'like', '%' . $filters['hotel_name'] . '%');
        });
    }

    // Fetch initial paginated data
    $bookedRooms = $query->latest()->paginate(10);

    // Map each row with related name, checkout date, and hotel name
    $report = $bookedRooms->map(function ($room) use ($filters) {
        $name = '-';
        $checkout = '-';
        $hotelName = '-';

        $hotel = \App\Models\HotelDetails::find($room->hotel_id);
        if ($hotel) {
            $hotelName = $hotel->hotel_name ?? '-';
        }

        switch ($room->booking_type) {
            case 'vip':
                $vip = \App\Models\Form::find($room->booking_id);
                if ($vip) {
                    $name = $vip->name ?? '-';
                    $checkout = $vip->check_out_date ?? '-';
                }
                break;

            case 'family':
                $family = \App\Models\FamilyBooking::find($room->booking_id);
                if ($family) {
                    $name = $family->name ?? '-';
                    $checkout = $family->check_out_date ?? '-';
                }
                break;

            case 'group':
                $group = \App\Models\GroupBooking::find($room->booking_id);
                if ($group) {
                    $name = $group->name ?? '-';
                    $checkout = $group->check_out_date ?? '-';
                }
                break;
        }

        // Filter by name (after fetching related data)
        if (!empty($filters['name']) && stripos($name, $filters['name']) === false) {
            return null; // Remove this row
        }

        // Filter by check_out_date (after fetching related data)
        if (!empty($filters['check_out_date']) && $checkout !== $filters['check_out_date']) {
            return null;
        }

        return [
            'room_number'    => $room->room_number,
            'booking_type'   => ucfirst($room->booking_type),
            'name'           => $name,
            'check_out_date' => $checkout,
            'hotel_name'     => $hotelName,
        ];
    })->filter(); // remove null rows

    return view('admin.room-report', [
        'report'  => $report,
        'filters' => $filters,
        'bookedRooms' => $bookedRooms->appends($filters) // needed for pagination links with filters
    ]);
}
public function export(Request $request)
{
    return Excel::download(new RoomReportExport($request->all()), 'room_allotment_report.xlsx', ExcelFormat::XLSX);
}

}

