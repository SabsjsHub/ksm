<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\HotelDetails;
use App\Models\RoomCategory;
use App\Models\Category;
use App\Models\BookedRoom;
use Illuminate\Support\Facades\DB;
use App\Models\RoomStatus;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\HotelsExport;
use Maatwebsite\Excel\Excel as ExcelFormat;





class HotelController extends Controller
{
    public function index()
    {
        $hotels = HotelDetails::all();
        return view('hotels.index', compact('hotels'));
    }

    public function create() {
        $categories = Category::pluck('category_name'); // Model se categories fetch karein
        return view('hotels.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
       $hotel = HotelDetails::create([
    'hotel_name'      => $request->hotel_name,
    'incharge_name'   => $request->incharge_name, 
    'contact_number'  => $request->contact_number, 
    'common_bath'     => $request->common_bath,
    'lift'            => $request->lift, 
    'generator'       => $request->generator, 
    'address'         => $request->address, 
    'total_rooms'     => $request->total_rooms,
    'google_maps_link' => $request->google_maps_link,
]);

       

        return redirect()->route('hotel.index')->with('success', 'Hotel and Room Categories Added Successfully!');
    }

    public function show($id)
{
    $hotel = HotelDetails::with(['roomCategories', 'roomFeatures'])->findOrFail($id);
    return view('hotels.show', compact('hotel'));
}


    // Show Edit Form
public function edit($id)
{
    $hotel = HotelDetails::findOrFail($id);
    return view('hotels.edit', compact('hotel'));
}

// Update Hotel
public function update(Request $request, $id)
{
    $request->validate([
        'hotel_name' => 'required|string|max:255',
        'incharge_name' => 'required|string|max:255',
        'contact_number' => 'required|digits:10',
        'total_rooms' => 'required|integer|min:1',
        'common_bath' => 'required|in:yes,no',
        'lift' => 'required|in:yes,no',
        'generator' => 'required|in:yes,no',
        'address' => 'required|string',
        'google_maps_link' => 'nullable|url',
    ]);

    $hotel = HotelDetails::findOrFail($id);
    $hotel->update([
        'hotel_name' => $request->hotel_name,
        'incharge_name' => $request->incharge_name,
        'contact_number' => $request->contact_number,
        'total_rooms' => $request->total_rooms,
        'common_bath' => $request->common_bath,
        'lift' => $request->lift,
        'generator' => $request->generator,
        'address' => $request->address,
        'google_maps_link'  => $request->google_maps_link,
    ]);

    return redirect()->route('hotel.index')->with('success', 'Hotel updated successfully!');
}

    // Delete Hotel
    public function destroy($id)
    {
        $hotel =HotelDetails::findOrFail($id);
        $hotel->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Hotel deleted successfully!');
    }
    public function actions($id)
{
    $hotel = HotelDetails::findOrFail($id);
    return view('hotels.actions', compact('hotel'));
}



public function checkAvailability($id)
{
    $hotel = HotelDetails::findOrFail($id);

    // Fetch all rooms status related to the hotel
    $roomStatuses = RoomStatus::where('hotel_id', $id)->get();

    // Filter rooms with available capacity
    $availableRooms = $roomStatuses->filter(function ($room) {
        return $room->available_capacity > 0;
    });

    return view('hotels.availability', compact('hotel', 'availableRooms'));
}

public function showHotelRooms(Request $request)
{
    $hotelId = $request->hotel_id;

    $hotel = HotelDetails::findOrFail($hotelId);

    $categories = RoomCategory::with('category')
        ->where('hotel_id', $hotelId)
        ->get();

    return view('hotels.availability', [
        'hotel' => $hotel,
        'categories' => $categories,
    ]);
}

 public function showHotelForm()
{
    $hotels = HotelDetails::all();
    return view('select_hotel', compact('hotels'));
}

public function getHotelDetails($id)
{
    $hotel = HotelDetails::find($id);
    return response()->json($hotel);
}

public function getAllHotels()
{
    $hotels = HotelDetails::all();
    return response()->json($hotels);
}

// Excel export
public function exportHotelsExcel()
{
    return Excel::download(new HotelsExport, 'hotels.xlsx');
}

}


