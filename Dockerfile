# syntax=docker/dockerfile:1

# Base image: PHP 8.4 (memenuhi composer.json php ^8.3) + FrankenPHP.
FROM dunglas/frankenphp:1-php8.4-bookworm AS base

# Gunakan konfigurasi php.ini production dan ekstensi yang dibutuhkan aplikasi:
# - intl, zip: ekstensi umum Laravel/Composer
# - pdo_pgsql, pgsql: koneksi PostgreSQL Supabase
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions intl zip pdo_pgsql pgsql

COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-lexora.ini"

WORKDIR /app

# Tahap dependensi PHP production.
FROM base AS dependencies

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --optimize-autoloader \
    --prefer-dist

COPY . .

# Siapkan direktori runtime dan kompilasi Blade untuk dipakai tahap aset.
# Tidak ada config:cache karena environment Vercel diisi saat runtime.
RUN mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && composer dump-autoload --no-dev --classmap-authoritative \
    && php artisan view:cache

# Tahap build aset frontend (Vite + Tailwind + Alpine).
FROM node:24-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json vite.config.js ./
RUN npm ci --ignore-scripts

COPY resources ./resources

# Sertakan hasil kompilasi Blade dan view pagination untuk pemindaian kelas Tailwind.
COPY --from=dependencies /app/storage/framework/views ./storage/framework/views
COPY --from=dependencies /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views

RUN npm run build

# Tahap runtime: aplikasi + aset build + Caddyfile untuk FrankenPHP.
FROM base AS runtime

COPY --from=dependencies --chown=www-data:www-data /app /app
COPY --from=assets --chown=www-data:www-data /app/public/build /app/public/build
COPY --chown=www-data:www-data Caddyfile /etc/frankenphp/Caddyfile

RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp \
    && chown -R www-data:www-data /config/caddy /data/caddy

# Default aman untuk production. Kredensial (APP_KEY, DB_*, AWS_*) wajib
# diberikan melalui environment variable saat runtime di Vercel.
ENV PORT=80 \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync \
    IMAGE_DISK=s3

EXPOSE 80

USER www-data

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]
