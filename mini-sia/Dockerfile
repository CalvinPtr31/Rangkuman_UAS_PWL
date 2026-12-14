# Image produksi sederhana: PHP built-in server. Untuk trafik nyata pakai nginx + php-fpm.
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

FROM php:8.2-cli
RUN docker-php-ext-install pdo_mysql
WORKDIR /var/www
COPY --from=vendor /app /var/www
RUN chown -R www-data:www-data storage bootstrap/cache
USER www-data
EXPOSE 8000
CMD php artisan config:cache && php artisan route:cache && php artisan view:cache \
 && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000
