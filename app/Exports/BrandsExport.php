<?php

namespace App\Exports;

use App\Models\Brand;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BrandsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Brand::all(['name', 'code', 'primary_industry', 'key_feature', 'is_active']);
    }

    public function headings(): array
    {
        return ['Name', 'Code', 'Industry', 'Feature', 'Active'];
    }
}
