#!/bin/sh
# CargoTrace container start-up: prepare Laravel, start Apache first, run setup in background.
cd /var/www/html || exit 1

# Pastikan file SQLite ada dan semua folder tulis dimiliki www-data
mkdir -p database
touch database/database.sqlite
chown -R www-data:www-data database storage bootstrap/cache
chmod -R ug+rwx database storage bootstrap/cache

php artisan storage:link --force >/dev/null 2>&1 || true

(
  # Jalankan sebagai www-data supaya file SQLite yang dibuat tetap bisa ditulis Apache
  if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    timeout 120 runuser -u www-data -- php artisan migrate --force || echo "WARNING: migrate failed - check DB_URL / DB_* variables."
  fi

  if [ "${RUN_SEED:-false}" = "true" ]; then
    timeout 120 runuser -u www-data -- php artisan db:seed --force || echo "WARNING: seeding failed - is CARGOTRACE_DEMO_PASSWORD set (12+ chars)?"
  fi
) &

exec apache2-foreground