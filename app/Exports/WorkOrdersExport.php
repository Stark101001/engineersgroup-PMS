<?php

namespace App\Exports;

use App\Models\WorkOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WorkOrdersExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return WorkOrder::with(['brand', 'plant', 'category'])->get();
    }

    public function headings(): array
    {
        return [
            'WO Number',
            'PO Number',
            'Invoice Number',
            'Customer Name',
            'Brand',
            'Plant',
            'Category',
            'Quantity',
            'Unit',
            'Status',
            'Remarks',
            'Order Date'
        ];
    }

    public function map($wo): array
    {
        return [
            $wo->wo_number,
            $wo->po_number,
            $wo->invoice_number,
            $wo->customer_name,
            $wo->brand->name ?? '',
            $wo->plant->name ?? '',
            $wo->category->name ?? '',
            $wo->quantity,
            $wo->unit,
            $wo->status,
            $wo->remarks,
            $wo->order_date,
        ];
    }
}
