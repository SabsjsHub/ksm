<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;
    protected $table = 'forms';
    protected $fillable = [
        'event_id', 'filled_by', 'caller_name', 'created_by_user_id', 'name', 'father_name', 'phone', 'mid', 'aadhar_number', 'city', 'state',
        'aanchal', 'department', 'post', 'is_coming', 'accompanying_count', 'accompanying_members',
        'attendance_status', 'non_attendance_reason',
        'called_already_registered', 'already_registered_called_by', 'already_registered_called_by_user_id',
        'already_registered_called_at', 'already_registered_call_note',
        'travel_type', 'train_number', 'return_train_number',
        'check_in_date', 'check_out_date', 'check_in_time', 'check_out_time', 'stay_arrangement', 'status', 'remarks'
    ];

    protected $casts = [
        'accompanying_count' => 'integer',
        'accompanying_members' => 'array',
        'called_already_registered' => 'boolean',
        'already_registered_called_at' => 'datetime',
    ];

    public function alreadyRegisteredCaller()
    {
        return $this->belongsTo(User::class, 'already_registered_called_by_user_id');
    }

    public function accompanyingSummary(): string
    {
        $members = is_array($this->accompanying_members) ? $this->accompanying_members : [];
        if (empty($members)) {
            return 'N/A';
        }

        return collect($members)->map(function ($m) {
            $name = $m['name'] ?? '';
            $phone = !empty($m['phone']) ? ' (' . $m['phone'] . ')' : '';
            return trim($name . $phone);
        })->filter()->implode(', ');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function resolvedAttendanceStatus(): string
    {
        if (!empty($this->attendance_status)) {
            return $this->attendance_status;
        }
        return $this->is_coming ? 'COMING' : 'NOT_COMING';
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
    // public function bookedRoom()
    // {
    //     return $this->hasOne(BookedRoom::class, 'form_id', 'booking_id', 'id');
    // }
    public function bookedRooms()
{  
    return $this->hasMany(BookedRoom::class, 'booking_id', 'id')
                ->where('booking_type', 'vip');
}
// App\Models\Form.php
public function hotel()
    {
        return $this->hasOneThrough(HotelDetails::class, BookedRoom::class, 'booking_id', 'id', 'id', 'hotel_id');
    }
   // App\Models\Form.php

public function cityName()
{
    return $this->belongsTo(City::class, 'city'); // 'city' should match column name in forms table
}

public function stateName()
{
    return $this->belongsTo(State::class, 'state'); // 'state' should match column name in forms table
}

public function aanchalName()
{
    return $this->belongsTo(Aanchal::class, 'aanchal'); // 'aanchal' should match column name in forms table
}

}



