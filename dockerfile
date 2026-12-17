FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    libicu-dev libzip-dev libpng-dev libonig-dev unzip \
    && docker-php-ext-install intl mysqli mbstring gd zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN a2enmod rewrite

WORKDIR /var/www/html

COPY composer.json composer.lock ./
COPY app/ app/
COPY public/ public/
COPY writable/ writable/
COPY spark ./

RUN composer install --no-dev --no-interaction --optimize-autoloader

RUN sed -i 's|/var/www/html|/var/www/html/public|g' \
    /etc/apache2/sites-available/000-default.conf

RUN rm -f public/reset_admin.php public/test_password.php \
    && chown -R www-data:www-data writable

EXPOSE 80