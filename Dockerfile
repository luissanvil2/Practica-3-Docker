FROM php:8.0-apache

# Instalamos dependencias del sistema para Postgres
RUN apt-get update && apt-get install -y libpq-dev

# Instalamos el driver PHP para Postgres
RUN docker-php-ext-install pgsql

# Copiamos el código
COPY index.php /var/www/html/