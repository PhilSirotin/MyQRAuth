FROM dunglas/frankenphp:php8.5
RUN install-php-extensions pdo_pgsql zip @composer
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader
COPY . .
RUN composer dump-autoload

