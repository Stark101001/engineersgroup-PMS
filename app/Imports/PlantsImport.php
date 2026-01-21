<?php

namespace App\Imports;

use App\Models\Plant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PlantsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty($row['name'])) return null;

        return Plant::updateOrCreate(
            ['name' => $row['name']],
            [
                'code' => $row['code'] ?? strtoupper(substr($row['name'], 0, 3)),
                'location' => $row['location'] ?? $row['name'],
                'is_active' => $row['active'] ?? true,
            ]
        );
    }
}
