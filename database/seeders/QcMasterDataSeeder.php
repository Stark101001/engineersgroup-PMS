<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Plant;
use App\Models\ProductCategory;
use App\Models\QcParameterTemplate;
use Illuminate\Database\Seeder;

class QcMasterDataSeeder extends Seeder
{
    public function run(): void
    {
        /*
        // Create Engineers Group Brands
        $brands = [
            ['name' => 'GEO-SHIELD', 'code' => 'GEOSHIELD', 'description' => 'VCI Products & Rust Prevention Solutions'],
            ['name' => 'CUSHION-AIR', 'code' => 'CUAIR', 'description' => 'Air Cushions & Protective Packaging'],
            ['name' => 'WEATHER-TUFF', 'code' => 'WETUFF', 'description' => 'Tarpaulins & Industrial Covers'],
            ['name' => 'NATURE-PAC', 'code' => 'NATPAC', 'description' => 'Compostable & Biodegradable Products'],
            ['name' => 'ECO-WASTE', 'code' => 'ECOWASTE', 'description' => 'Garbage Bags & Waste Management'],
            ['name' => 'SAFE-FLEX', 'code' => 'SAFELX', 'description' => 'Specialty Packaging Solutions'],
        ];

        foreach ($brands as $brandData) {
            $brand = Brand::create($brandData);

            // Create sample plant for each brand
            Plant::create([
                'brand_id' => $brand->id,
                'name' => $brand->name . ' Plant 1',
                'code' => strtoupper($brand->code) . '-P1',
                'location' => 'Noida, UP',
                'is_active' => true,
            ]);
        }

        // Create Product Categories with QC Parameters
        $geoshieldBrand = Brand::where('code', 'GEOSHIELD')->first();
        $this->createRustXCategories($geoshieldBrand);

        $cuairBrand = Brand::where('code', 'CUAIR')->first();
        $this->createFillezyCategories($cuairBrand);

        $wetuffBrand = Brand::where('code', 'WETUFF')->first();
        $this->createTuffCategories($wetuffBrand);

        $natpacBrand = Brand::where('code', 'NATPAC')->first();
        $this->createBiopacCategories($natpacBrand);
        */
    }

    private function createRustXCategories(Brand $brand): void
    {
        // VCI Paper
        $vciPaper = ProductCategory::create([
            'brand_id' => $brand->id,
            'name' => 'VCI Paper',
            'code' => 'vci_paper',
            'description' => 'Volatile Corrosion Inhibitor Paper',
            'sort_order' => 1,
        ]);

        $this->createParameters($vciPaper, [
            ['name' => 'GSM (Weight)', 'code' => 'gsm', 'type' => 'number', 'unit' => 'gsm', 'expected_value' => '75-100', 'min_value' => '70', 'max_value' => '110'],
            ['name' => 'Coating Quality', 'code' => 'coating', 'type' => 'select', 'options' => ['Excellent', 'Good', 'Average', 'Poor']],
            ['name' => 'Color Consistency', 'code' => 'color', 'type' => 'select', 'options' => ['Uniform', 'Slight Variation', 'Uneven']],
            ['name' => 'Moisture Content', 'code' => 'moisture', 'type' => 'number', 'unit' => '%', 'expected_value' => '<8', 'max_value' => '8'],
            ['name' => 'VCI Concentration Test', 'code' => 'vci_test', 'type' => 'boolean', 'requires_image' => true],
            ['name' => 'Visual Defects', 'code' => 'defects', 'type' => 'text', 'requires_image' => true],
        ]);

        // VCI Plastic/Poly
        $vciPlastic = ProductCategory::create([
            'brand_id' => $brand->id,
            'name' => 'VCI Plastic Film',
            'code' => 'vci_plastic',
            'description' => 'VCI Polyethylene Films & Bags',
            'sort_order' => 2,
        ]);

        $this->createParameters($vciPlastic, [
            ['name' => 'Thickness', 'code' => 'thickness', 'type' => 'number', 'unit' => 'microns', 'expected_value' => '50-100', 'min_value' => '45', 'max_value' => '110'],
            ['name' => 'Tensile Strength', 'code' => 'tensile', 'type' => 'number', 'unit' => 'kg/cm²'],
            ['name' => 'Seal Strength', 'code' => 'seal', 'type' => 'select', 'options' => ['Strong', 'Medium', 'Weak']],
            ['name' => 'Print Quality', 'code' => 'print', 'type' => 'select', 'options' => ['Clear', 'Faded', 'Smudged'], 'requires_image' => true],
            ['name' => 'VCI Concentration', 'code' => 'vci_conc', 'type' => 'boolean'],
            ['name' => 'Bag Dimensions', 'code' => 'dimensions', 'type' => 'text', 'unit' => 'inches'],
        ]);

        // Rust Preventive Oil
        $rustOil = ProductCategory::create([
            'brand_id' => $brand->id,
            'name' => 'Rust Preventive Oil',
            'code' => 'rust_oil',
            'description' => 'Industrial Rust Prevention Oils',
            'sort_order' => 3,
        ]);

        $this->createParameters($rustOil, [
            ['name' => 'Viscosity', 'code' => 'viscosity', 'type' => 'number', 'unit' => 'cSt'],
            ['name' => 'Flash Point', 'code' => 'flash_point', 'type' => 'number', 'unit' => '°C', 'min_value' => '60'],
            ['name' => 'Color', 'code' => 'color', 'type' => 'select', 'options' => ['Clear', 'Light Brown', 'Dark Brown']],
            ['name' => 'Odor', 'code' => 'odor', 'type' => 'select', 'options' => ['Mild', 'Strong', 'None']],
            ['name' => 'Salt Spray Test (Hours)', 'code' => 'salt_spray', 'type' => 'number', 'unit' => 'hours'],
            ['name' => 'Sample Image', 'code' => 'sample_img', 'type' => 'image', 'requires_image' => true],
        ]);
    }

