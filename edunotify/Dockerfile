FROM php:8.3-apache

# Install essentials
RUN apt-get update && apt-get install -y \
    libpng-dev libzip-dev libpq-dev zip unzip git \
    && docker-php-ext-install pdo pdo_pgsql zip bcmath

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy all files first to be safe
COPY . .

# Run composer directly on the source files
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction && \
    composer dump-autoload --optimize --no-scripts

# Setup permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf
RUN a2enmod rewrite

EXPOSE 80
