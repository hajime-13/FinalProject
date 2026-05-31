# syntax=docker/dockerfile:1

FROM php:8.2-fpm-alpine

# Install system deps
RUN apk add --no-cache \
    nginx \
    bash \
    icu-dev \
    oniguruma-dev \
    libzip-dev \
    zip unzip \
    git \
    nodejs npm \
    && docker-php-ext-install intl pdo_mysql zip opcache \
    && apk del icu-dev oniguruma-dev libzip-dev

# Configure PHP (opcache on)
RUN docker-php-ext-enable opcache

# Nginx + PHP-FPM config
RUN rm -rf /var/www/html && mkdir -p /var/www/app
WORKDIR /var/www/app

# Copy Nginx config
COPY ./docker/nginx.conf /etc/nginx/nginx.conf

# Copy app code
COPY . /var/www/app

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install PHP deps (prod)
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# Build front-end assets
RUN npm install --no-fund --no-audit && npm run build

# Laravel permissions
RUN mkdir -p /var/www/app/storage /var/www/app/bootstrap/cache \
    && chown -R www-data:www-data /var/www/app/storage /var/www/app/bootstrap/cache

# Pre-cache configs/routes/views (safe even if not all env vars are set)
RUN php artisan config:cache || true \
    && php artisan route:cache || true \
    && php artisan view:cache || true

# Generate key if missing (Railway should still set APP_KEY, but this prevents blank key builds)
RUN php artisan key:generate --force || true

EXPOSE 80

# Start Nginx + PHP-FPM
CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;' "]

