FROM trafex/php-nginx:3.11

USER root
COPY --from=composer /usr/bin/composer /usr/bin/composer
COPY settings.ini /etc/php85/conf.d/settings.ini
COPY html/ /var/www/html/
RUN apk add --no-cache php85-pdo_sqlite php85-pdo php85-pecl-imagick
RUN chown nobody:nobody -R /var/www

USER nobody
RUN mkdir -p /var/www/sql
