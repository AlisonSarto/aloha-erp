#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    APP_KEY="$(php artisan key:generate --show --no-ansi)"
    export APP_KEY
fi

php artisan migrate --force --no-interaction

if [ ! -L public/storage ]; then
    php artisan storage:link
fi

exec php artisan serve --host=0.0.0.0 --port=8000
