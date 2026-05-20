FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
    nginx \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    curl \
    && docker-php-ext-install -j$(nproc) pdo_mysql mysqli zip gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY nginx.conf /etc/nginx/nginx.conf

RUN mkdir -p /var/www/html && mkdir -p /run/nginx

WORKDIR /var/www/html

EXPOSE 80

CMD service nginx start && php-fpm
