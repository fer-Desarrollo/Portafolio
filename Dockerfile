FROM php:7.4-apache

# Habilitar mod_rewrite para .htaccess
RUN a2enmod rewrite

# Instalar extensión mysqli
RUN docker-php-ext-install mysqli

# Permitir .htaccess y variables de entorno
RUN echo '<Directory /var/www/html/>\n    AllowOverride All\n</Directory>' > /etc/apache2/conf-available/ci3.conf \
    && a2enconf ci3

# Copiar proyecto al contenedor
COPY . /var/www/html/

# Permisos de escritura para sesiones y logs
RUN chown -R www-data:www-data /var/www/html

# Puerto dinámico de Render (Render inyecta $PORT, pero Apache por defecto usa 80; Render lo mapea automáticamente)
EXPOSE 80

CMD ["apache2-foreground"]