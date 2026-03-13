# LinkPay – System Architecture

## 1. Overview

**LinkPay** is a payment gateway dashboard and merchant management platform. It provides:

- **Merchant (user) portal**: Login, dashboard, PayIn/PayOut reports, wallet, payment links, settlement, and referral merchants.
- **Admin portal**: User management, ledgers (PayIn/Payout/Product), settlements, providers, wallet reconciliation, and payout reconciliation.
- **Payment flows**: PayIn (collect) and PayOut (disburse) via multiple gateway providers; callbacks and merchant notifications.

---

## 2. Tech Stack

| Layer        | Technology |
|-------------|------------|
| Backend     | PHP 8.0+, Laravel 9.x |
| Frontend    | Blade templates, jQuery, Lucide icons, Vite (optional build) |
| Database    | MySQL / SQLite (configurable via `.env`) |
| Auth        | Session-based (merchant + admin); Laravel Sanctum available |
| HTTP        | Guzzle (API calls to gateways) |
| Mail        | PHPMailer |

---

## 3. High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                              CLIENTS (Browser)                               │
└─────────────────────────────────────────────────────────────────────────────┘
                    │                    │                    │
                    ▼                    ▼                    ▼
┌───────────────────┐  ┌───────────────────┐  ┌───────────────────────────────┐
│  Merchant Login   │  │   Admin Login     │  │  Payment Gateway Callbacks      │
│  /login           │  │   /admin          │  │  /payment-success, etc.       │
└─────────┬─────────┘  └─────────┬───────┘  └───────────────┬───────────────┘
          │                        │                          │
          ▼                        ▼                          ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│                         Laravel Application (LinkPay)                        │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────┐
