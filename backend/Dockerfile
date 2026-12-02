FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --no-dev --optimize --ignore-platform-reqs

FROM php:8.4-cli-alpine
RUN apk add --no-cache sqlite-libs sqlite-dev && docker-php-ext-install pdo_sqlite && apk del sqlite-dev
WORKDIR /var/www
COPY --from=vendor /app ./
RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache database \
 && touch database/database.sqlite && chmod -R 777 storage bootstrap/cache database
ENV APP_ENV=production APP_DEBUG=false DB_CONNECTION=sqlite LOG_CHANNEL=stderr SESSION_DRIVER=array CACHE_STORE=array QUEUE_CONNECTION=sync
EXPOSE 10000
CMD export APP_KEY="${APP_KEY:-$(php artisan key:generate --show)}" && php artisan migrate --force && php artisan config:cache && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
