<?php

namespace App\Exports;

use App\Models\Form;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\Exportable;

class FormsExportDetail implements FromCollection, WithHeadings, WithMapping
{
    use Exportable;

    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Form::query();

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
            'Name',
            'Father\'s Name',
            'Phone',
            'M-ID',
            'Aadhar Number',
            'City Code',
            'State Code',
            'Aanchal Code',
            'Check-In Date',
            'Check-In Time',
            'Check-Out Date',
            'Check-Out Time',
            'Created At',
            'Remark',
        ];
    }

    public function map($form): array
    {
        return [
            $form->id ?? 'N/A',
            $form->name ?? 'N/A',
            $form->father_name ?? 'N/A',
            $form->phone ?? 'N/A',
            $form->mid ?? 'N/A',
            $form->aadhar_number ?? 'N/A',
            $form->city ?? 'N/A',
            $form->state ?? 'N/A',
            $form->aanchal ?? 'N/A',
            $form->check_in_date ?? 'N/A',
            $form->check_in_time ?? 'N/A',
            $form->check_out_date ?? 'N/A',
            $form->check_out_time ?? 'N/A',
            $form->created_at ? $form->created_at->format('d-m-Y H:i') : 'N/A',
            trim(($form->department ?? '') . ' | ' . ($form->post ?? '')),
        ];
    }
}
