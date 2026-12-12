FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    libpng-dev libzip-dev libpq-dev zip unzip git \
    && docker-php-ext-install pdo pdo_pgsql zip bcmath

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files saja dulu
COPY composer.json composer.lock* ./

# Install dependencies
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction

# Copy seluruh source code
COPY . .

# Generate autoloader
RUN composer dump-autoload --optimize --no-scripts

RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

EXPOSE 80
