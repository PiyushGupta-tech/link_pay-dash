#!/bin/bash
# LinkPay – install dependencies and run the project
set -e
cd "$(dirname "$0")"

echo "=== LinkPay setup and run ==="

# 1. PHP & Composer check
if ! command -v php &>/dev/null; then
    echo "Error: PHP not found. Install PHP 8+ (e.g. brew install php) and try again."
    exit 1
fi
if ! command -v composer &>/dev/null; then
    echo "Error: Composer not found. Install from https://getcomposer.org and try again."
    exit 1
fi
php -v
composer --version

# 2. .env
if [ ! -f .env ]; then
    cp .env.example .env
    echo "Created .env from .env.example"
fi
if ! grep -q 'APP_KEY=base64:' .env 2>/dev/null; then
    php artisan key:generate
    echo "Generated APP_KEY"
fi

# 3. Composer install
echo ""
echo "Installing PHP dependencies..."
composer install --no-interaction

# 4. Clear config cache (so .env is read)
php artisan config:clear

# 5. NPM install & build (so assets work without vite dev server)
if command -v npm &>/dev/null; then
    echo ""
    echo "Installing Node dependencies..."
    npm install
    echo "Building frontend assets..."
    npm run build
fi

# 6. Optional: migrations (uncomment if you have DB set up)
# php artisan migrate --force

echo ""
echo "Starting Laravel server at http://127.0.0.1:8000"
echo "Press Ctrl+C to stop."
php artisan serve
