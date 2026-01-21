<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$emails = [
    'admin@hitech.com',
    'qc@hitech.com',
    'dispatch@hitech.com',
    'gate@hitech.com',
    'store@hitech.com'
];

echo "\n=== Testing All Users with Password: 12345 ===\n\n";

foreach ($emails as $email) {
    $user = User::where('email', $email)->first();
    
    if (!$user) {
        echo "[FAIL] $email - NOT FOUND\n";
        continue;
    }
    
    $passwordOk = Hash::check('12345', $user->password);
    $active = $user->is_active ? 'Active' : 'Inactive';
    $status = $passwordOk ? '[OK]  ' : '[FAIL]';
    
    echo "$status $email | Role: {$user->role} | Status: $active | Password: " . ($passwordOk ? 'Valid' : 'Invalid') . "\n";
}

echo "\n=== Test Complete ===\n";
