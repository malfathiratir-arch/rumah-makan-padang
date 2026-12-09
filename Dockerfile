# ==============================================================================
# Stage 1: Install PHP Dependencies (Composer)
# ==============================================================================
FROM composer:2 AS vendor
WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-plugins \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

# ==============================================================================
# Stage 2: Build Frontend Assets (Vite + Tailwind CSS v4 + Three.js + GSAP)
# ==============================================================================
FROM node:22-alpine AS assets
WORKDIR /app

COPY package.json package-lock.json vite.config.js ./
RUN npm ci

COPY resources ./resources
COPY public ./public
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views

RUN npm run build

# ==============================================================================
# Stage 3: Production PHP 8.3 + Apache Runtime (Render.com Free Tier Ready)
# ==============================================================================
FROM php:8.3-apache

# Install system dependencies & PHP extensions (SQLite, PostgreSQL, MySQL, GD+WebP, Zip, Intl)
RUN apt-get update && apt-get install -y --no-install-recommends \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libwebp-dev \
    libzip-dev \
    libicu-dev \
    libpq-dev \
    libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_sqlite \
        pdo_pgsql \
        pdo_mysql \
        gd \
        zip \
        intl \
        bcmath \
        opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# PHP production & OPcache tuning (hemat RAM untuk Render Free 512MB)
RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=96'; \
    echo 'opcache.interned_strings_buffer=12'; \
    echo 'opcache.max_accelerated_files=10000'; \
    echo 'opcache.validate_timestamps=0'; \
    echo 'upload_max_filesize=12M'; \
    echo 'post_max_size=48M'; \
    echo 'max_file_uploads=40'; \
    echo 'memory_limit=256M'; \
} > /usr/local/etc/php/conf.d/kapau99.ini

WORKDIR /var/www/html

# Copy application source, Composer vendor, and Vite production build
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

# Ensure no Vite dev hot file exists in production image
RUN rm -f /var/www/html/public/hot

# Apache VirtualHost & Entrypoint
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/kapau99-entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/kapau99-entrypoint.sh \
    && chmod +x /usr/local/bin/kapau99-entrypoint.sh \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/app/public/menu storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache database

ENV PORT=10000
EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/kapau99-entrypoint.sh"]
