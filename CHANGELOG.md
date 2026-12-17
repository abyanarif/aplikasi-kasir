# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-17

### Added

- Role-based authentication system with **Admin** and **Cashier** roles.
- **Cash Shift Management**: open/close shift workflow with opening cash, system-expected reconciliation, actual physical cash entry, and discrepancy tracking.
- Cashier activity log (`cashier_logs`) recording `SHIFT_OPEN` and `SHIFT_CLOSE` events for audit trails.
- **POS (Point of Sale)** checkout screen with product search, cart management, and cash payment calculation.
- Support for **barcode-based** product lookup at checkout.
- **Copy Center / Service** products (`is_service = true`) with no barcode or stock constraint, enabling print and photocopy services alongside physical goods.
- **Bundle products** that group multiple child products into a single SKU with automatic per-component stock decrement on sale.
- Full **Product & Category management** (CRUD) for the Admin role with soft-delete support.
- **Low Stock Alerts** dashboard screen with configurable `min_stock_threshold` per product.
- **Transaction history** view accessible by both Admin and Cashier roles.
- **Refund** workflow that marks a transaction as `refunded` and logs the refund amount.
- **Admin Dashboard** displaying daily, weekly, and monthly statistics: revenue, COGS, operational expenses, and net profit.
- **Profit Report** with an arbitrary date-range filter and per-transaction breakdown.
- **Financial Export** to Excel (`.xlsx`) via `rap2hpoutre/fast-excel`.
- **Cashier Management** panel: Admin can create, edit, and delete cashier accounts.
- **Internal Supply Logging**: Admin can record store operational consumption of inventory items (e.g., printer ink), which decrements stock and is included in the net profit calculation as an operational expense.
- Stock movement tracking for every inventory change.
- Offline-first design — no external cloud dependency; all data stored in a local SQLite file.
- Database seeder with sample ATK/fotokopi inventory, bundle products, and copy-center services.
- GitHub Actions CI pipeline (PHP 8.3, SQLite in-memory, `php artisan test`).
- MIT License.
