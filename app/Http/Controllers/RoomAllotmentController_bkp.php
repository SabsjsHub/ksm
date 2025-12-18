<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HotelDetails;
use App\Models\RoomCategory;
use App\Models\BookedRoom;
use App\Models\GroupBooking;
use App\Models\FamilyBooking;
use App\Models\RoomStatus;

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
    
        if ($bookingType === 'group') {
            $booking = GroupBooking::find($bookingId);
            $totalPersons = $booking ? $booking->total_persons : 0;
        } elseif ($bookingType === 'family') {
            $booking = FamilyBooking::find($bookingId);
            if ($booking) {
                $totalPersons = $booking->total_persons;  // Directly access the value
                // Check if rooms are already allotted for this family booking
                $roomsBooked = BookedRoom::where('booking_id', $bookingId)->get();
            } else {
                \Log::warning("Family booking not found for ID: $bookingId");
            }
        }
    
        $categories = [];
        if ($selectedHotelId) {
            // Fetch categories for the selected hotel 
            $categories = RoomCategory::with('category') // eager load the category name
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
            'roomsBooked' => $roomsBooked  // Pass booked rooms to the view
        ]);
    }




    
    // Store room allotment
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

    foreach ($request->rooms as $room) {
        // 1. Create BookedRoom entry
        BookedRoom::create([
            'booking_id' => $request->booking_id,
            'booking_type' => $request->booking_type,
            'hotel_id' => $request->hotel_id,
            'room_number' => $room['room_number'],
            'total_capacity' => $room['capacity'],
        ]);

        $roomNumbers[] = $room['room_number'];

        // 2. Update or Create RoomStatus
        $roomStatus = \App\Models\RoomStatus::where('hotel_id', $request->hotel_id)
            ->where('room_number', $room['room_number'])
            ->first();

        if ($roomStatus) {
            // Update room status
            $roomStatus->available_capacity -= $room['capacity'];

            // If capacity is 0 or below, mark the room as 'Full'
            if ($roomStatus->available_capacity <= 0) {
                $roomStatus->status = 'Full';
                $roomStatus->available_capacity = 0;  // to ensure no negative available capacity
            }

            $roomStatus->save();
        } else {
            // If the room status does not exist, create a new one
            \App\Models\RoomStatus::create([
                'hotel_id' => $request->hotel_id,
                'room_number' => $room['room_number'],
                'available_capacity' => 0,  // fully booked
                'status' => 'Full',
            ]);
        }
    }

    // 3. Update booking status (if applicable)
    if ($request->booking_type === 'group') {
        $booking = GroupBooking::find($request->booking_id);
    } elseif ($request->booking_type === 'family') {
        $booking = FamilyBooking::find($request->booking_id);
    } else {
        $booking = null;
    }

    if ($booking) {
        $booking->status = 'completed';
        $booking->save();
    }

    $roomList = implode(', ', $roomNumbers);
    $message = "Booking done successfully. Your room numbers are: " . $roomList;

    return redirect()->route('alot.room', [
        'hotel_id' => $request->hotel_id,
        'booking_id' => $request->booking_id,
        'booking_type' => $request->booking_type
    ])->with('success', $message);
}

}
