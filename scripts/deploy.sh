#!/usr/bin/env bash
#
# Deploy script for SSH hosting (e.g. cPanel / EA).
# Usage: ./scripts/deploy.sh   or   bash scripts/deploy.sh
#

set -e

# PHP binary used by your host (ea-php82 = PHP 8.2; change if needed: ea-php81, ea-php80, etc.)
PHP="/usr/local/bin/ea-php82"

# Force Composer to run with the same PHP binary used by Laravel CLI.
if [ -x "/opt/cpanel/composer/bin/composer" ]; then
  COMPOSER_BIN="/opt/cpanel/composer/bin/composer"
elif command -v composer >/dev/null 2>&1; then
  COMPOSER_BIN="$(command -v composer)"
else
  echo "Composer binary not found. Install Composer or set COMPOSER_BIN."
  exit 1
fi

# Ensure we're in the project root (directory containing artisan)
cd "$(dirname "$0")/.."

echo "==> Deploy: pulling latest code..."
git pull

echo "==> Deploy: installing/updating PHP dependencies..."
"$PHP" "$COMPOSER_BIN" install --no-dev --prefer-dist --optimize-autoloader --no-interaction

echo "==> Deploy: clearing stale cache before migrations..."
"$PHP" artisan optimize:clear

echo "==> Deploy: running database migrations..."
"$PHP" artisan migrate --force

echo "==> Deploy: clearing and rebuilding Laravel caches..."
"$PHP" artisan config:cache

"$PHP" artisan route:clear

"$PHP" artisan view:clear
"$PHP" artisan view:cache

"$PHP" artisan cache:clear
"$PHP" artisan optimize

echo "==> Deploy: syncing front-end assets to public_html..."
cp -R ~/adilisha-web/public/front-end/* ~/public_html/front-end/

echo "==> Deploy: done."
