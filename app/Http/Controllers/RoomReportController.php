<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HotelDetails;
use App\Models\BookedRoom;
use Barryvdh\DomPDF\Facade\Pdf;

class RoomReportController extends Controller
{
    public function roomBookingReport(Request $request)
    {
        $hotels = HotelDetails::all();
        $report = [];

        if ($request->has(['hotel_id', 'check_in_date'])) {
            $report = $this->getReportData($request->hotel_id, $request->check_in_date);
        }

        return view('admin.room-booking-report', compact('hotels', 'report'));
    }

    public function roomBookingReportPdf(Request $request)
    {
        $hotelId = $request->hotel_id;
        $checkInDate = $request->check_in_date;

        $report = $this->getReportData($hotelId, $checkInDate);
        $hotel = HotelDetails::find($hotelId);
        $hotelName = $hotel ? $hotel->name : 'N/A';

        $pdf = PDF::loadView('admin.room-booking-report-pdf', [
            'report' => $report,
            'hotelName' => $hotelName,
            'checkInDate' => $checkInDate,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('room-booking-report.pdf');
    }

    private function getReportData($hotelId, $checkInDate)
    {
        $report = [];

        $bookings = BookedRoom::where('hotel_id', $hotelId)
            ->whereDate('check_in_date', $checkInDate)
            ->with(['form', 'familyBooking.members', 'groupBooking.members'])
            ->get();

        foreach ($bookings as $booking) {
            $type = $booking->booking_type;
            $data = [
                'room_number' => $booking->room_number,
                'booking_type' => $type,
                'booked_by' => [],
                'members' => [],
            ];

            if ($type === 'vip' && $booking->form) {
                $form = $booking->form;
                $data['booked_by'] = [
                    'name' => $form->name,
                    'mobile' => $form->mobile_number,
                    'aadhar' => $form->aadhar_number,
                    'check_in' => $booking->check_in_date,
                    'check_out' => $booking->check_out_date,
                ];
            } elseif ($type === 'family' && $booking->familyBooking) {
                $family = $booking->familyBooking;
                $data['booked_by'] = [
                    'name' => $family->name,
                    'mobile' => $family->mobile_number,
                    'aadhar' => $family->aadhar_number,
                    'check_in' => $booking->check_in_date,
                    'check_out' => $booking->check_out_date,
                ];
                foreach ($family->members as $member) {
                    $data['members'][] = [
                        'name' => $member->name,
                        'mobile' => $member->mobile_number,
                        'aadhar' => $member->aadhar_number,
                    ];
                }
            } elseif ($type === 'group' && $booking->groupBooking) {
                $group = $booking->groupBooking;
                $data['booked_by'] = [
                    'name' => $group->name,
                    'mobile' => $group->mobile_number,
                    'aadhar' => $group->aadhar_number,
                    'check_in' => $booking->check_in_date,
                    'check_out' => $booking->check_out_date,
                ];
                foreach ($group->members as $member) {
                    $data['members'][] = [
                        'name' => $member->name,
                        'mobile' => $member->mobile_number,
                        'aadhar' => $member->aadhar_number,
                    ];
                }
            }

            $report[] = $data;
        }

        return $report;
    }
}







