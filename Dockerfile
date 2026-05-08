# Usamos una imagen oficial de PHP con Apache
FROM php:8.2-apache

# Instalamos las extensiones necesarias para PDO y MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Habilitamos el módulo de reescritura de Apache (opcional pero recomendado)
RUN a2enmod rewrite

# Copiamos el contenido de nuestra carpeta src al contenedor
COPY src/ /var/www/html/

# Ajustamos permisos
RUN chown -R www-data:www-data /var/www/html
