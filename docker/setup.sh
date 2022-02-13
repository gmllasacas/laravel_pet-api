#!/bin/bash
set -ue -o pipefail


export DEBIAN_FRONTEND=noninteractive
export PATH="/root/.composer/vendor/bin:${PATH}"
export APACHE_DOCUMENT_ROOT=/var/www/html/public

apt-get update

# enable SSH access to app service, remove in production
apt-get install -y --no-install-recommends openssh-server
echo "root:Docker!" | chpasswd

apt-get -y --no-install-recommends install git zip unzip libfreetype6-dev libjpeg62-turbo-dev libpng-dev zlib1g-dev cron supervisor

sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf
sed -ri -e "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf
# default access log doesn't include processing time
sed -ri -e 's!LogFormat .* combined!LogFormat "%h %l %u %t \\"%r\\" %>s %O \\"%{Referer}i\\" \\"%{User-Agent}i\\" **%T/%D**" combined!g' /etc/apache2/apache2.conf 

a2enmod rewrite headers

# Start with base PHP config, then add extensions.
mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
docker-php-ext-install pdo_mysql
docker-php-ext-configure gd --with-freetype --with-jpeg
docker-php-ext-install gd

# Install laravel
composer global require "laravel/installer"
composer install
# Allow passport key to be specified in env vars
php artisan vendor:publish --tag=passport-config
chmod 777 -R storage
