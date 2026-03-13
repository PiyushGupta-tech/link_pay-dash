# Connect LinkPay dashboard to MySQL dump

Use your dump so the dashboard shows all data from `linkpay_20260224_110918.sql`.

## 1. Install MySQL (if needed)

```bash
brew install mysql
brew services start mysql
```

Or use MariaDB: `brew install mariadb && brew services start mariadb`

## 2. Import the dump

From the project root (LinkPay folder):

```bash
chmod +x import-linkpay-dump.sh
./import-linkpay-dump.sh /Users/logixmall/Downloads/linkpay_20260224_110918.sql
```

If MySQL has a password:

```bash
export DB_PASSWORD=yourpassword
./import-linkpay-dump.sh /Users/logixmall/Downloads/linkpay_20260224_110918.sql
```

## 3. App is already set to use MySQL

`.env` is set to:

- `DB_CONNECTION=mysql`
- `DB_DATABASE=linkpay`
- `DB_USERNAME=root`
- `DB_PASSWORD=` (set if your MySQL root has a password)

## 4. Run migrations and start app

Migrations only add missing columns (e.g. sponserid, referral_code); they do not drop existing tables.

```bash
cd /Users/logixmall/Desktop/linkpay_dash/LinkPay
php artisan config:clear
php artisan migrate --force
php artisan serve
```

## 5. Login

The dump contains:

| User ID      | Role  | Use for              |
|-------------|-------|----------------------|
| **linkpay** | admin | Admin panel login    |
| **userlinkpay** | user | Dashboard / merchant |

Passwords are hashed in the dump. To set a known password:

```bash
php artisan tinker
# Then: \App\Models\user::where('userid','userlinkpay')->update(['password'=>\Hash::make('password123')]);
# And: \App\Models\user::where('userid','linkpay')->update(['password'=>\Hash::make('admin123')]);
```

Or use “forgot password” if your app supports it.

## 6. Revert to SQLite (optional)

To use SQLite again:

1. In `.env`: set `DB_CONNECTION=sqlite`, `DB_DATABASE=database/database.sqlite`.
2. Run `php artisan config:clear`.
