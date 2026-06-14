#!/bin/sh
set -e

USER_ID=${UID:-1000}
GROUP_ID=${GID:-1000}

# Remove cached service provider lists so Laravel rediscover packages from vendor
# (avoids "Class Laravel\Pail\PailServiceProvider not found" when cache references missing packages)
rm -f /var/www/bootstrap/cache/packages.php /var/www/bootstrap/cache/services.php 2>/dev/null || true

# Ensure vendor directory exists and is writable by the app user (fixes named volume ownership on first use)
if [ -d /var/www/vendor ]; then
  chown -R ${USER_ID}:${GROUP_ID} /var/www/vendor 2>/dev/null || true
else
  mkdir -p /var/www/vendor && chown -R ${USER_ID}:${GROUP_ID} /var/www/vendor
fi

# Ensure node_modules (named volume) is writable by the app user so npm can create symlinks
if [ -d /var/www/node_modules ]; then
  chown -R ${USER_ID}:${GROUP_ID} /var/www/node_modules 2>/dev/null || true
else
  mkdir -p /var/www/node_modules && chown -R ${USER_ID}:${GROUP_ID} /var/www/node_modules
fi

if command -v gosu >/dev/null 2>&1; then
  exec gosu ${USER_ID}:${GROUP_ID} "$@"
else
  exec "$@"
fi
