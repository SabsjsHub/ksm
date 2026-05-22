<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use Illuminate\Support\Facades\Log;
use Exception;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FormsExport;
use Maatwebsite\Excel\Excel as ExcelFormat;
use App\Models\Hotel;
use App\Models\RoomCategory;
use App\Models\HotelDetails;
use App\Models\BookedRoom;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class FormController extends Controller 
{


public function showBookings()
    {
        // Assuming you're fetching bookings and hotel details
        $bookings = Form::paginate(10);
    
        // For each booking, fetch hotel details
        $hotels = HotelDetails::all();
    
        return view('admin.forms', compact('bookings', 'hotels'));
    }





   
public function index(Request $request)
{
    $query = Form::with(['cityName', 'stateName', 'aanchalName']);
    
    // Filter by Name
    if ($request->filled('name')) {
        $query->where('name', 'like', '%' . $request->name . '%');
    }
    
    // Filter by Phone
    if ($request->filled('phone')) {
        $query->where('phone', 'like', '%' . $request->phone . '%');
    }
    
    
    // Filter by Department
    if ($request->filled('department')) {
        $query->where('department', $request->department);
    }
    
    // Filter by Post
    if ($request->filled('post')) {
        $query->where('post', $request->post);
    }
    
    // Filter by Coming Status
    if ($request->filled('is_coming')) {
        $query->where('is_coming', $request->is_coming);
    }
    
    // Filter by Accommodation
    if ($request->filled('accommodation')) {
        $query->where('stay_arrangement', $request->accommodation);
    }
    
    // Filter by Check-in Date
    if ($request->filled('check_in_date')) {
        $query->whereDate('check_in_date', '>=', $request->check_in_date);
    }
    
    // Filter by Check-out Date
    if ($request->filled('check_out_date')) {
        $query->whereDate('check_out_date', '<=', $request->check_out_date);
    }
    
    $forms = $query->paginate(7)->appends($request->all());
    
    return view('admin.forms', compact('forms'));
}



    // ✅ Show form for editing
    public function edit($id) 
    {
        $form = Form::findOrFail($id);
        return view('admin.edit_form', compact('form'));
    }

    
    
    // ✅ Store new form data (AJAX Supported)


public function store(Request $request)
{
    // If "Other" post is selected, save the custom text as the post
    if ($request->post === 'OTHER' && $request->filled('other_post_text')) {
        $request->merge(['post' => $request->other_post_text]);
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|digits:10',
        'mid' => 'nullable|string|max:255',
        'aadhar_number' => 'nullable|digits:12|unique:forms,aadhar_number',
        'department' => 'required|string|max:255',
        'is_coming' => 'required|boolean',
        'train_number' => 'nullable|string|max:50',
        'remarks'      => 'nullable|string|max:1000',
    ]);

    try {
        $form = Form::create($request->all());

$customBookingId = 100 + $form->id;
        $date = now()->format('d-m-Y');
$message = "JJ, JGR Booking ID: $customBookingId  Date: $date Your registration has been successfully completed. SABSJS";

        // Send SMS      
        $this->sendSms($form->phone, $message);

        return response()->json([
            'message' => 'Form submitted successfully!',
            'data' => $form
        ], 201);

    } catch (Exception $e) {
        Log::error('Form Submission Error: ' . $e->getMessage());

        return response()->json([
            'message' => 'Something went wrong!',
        ], 500);
    }
}

private function sendSms($number, $message, $dlttempid = 1007932841660700100)
{
    $user     = "JainSangh";
    $password = "Jain@12";
    $senderid = "ABSJHO";
    $channel  = "trans";
    $dcs      = "0";
    $flashsms = "0";
    $route    = "4";
    $peid     = "1001071123690830532";

    $params = [
        'user'          => $user,
        'password'      => $password,
        'senderid'      => $senderid,
        'channel'       => $channel,
        'DCS'           => $dcs,
        'flashsms'      => $flashsms,
        'number'        => $number,
        'text'          => $message,
        'route'         => $route,
        'PEID'          => $peid,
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




    public function checkDuplicate(Request $request)
{
    $exists = Form::where('aadhar_number', $request->aadhar_number)
                  ->exists();

    return response()->json(['exists' => $exists]);
}

    
public function update(Request $request, $id) 
{
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|digits:10',
        'mid' => 'nullable|string|max:255',
        'department' => 'required|string|max:255',
        'is_coming' => 'required|boolean',
        'stay_arrangement' => 'nullable|string|max:255', // रहने की व्यवस्था वैकल्पिक
        'travel_details' => 'nullable|string|max:1000', // यात्रा विवरण वैकल्पिक
    ]);

    $form = Form::findOrFail($id);

    // डेटा अपडेट करने के लिए चेक करें
    $updateData = $request->only(['name', 'phone', 'mid', 'department', 'is_coming']);

    // अगर Family आ रही है (is_coming = 1), तो रहने की व्यवस्था भी अपडेट करें
    if ($request->is_coming == 1) {
        $updateData['stay_arrangement'] = $request->stay_arrangement ?? null;

        // अगर संघ की व्यवस्था चुनी गई है, तो यात्रा विवरण भी अपडेट करें
        if ($request->stay_arrangement == 'संघ की व्यवस्था') {
            $updateData['travel_details'] = $request->travel_details ?? null;
        }
    }

    // अपडेट करें
    $form->update($updateData);

    return redirect()->route('forms.index')->with('success', 'Form updated successfully!');
}

    // ✅ Delete form
    public function destroy($id) 
    {
        $form = Form::findOrFail($id);
        $form->delete();

        return redirect()->route('forms.index')->with('success', 'Form deleted successfully!');
    }

    

public function exportForms(Request $request)
{
    $filters = $request->only(['name', 'phone', 'department', 'post', 'is_coming', 'accommodation', 'check_in_date', 'check_out_date']);
    return Excel::download(new FormsExport($filters), 'forms.xlsx', ExcelFormat::XLSX);
}

public function exportFormsDetail(Request $request)
{
    $filters = $request->only(['name', 'phone', 'department', 'post', 'is_coming', 'accommodation', 'check_in_date', 'check_out_date']);
    return Excel::download(new \App\Exports\FormsExportDetail($filters), 'forms-detail.xlsx', ExcelFormat::XLSX);
}

public function checkout($id)
{
    // 1. Delete booked room entries for this VIP booking
    BookedRoom::where('booking_id', $id)
              ->where('booking_type', 'vip')
              ->delete();

    // 2. Update status of the booking in forms table
    \App\Models\Form::where('id', $id)->update(['status' => 'checkout']);

    return redirect()->back()->with('success', 'VIP Check-out successful. Room removed and status updated.');
}


}



