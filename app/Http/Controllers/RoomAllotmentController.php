<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HotelDetails;
use App\Models\RoomCategory;
use App\Models\BookedRoom;
use App\Models\GroupBooking;
use App\Models\FamilyBooking;
use App\Models\RoomStatus;
use App\Models\Form;
use App\Models\FamilyMember;
use App\Models\GroupMember;
use Exception;
use Illuminate\Support\Facades\Log;


class RoomAllotmentController extends Controller
{
    public function show(Request $request)
{
    $hotels = HotelDetails::all();
          $selectedHotelId = $request->hotel_id;
        $bookingId = $request->booking_id;
        $bookingType = $request->booking_type;
        $totalPersons = 0;
        $roomsBooked = [];

        $checkInDate = null;
        $checkOutDate = null;
        $mobileNumber = null;

        if ($bookingType === 'family') {
            $booking = FamilyBooking::find($bookingId);
            $totalPersons = $booking?->total_persons ?? 0;
            $checkInDate = $booking?->check_in_date;
            $checkOutDate = $booking?->check_out_date;
            $mobileNumber = $booking?->phone;
        } elseif ($bookingType === 'group') {
            $booking = GroupBooking::find($bookingId);
            $totalPersons = $booking?->total_persons ?? 0;
            $checkInDate = $booking?->check_in_date;
            $checkOutDate = $booking?->check_out_date;
            $mobileNumber = $booking?->phone;
        } elseif ($bookingType === 'vip') {
            $booking = Form::find($bookingId);
            $totalPersons = 1 + (int) ($booking?->accompanying_count ?? 0);
            $checkInDate = $booking?->check_in_date;
            $checkOutDate = $booking?->check_out_date;
            $mobileNumber = $booking?->phone;
        }

        $categories = [];
        if ($selectedHotelId) {
            $categories = RoomCategory::with('category')
                ->where('hotel_id', $selectedHotelId)
                ->get();
        }

        return view('alot_room', [
            'hotels' => $hotels,
            'categories' => $categories,
            'booking_id' => $bookingId,
            'total_persons' => $totalPersons,
            'booking_type' => $bookingType,
            'selectedHotelId' => $selectedHotelId,
            'roomsBooked' => $roomsBooked,
            'checkInDate' => $checkInDate,
            'checkOutDate' => $checkOutDate,
            'mobileNumber' => $mobileNumber,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required',
            'booking_type' => 'required',
            'hotel_id' => 'required',
            'rooms' => 'required|array',
            'rooms.*.room_number' => 'required|string',
            'rooms.*.capacity' => 'required|integer',
        ]);

        $roomNumbers = [];

        // 1. Fetch booking & mobile
        $booking = null;
        $mobile = null;

        if ($request->booking_type === 'family') {
            $booking = FamilyBooking::find($request->booking_id);
            $mobile = $booking?->phone;
        } elseif ($request->booking_type === 'group') {
            $booking = GroupBooking::find($request->booking_id);
            $mobile = $booking?->phone;
        } elseif ($request->booking_type === 'vip') {
            $booking = Form::find($request->booking_id);
            $mobile = $booking?->phone;
        }

        // 2. Get hotel name
        $hotel = HotelDetails::find($request->hotel_id);
        $hotelName = $hotel?->hotel_name ?? 'Venue';

        // 3. Save Booked Rooms
        foreach ($request->rooms as $room) {
            BookedRoom::create([
                'booking_id' => $request->booking_id,
                'booking_type' => $request->booking_type,
                'hotel_id' => $request->hotel_id,
                'room_number' => $room['room_number'],
                'total_capacity' => $room['capacity'],
                'mobile_number' => $mobile,
                'check_in_date' => $request->check_in_date,
                'check_out_date' => $request->check_out_date,
            ]);

            $roomNumbers[] = $room['room_number'];

            $roomStatus = RoomStatus::where('hotel_id', $request->hotel_id)
                ->where('room_number', $room['room_number'])
                ->first();

            if ($roomStatus) {
                $roomStatus->available_capacity -= $room['capacity'];
                if ($roomStatus->available_capacity <= 0) {
                    $roomStatus->status = 'Full';
                    $roomStatus->available_capacity = 0;
                }
                $roomStatus->save();
            } else {
                RoomStatus::create([
                    'hotel_id' => $request->hotel_id,
                    'room_number' => $room['room_number'],
                    'available_capacity' => 0,
                    'status' => 'Full',
                ]);
            }
        }

        // 4. Update booking and member status
        if ($booking) {
            $booking->status = 'completed';
            $booking->save();

            if ($request->booking_type === 'family') {
                FamilyMember::where('family_id', $request->booking_id)
                    ->update(['status' => 'completed']);
            } elseif ($request->booking_type === 'group') {
                GroupMember::where('group_booking_id', $request->booking_id)
                    ->update(['status' => 'completed']);
            }
        }

        // 5. Send SMS
        if ($mobile && $hotelName) {
            $roomList = implode(', ', $roomNumbers);
            $smsMessage = "JJ, JGR Room has been successfully allotted. Room No.: .$roomList  Hotel Name: .$hotelName – SABSJS";
            $this->sendSms($mobile, $smsMessage, '1007339054014631095'); // ✅ Replace with real DLT Template ID  
        }






        // 6. Redirect with success
        $roomList = implode(', ', $roomNumbers);
        $message = "Booking done successfully. Your room numbers are: " . $roomList;

        return redirect()->route('alot.room', [
            'hotel_id' => $request->hotel_id,
            'booking_id' => $request->booking_id,
            'booking_type' => $request->booking_type,
        ])->with('success', $message);
    }

    private function sendSms($number, $message, $dlttempid = '1007543705023050119')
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

        $query = http_build_query($params);
        $url = "http://www.bulksms.saakshisoftware.in/api/mt/SendSMS?" . $query;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }
}
