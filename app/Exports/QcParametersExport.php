<?php

namespace App\Exports;

use App\Models\QcParameterTemplate;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class QcParametersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return QcParameterTemplate::with('category.brand')->get();
    }

    public function headings(): array
    {
        return [
            'Category Name',
            'Parameter Name', 
            'Code', 
            'Type', 
            'Unit', 
            'Min Value', 
            'Max Value', 
            'Options (Comma Separated)', 
            'Mandatory', 
            'Active'
        ];
    }

    public function map($param): array
    {
        $options = $param->options;
        $optionsStr = is_array($options) ? implode(',', $options) : $options;

        return [
            $param->category->name ?? '',
            $param->name,
            $param->code,
            $param->type,
            $param->unit,
            $param->min_value,
            $param->max_value,
            $optionsStr,
            $param->is_mandatory ? 'Yes' : 'No',
            $param->is_active ? 'Yes' : 'No',
        ];
    }
}
