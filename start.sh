#!/bin/sh

PORT=${PORT:-8080}

echo "=== Sarouty Startup ==="
echo "PORT: $PORT"

# 1. Clear any stale build-time cache
php artisan config:clear 2>/dev/null || true

# 2. Start PHP server IMMEDIATELY so Railway healthcheck passes
php -S 0.0.0.0:${PORT} -t public &
PHP_PID=$!

echo "PHP server started on port $PORT (PID: $PHP_PID)"

# 3. Run migrations in background (non-blocking)
(
    sleep 5
    echo "=== Running migrations ==="
    php artisan migrate --force 2>&1 && echo "Migrations OK" || echo "Migrations skipped/failed"
) &

# 4. Keep container alive by waiting for PHP process
echo "=== Server ready ==="
wait $PHP_PID
