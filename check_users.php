<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = User::all();

echo "User Count: " . $users->count() . "\n";
foreach ($users as $user) {
    echo "Email: " . $user->email . " | Role: " . $user->role . "\n";
    if (Hash::check('password', $user->password)) {
        echo " - Password 'password' is CORRECT\n";
    } else {
        echo " - Password 'password' is WRONG\n";
    }
}
