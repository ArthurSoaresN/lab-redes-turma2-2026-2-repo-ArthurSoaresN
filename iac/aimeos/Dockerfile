# syntax=docker/dockerfile:1

# ==============================================================================
# Stage 1: Aplicação Aimeos + Laravel (PHP 8.3-FPM)
# ==============================================================================
FROM php:8.3-fpm-bookworm AS app

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_MEMORY_LIMIT=-1

# Dependências do sistema e extensões PHP exigidas pelo Aimeos e Laravel
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    unzip \
    zip \
    default-mysql-client \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libicu-dev \
    libzip-dev \
    libxml2-dev \
    libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        gd \
        intl \
        zip \
        bcmath \
        exif \
        opcache \
        pcntl \
        xml \
        mbstring \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get purge -y --auto-remove \
    && rm -rf /var/lib/apt/lists/*

# Composer 2 oficial
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Ajustes de PHP para arquivos cartográficos de grande porte (512 MB)
COPY php.ini /usr/local/etc/php/conf.d/99-cartoacervo.ini

WORKDIR /var/www/html

# Instala a distribuição standalone oficial do Aimeos (sem scripts interativos no build)
RUN composer create-project --no-interaction --no-scripts --prefer-dist aimeos/aimeos /var/www/html \
    && composer dump-autoload --optimize --no-scripts \
    && cp -n .env.example .env \
    && php artisan package:discover --ansi \
    && php artisan vendor:publish --tag=laravel-assets --ansi --force \
    && php artisan vendor:publish --tag=public --ansi --force \
    && rm -f /var/www/html/.env \
    && mkdir -p public/aimeos storage/secure storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache public/aimeos

# Script de inicialização idempotente (remove CRLF caso clonado em Windows)
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]

# ==============================================================================
# Stage 2: Servidor Web Nginx (assets estáticos publicados + proxy FastCGI)
# ==============================================================================
FROM nginx:1.27-alpine AS web

COPY --from=app /var/www/html/public /var/www/html/public
COPY nginx.conf /etc/nginx/conf.d/default.conf

RUN mkdir -p /var/www/html/public/aimeos

EXPOSE 80
