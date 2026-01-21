<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'admin@hitech.com';
$password = '12345';

echo "--- Login Debugger ---\n";
echo "Testing for Email: $email\n";
echo "Testing with Password: $password\n\n";

$user = User::where('email', $email)->first();

if (!$user) {
    echo "❌ User NOT FOUND in database.\n";
    exit;
}

echo "✅ User found: " . $user->name . " (ID: " . $user->id . ")\n";
echo "   Current Hash: " . substr($user->password, 0, 10) . "...\n";

if (Hash::check($password, $user->password)) {
    echo "✅ Hash::check passed! Password matches.\n";
} else {
    echo "❌ Hash::check FAILED! Password wrong.\n";
    echo "   Re-hashing '12345' gives: " . Hash::make('12345') . "\n";
}

if (Auth::attempt(['email' => $email, 'password' => $password])) {
    echo "✅ Auth::attempt passed! Login logic works.\n";
} else {
    echo "❌ Auth::attempt FAILED! (Could be other constraints like active boolean?)\n";
}
