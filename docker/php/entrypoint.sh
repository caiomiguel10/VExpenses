#!/bin/sh
set -e

# The shared volume at /var/www/public starts empty on first run.
# Populate it from the snapshot baked into the image.
if [ ! -f /var/www/public/index.php ]; then
    echo "Populating public volume from image snapshot..."
    cp -r /var/www/public_snapshot/. /var/www/public/
fi

# Generate .env from example if not present
if [ ! -f /var/www/.env ]; then
    cp /var/www/.env.example /var/www/.env
fi

# Only the PHP application container generates the shared key. Other
# application containers wait for it to avoid concurrent writes to .env.
if [ "${GENERATE_APP_KEY:-true}" = "true" ]; then
    if ! grep -Eq '^APP_KEY=.+$' /var/www/.env; then
        php /var/www/artisan key:generate --no-interaction
    fi
else
    until grep -Eq '^APP_KEY=.+$' /var/www/.env; do
        echo "Waiting for APP_KEY..."
        sleep 1
    done
fi

# Ensure required storage directories exist (may be absent if excluded from .dockerignore)
mkdir -p /var/www/storage/framework/views \
         /var/www/storage/framework/cache/data \
         /var/www/storage/framework/sessions \
         /var/www/storage/app/private \
         /var/www/storage/app/public \
         /var/www/storage/logs \
         /var/www/bootstrap/cache

# Fix storage and cache permissions
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Wait for MySQL to be ready
echo "Waiting for MySQL..."
until php -r "new PDO('mysql:host=${DB_HOST};port=${DB_PORT};dbname=${DB_DATABASE}', '${DB_USERNAME}', '${DB_PASSWORD}');" 2>/dev/null; do
    sleep 2
done
echo "MySQL is ready."

# Wait for Redis to be ready
echo "Waiting for Redis..."
until php -r "
\$s = @fsockopen('${REDIS_HOST}', ${REDIS_PORT}, \$errno, \$errstr, 2);
if (\$s) { fclose(\$s); exit(0); }
exit(1);
" 2>/dev/null; do
    sleep 2
done
echo "Redis is ready."

# Only the application container should run migrations.
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php /var/www/artisan migrate --force --no-interaction
fi

exec "$@"
