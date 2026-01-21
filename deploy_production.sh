#!/bin/bash
cd ~/domains/enginerds.in/public_html/pms

# Extract the deployment package
tar -xzf deployment_clean.tar.gz
rm deployment_clean.tar.gz

# Create production .env file
cat > .env <<'EOF'
APP_NAME="Engineers Group PMS"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_TIMEZONE=UTC
APP_URL=https://pms.enginerds.in

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_IN

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u757590993_pms
DB_USERNAME=u757590993_pms
DB_PASSWORD=Admin@101001

SESSION_DRIVER=database
SESSION_LIFETIME=120

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database

VITE_APP_NAME="${APP_NAME}"
EOF

# Create required directories
mkdir -p storage/framework/{sessions,views,cache}
mkdir -p storage/logs
mkdir -p bootstrap/cache

# Set permissions
chmod -R 775 storage bootstrap/cache
chmod -R 755 public

# Generate application key
/opt/alt/php83/usr/bin/php artisan key:generate --force

# Run migrations and seed
/opt/alt/php83/usr/bin/php artisan migrate:fresh --seed --force

# Optimize for production
/opt/alt/php83/usr/bin/php artisan config:cache
/opt/alt/php83/usr/bin/php artisan route:cache
/opt/alt/php83/usr/bin/php artisan view:cache

# Create .htaccess for subdomain routing
cat > .htaccess <<'HTACCESS'
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
HTACCESS

echo "Deployment completed successfully!"
