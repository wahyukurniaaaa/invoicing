# Pakai image PHP 8.3 FPM Alpine (ringan)
FROM php:8.3-fpm-alpine

# Setel Working Directory
WORKDIR /var/www/html

# Instal dependensi sistem yang dibutuhkan
RUN apk add --no-cache \
    autoconf \
    build-base \
    linux-headers \
    postgresql-dev \
    libzip-dev \
    zip \
    gd-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    nodejs \
    npm

# Instal ekstensi PHP yang dibutuhkan Laravel + Postgres
RUN docker-php-ext-install \
    pdo_pgsql \
    pgsql \
    zip \
    gd \
    pcntl \
    sockets

# Instal ekstensi Redis
RUN pecl install redis && docker-php-ext-enable redis

# Instal Xdebug (CCTV kita)
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Instal Composer (Cara resmi)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Setel user & grup
RUN chown -R www-data:www-data /var/www/html

# Ganti ke user www-data (lebih aman)
USER www-data

# Perintah default untuk menjalankan PHP-FPM
CMD ["php-fpm"]
