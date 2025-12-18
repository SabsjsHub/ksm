<?php

namespace App\Models;
use App\Models\HotelDetails;


use Illuminate\Database\Eloquent\Model;

class BookedRoom extends Model
{
    protected $table = 'booked_rooms';

   protected $fillable = [
    'booking_id',
    'booking_type',
    'hotel_id',
    'room_number',
    'total_capacity',
    'mobile_number',
    'check_in_date',
    'check_out_date',
];

    public function hotel() {
        return $this->belongsTo(HotelDetails::class, 'hotel_id');
    }
    
}