FROM php:8.2-cli

RUN docker-php-ext-install pdo_mysql && \
    echo "date.timezone = Asia/Kolkata" > /usr/local/etc/php/conf.d/timezone.ini && \
    echo "upload_max_filesize = 200M" > /usr/local/etc/php/conf.d/uploads.ini && \
    echo "post_max_size = 200M" >> /usr/local/etc/php/conf.d/uploads.ini

WORKDIR /var/www/html

COPY . .

RUN mkdir -p uploads/blog && chmod -R 777 uploads

EXPOSE 80

CMD ["php", "-S", "0.0.0.0:80", "-t", "/var/www/html"]
