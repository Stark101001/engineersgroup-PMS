<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "--- Config Debugger ---\n";
echo "APP_URL: " . config('app.url') . "\n";
echo "SESSION_DRIVER: " . config('session.driver') . "\n";
echo "SESSION_DOMAIN: " . config('session.domain') . "\n";
echo "SESSION_SECURE_COOKIE: " . (config('session.secure') ? 'TRUE' : 'FALSE') . "\n";
echo "SESSION_LIFETIME: " . config('session.lifetime') . "\n";
echo "SANCTUM_STATEFUL_DOMAINS: " . config('sanctum.stateful') . "\n";
