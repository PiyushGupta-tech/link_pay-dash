# LinkPay Dashboard – How to Run

This project is a **Laravel 9** app with **Vite** for frontend assets.

## Run on localhost (one command)

If PHP and Composer are already installed:

```bash
cd /Users/logixmall/Desktop/linkpay_dash/LinkPay
./run-localhost.sh
```

This script: uses SQLite (no MySQL needed) → runs migrations → seeds settings → starts the server. Then open **http://127.0.0.1:8000**. To log in, use **Register** to create an account first.

---

## Prerequisites

- **PHP 8.0.2+**
- **Composer**
- **Node.js** and **npm**
- **MySQL** (or set `DB_*` in `.env`; SQLite is possible with config change)

## One-command setup (recommended)

From your **system Terminal** (not Cursor’s terminal if PHP isn’t in PATH):

```bash
cd /Users/logixmall/Desktop/linkpay_dash/LinkPay
./setup-and-run.sh
```

This will: check PHP/Composer → ensure `.env` → `composer install` → `php artisan key:generate` → `npm install` & `npm run build` → start the server. Then open **http://127.0.0.1:8000**.

---

## Manual steps

### 1. Environment

`.env` is already created from `.env.example`. Edit it if needed (e.g. database):

```bash
# Edit database if not using defaults
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 2. PHP dependencies

```bash
cd LinkPay
composer install
```

### 3. Application key

```bash
php artisan key:generate
```

### 4. Database (optional for first run)

```bash
php artisan migrate
```

### 5. Start Laravel server

```bash
php artisan serve
```

App will be at **http://127.0.0.1:8000** (redirects to `/login`).

### 6. Frontend assets (optional, for dev)

In another terminal:

```bash
cd LinkPay
npm run dev
```

This runs Vite for hot reload. For production build only: `npm run build`.

---

## Summary

| Step              | Command              |
|-------------------|----------------------|
| Install PHP deps  | `composer install`   |
| Generate key      | `php artisan key:generate` |
| Run backend       | `php artisan serve`  |
| Run frontend dev  | `npm run dev`        |

**Note:** `npm install` has already been run. If PHP/Composer are not installed, install them first (e.g. [php.net](https://www.php.net/downloads), [getcomposer.org](https://getcomposer.org/)).
