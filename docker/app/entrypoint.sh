#!/usr/bin/env bash
set -e

if [ ! -f .env ]; then
    cp .env.example .env
fi

composer install --no-interaction --prefer-dist
php artisan package:discover --ansi >/dev/null 2>&1 || true

php artisan key:generate --force --no-interaction >/dev/null 2>&1 || true

exec "$@"
