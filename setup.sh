#!/bin/sh
set -eu
test -f .env || cp .env.example .env
composer install --no-interaction
grep -q '^APP_KEY=base64:' .env || php artisan key:generate
php artisan migrate --seed --force
touch vendor/.configured
