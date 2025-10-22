FROM php:8.2-apache

# Instalar dependencias para PostgreSQL y extensiones PDO
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Copiar el código fuente al contenedor
COPY ./src /var/www/html

# Habilitar mod_rewrite si lo necesitas
RUN a2enmod rewrite

EXPOSE 80
