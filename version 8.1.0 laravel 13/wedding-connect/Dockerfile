FROM php:8.4-apache

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install pdo_mysql zip gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader

RUN mkdir -p storage/framework/cache/data
RUN mkdir -p storage/framework/sessions
RUN mkdir -p storage/framework/views
RUN mkdir -p storage/logs
RUN mkdir -p bootstrap/cache
RUN mkdir -p /tmp

RUN chmod -R 777 storage
RUN chmod -R 777 bootstrap/cache
RUN chmod -R 777 /tmp

RUN a2enmod rewrite

RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

EXPOSE 80
RUN touch storage/logs/laravel.log
RUN chmod -R 777 storage
RUN chmod -R 777 bootstrap/cache
RUN chmod -R 777 /tmp
RUN echo "display_errors=On" > /usr/local/etc/php/conf.d/errors.ini
RUN echo "display_startup_errors=On" >> /usr/local/etc/php/conf.d/errors.ini
RUN echo "error_reporting=E_ALL" >> /usr/local/etc/php/conf.d/errors.ini
RUN echo "log_errors=On" >> /usr/local/etc/php/conf.d/errors.ini
CMD ["apache2-foreground"]