#!/bin/sh
set -e

# Run migrations on startup
php artisan migrate --force

# Clear and warm caches
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start PHP-FPM in background, then nginx in foreground
php-fpm -D
exec nginx -g "daemon off;"
