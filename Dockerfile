FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

WORKDIR /var/www/app
COPY . /var/www/app
COPY docker/railway-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/railway-entrypoint.sh /usr/local/bin/railway-entrypoint

RUN chmod +x /usr/local/bin/railway-entrypoint \
    && mkdir -p /var/www/app/storage/backups \
    && chown -R www-data:www-data /var/www/app/storage

EXPOSE 8080
CMD ["/usr/local/bin/railway-entrypoint"]
