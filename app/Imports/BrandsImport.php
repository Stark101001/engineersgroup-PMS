<?php

namespace App\Imports;

use App\Models\Brand;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BrandsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty($row['name'])) return null;

        return Brand::updateOrCreate(
            ['name' => $row['name']],
            [
                'code' => $row['code'] ?? strtoupper(substr($row['name'], 0, 3)),
                'primary_industry' => $row['industry'],
                'key_feature' => $row['feature'],
                'is_active' => $row['active'] ?? true,
            ]
        );
    }
}
