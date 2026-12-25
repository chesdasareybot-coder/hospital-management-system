FROM php:8.3-cli
RUN apt-get update && apt-get install -y unzip libsqlite3-dev libzip-dev libonig-dev libxml2-dev && docker-php-ext-install pdo_sqlite mbstring zip bcmath xml
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction && cp .env.example .env && php artisan key:generate --force
ENV APP_ENV=production APP_DEBUG=false SESSION_DRIVER=file CACHE_STORE=file LOG_CHANNEL=stderr
EXPOSE 8000
CMD php artisan migrate:fresh --seed --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
