<?php
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FamilyBookingController;
use App\Http\Controllers\GroupBookingController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\BookingController;
use App\Models\FamilyMember;    
use Illuminate\Http\Request;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomAllotmentController;
use App\Exports\FamilyBookingExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth1;
use App\Http\Controllers\Admin\NewsController;
use App\Models\FamilyBooking;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\RoomReportController;



Route::delete('/family-booking/checkout/{id}', [FamilyBookingController::class, 'checkout'])->name('family-booking.checkout');
Route::delete('/group-booking/checkout/{id}', [GroupBookingController::class, 'checkout'])->name('group-booking.checkout');
Route::post('/vip-checkout/{id}', [FormController::class, 'checkout'])->name('vip.checkout');


Route::get('/admin/news/create', [NewsController::class, 'create'])->name('admin.news.create');
Route::post('/admin/news/store', [NewsController::class, 'store'])->name('admin.news.store');
Route::patch('/admin/news/toggle/{id}', [NewsController::class, 'toggle'])->name('admin.news.toggle');




Route::get('/login', [Auth1::class, 'showLogin'])->name('login');
Route::post('/login', [Auth1::class, 'login']);

Route::get('/register', [Auth1::class, 'showRegister'])->name('register');
Route::post('/register', [Auth1::class, 'register']);

Route::post('/logout', [Auth1::class, 'logout'])->name('logout');





