#!/bin/bash
# Installs Homebrew, PHP, Composer then runs the LinkPay project.
# Run in Terminal: ./install-and-run.sh
# You may be asked for your Mac password (for sudo).

set -e
cd "$(dirname "$0")"
LINKPAY_DIR="$(pwd)"

echo "=== LinkPay: Install & Run ==="

# 1. Homebrew
if ! command -v brew &>/dev/null; then
    echo "Installing Homebrew (you may need to enter your Mac password)..."
    /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
    # Add brew to PATH for this script (Apple Silicon + Intel)
    [ -x /opt/homebrew/bin/brew ] && eval "$(/opt/homebrew/bin/brew shellenv)"
    [ -x /usr/local/bin/brew ]    && eval "$(/usr/local/bin/brew shellenv)"
else
    echo "Homebrew already installed."
    [ -x /opt/homebrew/bin/brew ] && eval "$(/opt/homebrew/bin/brew shellenv)"
    [ -x /usr/local/bin/brew ]    && eval "$(/usr/local/bin/brew shellenv)"
fi

# 2. PHP
if ! command -v php &>/dev/null; then
    echo "Installing PHP..."
    brew install php
else
    echo "PHP already installed: $(php -v)"
fi

# 3. Composer
if ! command -v composer &>/dev/null; then
    echo "Installing Composer..."
    brew install composer
else
    echo "Composer already installed: $(composer --version)"
fi

# 4. Project setup
echo ""
echo "Setting up project..."
[ ! -f .env ] && cp .env.example .env
# Install deps: if lock file is for older PHP, update it first
if ! composer install --no-interaction 2>/dev/null; then
    echo "Updating lock file for your PHP version..."
    composer update --no-interaction
fi
php artisan key:generate --no-interaction 2>/dev/null || true
php artisan config:clear
# Ensure SQLite DB exists (used when DB_CONNECTION=sqlite)
[ -f database/database.sqlite ] || touch database/database.sqlite
# Allow Laravel to write sessions and cache
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# 5. Run
echo ""
echo "Starting server at http://127.0.0.1:8000"
echo "Press Ctrl+C to stop."
php artisan serve
