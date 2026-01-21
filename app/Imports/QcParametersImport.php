<?php

namespace App\Imports;

use App\Models\QcParameterTemplate;
use App\Models\ProductCategory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class QcParametersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (empty($row['parameter_name']) || empty($row['category_name'])) {
            return null; // Skip invalid
        }

        $category = ProductCategory::where('name', $row['category_name'])->first();
        if (!$category) return null; // Or create category? Safety first: skip.

        // Parse Options
        $options = null;
        if (!empty($row['options_comma_separated'])) {
            $options = array_map('trim', explode(',', $row['options_comma_separated']));
        }

        // Code Generation if missing
        $code = $row['code'];
        if (empty($code)) {
            $code = $category->code . '-' . strtoupper(substr(str_replace(' ', '', $row['parameter_name']), 0, 4)) . '-' . mt_rand(100, 999);
        }

        return QcParameterTemplate::updateOrCreate(
            [
                'category_id' => $category->id,
                'name' => $row['parameter_name']
            ],
            [
                'code' => $code,
                'type' => $row['type'] ?? 'text',
                'unit' => $row['unit'],
                'min_value' => $row['min_value'],
                'max_value' => $row['max_value'],
                'options' => $options,
                'is_mandatory' => (strtolower($row['mandatory'] ?? '') === 'yes' || $row['mandatory'] === '1'),
                'is_active' => (strtolower($row['active'] ?? '') === 'yes' || $row['active'] === '1'),
            ]
        );
    }
}
