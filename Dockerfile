FROM php:7.4-apache

# Habilitar mod_rewrite
RUN a2enmod rewrite

# Instalar extensión mysqli
RUN docker-php-ext-install mysqli

# Permitir .htaccess
RUN echo '<Directory /var/www/html/>\n    AllowOverride All\n</Directory>' > /etc/apache2/conf-available/ci3.conf \
    && a2enconf ci3

# Copiar proyecto
COPY . /var/www/html/

# Permisos
RUN chown -R www-data:www-data /var/www/html

# ⚠️ CLAVE: Hacer que Apache escuche en el puerto que Render asigna (por defecto 10000)
# Render inyecta la variable PORT, Apache debe escuchar en ese puerto en 0.0.0.0
RUN echo 'Listen 10000' > /etc/apache2/ports.conf

# Asegurar que el VirtualHost también apunte al puerto 10000
RUN sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf

EXPOSE 10000

CMD ["apache2-foreground"]