# ==========================================
# STAGE 1: BUILD FRONTEND ASSETS WITH VITE
# ==========================================
FROM node:22-alpine AS frontend

WORKDIR /app

# Copy package files
COPY package*.json ./

# Install Node dependencies
RUN npm install

# Copy application source
COPY . .

# Build CSS, SCSS, and JavaScript
RUN npm run build


# ==========================================
# STAGE 2: LARAVEL APPLICATION
# ==========================================
FROM php:8.4-apache

# Environment
ENV COMPOSER_ALLOW_SUPERUSER=1
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# Install system dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    zip \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libpq-dev \
    libonig-dev \
    libxml2-dev \
    libicu-dev \
    libcurl4-openssl-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
    pdo_pgsql \
    bcmath \
    zip \
    gd \
    intl \
    opcache \
    && if ! php -m | grep -qi '^mbstring$'; then docker-php-ext-install mbstring; fi \
    && if ! php -m | grep -qi '^curl$'; then docker-php-ext-install curl; fi \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy Laravel application
COPY . .

# Copy compiled Vite assets from frontend stage
COPY --from=frontend /app/public/build ./public/build

# Install production dependencies
RUN composer install \
    --no-dev \
    --prefer-dist \
    --optimize-autoloader \
    --no-interaction \
    --no-scripts \
    --no-progress \
    -vvv

# Generate Laravel package manifest
RUN php artisan package:discover --ansi

# Configure Apache DocumentRoot explicitly
RUN echo '<VirtualHost *:80>\n\
    DocumentRoot /var/www/html/public\n\
    <Directory /var/www/html/public>\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>\n\
</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

RUN a2enmod rewrite


# Apache and PHP debugging
RUN echo "display_errors = On" >> /usr/local/etc/php/php.ini \
    && echo "error_reporting = E_ALL" >> /usr/local/etc/php/php.ini \
    && rm -f /var/www/html/index.html


# Prepare Laravel storage permissions
RUN mkdir -p \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Configure Render PORT dynamically
RUN cat > /usr/local/bin/start-apache <<'EOF'
#!/bin/sh
set -eu

PORT="${PORT:-10000}"

# Run database migrations
php artisan migrate --force
php artisan db:seed --force

# Background cron worker
(
    while true; do
        su -s /bin/sh -c "php artisan reminders:send" www-data >> /var/www/html/storage/logs/cron.log 2>&1 || true
        sleep 60
    done
) &

sed -ri "s/^Listen 80$/Listen ${PORT}/" \
    /etc/apache2/ports.conf

sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
EOF

RUN chmod +x /usr/local/bin/start-apache

EXPOSE 10000

CMD ["/usr/local/bin/start-apache"]
