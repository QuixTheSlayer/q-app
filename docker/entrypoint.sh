#!/bin/sh
set -e
cd /var/www/html
[ -f .env ] || cp .env.example .env
if ! grep -q '^APP_KEY=.\+' .env && [ -z "$APP_KEY" ]; then php artisan key:generate --force; fi
php artisan package:discover --ansi || true
php artisan route:clear || true
exec "$@"
