<?php

namespace App\Exports;

use App\Models\Form;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\Exportable;

class FormsExport implements FromCollection, WithHeadings, WithMapping
{
    use Exportable;

    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Form::with(['cityName', 'stateName', 'aanchalName', 'event']);

        if (!empty($this->filters['allowed_departments']) && is_array($this->filters['allowed_departments'])) {
            $query->whereIn('department', $this->filters['allowed_departments']);
        }
        
        // Apply filters if provided
        if (!empty($this->filters['event_id'])) {
            if ($this->filters['event_id'] === 'legacy') {
                $query->whereNull('event_id');
            } else {
                $query->where('event_id', $this->filters['event_id']);
            }
        }
        if (!empty($this->filters['name'])) {
            $query->where('name', 'like', '%' . $this->filters['name'] . '%');
        }
        
        if (!empty($this->filters['phone'])) {
            $query->where('phone', 'like', '%' . $this->filters['phone'] . '%');
        }
        
        
        if (!empty($this->filters['department'])) {
            $query->where('department', $this->filters['department']);
        }
        
        if (!empty($this->filters['post'])) {
            $query->where('post', $this->filters['post']);
        }
        
        if (isset($this->filters['is_coming']) && $this->filters['is_coming'] !== '') {
            $query->where('is_coming', $this->filters['is_coming']);
        }

        if (!empty($this->filters['filled_by'])) {
            if ($this->filters['filled_by'] === 'SELF') {
                $query->where(function ($q) {
                    $q->where('filled_by', 'SELF')->orWhereNull('filled_by');
                });
            } else {
                $query->where('filled_by', $this->filters['filled_by']);
            }
        }

        if (!empty($this->filters['attendance_status'])) {
            $statusFilter = $this->filters['attendance_status'];
            if ($statusFilter === 'COMING') {
                $query->where(function ($q) {
                    $q->where('attendance_status', 'COMING')
                      ->orWhere(function ($sub) {
                          $sub->whereNull('attendance_status')->where('is_coming', 1);
                      });
                });
            } elseif ($statusFilter === 'NOT_COMING') {
                $query->where(function ($q) {
                    $q->where('attendance_status', 'NOT_COMING')
                      ->orWhere(function ($sub) {
                          $sub->whereNull('attendance_status')->where('is_coming', 0);
                      });
                });
            } else {
                $query->where('attendance_status', $statusFilter);
            }
        }
        
        if (isset($this->filters['called_already_registered']) && $this->filters['called_already_registered'] !== '') {
            if ($this->filters['called_already_registered'] === '1') {
                $query->where('called_already_registered', true);
            } elseif ($this->filters['called_already_registered'] === '0') {
                $query->where(function ($q) {
                    $q->where('called_already_registered', false)->orWhereNull('called_already_registered');
                });
            }
        }

        if (!empty($this->filters['accommodation'])) {
            $query->where('stay_arrangement', $this->filters['accommodation']);
        }
        
        if (!empty($this->filters['check_in_date'])) {
            $query->whereDate('check_in_date', '>=', $this->filters['check_in_date']);
        }
        
        if (!empty($this->filters['check_out_date'])) {
            $query->whereDate('check_out_date', '<=', $this->filters['check_out_date']);
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Event',
            'Name',
            'Phone',
            'M-ID',
            'Aadhar Number',
            'City',
            'State',
            'Aanchal',
            'Post',
            'Department',
            'Filled By',
            'Calling Staff',
            'Called (Already Reg.)',
            'Called By (Already Reg.)',
            'Already Reg. Call Note',
            'Coming',
            'With Companions',
            'Companion Details',
            'Attendance Status',
            'Reason / Call Note',
            'Stay Arrangement',
            'Travel Type',
            'Train Number',
            'Check-In Date',
            'Check-Out Date',
            'Check-In Time',
            'Check-Out Time',
            'Created At',
            'Updated At',
        ];
    }

    public function map($form): array
    {
        return [
            $form->id ?? 'N/A',
            $form->event->title ?? 'Previous / Legacy',
            $form->name ?? 'N/A',
            $form->phone ?? 'N/A',
            $form->mid ?? 'N/A',
            $form->aadhar_number ?? 'N/A',
            $form->cityName->city_name ?? 'N/A',
            $form->stateName->state_name ?? 'N/A',
            $form->aanchalName->name ?? 'N/A',
            $form->post ?? 'N/A',
            $form->department ?? 'N/A',
            ($form->filled_by ?? 'SELF') === 'OFFICE_STAFF' ? 'Office Calling Staff' : 'Self',
            $form->caller_name ?? 'N/A',
            $form->called_already_registered ? 'Yes' : 'No',
            $form->already_registered_called_by ?? 'N/A',
            $form->already_registered_call_note ?? 'N/A',
            $form->is_coming == 1 ? 'Yes' : 'No',
            $form->accompanying_count ?? 0,
            $form->accompanyingSummary(),
            $form->resolvedAttendanceStatus(),
            $form->non_attendance_reason ?? 'N/A',
            $form->stay_arrangement ?? 'N/A',
            $form->travel_type ?? 'N/A',
            $form->train_number ?? 'N/A',
            $form->check_in_date ?? 'N/A',
            $form->check_out_date ?? 'N/A',
            $form->check_in_time ?? 'N/A',
            $form->check_out_time ?? 'N/A',
            $form->created_at ?? 'N/A',
            $form->updated_at ?? 'N/A',
        ];
    }
}
