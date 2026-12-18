FROM php:7.4-apache

# Habilitar mod_rewrite para .htaccess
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