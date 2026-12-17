# Aplikasi Kasir

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://php.net)
[![CI](https://github.com/abyanarif/aplikasi-kasir/actions/workflows/ci.yml/badge.svg)](https://github.com/abyanarif/aplikasi-kasir/actions/workflows/ci.yml)

A self-hosted, offline-first Point of Sale (POS) application built for ATK
(stationery) shops, copy centers, and Indonesian micro/small businesses (UMKM).
Designed to run on **32-bit, low-spec hardware** with **zero external cloud
dependency** — all data lives in a single SQLite file on the local machine.

---

## Why This Exists

Most POS software either requires a stable internet connection, charges a
monthly subscription, or demands modern hardware. This application was built
for shop owners in areas with limited or unreliable connectivity who need a
reliable, free, and simple cash register that just works.

---

## Key Features

> All features listed here are verified against the codebase.

### Point of Sale
- Fast checkout screen with **real-time product search** (name or barcode).
- **Barcode-based** product lookup at the cashier terminal.
- **Copy center / service products** (printing, photocopying) with no barcode
  or stock constraint.
- **Bundle products** that group multiple SKUs into one entry; each component's
  stock decrements automatically on sale.
- Cash payment with change calculation.

### Cash Shift Management
- Cashier opens a shift with an **opening cash** amount before accessing POS.
- On shift close, cashier enters actual physical cash in the drawer.
- System calculates **discrepancy** (actual vs. expected) and logs it.
- Full **cashier activity audit log** (SHIFT_OPEN, SHIFT_CLOSE events).

### Inventory Management (Admin)
- Full CRUD for **products** and **categories** with soft-delete.
- Configurable **minimum stock threshold** per product for low-stock alerts.
- **Low Stock Alerts** dashboard screen listing all items below threshold.
- **Internal Supply Logging** to record store operational consumption (e.g.,
  printer ink used in-house), which decrements stock and feeds into profit
  as an operational expense.
- Stock movement history for every inventory change.

### Reporting & Export (Admin)
- Dashboard showing **daily / weekly / monthly** stats: revenue, COGS,
  operational expenses, and **net profit**.
- **Profit Report** with an arbitrary date-range filter and per-transaction
  breakdown.
- **Financial Export** to Excel (.xlsx).
- Transaction history with **refund** workflow.

### User & Role Management (Admin)
- Two roles: **Admin** and **Cashier** — strictly separated by middleware.
- Admin can **create, edit, and delete** cashier accounts.
- Admin cannot access the POS terminal; Cashier cannot access admin panels.

---

## Tech Stack

| Layer        | Technology                              |
| ------------ | --------------------------------------- |
| Backend      | Laravel 13.x, PHP 8.3+                  |
| Frontend     | Tailwind CSS 4, Alpine.js 3 (CDN)       |
| Database     | SQLite (single file, offline-friendly)  |
| Build tool   | Vite 8                                  |
| Excel export | rap2hpoutre/fast-excel                  |

---

## Prerequisites

- PHP **8.3** or higher with extensions: `pdo_sqlite`, `sqlite3`, `mbstring`, `xml`
- [Composer](https://getcomposer.org/) 2.x
- [Node.js](https://nodejs.org/) 20+ with npm

---

## Installation

```bash
# 1. Clone the repository
git clone https://github.com/abyanarif/aplikasi-kasir.git
cd aplikasi-kasir

# 2. Install PHP dependencies
composer install

# 3. Create the environment file and generate the application key
cp .env.example .env
php artisan key:generate

# 4. Create the SQLite database file
touch database/database.sqlite
# Windows (PowerShell): New-Item database/database.sqlite

# 5. Run migrations and seed sample data
php artisan migrate --seed

# 6. Install and build frontend assets
npm install
npm run build

# 7. Start the development server
php artisan serve
```

Open `http://localhost:8000` in your browser.

### Default Login Credentials

> **Change these immediately in any shared or production environment.**

| Role    | Email                 | Password     |
| ------- | --------------------- | ------------ |
| Admin   | admin@toko.com        | admin123     |
| Cashier | cashier@toko.com      | cashier123   |

### Quick Setup (one command)

```bash
composer run setup
```

Runs install, env copy, key generation, migrations, npm install, and build.

---

## Screenshots

![Admin Dashboard](docs/screenshots/dashboard.png)
*Admin dashboard — daily, weekly, and monthly profit stats with low-stock alerts*

![POS Checkout](docs/screenshots/pos-checkout.png)
*POS checkout — product grid with active cart showing quantities and subtotal*

![Product Management](docs/screenshots/products.png)
*Product & bundling management — price, stock, and low-stock indicators*

![Profit Report](docs/screenshots/reports.png)
*Profit report — revenue, COGS, operational costs, and net profit with date filter*

---

## Running Tests

```bash
php artisan test
```

Tests run against an in-memory SQLite database — no additional setup required.

---

## Roadmap

Community contributions are welcome for any of the following:

- [ ] Thermal receipt printer integration
- [ ] Multiple payment methods: QRIS, bank transfer, credit
- [ ] Customer loyalty / points system
- [ ] Multi-outlet / multi-branch support
- [ ] Product image upload
- [ ] Barcode label printing
- [ ] Supplier and purchase order management
- [ ] Progressive Web App (PWA) for tablet use
- [ ] Localization beyond Indonesian

---

## Contributing

Please read [CONTRIBUTING.md](CONTRIBUTING.md) for the development setup,
coding standards, and pull request process.

---

## Security

For responsible disclosure of security vulnerabilities, see [SECURITY.md](SECURITY.md).

---

## License

This project is open-source under the [MIT License](LICENSE).
Copyright (c) 2026 [Abyan Arif](https://github.com/abyanarif).
