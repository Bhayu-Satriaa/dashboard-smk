#!/bin/sh
set -e

# Volume persisten di-mount sebagai root; php-fpm jalan sebagai www-data.
mkdir -p /var/www/storage/app/public \
         /var/www/storage/framework/{cache/data,sessions,views} \
         /var/www/storage/logs

chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true

php artisan storage:link >/dev/null 2>&1 || true

# Migrasi dijalankan saat start; ulangi sebentar kalau database belum siap.
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    i=0
    until php artisan migrate --force --no-interaction || [ $i -ge 8 ]; do
        i=$((i+1))
        echo "migrate gagal, coba lagi ($i/8)..."
        sleep 5
    done
fi

exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
