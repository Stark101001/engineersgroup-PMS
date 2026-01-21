<?php

use Database\Seeders\MasterDataSeeder;
use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Running Demo Seeder...\n";
    $seeder = new \Database\Seeders\DemoDataSeeder();
    $seeder->run();
    echo "SUCCESS: Demo Data Created!\n";
} catch (\Exception $e) {
    file_put_contents('seeder_last_error.txt', $e->getMessage());
    echo "FAILED: See seeder_last_error.txt";
}
