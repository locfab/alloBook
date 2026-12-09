#!/usr/bin/env bash
# Start-up: install vendor, create .env + APP_KEY, wait for MySQL, migrate (+ seed an empty DB).
set -euo pipefail
cd /var/www/html

if [ "${1:-}" = "apache2-foreground" ]; then
    [ -f .env ] || cp .env.example .env

    if [ ! -f vendor/autoload.php ]; then
        echo "[entrypoint] composer install..."
        composer install --no-interaction --prefer-dist
    fi

    if ! grep -qE '^APP_KEY=.+' .env; then
        echo "[entrypoint] generating APP_KEY..."
        php artisan key:generate --force
    fi

    mkdir -p storage/framework/{cache/data,sessions,views,testing} storage/logs bootstrap/cache
    chown -R www-data:www-data storage bootstrap/cache

    echo "[entrypoint] migrating (waits for the database to accept connections)..."
    for i in $(seq 1 30); do
        if php artisan migrate --force; then
            break
        fi
        echo "[entrypoint] database not ready, retry $i/30"
        sleep 2
    done

    if [ "${AUTO_SEED:-true}" = "true" ] && [ "$(php artisan tinker --execute='echo App\Models\User::count();' 2>/dev/null | tail -1)" = "0" ]; then
        echo "[entrypoint] empty database: seeding demo data..."
        php artisan db:seed --force
    fi

    php artisan storage:link --force >/dev/null 2>&1 || true
fi

exec docker-php-entrypoint "$@"
