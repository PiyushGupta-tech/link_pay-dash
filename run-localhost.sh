#!/bin/bash
# Run LinkPay on localhost. Use this after you have PHP and Composer installed.
# From project root: ./run-localhost.sh

set -e
cd "$(dirname "$0")"

echo "=== LinkPay: Run on localhost ==="

# Ensure .env and SQLite DB exist
[ ! -f .env ] && cp .env.example .env
[ -f database/database.sqlite ] || touch database/database.sqlite

# Composer (vendor must exist)
if [ ! -f vendor/autoload.php ]; then
    echo "Installing PHP dependencies..."
    composer install --no-interaction 2>/dev/null || composer update --no-interaction
fi

php artisan key:generate --no-interaction 2>/dev/null || true
php artisan config:clear
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Migrate and seed so app works
echo "Running migrations..."
php artisan migrate --force
echo "Seeding settings..."
php artisan db:seed --force

echo ""
echo "Server starting at http://127.0.0.1:8000"
echo "Open that URL in your browser. Press Ctrl+C to stop."
php artisan serve
