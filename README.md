# EcoCart

EcoCart is a Laravel application (PHP + Vite) with products, cart/checkout, and role-based dashboards (customer/seller/admin).

## Prerequisites

- PHP (with extensions: `pdo`, `pdo_mysql`)
- Composer
- Node.js + npm
- MySQL or MariaDB

## Setup (Local)

1) Install dependencies

- `composer install`
- `npm install`

2) Configure environment

- A local `.env` file is included in this workspace.
- DB is configured to use MySQL with database name `ecocart`.

If you want to regenerate from scratch, copy `.env.example` to `.env`.

3) Create the database

Create a MySQL database named `ecocart`.

Example (mysql shell):

```sql
CREATE DATABASE ecocart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

4) Generate app key

- `php artisan key:generate`

5) Run migrations + seed sample data

- `php artisan migrate`
- `php artisan db:seed`

6) Run the app

- Terminal 1: `php artisan serve`
- Terminal 2: `npm run dev`

Open the application in your browser at `http://127.0.0.1:8000/`.

Note: `http://127.0.0.1:5173/` is the Vite dev server (assets + HMR). It's normal if that page does not show the full Laravel app.

## Notes

- Sessions are configured as `SESSION_DRIVER=database`, so the `sessions` table must exist (covered by migrations).
- Default seeded users (password: `password`):
	- Admin: `admin@ecocart.com`
	- Seller: `seller@ecocart.com`
	- Customer: `customer@ecocart.com`
