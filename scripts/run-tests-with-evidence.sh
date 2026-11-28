#!/usr/bin/env sh
# Runs the automated suite and stores the real output as test evidence.
# Usage (from the project root):  sh scripts/run-tests-with-evidence.sh
set -u
OUT="docs/test-results/latest.txt"
TMP="$(mktemp)"
mkdir -p docs/test-results
{
  echo "CargoTrace test run"
  echo "Date: $(date -u '+%Y-%m-%d %H:%M:%S UTC')"
  echo "PHP: $(php -r 'echo PHP_VERSION;')"
  echo "Commit: $(git rev-parse --short HEAD 2>/dev/null || echo 'n/a')"
  echo "-----------------------------------------"
} > "$OUT"
php artisan test > "$TMP" 2>&1
STATUS=$?
cat "$TMP" | tee -a "$OUT"
rm -f "$TMP"
echo "-----------------------------------------" >> "$OUT"
echo "Exit status: $STATUS" >> "$OUT"
echo "Evidence saved to $OUT (commit it, together with a screenshot of the green run)."
exit $STATUS
