#!/bin/bash
# Import LinkPay MySQL dump and connect dashboard to it.
# Requires: MySQL or MariaDB (brew install mysql && brew services start mysql)
# Usage: ./import-linkpay-dump.sh [path-to-dump.sql]

set -e
DUMP="${1:-/Users/logixmall/Downloads/linkpay_20260224_110918.sql}"
DB_NAME="linkpay"
DB_USER="${DB_USERNAME:-root}"
DB_PASS="${DB_PASSWORD:-}"

if [ ! -f "$DUMP" ]; then
  echo "Dump file not found: $DUMP"
  exit 1
fi

# Strip GTID_PURGED and SQL_LOG_BIN so import works without replication
SANITIZED="/tmp/linkpay_import_$$.sql"
awk '
  /GTID_PURGED|SQL_LOG_BIN/ { next }
  /SET @@GLOBAL.GTID_PURGED/ { skip=1; next }
  skip && /^[^0-9]*$/ { skip=0; next }
  skip { next }
  { print }
' "$DUMP" > "$SANITIZED"

echo "Creating database '$DB_NAME'..."
mysql -u "$DB_USER" ${DB_PASS:+-p"$DB_PASS"} -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null || {
  echo "MySQL not in PATH or wrong credentials. Install: brew install mysql && brew services start mysql"
  echo "Then: export DB_USERNAME=root DB_PASSWORD=yourpassword"
  rm -f "$SANITIZED"
  exit 1
}

echo "Importing into '$DB_NAME'..."
mysql -u "$DB_USER" ${DB_PASS:+-p"$DB_PASS"} "$DB_NAME" < "$SANITIZED"
rm -f "$SANITIZED"

echo "Import done. Switch app to MySQL and run:"
echo "  1. Set .env: DB_CONNECTION=mysql, DB_DATABASE=linkpay, DB_USERNAME=root, DB_PASSWORD=..."
echo "  2. cd $(dirname "$0") && php artisan config:clear && php artisan migrate --force"
echo "  3. php artisan serve"
echo "Dump users: linkpay (admin), userlinkpay (user). See IMPORT-DUMP.md for passwords."
exit 0
