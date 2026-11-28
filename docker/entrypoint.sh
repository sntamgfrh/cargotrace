#!/bin/sh
# CargoTrace container start-up: start Apache first, run setup in background.
cd /var/www/html || exit 1

php artisan storage:link --force >/dev/null 2>&1 || true

(
  if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    timeout 120 php artisan migrate --force || echo "WARNING: migrate failed - check DB_URL / DB_* variables."
  fi

  if [ "${RUN_SEED:-false}" = "true" ]; then
    timeout 120 php artisan db:seed --force || echo "WARNING: seeding failed - is CARGOTRACE_DEMO_PASSWORD set (12+ chars)?"
  fi
) &

exec apache2-foreground