│  │  Middleware │  │  Controllers │  │   Models     │  │  Services / Utilities│
│  │  isUser     │  │  pages.php  │  │  user       │  │  PayinFeeService     │
│  │  isAdmin    │  │  Logics_*   │  │  Wallet     │  │  MerchantCallback    │
│  │  web (CSRF) │  │  Gateway/*  │  │  Payment_*  │  │  Authuntication      │
│  └─────────────┘  └─────────────┘  └─────────────┘  └─────────────────────┘
└─────────────────────────────────────────────────────────────────────────────┘
          │                        │                          │
          ▼                        ▼                          ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│  Database (users, payment_requests, payout_requests, wallets, providers…)   │
└─────────────────────────────────────────────────────────────────────────────┘
          │
          ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│  External: Payment gateways (PhonePe, Razorpay, BharatPe, etc.), SMTP       │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## 4. Directory Structure (Key Areas)

```
LinkPay/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── pages.php              # Main app: auth, dashboard, reports, referral, admin
│   │   │   ├── Logics_building.php    # Business logic: payouts, settlements, user CRUD
│   │   │   ├── Gateway/               # PayIn, Payout, Callback, Easebuzz, AuroPay, etc.
│   │   │   ├── WalletReconciliation.php
│   │   │   ├── AutoReconciliation.php
│   │   │   └── ...
│   │   ├── Middleware/
│   │   │   ├── UserLogin.php           # isUser – merchant session
│   │   │   ├── AdminLogin.php          # isAdmin – admin session
│   │   │   └── ...
│   │   └── Kernel.php
│   ├── Models/                         # Eloquent models (user, Wallet, Payment_request, …)
│   ├── Services/
│   │   ├── PayinFeeService.php
│   │   └── MerchantCallbackService.php
│   ├── Utilities/
│   │   └── Authuntication.php
│   ├── Helper.php                      # Global helpers (user(), admin(), etc.)
│   └── Providers/
├── config/
│   ├── app.php                         # APP_NAME, whitelabel, etc.
│   └── database.php
├── database/
│   ├── migrations/                     # users, payment_requests, payout_requests, wallets, …
│   └── seeders/
├── public/
│   ├── admin_assets/                   # Admin theme (CSS, JS, vendors)
│   ├── assets-home/                    # Merchant/frontend assets
│   └── index.php
├── resources/
│   └── views/
│       ├── user/                       # Merchant: dashboard, payin_report, referral_merchants, …
│       │   └── layout/
│       │       ├── NewUser.blade.php   # Main merchant layout + sidebar
│       │       └── auth.blade.php      # Login/register layout
│       ├── admin/                       # Admin: dashboard, ledger, providers, …
│       │   └── layout/
│       │       └── user.blade.php      # Admin layout
│       └── Gateway/                    # Payment gateway redirect/initiate views
├── routes/
│   └── web.php                         # All web routes (no api.php by default)
└── .env / .env.example                 # APP_WHITELABEL, DB_*, APP_KEY, etc.
```

---

## 5. Authentication & Roles

| Role     | Session key    | Middleware | Entry URL   |
|----------|----------------|------------|------------|
| Merchant | `userlogin`    | `isUser`   | `/login`   |
| Admin    | `adminlogin`   | `isAdmin`  | `/admin`   |

- **Merchant**: Identified by `userid` (and optional `referral_code`). Login can include a referral code; if it matches the merchant’s own code, redirect is to `/user/referral-merchants`.
- **Admin**: Separate login at `/admin`; no referral flow.
- Helpers: `user('userid')`, `admin()` in `app/Helper.php`.

---

## 6. Core Data Models & Tables

| Model / Table          | Purpose |
|------------------------|--------|
| `users`                | Merchants & admins; `userid`, `referral_code`, `sponserid` (referrer), `papa` (agent), `status` |
| `payment_requests`     | PayIn transactions; `userid`, `transaction_id`, `amount`, `tax`, `status` (0 pending, 1 success, 2 failed), `data1` (UTR), `data3` (payin flag), `data6` (gateway) |
| `payout_requests`      | Payout transactions; `userid`, `amount`, `status`, `mode` (gateway) |
| `wallets`              | Per-merchant balances; `userid`, `payin`, `payout` |
| `transactions`         | Internal ledger (credits/debits, settlement, etc.) |
| `providers`            | Payment gateway config (e.g. commercial MDR) |
| `settings`             | App-wide settings |

Referral: a merchant’s referred users have `sponserid` = that merchant’s `userid`. The referrer can see PayIn report, PayOut report, and **successful transactions only** for each referred merchant (when opening referral page after logging in with referral code).

---

## 7. Route Groups (Summary)

- **Public**: `/`, `/login`, `/register`, `/forgot`, `/reset`, `/verify`, `/admin` (login), payment success/fail/retry, favicon.
- **Merchant (`isUser`)**: `/dashboard`, `/user/payin_report`, `/user/payout_report`, `/user/referral-merchants`, `/user/referral-merchants/{userid}/payin-report`, `payout-report`, `ledger`, `/user/wallet`, `/user/settlement_report`, `/user/payment-link`, etc.
- **Admin (`isAdmin`)**: `/admin/dashboard`, `/admin/userlist`, `/admin/user_ledger`, `/admin/payout_ledger`, `/admin/settlement`, `/admin/providers`, `/admin/payout_recon`, `/admin/wallet/*` (reconciliation), etc.
- **Admin API (POST)**: e.g. `admin/api/amounttransfer`, `admin/api/settlement/approve`, `admin/api/delete_user` (used by admin UI, not public API).

---

## 8. Referral Merchants Flow

1. **Referrer (owner)** has a `referral_code` (e.g. in `users.referral_code` or `users.code`).
2. **Share URL**: `https://<app>/login?ref=<referral_code>`.
3. **Owner login**: Merchant logs in with **user/pass + referral code** (own code) → redirect to `/user/referral-merchants`.
4. **Referral merchants page**: Lists only merchants where `users.sponserid` = current user’s `userid`. For each, links to:
   - PayIn report (same report as merchant, read-only),
   - PayOut report,
   - **Transactions** → **successful PayIn only** (`payment_requests.status = 1`).
5. **Whitelabel**: If `config('app.whitelabel')` is true, the “Referral Merchants” sidebar link is hidden; login redirect by referral code still works.

---

## 9. Payment Flow (Simplified)

- **PayIn**: Merchant initiates → gateway chosen → redirect/callback → `Payment_request` created/updated → wallet credited on success → optional merchant callback (MerchantCallbackService).
- **PayOut**: Request created → admin or auto flow → gateway → callback updates `payout_requests` and wallet.
- **Callbacks**: Handled in `Gateway/Callback.php`, `PayoutCallback.php`, and gateway-specific controllers. Reconciliation and wallet fix tools live under `WalletReconciliation` and `AutoReconciliation`.

---

## 10. Configuration (Environment)

| Key               | Purpose |
|-------------------|--------|
| `APP_NAME`        | Application name |
| `APP_WHITELABEL`  | `true` = hide Referral Merchants UI; referral login redirect still works |
| `APP_DEBUG`       | Error detail in browser |
| `DB_*`            | Database connection (e.g. MySQL/SQLite) |
| `APP_KEY`         | Laravel encryption key |

---

## 11. Frontend Assets

- **Admin**: `public/admin_assets/` (Bootstrap, DataTables, Flatpickr, Pickr, SweetAlert, etc.). Layout: `resources/views/admin/layout/user.blade.php`.
- **Merchant**: `resources/views/user/layout/NewUser.blade.php` (sidebar, Lucide icons). Auth pages use `user/layout/auth.blade.php`.
- **Gateways**: Views under `resources/views/Gateway/` for redirect/initiate pages.

---

## 12. Security & Middleware

- **web**: Cookies, session, CSRF, bindings.
- **isUser** / **isAdmin**: Ensure correct session before merchant/admin routes.
- Sensitive operations (amount transfer, settlement approve, delete user) are behind admin routes and admin session.

---

This file is the single source of truth for LinkPay’s architecture; update it when adding major features or changing structure.
