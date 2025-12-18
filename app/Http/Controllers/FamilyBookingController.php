<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\FamilyBooking;
use App\Models\Hotel;
use App\Models\RoomCategory;
use App\Models\Category;
use App\Models\BookedRoom;
use App\Exports\FamilyBookingExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Illuminate\Support\Facades\DB;
use App\Models\Aanchal;
use Illuminate\Support\Facades\Http;
use App\Exports\FamilyMemberExport;








class FamilyBookingController extends Controller
{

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



   public function export()
{
    return Excel::download(new FamilyBookingExport, 'family_bookings.xlsx', ExcelFormat::XLSX);
}

public function index(Request $request)
{
    $query = FamilyBooking::with(['cityName', 'stateName', 'aanchalName']);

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
            $query->where('city', 0);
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

    // ✅ New Filter: is_veer_parivar
    if ($request->filled('is_veer_parivar')) {
        $query->where('is_veer_parivar', $request->is_veer_parivar);
    }

    // ✅ New Filter: ID with minus 100 logic
    if ($request->filled('id')) {
        $filteredId = (int)$request->id - 100;
        $query->where('id', $filteredId);
    }

    // Paginate and transform to attach room data
    $bookings = $query->orderByDesc('id')->paginate(7);

    $bookings->getCollection()->transform(function ($booking) {
        $rooms = \App\Models\BookedRoom::where('booking_id', $booking->id)
                           ->where('booking_type', 'family')
                           ->get();

        $booking->rooms_allotted = $rooms->isNotEmpty();
        $booking->hotel_name = optional($rooms->first()?->hotel)->hotel_name ?? null;
        $booking->room_numbers = $rooms->pluck('room_number')->toArray();

        return $booking;
    });

    $aanchals = Aanchal::orderBy('display_order')->get();

    return view('family-booking.list', compact('bookings', 'aanchals'));
}


    public function create()
    {
        return view('family-booking.create');
    }
      

     public function store(Request $request)
    {  
        $request->validate([
            'name'               => 'required|string|max:255',
            'father_name'        => 'required|string|max:255',
            'phone'              => 'required|digits:10',
            'age'                => 'required|digits:2',
            'aadhar_number'      => 'required|string|size:12|unique:family_booking,aadhar_number',
            'mid'                => 'nullable|string|max:12',
            'city'               => 'required|string|max:255',
            'state'              => 'required|string|max:255',
            'aanchal'            => 'required|string|max:255',
            'travel_type'        => 'required|string',
            'check_in_date'      => 'required|date',
            'check_out_date'     => 'required|date|after_or_equal:check_in_date',
            'check_in_time'      => 'required',
            'check_out_time'     => 'required',
            'family_coming'      => 'required|in:0,1',
            'no_of_people'       => 'nullable|integer|min:0',
            'no_of_children'     => 'nullable|integer|min:0',
            'total_male'         => 'nullable|integer|min:0',
            'total_female'       => 'nullable|integer|min:0',
            'sixty_plus_members' => 'nullable|integer|min:0',
            'sixty_plus_male'    => 'nullable|integer|min:0',
            'sixty_plus_female'  => 'nullable|integer|min:0',
               'is_veer_parivar' => 'required|boolean',
    'veer_relation' => 'nullable|string',
        ]);
        
        // Manually prepare data array to include total_persons
        $data = $request->all();
        $data['total_persons'] = ($request->no_of_people ?? 0) + 1;
    
        $booking = FamilyBooking::create($data);
    
        // Store family members if they exist 
        if ($request->family_coming == "1" && $request->has('family_members')) {
            foreach ($request->family_members as $member) {
                $booking->familyMembers()->create([
                    'name'          => $member['name'],
                    'father_name'   => $member['father_name'],
                    'mobile'        => $member['mobile'],
                    'age'           => $member['age'],
                    'aadhar_number' => $member['aadhar_number'],
                ]);
            }
        }
    
           return response()->json([
    'success' => true,
    'redirect' => route('family.thankyou', ['id' => $booking->id])
]);


    }

    /**
     * ✅ Show edit form (edit.blade.php)
     */
    public function edit($id)
    {
        $booking = FamilyBooking::findOrFail($id);
        return view('family-booking.edit', compact('booking'));
    }

    /**
     * ✅ Update booking
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'father_name'    => 'required|string|max:255',
            'phone'          => 'required|digits',
           'aadhar_number'  => 'required|string|size:12|unique:family_booking,aadhar_number,' . $id,
            'city'           => 'required|string|max:255',
            'state'          => 'required|string|max:255',
            'aanchal'        => 'required|string|max:255',
            'travel_type'    => 'required|string',
            'check_in_date'  => 'required|date',
            'check_out_date' => 'required|date|after_or_equal:check_in_date',
            'check_in_time'  => 'required',
            'check_out_time' => 'required',
            'family_coming'  => 'required|in:0,1',
            'no_of_people'   => 'nullable|integer|min:0',
            'total_male'     => 'nullable|integer|min:0',
            'total_female'   => 'nullable|integer|min:0',
            'sixty_plus_members' => 'nullable|integer|min:0',
            'sixty_plus_male' => 'nullable|integer|min:0',
            'sixty_plus_female' => 'nullable|integer|min:0',
        ]);
        
        $booking = FamilyBooking::findOrFail($id);
        $booking->update($request->all());

        return redirect()->route('family-booking.index')->with('success', 'Booking Updated Successfully!');
    }

    /**
     * ✅ Delete booking
     */
    public function destroy($id)
{
    // Delete all family members associated with this booking
    \App\Models\FamilyMember::where('family_id', $id)->delete();

    // Delete the family booking
    \App\Models\FamilyBooking::findOrFail($id)->delete();

    return redirect()->route('family-booking.index')->with('success', 'Booking and associated members deleted successfully!');
}


    public function checkout($id)
{
    // 1. Delete booked room entries for this booking
    BookedRoom::where('booking_id', $id)
              ->where('booking_type', 'family')
              ->delete();

    // 2. Update status of booking
    FamilyBooking::where('id', $id)->update(['status' => 'checkout']);

    // 3. Also update family members status
    \App\Models\FamilyMember::where('family_id', $id)->update(['status' => 'checkout']);

    return redirect()->back()->with('success', 'Check-out successful. Room removed and status updated.');
}


public function exportFamilyWithMembers()
{
    return Excel::download(new FamilyMemberExport, 'family-members-full.xlsx', ExcelFormat::XLSX);
}



}
