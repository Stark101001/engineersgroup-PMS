<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;

echo "ID | Email | Role | Active\n";
echo str_repeat("-", 60) . "\n";

foreach (User::orderBy('id')->get() as $u) {
    $active = $u->is_active ? 'Yes' : 'No';
    echo "{$u->id} | {$u->email} | {$u->role} | {$active}\n";
}
