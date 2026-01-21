<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Plant;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Brands
        $brandsData = [
            'GEO-SHIELD' => [
                'industry' => 'Manufacturing & Logistics',
                'feature' => 'Corrosion Prevention',
                'categories' => [
                    'GEO-SHIELD VCI Paper',
                    'GEO-SHIELD VCI Film',
                    'GEO-SHIELD VCI Oils',
                    'GEO-SHIELD VCI Emitters',
                    'GEO-SHIELD Rust Removers',
                    'GEO-SHIELD Aluminum Foil',
                    'GEO-SHIELD Desiccants',
                    'GEO-SHIELD VCI Powders',
                    'GEO-SHIELD Inhibitors',
                    'GEO-SHIELD Metal Fluids',
                    'GEO-SHIELD VCI Stretch',
                    'GEO-SHIELD VCI Shrink'
                ]
            ],
            'NATURE-PAC' => [
                'industry' => 'Packaging & Food',
                'feature' => 'Compostable & Eco-Friendly',
                'categories' => [
                    'NATURE-PAC Compostable Bags',
                    'NATURE-PAC Carry Bags',
                    'NATURE-PAC Mulch Films',
                    'NATURE-PAC Cutlery',
                    'NATURE-PAC Cling Wrap',
                    'NATURE-PAC Waste Liners',
                    'NATURE-PAC Straws',
                    'NATURE-PAC Gloves',
                    'NATURE-PAC Bio-Laminates',
                    'NATURE-PAC Shipping Mailers',
                    'NATURE-PAC Produce Bags',
                    'NATURE-PAC Paper Cups'
                ]
            ],
            'LIFE-EXTEND' => [
                'industry' => 'Agriculture & Food',
                'feature' => 'Shelf Life Extension',
                'categories' => [
                    'LIFE-EXTEND Absorbers',
                    'LIFE-EXTEND MAP Bags',
                    'LIFE-EXTEND Grape Guards',
                    'LIFE-EXTEND Banana Bags',
                    'LIFE-EXTEND Oxygen Absorbers',
                    'LIFE-EXTEND Gas Flush Systems',
                    'LIFE-EXTEND Humidity Pouches',
                    'LIFE-EXTEND Freshness Filters',
                    'LIFE-EXTEND Transport Blankets',
                    'LIFE-EXTEND Antimicrobial Mats',
                    'LIFE-EXTEND Fruit Pads',
                    'LIFE-EXTEND Shelf Life Sachets'
                ]
            ],
            'WEATHER-TUFF' => [
                'industry' => 'Industrial & Agriculture',
                'feature' => 'Weather-Resistant Covers',
                'categories' => [
                    'WEATHER-TUFF Tarpaulins',
                    'WEATHER-TUFF Pond Liners',
                    'WEATHER-TUFF Truck Covers',
                    'WEATHER-TUFF Const. Sheets',
                    'WEATHER-TUFF Greenhouse Films',
                    'WEATHER-TUFF Poultry Curtains',
                    'WEATHER-TUFF Canopy Covers',
                    'WEATHER-TUFF Fumigation',
                    'WEATHER-TUFF Ground Sheets',
                    'WEATHER-TUFF Hay Covers',
                    'WEATHER-TUFF Monsoon Sheds',
                    'WEATHER-TUFF Relief Tents',
                    'WEATHER-TUFF Vehicle Covers',
                    'WEATHER-TUFF Roof Liners'
                ]
            ],
            'CUSHION-AIR' => [
                'industry' => 'Packaging & Logistics',
                'feature' => 'Protective Cushioning',
                'categories' => [
                    'CUSHION-AIR Cushions',
                    'CUSHION-AIR Honeycomb Paper',
                    'CUSHION-AIR Void Fill',
                    'CUSHION-AIR Bubble Wrap',
                    'CUSHION-AIR Foam Cushions',
                    'CUSHION-AIR Pillows',
                    'CUSHION-AIR Envelopes',
                    'CUSHION-AIR Corner Protectors',
                    'CUSHION-AIR Dunnage Bags',
                    'CUSHION-AIR Sleeves',
                    'CUSHION-AIR Fragile Tape',
                    'CUSHION-AIR Pallet Covers',
                    'CUSHION-AIR Strapping Rolls',
                    'CUSHION-AIR Stretch Films'
                ]
            ],
            'DRY-TECH' => [
                'industry' => 'Pharmaceutical & Storage',
                'feature' => 'Moisture Control',
                'categories' => [
                    'DRY-TECH Silica Packets',
                    'DRY-TECH Container Desiccants',
                    'DRY-TECH Oxygen Absorbers',
                    'DRY-TECH Clay Desiccants',
                    'DRY-TECH Molecular Sieves',
                    'DRY-TECH Humid. Indicators',
                    'DRY-TECH Pharma Desiccants',
                    'DRY-TECH Cargo Dry Poles',
                    'DRY-TECH Activated Carbon',
                    'DRY-TECH Fiber Desiccants',
                    'DRY-TECH Anti-Mold Stickers',
                    'DRY-TECH Absorbent Pads'
                ]
            ]
        ];

        foreach ($brandsData as $brandName => $data) {
            $brand = Brand::updateOrCreate(
                ['name' => $brandName],
                [
                    'code' => strtoupper(str_replace(['.', ' ', '-'], '', $brandName)),
                    'primary_industry' => $data['industry'],
                    'key_feature' => $data['feature'],
                    'is_active' => true
                ]
            );

            // Create Categories for this Brand
            $sortOrder = 1;
            foreach ($data['categories'] as $catName) {
                // Deterministic and Unique Code Generation
                $cleanName = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $catName));
                $brandCode = $brand->code;
                // Use brand code + short name + uniqueness to avoid collisions
                $catCode = $brandCode . '-' . substr($cleanName, 0, 8);

                ProductCategory::firstOrCreate(
                    [
                        'code' => $catCode
                    ],
                    [
                        'brand_id' => $brand->id,
                        'name' => $catName,
                        'description' => "$catName for {$brandName}",
                        'sort_order' => $sortOrder++,
                        'is_active' => true
                    ]
                );
            }
            // End category creation for this brand
        }

        // 2. QC Parameters (Refresh logic)
        // We will loop through all categories and add parameters based on their brand context
        $categories = ProductCategory::with('brand')->get();

        foreach ($categories as $category) {
            $brandName = $category->brand->name;
            $params = [];

            // Common Visual/Packaging Checks (Image Required)
            $params[] = ['name' => 'Visual Appearance', 'type' => 'image', 'mandatory' => true];
            $params[] = ['name' => 'Packaging Condition', 'type' => 'image', 'mandatory' => true];
            $params[] = ['name' => 'Label & Marking Check', 'type' => 'image', 'mandatory' => true];
            $params[] = ['name' => 'Gross Weight Check', 'type' => 'image', 'mandatory' => true]; // Weight scale photo

            // Technical/Physical Checks (Mixed)
            if ($brandName === 'GEO-SHIELD') {
                $params[] = ['name' => 'pH Value', 'type' => 'number', 'min' => '6.5', 'max' => '7.5', 'unit' => 'pH'];
                $params[] = ['name' => 'VCI Concentration Test', 'type' => 'select', 'options' => ['Pass', 'Fail']];
                $params[] = ['name' => 'GSM / Thickness', 'type' => 'number', 'unit' => 'gsm/micron'];
                $params[] = ['name' => 'Salt Spray Test', 'type' => 'number', 'unit' => 'hours'];
                $params[] = ['name' => 'Film Clarity / Transparency', 'type' => 'select', 'options' => ['Clear', 'Hazy', 'Opaque']];

            } elseif ($brandName === 'NATURE-PAC') {
                $params[] = ['name' => 'Thickness Verification', 'type' => 'number', 'unit' => 'micron'];
                $params[] = ['name' => 'Tensile Strength', 'type' => 'number', 'unit' => 'kg/cm2'];
                $params[] = ['name' => 'Compostability Logo Check', 'type' => 'boolean'];
                $params[] = ['name' => 'Seal Strength', 'type' => 'number', 'unit' => 'N/15mm'];
                $params[] = ['name' => 'Odor / Smell Test', 'type' => 'select', 'options' => ['Neutral', 'Strong Odor']];

            } elseif ($brandName === 'WEATHER-TUFF') {
                $params[] = ['name' => 'GSM Check', 'type' => 'number', 'unit' => 'gsm'];
                $params[] = ['name' => 'Seam Sealing Quality', 'type' => 'select', 'options' => ['Good', 'Average', 'Poor']];
                $params[] = ['name' => 'Eyelet Punching Check', 'type' => 'boolean'];
                $params[] = ['name' => 'Dart Impact Test', 'type' => 'number', 'unit' => 'g'];
                $params[] = ['name' => 'UV Resistance Check', 'type' => 'boolean'];

            } elseif ($brandName === 'CUSHION-AIR') {
                $params[] = ['name' => 'Bursting Strength', 'type' => 'number', 'unit' => 'kg/cm2'];
                $params[] = ['name' => 'Air Retention Test', 'type' => 'select', 'options' => ['>24 Hours', '<24 Hours']];
                $params[] = ['name' => 'Paper GSM', 'type' => 'number', 'unit' => 'gsm'];
                $params[] = ['name' => 'Perforation Quality', 'type' => 'boolean'];
                $params[] = ['name' => 'Core Crushing Test', 'type' => 'boolean'];

            } elseif ($brandName === 'DRY-TECH') {
                $params[] = ['name' => 'Moisture Absorption Capacity', 'type' => 'number', 'unit' => '%'];
                $params[] = ['name' => 'Packet Integrity / Leakage', 'type' => 'boolean'];
                $params[] = ['name' => 'Color Change Indicator', 'type' => 'select', 'options' => ['No Change', 'Changed (Pink)']];
                $params[] = ['name' => 'Sachet Weight', 'type' => 'number', 'unit' => 'g'];
                $params[] = ['name' => 'Print Quality', 'type' => 'boolean'];

            } elseif ($brandName === 'LIFE-EXTEND') {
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

            // Create Attributes
            $order = 1;
            foreach ($params as $p) {
                // Generate a unique code per category
                // Use Category Code + Parameter Name slug + Random ID to ensure uniqueness
                $pCode = $category->code . '-' . strtoupper(substr(str_replace(' ', '', $p['name']), 0, 4)) . '-' . mt_rand(100, 999);

                try {
                    \App\Models\QcParameterTemplate::firstOrCreate(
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
                    echo "Failed to add param: {$p['name']} Error: " . $e->getMessage() . "\n";
                }
            }
        }


        // Deactivate old KIF...
        $plants = [
            'MUMBAI HUB',
            'CHENNAI SOUTH',
            'GURGAON UNIT-1',
            'NOIDA UNIT-2',
            'MANESAR 99',
            'CHENNAI',
            'MUMBAAI',
            'AHMEDABAD'
        ];

        foreach ($plants as $name) {
            $code = strtoupper(substr(str_replace(' ', '', $name), 0, 8));
            Plant::firstOrCreate(
                ['name' => $name],
                [
                    'code' => $code,
                    'location' => $name,
                    'is_active' => true
                ]
            );
        }
    }
}
