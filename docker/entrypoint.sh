#!/bin/sh
set -e

export DB_CONNECTION="${DB_CONNECTION:-mysql}"

if [ -n "$MYSQLHOST" ]; then
    export DB_HOST="$MYSQLHOST"
    export DB_PORT="${MYSQLPORT:-3306}"
    export DB_DATABASE="$MYSQLDATABASE"
    export DB_USERNAME="$MYSQLUSER"
    export DB_PASSWORD="$MYSQLPASSWORD"
fi

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY is required. Generate one with: php artisan key:generate --show"
    exit 1
fi

if [ ! -e public/storage ]; then
    php artisan storage:link
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

PORT="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/*:8080/*:${PORT}/g" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
