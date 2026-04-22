#!/bin/sh
set -e

echo "=== Sarouty Startup ==="
echo "PORT: $PORT"
echo "APP_ENV: $APP_ENV"
echo "DB_CONNECTION: $DB_CONNECTION"

# Clear any cached config from build time
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run migrations (will use DB_URL or DB_HOST from Railway env vars)
echo "=== Running migrations ==="
php artisan migrate --force

# Start PHP server
PORT=${PORT:-8080}
echo "=== Starting PHP server on port $PORT ==="
exec php -S 0.0.0.0:${PORT} -t public
