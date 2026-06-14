#!/bin/sh
set -e

# Check if $UID and $GID are set, else fallback to default (1000:1000)
USER_ID=${UID:-1000}
GROUP_ID=${GID:-1000}

# Fix ownership only for writable dirs (avoids errors on Windows bind mounts and .git)
# On Windows, chown on bind-mounted volumes often fails with "Operation not permitted" — that's expected.
for dir in /var/www/storage /var/www/bootstrap/cache; do
  if [ -d "$dir" ]; then
    chown -R ${USER_ID}:${GROUP_ID} "$dir" 2>/dev/null || true
  fi
done

# Remove cached service provider lists so Laravel rediscover packages from vendor
# (avoids "Class Laravel\Pail\PailServiceProvider not found" when cache references missing packages)
rm -f /var/www/bootstrap/cache/packages.php /var/www/bootstrap/cache/services.php 2>/dev/null || true

# Clear configurations to avoid caching issues in development
echo "Clearing configurations..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run php-fpm as root so the master process can open error_log (/dev/stderr);
# worker processes still run as www per pool config. Other commands run as app user.
if [ "$1" = "php-fpm" ]; then
  exec "$@"
else
  if command -v gosu >/dev/null 2>&1; then
    exec gosu ${USER_ID}:${GROUP_ID} "$@"
  else
    exec "$@"
  fi
fi
