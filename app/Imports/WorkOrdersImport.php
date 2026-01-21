<?php

namespace App\Imports;

use App\Models\WorkOrder;
use App\Models\Brand;
use App\Models\Plant;
use App\Models\ProductCategory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class WorkOrdersImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Skip if mandatory fields missing
        if (empty($row['invoice_number']) || empty($row['brand'])) {
            return null;
        }

        // Lookup Relations
        $brand = Brand::where('name', $row['brand'])->first();
        if (!$brand) return null; // Or create?

        $plant = Plant::where('name', $row['plant'])->first();
        if (!$plant && $row['plant']) {
             $plant = Plant::first(); // Fallback? Or fail.
        }

        $category = ProductCategory::where('name', $row['category'])->where('brand_id', $brand->id)->first();
        if (!$category && $row['category']) {
             // Fallback to first category of brand
             $category = ProductCategory::where('brand_id', $brand->id)->first();
        }

        return new WorkOrder([
            'wo_number'     => $row['wo_number'] ?? 'WO-' . uniqid(),
            'po_number'     => $row['po_number'],
            'invoice_number'=> $row['invoice_number'],
            'customer_name' => $row['customer_name'],
            'brand_id'      => $brand->id,
            'plant_id'      => $plant->id ?? 1,
            'category_id'   => $category->id ?? 1,
            'quantity'      => $row['quantity'] ?? 0,
            'unit'          => $row['unit'] ?? 'Nos',
            'status'        => $row['status'] ?? 'pending_qc', // Allow status update?
            'remarks'       => $row['remarks'],
            'order_date'    => $row['order_date'] ?? now(),
            'created_by'    => auth()->id() ?? 1
        ]);
    }
}
