FROM php:7.4-apache

ENV APP_KEY=$APP_KEY
ENV PASSPORT_PRIVATE_KEY=$PASSPORT_PRIVATE_KEY
ENV PASSPORT_PUBLIC_KEY=$PASSPORT_PUBLIC_KEY
ENV EZYVET_CLIENT_SECRET=$EZYVET_CLIENT_SECRET

WORKDIR "/var/www/html"

COPY docker/sshd_config /etc/ssh/
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --chown=www-data:www-data . /var/www/html
COPY docker/php-ini-overrides.ini /usr/local/etc/php/conf.d/98-overrides.ini
COPY docker/setup.sh /var/www/html/setup.sh
COPY docker/init.sh /init.sh
# we need this to set nodaemon to true
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
# apache serving Laravel
COPY docker/laravel-apache.conf /etc/supervisor/conf.d/
# cron doing ezyvet pulls
COPY docker/cron.conf /etc/supervisor/conf.d/
# add queue worker
COPY docker/queue-worker.conf /etc/supervisor/conf.d/
COPY docker/cron.d /etc/cron.d/
RUN chmod 0644 /etc/cron.d/*
RUN /var/www/html/setup.sh

CMD ["/init.sh"]
