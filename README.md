# Invexa

Inventory, purchase and sales management system. Track stock across warehouses, buy from suppliers, sell to customers, and see it all on one dashboard. Includes a customer portal.

## Purpose

Help businesses keep stock accurate and the buy-sell cycle in one system:

- Know exactly what stock is where (warehouse, location, batch, serial number).
- Run purchasing from order to goods receipt.
- Run sales from order to invoice and returns.
- Give customers their own login to view their account.

## Features

**Inventory**
- Products with images, categories and units of measurement
- Multiple warehouses and warehouse locations
- Opening stock, stock levels and full stock movement history
- Batch tracking and serial number tracking
- Stock adjustments and stock transfers between warehouses
- Tax configuration
- Inventory reports

**Purchase**
- Suppliers
- Purchase orders
- Purchase receiving (goods receipt into stock)

**Sales**
- Customers
- Sales orders with serial number assignment
- Sales invoices
- Sales returns

**Other**
- Admin dashboard with CSV export
- Customer portal (dashboard, profile, notifications)
- Public site: home, contact, legal pages
- Roles and permissions, activity log
- Branding settings (logo, colors, contact info)
- In-app notifications
- Rich text content editor
- English and Arabic localization

## Tech stack

| Layer | Tech |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Frontend | Vue 3, TypeScript, Inertia.js 2 |
| Styling | Tailwind CSS 4, lucide icons |
| Build | Vite 7 |
| Routing helpers | Laravel Wayfinder, Ziggy |
| Rich text | Tiptap (with image resize) |
| Database | SQLite (default in `.env.example`), MySQL supported |
| Queue | Laravel database queue |
| Testing | Pest 3 |
| Code quality | Laravel Pint, ESLint, Prettier |

## Project structure

```
app/
  Http/Controllers/
    Admin/
      Inventory/   products, stock, warehouses, batches, serials, transfers
      Purchase/    suppliers, purchase orders, receiving
      Sales/       customers, orders, invoices
    Customer/      customer portal
    Guest/         public pages, auth
  Models/
    Inventory/ Purchase/ Sales/
  Services/        stock, purchase, sales, batch, serial logic
database/
  migrations/
  seeders/
resources/js/      Vue pages and components
routes/
  admin.php
  customer.php
  web.php
tests/             Pest feature tests
```

## Getting started

Requirements: PHP 8.2+, Composer, Node.js 22+.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Run in development (server, queue, logs and Vite together):

```bash
composer run dev
```

Seeded demo login:

| Role | Email | Password |
|---|---|---|
| Admin | admin@admin.com | 12345678 |
| Warehouse manager | main-warehouse@manager.com | 12345678 |

Change these before any real deployment.

## Tests

```bash
composer test
```
