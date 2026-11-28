#!/bin/sh
# Sobe o site no Render: porta que o Render manda, banco SQLite criado e migrado, Apache no ar.
set -e

PORTA="${PORT:-10000}"
sed -ri "s/Listen [0-9]+/Listen ${PORTA}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORTA}>/" /etc/apache2/sites-available/000-default.conf

BANCO=database/database.sqlite
[ -f "$BANCO" ] || touch "$BANCO"
chown www-data:www-data "$BANCO"

php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
