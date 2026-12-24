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

if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi

php artisan package:discover --ansi
php artisan migrate --force
php artisan optimize:clear
php artisan storage:link || true

chown -R www-data:www-data database storage bootstrap/cache
chmod 664 database/database.sqlite

exec "$@"