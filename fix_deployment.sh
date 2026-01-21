#!/bin/bash
cd ~/domains/enginerds.in/public_html/pms

echo "=== Step 1: Regenerating Composer Autoloader ==="
composer dump-autoload --optimize

echo ""
echo "=== Step 2: Clearing All Caches ==="
/opt/alt/php83/usr/bin/php artisan optimize:clear

echo ""
echo "=== Step 3: Removing Bootstrap Cache ==="
rm -rf bootstrap/cache/*.php

echo ""
echo "=== Step 4: Testing Site ==="
curl -I https://pms.enginerds.in

echo ""
echo "=== Step 5: Testing Artisan ==="
/opt/alt/php83/usr/bin/php artisan --version

echo ""
echo "=== Step 6: Checking Routes ==="
/opt/alt/php83/usr/bin/php artisan route:list | head -10

echo ""
echo "=== DEPLOYMENT FIX COMPLETE ==="
