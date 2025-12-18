<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BookedRoom;
use App\Models\Form;
use App\Models\FamilyBooking;
use App\Models\GroupBooking;
use App\Models\HotelDetails;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\FamilyMember;
use App\Models\GroupMember;

class BookingPdfController extends Controller
{
    public function generate(Request $request)
    {
        // Validate input
        $request->validate([
            'booking_id' => 'required|integer',
            'booking_type' => 'required|in:vip,family,group',
        ]);

        $action = $request->get('action', 'download'); // 'view' or 'download'
        $adjustedBookingId = $request->booking_id - 100;

        // Fetch booked rooms
        $rooms = BookedRoom::where('booking_type', $request->booking_type)
            ->where('booking_id', $adjustedBookingId)
            ->get();

       if ($rooms->isEmpty()) {
    // Still generate a minimal PDF
    $data = [
        'booking_id'     => $request->booking_id,
        'logo'           => public_path('images/logo_chaturmas01.png'),
        'name'           => '-',
        'mobile'         => '-',
        'total_members'  => 0,
        'male'           => 0,
        'female'         => 0,
        'check_in'       => '-',
        'check_out'      => '-',
        'room_number'    => 'No Room Allotted',
        'hotel_name'     => '-',
        'hotel_address'  => '-',
        'contact_person' => '-',
    ];

    $pdf = Pdf::loadView('booking-pdf-template', $data);

    return $request->get('action') === 'view'
        ? $pdf->stream('booking-details.pdf')
        : $pdf->download('booking-details.pdf');
}


        // All room numbers
        $roomNumbers = $rooms->pluck('room_number')->implode(', ');

        // Hotel info
        $hotel = HotelDetails::find($rooms->first()->hotel_id);
        $hotelName = $hotel->hotel_name ?? '-';
        $hotelAddress = $hotel->address ?? '-';
        $contactPerson = trim(($hotel->incharge_name ?? '') . ' - ' . ($hotel->contact_number ?? ''));
        $googleMapsLink = $hotel->google_maps_link ?? null;


        // Booking info
        switch ($request->booking_type) {
            case 'vip':
                $booking = Form::find($adjustedBookingId);
                break;
            case 'family':
                $booking = FamilyBooking::find($adjustedBookingId);
                break;
            case 'group':
                $booking = GroupBooking::find($adjustedBookingId);
                break;
            default:
                $booking = null;
        }

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking details not found.');
        }

        // Prepare data
        $data = [
            'booking_id'     => $request->booking_id,
            'logo'           => public_path('images/logo_chaturmas01.png'),
            'name'           => $booking->name ?? '-',
            'mobile'         => $booking->phone ?? '-',
            'total_members'  => $booking->total_persons ?? 1,
            'male'           => $booking->total_male ?? 1,
            'female'         => $booking->total_female ?? 0,
            'check_in' => ($booking->check_in_date && $booking->check_in_time)
    ? \Carbon\Carbon::parse($booking->check_in_date . ' ' . $booking->check_in_time)->format('d-m-Y h:i A')
    : '-',

            'check_out' => ($booking->check_out_date && $booking->check_out_time)
    ? \Carbon\Carbon::parse($booking->check_out_date . ' ' . $booking->check_out_time)->format('d-m-Y h:i A')
    : '-',
            'room_number'    => $roomNumbers,
            'hotel_name'     => $hotelName,
            'hotel_address'  => $hotelAddress,
            'contact_person' => $contactPerson,
            'google_maps_link' => $googleMapsLink,
        ];

        // Load PDF view
        $pdf = Pdf::loadView('booking-pdf-template', $data);

        // Return view or download based on action
        return $action === 'view'
            ? $pdf->stream('booking-details.pdf')     // view in browser
            : $pdf->download('booking-details.pdf');  // force download
    }
}