Route::get('/admin/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('admin.dashboard');


Route::get('/hotel/{hotel}/book', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');



Route::get('/get-family-members/{id}', function ($id) {
    $members = FamilyMember::where('family_id', $id)->get();
    return response()->json($members);
});



Route::get('/export-forms', [FormController::class, 'exportForms'])->name('forms.export');
Route::get('/export-forms-detail', [FormController::class, 'exportFormsDetail'])->name('forms.export.detail');


Route::get('/group-bookings', [GroupBookingController::class, 'index'])->name('group.booking');
Route::post('/group-booking/store', [GroupBookingController::class, 'store'])->name('group.booking.store');// data ko save ke liye 
Route::get('/group-booking/create', [GroupBookingController::class, 'create'])
    ->middleware('auth')
    ->name('group.booking.create');

Route::get('/group-bookings/{id}/edit', [GroupBookingController::class, 'edit'])->name('group.booking.edit'); // Edit Form
Route::put('/group-bookings/{id}', [GroupBookingController::class, 'update'])->name('group.booking.update'); // Update
Route::delete('/group-bookings/{id}', [GroupBookingController::class, 'destroy'])->name('group.booking.destroy'); // Delete
Route::get('/admin/group-booking/members/{id}', [GroupBookingController::class, 'showMembers'])->name('group.booking.members');
// Route to fetch group members
Route::get('/admin/group-booking/{id}/members', [GroupBookingController::class, 'getMembers']);




Route::get('/', [HomeController::class, 'index'])->name('home');//home page ke liye


Route::get('/form', function () {
    $status = \Illuminate\Support\Facades\Storage::disk('local')->get('registration_status.txt') ?? 'open';
    if ($status === 'closed') {
        return view('registration_closed');
    }
    return view('form');
})->name('form');//form view ke liye

Route::get('/registration-closed', function () {
    return view('registration_closed');
})->name('registration.closed');//registration closed page

Route::post('/admin/toggle-registration', [App\Http\Controllers\DashboardController::class, 'toggleRegistration'])->name('admin.toggle.registration');
Route::post('/submit-form', [FormController::class, 'store']);

// CSRF Token Refresh Route
Route::get('/refresh-csrf', function () {
    return response()->json(['token' => csrf_token()]);
});

Route::post('/submit-travel-form', [FormController::class, 'storeTravel']);

Route::get('/admin/forms', [FormController::class, 'index'])->name('admin.forms');


Route::get('/family-booking', [FamilyBookingController::class, 'index'])
    ->middleware('auth')
    ->name('family-booking.index');
Route::post('/family-booking/store', [FamilyBookingController::class, 'store'])->name('family-booking.store');
Route::get('/family-booking/create', [FamilyBookingController::class, 'create'])->name('family-booking.create');
Route::get('/family-booking/{id}/edit', [FamilyBookingController::class, 'edit'])->name('family-booking.edit');
Route::put('/family-booking/{id}', [FamilyBookingController::class, 'update'])->name('family-booking.update');
Route::delete('/family-booking/{id}', [FamilyBookingController::class, 'destroy'])->name('family-booking.destroy');



Route::get('/other_form', function () {
    return view('other_form');
})->name('other_form');

Route::get('/form_view', function () {
    return view('form_view');
})->name('form_view');  

Route::get('/form_data_dar', function () {
    return view('form_data_dar');
})->middleware('auth')->name('form_data_dar');


Route::get('/formsreport', [FormController::class, 'index'])->name('forms.index');
Route::post('/forms', [FormController::class, 'store'])->name('forms.store');
Route::get('/forms/{id}/edit', [FormController::class, 'edit'])->name('forms.edit');
Route::put('/forms/{id}', [FormController::class, 'update'])->name('forms.update');
Route::delete('/forms/{id}', [FormController::class, 'destroy'])->name('forms.destroy');
Route::post('/submit-form', [FormController::class, 'store']);
Route::post('/check-duplicate', [FormController::class, 'checkDuplicate']);

Route::get('/thank-you/{booking_id?}', function ($booking_id = null) {
    return view('thankyou', compact('booking_id'));
})->name('thankyou');



Route::get('/hotels', [HotelController::class, 'index'])
    ->middleware('auth')
    ->name('hotel.index');
Route::get('/hotels/create', [HotelController::class, 'create'])->name('hotel.create');
Route::post('/hotels/store', [HotelController::class, 'store'])->name('hotel.store');
Route::get('/hotels/{id}', [HotelController::class, 'show'])->name('hotel.show');
Route::get('/hotels/{id}/edit', [HotelController::class, 'edit'])->name('hotel.edit');
Route::put('/hotels/{id}', [HotelController::class, 'update'])->name('hotel.update');
Route::delete('/hotels/{id}', [HotelController::class, 'destroy'])->name('hotel.destroy');
Route::get('/hotels/{hotel}/rooms', [RoomController::class, 'create'])->name('room.create');
Route::post('/hotels/rooms/store', [RoomController::class, 'store'])->name('room.store');
Route::get('/hotel/{id}/actions', [HotelController::class, 'actions'])->name('hotel.actions');
Route::get('/hotel/{id}/availability', [RoomController::class, 'availability'])->name('room.availability'); 

Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');



Route::post('/allot-room-process', [RoomAllotmentController::class, 'processAllotment'])->name('allot.room.process');
Route::get('/room-allotment', [RoomAllotmentController::class, 'showRoomAllotmentPage'])->name('room.allotment.page');
Route::post('/get-rooms', [RoomAllotmentController::class, 'getHotelRooms'])->name('get.hotel.rooms');
// Show hotel selection page
Route::get('/room-allotment', [RoomAllotmentController::class, 'showRoomAllotmentPage'])->name('room.allotment.page');

// Get rooms for the selected hotel
Route::post('/get-rooms', [RoomAllotmentController::class, 'getHotelRooms'])->name('get.hotel.rooms');


Route::get('/alot-room', [RoomAllotmentController::class, 'show'])->name('alot.room');
Route::post('/alot-room-store', [RoomAllotmentController::class, 'store'])->name('alot.room.store');



// Define a route to fetch room details via AJAX
Route::get('/room-details/{id}', [RoomController::class, 'getRoomDetails'])->name('room.details');



Route::get('/hotel-rooms', [HotelController::class, 'showHotelRooms'])->name('hotel.availability');



Route::get('/export-family-booking', [FamilyBookingController::class, 'export'])->name('family-booking.export');
Route::get('/export-group-bookings', [GroupBookingController::class, 'export'])->name('export.group.bookings');




Route::post('/check-aadhar', [FamilyBookingController::class, 'checkAadhar'])->name('check.aadhar');
Route::get('/check-aadhar', [GroupBookingController::class, 'checkAadhar'])->name('check.aadhar');



Route::get('/feedback', [FeedbackController::class, 'showForm'])->name('feedback.form');
Route::post('/feedback', [FeedbackController::class, 'submitForm'])->name('feedback.submit');
Route::get('/admin/feedback', [FeedbackController::class, 'index'])->name('admin.feedback.index');

Route::get('/location', function () {
    return view('location');
})->name('location.show');

Route::get('/rooms/export/{hotel_id}', [RoomController::class, 'export'])->name('rooms.export');
Route::get('/rooms/export-all', [RoomController::class, 'exportAll'])->name('rooms.export.all');

Route::get('/select-hotel', [HotelController::class, 'showHotelForm'])->name('select.hotel');
Route::get('/get-hotel-details/{id}', [HotelController::class, 'getHotelDetails'])->name('get.hotel.details');
Route::get('/get-all-hotels', [HotelController::class, 'getAllHotels']);
Route::get('hotels/download-excel', [HotelController::class, 'exportHotelsExcel'])->name('hotels.download.excel');

Route::get('/admin/room-features-page', [AdminController::class, 'showRoomFeatureOnlyPage']);
Route::get('/admin/room-features/{hotelId}', [AdminController::class, 'hotelRoomFeatures']);
Route::get('/admin/export-room-features/{hotelId}', [AdminController::class, 'exportRoomFeatures']);

Route::get('/admin/reports', function () {
    return view('admin.reports');
})->name('admin.reports');


Route::get('/admin/room-report', [App\Http\Controllers\Admin\RoomReportController::class, 'index'])->name('admin.room.report');

Route::get('/admin/room-report/export', [App\Http\Controllers\Admin\RoomReportController::class, 'export'])->name('admin.room.report.export');


Route::get('/export/family-members', [FamilyBookingController::class, 'exportFamilyWithMembers'])->name('family.members.export');
Route::get('/export/group-members', [GroupBookingController::class, 'exportGroupWithMembers'])->name('group.members.export');


Route::get('/thankyou/family/{id}', function ($id) {    
    return view('thankyou_family', ['id' => $id]);
})->name('family.thankyou');


Route::view('/booking-pdf', 'user-pdf-form')->name('user.booking.form');
Route::get('/generate-booking-pdf', [App\Http\Controllers\BookingPdfController::class, 'generate'])->name('user.booking.pdf');


Route::get('/room-category/edit/{id}', [RoomController::class, 'edit'])->name('room-category.edit');
Route::put('/room-category/update/{id}', [RoomController::class, 'update'])->name('room-category.update');
Route::post('/room-category/delete-room/{id}', [RoomController::class, 'deleteRoom'])->name('room-category.delete-room');




Route::delete('/room-category/delete/{id}', [RoomController::class, 'destroy'])->name('room-category.delete');

Route::get('/room-features/edit/{category_id}/{hotel_id}', [RoomController::class, 'editRoomFeatures'])->name('room-features.edit');
Route::post('/room-features/update', [RoomController::class, 'updateRoomFeatures'])->name('room-features.update');


Route::get('/admin/room-booking-report', [RoomReportController::class, 'roomBookingReport'])->name('admin.room.booking.report');
Route::get('/admin/room-booking-report/pdf', [RoomReportController::class, 'roomBookingReportPdf'])->name('admin.room.booking.report.pdf');

