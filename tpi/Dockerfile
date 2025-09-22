FROM php:7.4-apache

COPY . /var/www/html/

WORKDIR /var/www/html/

RUN apt-get update; \
    apt-get install openssl libssl-dev libcurl4-openssl-dev -y; \
    pecl install mongodb; \
    echo "extension=mongodb.so" > $PHP_INI_DIR/conf.d/mongodb.ini

# RUN apt-get install nano

# RUN [ "php", "./phpinfo.php" ]
# RUN [ "php", "./todo.php" ]

# RUN echo "hello world"
# RUN php phpfinfo.php
