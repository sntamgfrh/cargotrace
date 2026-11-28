#!/bin/sh
# CargoTrace container start-up: prepare Laravel, then run Apache.
cd /var/www/html || exit 1

php artisan storage:link --force >/dev/null 2>&1 || true

# Run database migrations on every start (safe to repeat).
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
  php artisan migrate --force || echo "WARNING: migrate failed - check DB_URL / DB_* variables."
fi

# Seed demo data only when explicitly requested (set RUN_SEED=true for the FIRST deploy, then remove it).
if [ "${RUN_SEED:-false}" = "true" ]; then
  php artisan db:seed --force || echo "WARNING: seeding failed - is CARGOTRACE_DEMO_PASSWORD set (12+ chars)?"
fi

exec apache2-foreground
