#!/bin/sh
set -eu

cd /var/www/html

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    echo "[entrypoint] PostgreSQL yoxlanılır və migrasiyalar icra olunur..."
    php artisan migrate --force
    if [ "${IMPORT_CONTENT_ON_BOOT:-true}" = "true" ] && [ -d "${CONTENT_PATH:-/var/www/content}" ]; then
        echo "[entrypoint] Məzmun import olunur..."
        php artisan content:import --quiet || true
    fi
fi

exec "$@"
