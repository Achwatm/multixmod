# --- Frontend assets ---
FROM node:22-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# --- Application ---
FROM serversideup/php:8.5-fpm-nginx-bookworm

ENV PHP_OPCACHE_ENABLE=1 \
    AUTORUN_ENABLED=true \
    LOG_CHANNEL=stderr

USER root
RUN install-php-extensions intl gd
USER www-data

WORKDIR /var/www/html

COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY --chown=www-data:www-data . .
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev --no-interaction
