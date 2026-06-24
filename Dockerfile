FROM php:8.2-fpm-alpine

RUN apk add --no-cache nginx libpq-dev && \
    docker-php-ext-install pdo_pgsql pgsql

COPY docker/nginx.conf /etc/nginx/nginx.conf

WORKDIR /var/www/html
COPY . .

RUN mkdir -p public/uploads && \
    chmod -R 755 public/uploads && \
    chown -R www-data:www-data public/uploads

EXPOSE 80

CMD sh -c "php-fpm -D && nginx -g 'daemon off;'"
