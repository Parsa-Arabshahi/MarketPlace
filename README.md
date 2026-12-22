# Marketplace — Laravel modular monolith

A small server-rendered marketplace for learning Laravel. Five modules, two roles, multi-seller shopping cart. No Redis, payments, reviews, or API tokens.

## Setup on macOS

Requirements: PHP compatible with the supplied lockfile (the bundled autoloader requires PHP 8.4.1 or later), Composer, PostgreSQL and pdo_pgsql. PHPUnit needs DOM, XMLWriter, mbstring and pdo_sqlite for the test database. Bootstrap CSS uses a CDN; no npm build is required.

1. Extract and enter the `my-backend` folder. This is your original Laravel skeleton with marketplace modules integrated. The original composer.json, composer.lock and vendor dependencies are included (Laravel 13.46.0 and Tinker 3.2.0).
2. Run `composer install` to check platform requirements and regenerate optimized autoload files; the lockfile prevents new dependency resolution.
3. Your original `.env` is included. Do not overwrite it or regenerate its existing application key unless you intentionally want a new key.
4. Edit `.env` to match your PostgreSQL credentials. The example uses `pgsql`, port 5432 and database `marketplace`. On Homebrew, your PostgreSQL username may be your macOS username.
5. Run `php artisan config:clear` and `php artisan migrate`. The original Laravel migrations are preserved; the new migrations add the role and four marketplace tables. You may reuse a database containing only the original Laravel schema; back up existing data first. Do not use migrate:fresh on data you want to keep. If you already ran a different marketplace schema, use a separate empty database.
6. Optional: `php artisan db:seed` for local demo accounts and products.
7. Run `php artisan serve` and open http://127.0.0.1:8000.

Your original `.env` is included at your request. Keep this archive private because it contains your application key and database configuration. Existing database data, logs and compiled templates are excluded. Never commit `.env`.

Demo accounts (local only, both password `password123`): `seller@example.test`, `user@example.test`.

## Learning order

1. Read `bootstrap/app.php` and `routes/web.php`: framework bootstrap and module routes.
2. Read `database/migrations`: users, sellers, products, orders, order items. Users authenticate; sellers hold shop details. Product and order seller_id references sellers.id, not users.id.
3. Read Identity models, enum, registration request, service and controller. Registration uses a transaction to create seller profiles atomically. Login uses sessions; role middleware controls access.
4. Read Seller service and relationships. This module owns seller profiles.
5. Read Product controllers, request and policy. Eloquent handles CRUD. The policy checks ownership; role middleware alone is insufficient.
6. Read `resources/views`: Blade layouts, forms, CSRF, method spoofing and validation errors. Bootstrap is loaded from CDN; no Node build required.
7. Read OrderService: transaction, row lock, stock validation, server-calculated total, order item snapshot, stock decrement. Cart orders support multiple products from one seller.
8. Read OrderPolicy and controllers: buyer and seller access their own orders; seller can complete orders.
9. Run `php artisan route:list`, `php artisan tinker`, and `php artisan test`. Tests use an isolated in-memory SQLite database (requires pdo_sqlite); they do not prove PostgreSQL concurrent locking behavior.

## Limitations

Educational MVP. No email verification, password reset, real payments, shipping. Seller signup is open. Concurrent checkout uses PostgreSQL row locks; a seller submitting an old stock-edit form can still overwrite stock, so robust inventory adjustment/versioning is a future exercise. Do not deploy as-is for a real marketplace.

Application PHP syntax checks and route registration were verified with the bundled dependencies. Source formatting was updated for readability. Full migrations and feature tests could not run in the packaging environment because PHP database and test extensions are missing. Run the tests on your Mac.

## Multi-seller shopping cart

The product page now adds products to a cart. Each buyer may have many historical carts, with one active cart at a time (unique nullable `active_slot` on SQLite/MySQL/PostgreSQL). Each active cart contains one draft order per seller. Order items are the cart lines; no `cart_items` table or model is used. Checkout validates stock and prices, decrements stock transactionally, changes draft orders to pending, and completes the cart. Price changes require accepting the new price using Update. Draft orders are hidden from sellers and order history. The old direct-order endpoint is retained for compatibility; the browser shopping flow uses carts.

### Run the project

The original `.env` is restored byte-for-byte. Keep it private; do not overwrite it or regenerate its key. Configure the database if needed, then run `composer install`, `php artisan config:clear`, `php artisan migrate`, and `php artisan serve`. The original Blade UI uses Bootstrap via CDN. Run `php artisan test` to execute existing and new cart feature tests. Checkout does not process online payments.

## Currency: Toman

All monetary amounts are whole Iranian tomans (`price_toman`, `unit_price_toman`, `total_toman`), not rials or euro cents. Enter 49000 for 49,000 Toman. The migration renames existing columns without converting existing numeric amounts; back up existing data and explicitly reprice any legacy euro-cent records before using them as Toman. No exchange rate conversion is performed.
