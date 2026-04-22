#!/bin/sh

echo "=== Sarouty Startup ==="
echo "PORT: ${PORT:-8080}"
echo "APP_ENV: $APP_ENV"

# Clear cached config from build time
php artisan config:clear 2>/dev/null || true

# Try to run migrations (non-blocking - won't kill startup if it fails)
echo "=== Running migrations ==="
php artisan migrate --force 2>&1 || echo "Migration skipped or failed - continuing startup"

# Start PHP server on Railway PORT (default 8080)
PORT=${PORT:-8080}
echo "=== Starting PHP server on 0.0.0.0:${PORT} ==="
exec php -S 0.0.0.0:${PORT} -t public
