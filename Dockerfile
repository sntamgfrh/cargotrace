FROM php:8.4-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        git unzip libicu-dev libonig-dev libxml2-dev libzip-dev libcurl4-openssl-dev \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql curl mbstring bcmath exif pcntl opcache dom xml xmlwriter simplexml xmlreader zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/cargotrace-entrypoint.sh

# Apache listens on $PORT (hosting platforms inject it; defaults to 80 for local Docker).
ENV PORT=3000
RUN sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf

RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R ug+rwx storage bootstrap/cache database

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
EXPOSE 3000
CMD ["sh", "/usr/local/bin/cargotrace-entrypoint.sh"]