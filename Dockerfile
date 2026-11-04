
FROM php:8.3-apache

RUN docker-php-ext-install mysqli pdo_mysql

RUN a2dismod mpm_event mpm_worker 2>/dev/null || true

RUN a2enmod mpm_prefork rewrite

RUN apache2ctl configtest

WORKDIR /var/www/html

COPY . /var/www/html/

EXPOSE 80

CMD ["apache2-foreground"]
