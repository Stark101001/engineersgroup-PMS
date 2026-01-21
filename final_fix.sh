#!/bin/bash
cd ~/domains/enginerds.in/public_html/pms

echo "=== Checking Latest Errors ==="
tail -n 50 storage/logs/laravel.log | grep -A 10 "production.ERROR" | tail -20

echo ""
echo "=== Clearing All Caches ==="
/opt/alt/php83/usr/bin/php artisan config:clear
/opt/alt/php83/usr/bin/php artisan cache:clear
/opt/alt/php83/usr/bin/php artisan route:clear
/opt/alt/php83/usr/bin/php artisan view:clear

echo ""
echo "=== Removing Bootstrap Cache ==="
rm -rf bootstrap/cache/*.php

echo ""
echo "=== Testing Site Without Cache ==="
curl -I https://pms.enginerds.in/login 2>&1 | grep HTTP

echo ""
echo "=== Running Migrations ==="
/opt/alt/php83/usr/bin/php artisan migrate --force

echo ""
echo "=== Final Test ==="
curl -I https://pms.enginerds.in 2>&1 | head -15
