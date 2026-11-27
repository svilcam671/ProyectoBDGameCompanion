FROM php:8.4-apache

# Extensión para que PDO pueda hablar con MySQL
RUN docker-php-ext-install -j"$(nproc)" pdo_mysql

COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-app.ini

# Copia el código a la carpeta que sirve Apache
COPY app/ /var/www/html/

RUN chown -R www-data:www-data /var/www/html