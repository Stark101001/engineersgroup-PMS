#!/bin/bash
cd ~/domains/enginerds.in/public_html/pms

# Remove Hostinger default files if they exist
rm -f default.php index.php.php

# Run migrations and seeding with PHP 8.3
/opt/alt/php83/usr/bin/php artisan migrate --seed --force

# Create .htaccess to redirect to public
cat > .htaccess <<EOF
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/\$1 [L]
</IfModule>
EOF

# Optimization
/opt/alt/php83/usr/bin/php artisan optimize
chmod -R 775 storage bootstrap/cache
