<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GroupBooking;
use App\Models\GroupMember; 
use App\Models\HotelDetails;  
use App\Models\BookedRoom;
use Illuminate\Support\Facades\DB;
use App\Exports\GroupBookingsExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;
use App\Models\Aanchal;
use App\Exports\GroupMemberExport;



class GroupBookingController extends Controller
{
    // Show all bookings form 
    public function index()
    {
        return view('group-booking');
    }
    public function getMembers($id)
    {
        $members = \App\Models\GroupMember::where('group_booking_id', $id)->get();
        return response()->json($members);
    }
    



public function create(Request $request)
{
    $query = GroupBooking::query();

    // Apply search filters
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('phone', 'like', "%$search%");
        });
    }

    if ($request->filled('aadhar_number')) {
        $query->where('aadhar_number', 'like', "%{$request->aadhar_number}%");
    }

    if ($request->filled('city')) {
        $city = \App\Models\City::where('city_name', 'like', '%' . $request->city . '%')->first();
        if ($city) {
            $query->where('city', $city->city_id);
        } else {
            $query->where('city', 0); // No match fallback  
        }
    }

    if ($request->filled('travel_type')) {
        $query->where('travel_type', $request->travel_type);
    }

    if ($request->filled('check_in_date')) {
        $query->where('check_in_date', $request->check_in_date);
    }

    if ($request->filled('check_out_date')) {
        $query->where('check_out_date', $request->check_out_date);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('aanchal')) {
        $query->where('aanchal', $request->aanchal); 
    }

    // ✅ New: Filter by booking_id (adjusted by -100)
    if ($request->filled('booking_id')) {
        $adjustedId = (int)$request->booking_id - 100;
        $query->where('id', $adjustedId);
    }

    // Paginate and transform to attach room data
    $bookings = $query->orderByDesc('id')->paginate(7);

    $bookings->getCollection()->transform(function ($booking) {
        $rooms = BookedRoom::where('booking_id', $booking->id)
                           ->where('booking_type', 'family')
                           ->get();

        $booking->rooms_allotted = $rooms->isNotEmpty();
        $booking->hotel_name = optional($rooms->first()?->hotel)->hotel_name ?? null;
        $booking->room_numbers = $rooms->pluck('room_number')->toArray();

        $city = \App\Models\City::find($booking->city);
        $booking->city_name = $city ? $city->city_name : 'N/A';

        $aanchal = \App\Models\Aanchal::find($booking->aanchal);
        $booking->aanchal_name = $aanchal ? $aanchal->name : 'N/A';

        return $booking;
    });

    $aanchals = Aanchal::orderBy('display_order')->get();

    return view('create', compact('bookings', 'aanchals'));
}


public function checkAadhar(Request $request)
{
    $aadhar = $request->aadhar_number;

    $exists = DB::table('family_booking')
                ->where('aadhar_number', $aadhar)
                ->whereIn('status', ['pending', 'completed'])
                ->exists() ||

              DB::table('family_members')
                ->where('aadhar_number', $aadhar)
                ->whereIn('status', ['pending', 'completed'])
                ->exists() ||

              DB::table('group_bookings')
                ->where('aadhar_number', $aadhar)
                ->whereIn('status', ['pending', 'completed'])
                ->exists() ||

              DB::table('group_members')
                ->where('aadhar_number', $aadhar)
                ->whereIn('status', ['pending', 'completed'])
                ->exists() ||

              DB::table('forms')
                ->where('aadhar_number', $aadhar)
                ->whereIn('status', ['pending', 'completed'])
                ->exists();

    return response()->json(['exists' => $exists]);
}



public function exportGroupWithMembers()
{
    return Excel::download(new GroupMemberExport, 'group-members-full.xlsx', ExcelFormat::XLSX);
}



   // Store Data
