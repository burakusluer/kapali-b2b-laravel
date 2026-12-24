# Frontend assets
FROM node:22-alpine AS frontend

WORKDIR /app

COPY package.json vite.config.js postcss.config.js tailwind.config.js jsconfig.json package-lock.json ./
COPY resources ./resources
COPY public ./public

RUN npm ci && npm run build

# PHP dependencies
FROM composer:2 AS vendor

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --prefer-dist \
    --no-scripts \
    --no-autoloader

COPY app ./app
COPY bootstrap ./bootstrap
COPY config ./config
COPY database ./database
COPY resources ./resources
COPY routes ./routes
COPY public ./public
COPY ./.env.sample ./.env.sample
COPY ./.htaccess.sample ./.htaccess.sample
COPY artisan ./

RUN composer dump-autoload --no-dev --optimize --classmap-authoritative

# Application runtime
FROM php:8.3-apache-bookworm AS runtime

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libicu-dev \
        libsqlite3-dev \
        libzip-dev \
        libonig-dev \
        unzip \
    && docker-php-ext-install -j"$(nproc)" intl mbstring pdo_sqlite zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite

RUN sed -ri \
    -e 's!/var/www/html!/var/www/html/public!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf

WORKDIR /var/www/html

COPY --chown=www-data:www-data . .
COPY --from=frontend --chown=www-data:www-data /app/public/build ./public/build
COPY --from=vendor --chown=www-data:www-data /app/vendor ./vendor
COPY --from=vendor --chown=www-data:www-data /app/.env.sample .env
COPY --from=vendor --chown=www-data:www-data /app/.htaccess.sample /var/www/html/public/.htaccess

COPY docker/php/entrypoint.sh /usr/local/bin/app-entrypoint
RUN chmod +x /usr/local/bin/app-entrypoint \
    && mkdir -p database storage/framework/cache storage/framework/sessions storage/framework/views storage/logs storage/app/public \
    && touch database/database.sqlite \
    && chown -R www-data:www-data database storage bootstrap/cache

EXPOSE 80

    ENTRYPOINT ["app-entrypoint"]
    CMD ["apache2-foreground"]