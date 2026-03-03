# Generic PHP Dockerfile for Tenant Application
FROM php:8.2-apache

WORKDIR /var/www/html

# Install system dependencies
RUN apt-get update && apt-get install -y     libzip-dev     libpng-dev     libjpeg-dev     libfreetype6-dev     libonig-dev     libxml2-dev     libmariadb-dev-compat     mariadb-client     zip     unzip     curl     && docker-php-ext-configure gd --with-freetype --with-jpeg     && docker-php-ext-install -j$(nproc)         gd         pdo_mysql         mysqli         zip         xml         mbstring         opcache         bcmath     && a2enmod rewrite     && a2enmod headers

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && mkdir -p /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 775 /var/www/html/uploads

# Configure Apache
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf     && echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Configure PHP
RUN echo "memory_limit = 512M" >> /usr/local/etc/php/conf.d/custom.ini     && echo "upload_max_filesize = 100M" >> /usr/local/etc/php/conf.d/custom.ini     && echo "post_max_size = 100M" >> /usr/local/etc/php/conf.d/custom.ini     && echo "max_execution_time = 300" >> /usr/local/etc/php/conf.d/custom.ini

EXPOSE 80

CMD ["apache2-foreground"]
