FROM php:8.3-apache

# Install dependencies yang dibutuhkan Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libzip-dev \
    libpq-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_pgsql zip bcmath

# Install Composer dari image resmi
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy file composer untuk caching layer
COPY composer.json composer.lock ./

# Install vendor tanpa menjalankan skrip artisan (agar tidak error)
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction

# Copy semua file aplikasi
COPY . .

# Generate autoloader secara manual
RUN composer dump-autoload --optimize --no-scripts

# Set permission storage agar Laravel bisa nulis file
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Konfigurasi Apache agar mengarah ke folder /public
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

# Pastikan port yang benar
EXPOSE 80
