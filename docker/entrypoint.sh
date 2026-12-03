#!/bin/sh
set -e

# Ensure storage & cache directories exist
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

# Discover Laravel packages (skipped during composer install --no-scripts)
php artisan package:discover --ansi --no-interaction || true

# Cache config, routes, and views in production
if [ "${APP_ENV:-production}" = "production" ]; then
    php artisan config:cache --no-interaction || true
    php artisan route:cache --no-interaction || true
    php artisan view:cache --no-interaction || true
fi

# Ensure www-data owns all writable directories and generated cache files
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

exec "$@"
