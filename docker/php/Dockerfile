# imagen oficial de php con apache
FROM php:8.4-apache

# instalamos el driver para la conexion a mysql
RUN docker-php-ext-install -j"$(nproc)" mysqli

# copiamos la configuracion de php
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-app.ini

# copiamos nuestro codigo de la web en el apache del contenedor
COPY app/ /var/www/html/

# damos permisos para que el usuario de apache lea los ficheros
RUN chown -R www-data:www-data /var/www/html