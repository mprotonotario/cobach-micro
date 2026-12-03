FROM php:8.4-fpm-alpine AS builder

ARG UID=1000
ARG GID=1000

# Dependencias del sistema y librerías para extensiones PHP
RUN apk add --no-cache \
    bash \
    curl \
    git \
    unzip \
    icu-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    linux-headers \
    mysql-client \
    nodejs \
    npm \
    shadow

# Extensiones PHP requeridas por Laravel y Filament
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        intl \
        zip \
        opcache

# Instalar Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configuración PHP personalizada
COPY docker/php/local.ini /usr/local/etc/php/conf.d/local.ini
COPY docker/php/zz-www.conf /usr/local/etc/php-fpm.d/zz-www.conf
COPY docker/php/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html

# Imagen final limpia para exponer únicamente el puerto 9005 (sin 9000 heredado de la imagen base)
FROM scratch
COPY --from=builder / /

ENV PATH=/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin \
    PHP_INI_DIR=/usr/local/etc/php

WORKDIR /var/www/html
STOPSIGNAL SIGQUIT
EXPOSE 9005

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm", "-R"]