public function store(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'father_name' => 'required|string|max:255',
        'aadhar_number' => 'required|string|max:15',
        'mid' => 'nullable|string|max:15',
        'phone' => 'required|string|max:15',
        'city' => 'required|string',
        'state' => 'required|string',
        'aanchal' => 'required|string',
        'travel_type' => 'required|string',
        'check_in_date' => 'required|date',
        'check_out_date' => 'required|date',
        'check_in_time' => 'required',
        'check_out_time' => 'required',
        'total_members' => 'required|integer|min:1',
        'total_male' => 'required|integer|min:0',
        'total_female' => 'required|integer|min:0',
        'sixty_plus_members' => 'nullable|integer|min:0',
        'sixty_plus_male' => 'nullable|integer|min:0',
        'sixty_plus_female' => 'nullable|integer|min:0',
        'members' => 'required|array|min:1', 
        'members.*.name' => 'required|string|max:255', 
        'members.*.father_name' => 'required|string|max:255', 
        'members.*.mobile_number' => 'required|string|max:15', 
        'members.*.aadhar_number' => 'required|string|max:12', 
        'members.*.mid' => 'nullable|string|min:0',
    ]);
    
    // Calculate total_persons as total_members + 1
    $totalPersons = $validatedData['total_members'] + 1;

    // Create the group booking with total_persons
    $groupBooking = GroupBooking::create([
        'name' => $validatedData['name'],
        'father_name' => $validatedData['father_name'],
        'phone' => $validatedData['phone'],
        'aadhar_number' => $validatedData['aadhar_number'],
        'mid' => $validatedData['mid'],
        'city' => $validatedData['city'],
        'state' => $validatedData['state'],
        'aanchal' => $validatedData['aanchal'],
        'travel_type' => $validatedData['travel_type'],
        'check_in_date' => $validatedData['check_in_date'],
        'check_out_date' => $validatedData['check_out_date'],
        'check_in_time' => $validatedData['check_in_time'],
        'check_out_time' => $validatedData['check_out_time'],
        'total_members' => $validatedData['total_members'],
        'total_male' => $validatedData['total_male'],
        'total_female' => $validatedData['total_female'],
        'sixty_plus_members' => $validatedData['sixty_plus_members'] ?? 0,
        'sixty_plus_male' => $validatedData['sixty_plus_male'] ?? 0,
        'sixty_plus_female' => $validatedData['sixty_plus_female'] ?? 0,
        'total_persons' => $totalPersons, // Add total_persons
    ]);

    // Loop through the members and save each one
    foreach ($validatedData['members'] as $member) {
        GroupMember::create([
            'group_booking_id' => $groupBooking->id, // Linking to the group booking
            'name' => $member['name'],
            'father_name' => $member['father_name'],
            'mobile_number' => $member['mobile_number'],
            'aadhar_number' => $member['aadhar_number'],
            'mid' => $member['mid'],
        ]);
    }

    return redirect()->route('thankyou')->with('success', 'Group booking and members have been saved successfully!');
}

    // Show edit form
    public function edit($id)
    {
        $booking = GroupBooking::findOrFail($id);
        return view('edit', compact('booking'));
    }

    // Update booking
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'mid' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'aanchal' => 'required|string|max:255',
            'travel_type' => 'required|string|max:50',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date',
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'required|date_format:H:i',
            'total_members' => 'required|integer',
            'total_male' => 'required|integer|min:0',
            'total_female' => 'required|integer|min:0',
            'sixty_plus_members' => 'required|in:Yes,No',
            'sixty_plus_male' => 'nullable|integer|min:0',
            'sixty_plus_female' => 'nullable|integer|min:0',
        ]);

        $booking = GroupBooking::findOrFail($id);
        $booking->update($validatedData);

        return back()->with('success', 'Booking updated successfully!');
    }

    // Delete booking
   public function destroy($id)
{
    // Delete all group members associated with this booking
    \App\Models\GroupMember::where('group_booking_id', $id)->delete();

    // Delete the group booking
    \App\Models\GroupBooking::findOrFail($id)->delete();

    return back()->with('success', 'Booking and associated group members deleted successfully!');
}

    public function showBookings()
    {
        // Assuming you're fetching bookings and hotel details
        $bookings = GroupBooking::paginate(10);
    
        // For each booking, fetch hotel details
        $hotels = HotelDetails::all();
    
        return view('create', compact('bookings', 'hotels'));
    }


    public function checkout($id)
{
    // 1. Delete booked rooms for this group booking
    BookedRoom::where('booking_id', $id)
              ->where('booking_type', 'group')
              ->delete();

    // 2. Update group_booking status
    GroupBooking::where('id', $id)->update(['status' => 'checkout']);

    // ✅ 3. Update all related group_members status to 'checkout'
    \App\Models\GroupMember::where('group_booking_id', $id)
        ->update(['status' => 'checkout']);

    return redirect()->back()->with('success', 'Group booking checked out successfully.');
}



    public function export()
{
    return Excel::download(new GroupBookingsExport, 'group_bookings.xlsx', ExcelFormat::XLSX);
}

}
