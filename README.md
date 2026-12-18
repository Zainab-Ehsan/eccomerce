# ShopSphere

A full-featured e-commerce application built with **Laravel 12** (PHP 8.2+), Blade, and SQLite/MySQL.

## Features

**Storefront**
- Home page with featured products and live category cards
- Product catalog: keyword search, category filter, price range, in-stock filter, sorting, pagination
- Product page: sale badges, stock status, quantity picker, related products, ratings and reviews
- Session-based shopping cart (guests can browse and add; login is required at checkout)
- Coupon codes (percentage or fixed, minimum order, usage limit, expiry)
- Free shipping over Rs. 5,000, flat Rs. 250 otherwise

**Checkout and orders**
- Delivery form with validation, cash-on-delivery or bank-transfer payment
- Orders are placed in a database transaction with row-locked stock checks (no overselling)
- Customer order history, order detail, and self-service cancellation (restocks items)
- Wishlist, profile editing, password change

**Admin panel** (`/admin`)
- Dashboard: revenue, orders, customers, recent orders, low-stock alerts
- Orders: search/filter, update fulfilment and payment status (cancelling restocks)
- Products: CRUD with SKU, sale price, featured flag, image upload or URL
- Categories and coupons: full CRUD
- Customer list

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link      # needed for product image uploads
php artisan serve
```

Seeded accounts and codes:

| What | Value |
|------|-------|
| Admin login | `admin@shopsphere.com` / `Admin@12345` (change this before deploying) |
| Coupons | `WELCOME10` (10% off), `SAVE500` (Rs. 500 off orders of Rs. 3,000+) |

## Tests

```bash
php artisan test
```

## Structure

- `app/Services/CartService.php`: session cart, coupon and totals logic
- `app/Services/OrderService.php`: transactional order placement and cancellation
- `app/Http/Controllers/Admin/*`: admin panel
- `public/css/shop.css`: shared UI styles
- `docker/`, `k8s/`, `terraform/`, `.github/workflows/`: deployment and CI
