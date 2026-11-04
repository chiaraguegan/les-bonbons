
FROM php:8.3-apache

RUN docker-php-ext-install mysqli pdo_mysql

# Désactiver toutes les configurations MPM
RUN rm -f /etc/apache2/mods-enabled/mpm_*.load \
          /etc/apache2/mods-enabled/mpm_*.conf \
    && a2enmod mpm_prefork rewrite \
    && apache2ctl -t

WORKDIR /var/www/html

COPY . /var/www/html/

# Vérifier la configuration après copie
RUN apache2ctl -t

EXPOSE 80

CMD ["apache2-foreground"]
