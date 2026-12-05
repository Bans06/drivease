# DriveEase

DriveEase is an editable Laravel application for vehicle discovery, rental reservations, and fleet operations. It is an academic MVP built with PHP, Laravel, Blade, Bootstrap 5, JavaScript, and MySQL. Rental prices use NPR.

> **Demo data:** Seeded vehicles, prices, locations, and accounts are illustrative. Replace them with verified data before presenting DriveEase as a real rental service. The included vehicle photos are served from Unsplash URLs.

## Requirements

- PHP 8.3 or newer with `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, and `bcmath`
- Composer 2
- MySQL 8 or compatible MariaDB
- A modern browser and an internet connection for Bootstrap and demo vehicle photography

No Node.js build step is required. The editable frontend is in `resources/views`, `public/css/app.css`, and `public/js/app.js`.

## Run locally

1. Create a MySQL database named `driveease` with `utf8mb4`:

   ```sql
   CREATE DATABASE driveease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. From the repository root, copy the example environment file and install PHP packages:

   ```powershell
   Copy-Item .env.example .env
   composer install
   ```

3. Edit `.env` with your local MySQL database name and account, then initialize the application:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   ```

4. Start the development server:

   ```powershell
   php artisan serve
   ```

   Open `http://127.0.0.1:8000`.

### Local demo accounts

The database seeder creates these local-only accounts. Each uses the sample password `password`.

| Role | Email |
|---|---|
| Administrator | `admin@driveease.test` |
| Vehicle manager | `manager@driveease.test` |
| Driver | `driver@driveease.test` |
| Customer | `customer@driveease.test` |

These are predictable development credentials. Do not deploy the seeded accounts or sample password to a public environment; remove or rotate them first.

## Test

The focused test suite uses an in-memory SQLite database:

```powershell
composer test
```

It checks the reservation overlap boundaries and rental estimate rounding. The MySQL row-locking strategy still needs an integration test against a running MySQL server.

## Main areas

- `app/Http/Controllers` — search, reservations, authentication, customer account, and admin workflows
- `app/Models` — users, vehicles, reservations, drivers, manual payments, reviews, and settings
- `database/migrations` and `database/seeders` — relational schema and sample fleet
- `resources/views` — customer, account, driver, invoice, and operations screens
- `public/css/app.css` and `public/js/app.js` — editable responsive UI and client-side estimate preview
- `routes/web.php` — web routes and role restrictions

See [`docs/PROJECT_GUIDE.md`](docs/PROJECT_GUIDE.md) for product requirements, data model, booking rules, roles, deployment, and limitations.
