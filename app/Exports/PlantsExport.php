<?php

namespace App\Exports;

use App\Models\Plant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PlantsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Plant::all(['name', 'code', 'location', 'is_active']);
    }

    public function headings(): array
    {
        return ['Name', 'Code', 'Location', 'Active'];
    }
}
