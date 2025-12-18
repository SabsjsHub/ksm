<?php

namespace App\Exports;

use App\Models\BookedRoom;
use App\Models\Form;
use App\Models\FamilyBooking;
use App\Models\GroupBooking;
use App\Models\HotelDetails;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RoomReportExport implements FromCollection, WithHeadings
{
    protected $filters;


 public function headings(): array
{
    return [
        'Room Number',
        'Hotel Name',
        'Booking Type',
        'Booking ID', // ✅ New column
        'Booked By',
        'Check-Out Date',
    ];
}



    public function __construct(array $filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = BookedRoom::query();

        if (!empty($this->filters['room_number'])) {
            $query->where('room_number', 'like', '%' . $this->filters['room_number'] . '%');
        }

        if (!empty($this->filters['booking_type'])) {
            $query->where('booking_type', $this->filters['booking_type']);
        }

        if (!empty($this->filters['hotel_name'])) {
            $query->whereHas('hotel', function ($q) {
                $q->where('hotel_name', 'like', '%' . $this->filters['hotel_name'] . '%');
            });
        }

        $bookedRooms = $query->latest()->get();

        $rows = [];

        foreach ($bookedRooms as $room) {
            $name = '-';
            $checkout = '-';
            $hotelName = '-';

            $hotel = HotelDetails::find($room->hotel_id);
            if ($hotel) {
                $hotelName = $hotel->hotel_name ?? '-';
            }

            switch ($room->booking_type) {
                case 'vip':
                    $vip = Form::find($room->booking_id);
                    if ($vip) {
                        $name = $vip->name ?? '-';
                        $checkout = $vip->check_out_date ?? '-';
                    }
                    break;

                case 'family':
                    $family = FamilyBooking::find($room->booking_id);
                    if ($family) {
                        $name = $family->name ?? '-';
                        $checkout = $family->check_out_date ?? '-';
                    }
                    break;

                case 'group':
                    $group = GroupBooking::find($room->booking_id);
                    if ($group) {
                        $name = $group->name ?? '-';
                        $checkout = $group->check_out_date ?? '-';
                    }
                    break;
            }

            if (!empty($this->filters['name']) && stripos($name, $this->filters['name']) === false) {
                continue;
            }

            if (!empty($this->filters['check_out_date']) && $checkout !== $this->filters['check_out_date']) {
                continue;
            }

            $rows[] = [
    'Room Number'    => $room->room_number,
    'Hotel Name'     => $hotelName,
    'Booking Type'   => ucfirst($room->booking_type),
    'Booking ID'     => $room->booking_id + 100, // ✅ Booking ID + 100
    'Booked By'      => $name,
    'Check-Out Date' => $checkout,
];

        }

        return collect($rows);
    }
}
