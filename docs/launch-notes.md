# Launch Notes — v1.0.0

> Internal reference for Abyan Arif. Do not publish this file as-is.

---

## GitHub Release v1.0.0 — Draft Text

**Tag:** `v1.0.0`
**Title:** `v1.0.0 — Initial Open Source Release`
**Date:** 2026-12-17

**Body:**

---

This is the first public release of **Aplikasi Kasir**, an offline-first Point of Sale (POS)
application built for ATK (stationery) shops, copy centers, and Indonesian micro/small
businesses (UMKM).

### What's included

- Role-based authentication (Admin & Cashier)
- POS checkout with product search, barcode lookup, and change calculation
- Copy center / service products (printing, photocopying) with no stock constraint
- Bundle products with automatic per-component stock decrement
- Cash shift management with opening cash, reconciliation, and discrepancy tracking
- Cashier activity audit log
- Full product & category management with soft-delete
- Low stock alerts with configurable per-product thresholds
- Internal supply logging (tracks store operational consumption as an expense)
- Admin dashboard: daily / weekly / monthly revenue, COGS, operational expenses, net profit
- Profit report with arbitrary date-range filter
- Financial export to Excel (.xlsx)
- Cashier management (admin can create, edit, delete cashier accounts)
- Transaction history and refund workflow
- Database seeder with sample ATK and copy center inventory
- GitHub Actions CI (PHP 8.3, SQLite in-memory)

### Why it was built

Most POS software requires a stable internet connection, charges a monthly subscription,
or demands modern hardware. This app runs fully offline on 32-bit, low-spec machines
with zero cloud dependency — a SQLite file is the entire database.

### Getting started

See the [README](https://github.com/abyanarif/aplikasi-kasir#installation) for
step-by-step installation instructions.

---

---

## Good First Issues — Drafts

Create these manually in GitHub with the `good first issue` label after the release.

---

### Issue 1: Add a "Print Receipt" button to the POS checkout screen

**Labels:** `good first issue`, `enhancement`

**Description:**
After a successful transaction, the POS screen shows the invoice number and total but
there is no way to print a receipt. This issue is to add a minimal browser `window.print()`
button that formats the cart summary as a printable receipt layout (no external library
needed). This is a great first contribution because it only touches the
`resources/views/pos/checkout.blade.php` view and optionally a small print-only CSS
section in the layout.

**Acceptance criteria:**
- A "Print Receipt" button appears on the post-checkout success state.
- Clicking it opens the browser print dialog with a clean, receipt-style layout.
- The rest of the UI (navbar, sidebar) is hidden in the print layout via `@media print`.

---

### Issue 2: Add English translation for all Blade flash messages

**Labels:** `good first issue`, `help wanted`

**Description:**
All user-facing flash messages (success, error, warning) in the Blade views are
currently in Indonesian (`id`). To make the app usable for non-Indonesian speakers and
easier to review by international contributors, we should extract all these strings into
Laravel's localization files (`lang/id/messages.php` and `lang/en/messages.php`) so the
locale can be switched via `APP_LOCALE` in `.env`.

This is a great first issue because it requires no business logic changes — only
reading the views, extracting strings, and using `__('key')` helpers.

**Files likely affected:**
- All `.blade.php` files under `resources/views/`
- New files: `lang/id/messages.php`, `lang/en/messages.php`

---

### Issue 3: Show a sales chart on the Admin Dashboard

**Labels:** `enhancement`, `good first issue`

**Description:**
The Admin Dashboard currently shows daily / weekly / monthly stats as number tiles.
Add a simple bar chart showing daily revenue for the last 7 days using
[Chart.js](https://www.chartjs.org/) loaded via CDN — no npm package needed.
The data is already available from `DashboardController`; this issue only requires
passing a 7-day aggregated dataset from the controller to the view and rendering it.

**Acceptance criteria:**
- A bar chart is visible on the admin dashboard showing revenue for the last 7 days.
- The chart renders correctly with no JavaScript console errors.
- If there are no transactions for a given day, the bar shows zero (not null).

---

---

## Reddit / Community Promo Post — Draft

**Subreddit:** r/laravel or r/opensource
**Title:** `I built a free, offline-first POS app for small shops in areas with poor internet — open source on GitHub`

**Body:**

---

Hey r/laravel!

I just open-sourced a POS (Point of Sale) application I built for ATK (stationery) shops
and copy centers in Indonesia. It's called **Aplikasi Kasir**.

**The problem I was solving:**
Most POS software either needs a stable internet connection, charges a subscription,
or demands recent hardware. Many small shops in Indonesia run on old 32-bit Windows
machines with slow or no internet. I wanted something that just works offline, stores
everything locally, and costs nothing.

**What it does:**
- Full POS checkout with barcode lookup
- Copy center / service products (print, photocopy) with no stock constraint
- Cash shift management with opening cash & discrepancy tracking
- Bundle products with automatic stock decrement per component
- Admin dashboard: revenue, COGS, operational expenses, net profit
- Excel financial export
- Role-based auth (Admin vs. Cashier, strictly enforced by middleware)
- Zero cloud dependency — one SQLite file, that's the entire database

**Tech:** Laravel 13, Tailwind CSS 4, Alpine.js 3, SQLite, Vite

**GitHub:** https://github.com/abyanarif/aplikasi-kasir

It's MIT licensed and I've set up GitHub Actions CI. Would love feedback on the code
structure, the shift reconciliation logic, or anything else. I also have a few
`good first issue` tickets open if anyone wants to contribute.

---

> Adapt the tone and length to fit the specific community. For Indonesian dev communities
> (e.g., Telegram groups, Discord), write in Indonesian and keep it shorter.
