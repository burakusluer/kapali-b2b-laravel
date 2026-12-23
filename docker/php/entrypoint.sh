#!/bin/sh
set -e

cd /var/www/html

mkdir -p \
    database \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    storage/app/public

touch database/database.sqlite
chown -R www-data:www-data database storage bootstrap/cache

php artisan package:discover --ansi
php artisan migrate --force
php artisan optimize
php artisan storage:link || true


exec "$@"

