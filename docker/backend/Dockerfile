
FROM php:8.2-fpm

RUN apt-get update \
    && apt-get upgrade -y \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
        libpng-dev \
        libonig-dev \
        libxml2-dev \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        bcmath \
        exif \
        pcntl \
        zip \
        gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy Composer manifests first
COPY composer.json composer.lock ./

# Copy Laravel application directories explicitly
COPY app/ ./app/
COPY bootstrap/ ./bootstrap/
COPY config/ ./config/
COPY database/ ./database/
COPY public/ ./public/
COPY resources/ ./resources/
COPY routes/ ./routes/
COPY storage/ ./storage/
COPY artisan ./

# Create required directories and install production dependencies
RUN mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && composer install \
        --no-interaction \
        --prefer-dist \
        --optimize-autoloader \
        --no-dev \
    && chown -R www-data:www-data \
        storage \
        bootstrap/cache \
        vendor \
    && chmod -R 775 storage bootstrap/cache

# Configure PHP-FPM to use a writable PID location
RUN sed -i 's|^;pid =.*|pid = /tmp/php-fpm.pid|' \
    /usr/local/etc/php-fpm.conf

# Run PHP-FPM workers as www-data
COPY docker/backend/www.conf /usr/local/etc/php-fpm.d/www.conf

USER www-data

EXPOSE 9000

CMD ["php-fpm"]