    private function createFillezyCategories(Brand $brand): void
    {
        $airCushion = ProductCategory::create([
            'brand_id' => $brand->id,
            'name' => 'Air Cushions',
            'code' => 'air_cushion',
            'description' => 'Inflatable Air Cushions for Packaging',
            'sort_order' => 1,
        ]);

        $this->createParameters($airCushion, [
            ['name' => 'Film Thickness', 'code' => 'thickness', 'type' => 'number', 'unit' => 'microns'],
            ['name' => 'Air Retention (24hr)', 'code' => 'air_retention', 'type' => 'boolean'],
            ['name' => 'Seal Quality', 'code' => 'seal', 'type' => 'select', 'options' => ['Excellent', 'Good', 'Poor']],
            ['name' => 'Cushion Size', 'code' => 'size', 'type' => 'text'],
            ['name' => 'Visual Inspection', 'code' => 'visual', 'type' => 'text', 'requires_image' => true],
        ]);

        $bubbleWrap = ProductCategory::create([
            'brand_id' => $brand->id,
            'name' => 'Bubble Wrap',
            'code' => 'bubble_wrap',
            'description' => 'Protective Bubble Wrap Films',
            'sort_order' => 2,
        ]);

        $this->createParameters($bubbleWrap, [
            ['name' => 'Bubble Size', 'code' => 'bubble_size', 'type' => 'select', 'options' => ['Small', 'Medium', 'Large']],
            ['name' => 'Film Thickness', 'code' => 'thickness', 'type' => 'number', 'unit' => 'microns'],
            ['name' => 'Pop Test', 'code' => 'pop_test', 'type' => 'boolean'],
            ['name' => 'Roll Width', 'code' => 'width', 'type' => 'number', 'unit' => 'inches'],
        ]);
    }

    private function createTuffCategories(Brand $brand): void
    {
        $tarpaulin = ProductCategory::create([
            'brand_id' => $brand->id,
            'name' => 'Tarpaulin',
            'code' => 'tarpaulin',
            'description' => 'Heavy Duty Tarpaulins',
            'sort_order' => 1,
        ]);

        $this->createParameters($tarpaulin, [
            ['name' => 'GSM', 'code' => 'gsm', 'type' => 'number', 'unit' => 'gsm'],
            ['name' => 'Weave Count', 'code' => 'weave', 'type' => 'text'],
            ['name' => 'Water Resistance', 'code' => 'water_test', 'type' => 'boolean', 'requires_image' => true],
            ['name' => 'UV Treatment', 'code' => 'uv_treatment', 'type' => 'boolean'],
            ['name' => 'Eyelet Quality', 'code' => 'eyelet', 'type' => 'select', 'options' => ['Good', 'Average', 'Poor']],
            ['name' => 'Color Fastness', 'code' => 'color_fast', 'type' => 'select', 'options' => ['Excellent', 'Good', 'Poor']],
        ]);
    }

    private function createBiopacCategories(Brand $brand): void
    {
        $compostable = ProductCategory::create([
            'brand_id' => $brand->id,
            'name' => 'Compostable Bags',
            'code' => 'compostable_bags',
            'description' => 'Biodegradable Compostable Bags',
            'sort_order' => 1,
        ]);

        $this->createParameters($compostable, [
            ['name' => 'Thickness', 'code' => 'thickness', 'type' => 'number', 'unit' => 'microns'],
            ['name' => 'Compostability Certificate', 'code' => 'cert', 'type' => 'boolean'],
            ['name' => 'Bag Dimensions', 'code' => 'dimensions', 'type' => 'text'],
            ['name' => 'Print Quality', 'code' => 'print', 'type' => 'select', 'options' => ['Clear', 'Faded'], 'requires_image' => true],
            ['name' => 'Seal Strength', 'code' => 'seal', 'type' => 'select', 'options' => ['Strong', 'Medium', 'Weak']],
        ]);

        $garbageBags = ProductCategory::create([
            'brand_id' => $brand->id,
            'name' => 'Garbage Bags',
            'code' => 'garbage_bags',
            'description' => 'Waste Collection Bags',
            'sort_order' => 2,
        ]);

        $this->createParameters($garbageBags, [
            ['name' => 'Thickness', 'code' => 'thickness', 'type' => 'number', 'unit' => 'microns'],
            ['name' => 'Capacity', 'code' => 'capacity', 'type' => 'number', 'unit' => 'liters'],
            ['name' => 'Tie Handle Quality', 'code' => 'handle', 'type' => 'select', 'options' => ['Good', 'Average', 'Poor']],
            ['name' => 'Odor Control', 'code' => 'odor', 'type' => 'boolean'],
            ['name' => 'Leak Test', 'code' => 'leak', 'type' => 'boolean', 'requires_image' => true],
        ]);
    }

    private function createParameters(ProductCategory $category, array $params): void
    {
        $order = 1;
        foreach ($params as $param) {
            QcParameterTemplate::create([
                'category_id' => $category->id,
                'name' => $param['name'],
                'code' => $param['code'],
                'type' => $param['type'] ?? 'text',
                'unit' => $param['unit'] ?? null,
                'expected_value' => $param['expected_value'] ?? null,
                'min_value' => $param['min_value'] ?? null,
                'max_value' => $param['max_value'] ?? null,
                'options' => $param['options'] ?? null,
                'is_mandatory' => true,
                'requires_image' => $param['requires_image'] ?? false,
                'sort_order' => $order++,
            ]);
        }
    }
}
