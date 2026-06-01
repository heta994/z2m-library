#!/usr/bin/env bash
# Run after git pull/push on server or local to clear caches and rebuild assets.

set -e

echo "=== Clearing Laravel caches ==="
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan event:clear

echo "=== NPM install & build ==="
npm ci --prefer-offline --no-audit 2>/dev/null || npm install
npm run build

echo "=== Re-caching for production (optional) ==="
# Uncomment the next 2 lines if you want to optimize after deploy:
# php artisan config:cache
# php artisan route:cache

echo "=== Done. ==="
