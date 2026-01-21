<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;
use App\Models\QcParameterTemplate;

class ParamSeeder extends Seeder
{
    public function run(): void
    {
        echo "Starting ParamSeeder...\n";
        $categories = ProductCategory::with('brand')->get();
        echo "Found " . $categories->count() . " categories.\n";
        
        foreach ($categories as $category) {
            $brandName = $category->brand->name;
            $params = [];

            // Common Visual/Packaging Checks (Image Required)
            $params[] = ['name' => 'Visual Appearance', 'type' => 'image', 'mandatory' => true];
            $params[] = ['name' => 'Packaging Condition', 'type' => 'image', 'mandatory' => true];
            $params[] = ['name' => 'Label & Marking Check', 'type' => 'image', 'mandatory' => true];
            $params[] = ['name' => 'Gross Weight Check', 'type' => 'image', 'mandatory' => true]; 

             // Technical/Physical Checks (Mixed)
            if ($brandName === 'RUST-X') {
                $params[] = ['name' => 'pH Value', 'type' => 'number', 'min' => '6.5', 'max' => '7.5', 'unit' => 'pH'];
                $params[] = ['name' => 'VCI Concentration Test', 'type' => 'select', 'options' => ['Pass', 'Fail']];
                $params[] = ['name' => 'GSM / Thickness', 'type' => 'number', 'unit' => 'gsm/micron'];
                $params[] = ['name' => 'Salt Spray Test', 'type' => 'number', 'unit' => 'hours'];
                $params[] = ['name' => 'Film Clarity / Transparency', 'type' => 'select', 'options' => ['Clear', 'Hazy', 'Opaque']];
            
            } elseif ($brandName === 'DR. BIO') {
                $params[] = ['name' => 'Thickness Verification', 'type' => 'number', 'unit' => 'micron'];
                $params[] = ['name' => 'Tensile Strength', 'type' => 'number', 'unit' => 'kg/cm2'];
                $params[] = ['name' => 'Compostability Logo Check', 'type' => 'boolean'];
                $params[] = ['name' => 'Seal Strength', 'type' => 'number', 'unit' => 'N/15mm'];
                $params[] = ['name' => 'Odor / Smell Test', 'type' => 'select', 'options' => ['Neutral', 'Strong Odor']];

            } elseif ($brandName === 'TUFFPAULIN') {
                $params[] = ['name' => 'GSM Check', 'type' => 'number', 'unit' => 'gsm'];
                $params[] = ['name' => 'Seam Sealing Quality', 'type' => 'select', 'options' => ['Good', 'Average', 'Poor']];
                $params[] = ['name' => 'Eyelet Punching Check', 'type' => 'boolean'];
                $params[] = ['name' => 'Dart Impact Test', 'type' => 'number', 'unit' => 'g'];
                $params[] = ['name' => 'UV Resistance Check', 'type' => 'boolean'];

            } elseif ($brandName === 'FILLEZY') {
                $params[] = ['name' => 'Bursting Strength', 'type' => 'number', 'unit' => 'kg/cm2'];
                $params[] = ['name' => 'Air Retention Test', 'type' => 'select', 'options' => ['>24 Hours', '<24 Hours']];
                $params[] = ['name' => 'Paper GSM', 'type' => 'number', 'unit' => 'gsm'];
                $params[] = ['name' => 'Perforation Quality', 'type' => 'boolean'];
                $params[] = ['name' => 'Core Crushing Test', 'type' => 'boolean'];

            } elseif ($brandName === 'ZORBIT') {
                $params[] = ['name' => 'Moisture Absorption Capacity', 'type' => 'number', 'unit' => '%'];
                $params[] = ['name' => 'Packet Integrity / Leakage', 'type' => 'boolean'];
                $params[] = ['name' => 'Color Change Indicator', 'type' => 'select', 'options' => ['No Change', 'Changed (Pink)']];
                $params[] = ['name' => 'Sachet Weight', 'type' => 'number', 'unit' => 'g'];
                $params[] = ['name' => 'Print Quality', 'type' => 'boolean'];

            } elseif ($brandName === 'KEEP IT FRESH') {
                $params[] = ['name' => 'Ethylene Absorption Rate', 'type' => 'number', 'unit' => 'ml/g'];
                $params[] = ['name' => 'Sachet Leakage Check', 'type' => 'boolean'];
                $params[] = ['name' => 'Granule Appearance', 'type' => 'select', 'options' => ['Normal', 'Discolored']];
                $params[] = ['name' => 'Permeability Check', 'type' => 'boolean'];
                $params[] = ['name' => 'Weight Consistency', 'type' => 'boolean'];

            } else {
                // Generic for others
                $params[] = ['name' => 'Dimensions (L x W)', 'type' => 'text'];
                $params[] = ['name' => 'Material Quality Scan', 'type' => 'boolean'];
                $params[] = ['name' => 'Generic Param 1', 'type' => 'text'];
                $params[] = ['name' => 'Generic Param 2', 'type' => 'text'];
            }

            $order = 1;
            foreach ($params as $p) {
                 // Clean name for code
                 $cleanName = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $p['name']), 0, 4));
                 $pCode = $category->code . '-' . $cleanName . '-' . mt_rand(1000, 9999);
                 
                try {
                    QcParameterTemplate::firstOrCreate(
                        [
                            'category_id' => $category->id,
                            'name' => $p['name']
                        ],
                        [
                            'code' => $pCode,
                            'type' => $p['type'],
                            'unit' => $p['unit'] ?? null,
                            'min_value' => $p['min'] ?? null,
                            'max_value' => $p['max'] ?? null,
                            'options' => isset($p['options']) ? $p['options'] : null,
                            'is_mandatory' => $p['mandatory'] ?? ($p['type'] === 'image'),
                            'requires_image' => $p['type'] === 'image',
                            'sort_order' => $order++,
                            'is_active' => true
                        ]
                    );
                } catch (\Exception $e) {
                    echo "Error on {$category->name} - {$p['name']}: " . $e->getMessage() . "\n";
                }
            }
        }
        echo "ParamSeeder Finished.\n";
    }
}
