@echo off
REM Run after git pull/push to clear caches and rebuild assets.

echo === Clearing Laravel caches ===
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan event:clear

echo === NPM install and build ===
call npm ci 2>nul || call npm install
call npm run build

echo === Done. ===
pause
