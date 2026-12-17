# 🔍 Bug & Error Audit Report: Toko ATK POS

This file logs potential bugs, logical flaws, and edge cases discovered during the code audit. Do not modify the source code yet; these issues will be resolved one by one.

Audit scope: `.cursorrules`, routes, controllers, middleware, models, observers, migrations, and primary Blade/Alpine views. PHP syntax linting was run for `app`, `routes`, `resources/views`, and `database/migrations`; no PHP syntax errors were detected.

## 1. CRITICAL BUGS & RUNTIME ERRORS (High Severity)
*Issues that will cause crashes, exceptions, or database corruption.*
- **[Race-prone invoice number generation / `app/Http/Controllers/POSController.php:91`]**:
  - **Description**: Invoice numbers are generated with `Transaction::whereDate(...)->count() + 1`. Two checkout requests in the same day can compute the same next number before either insert commits. The `transactions.invoice_number` unique index will reject one insert.
  - **Triggers**: 1. Two cashier terminals, double-clicks, or rapid requests submit checkout at nearly the same time. 2. Both transactions read the same daily count. 3. Both try to create `INV-YYYYMMDD-XXXX` with the same suffix.
  - **Impact**: One checkout fails with a JSON error after the customer has already handed cash. On SQLite this also increases write-lock contention during the busiest path.

- **[Stock oversell race during checkout / `app/Http/Controllers/POSController.php:58-118`]**:
  - **Description**: Product stock is checked using `Product::findOrFail()` and later decremented with a second query. There is no row lock or atomic `WHERE stock >= qty` update. With concurrent checkouts, both requests can validate against the same stock value.
  - **Triggers**: 1. Product stock is `1`. 2. Two terminals sell quantity `1` before either checkout commits. 3. Both pass the stock check. 4. Both decrement stock.
  - **Impact**: Stock can become negative or inaccurate. The transaction records look valid, but inventory is corrupted.

- **[Double refund race and duplicate refund logs / `app/Http/Controllers/TransactionController.php:33-49`, `database/migrations/2026_06_13_000006_create_refund_logs_table.php:14-20`]**:
  - **Description**: Refund status is checked before the transaction block and the refund log table has no unique constraint on `transaction_id`. Two refund submissions can both see `status = success` and both create refund logs.
  - **Triggers**: 1. User double-clicks the refund submit button, browser retries, or two users refund the same invoice. 2. Both requests pass the pre-transaction status check. 3. Both create `refund_logs` rows.
  - **Impact**: Refund totals can be counted twice in reports, audit logs become misleading, and financial history is no longer trustworthy.

- **[Multiple open cash shifts possible / `app/Http/Controllers/CashShiftController.php:34-52`, `database/migrations/2026_06_14_000007_create_cash_shifts_table.php:14-24`]**:
  - **Description**: Open-shift prevention is an application-level `exists()` check with no DB-level uniqueness rule for one open shift per user. A double submit can create two open shifts for the same cashier.
  - **Triggers**: 1. Cashier clicks “Buka Shift” twice quickly or a request is retried. 2. Both requests pass the `exists()` check before either row is committed. 3. Two `cash_shifts` rows remain with `status = open`.
  - **Impact**: Checkout increments whichever open shift `first()` returns, close-shift closes only one row, and a cashier can be trapped in an inconsistent shift state.

- **[Checkout can update a shift while it is being closed / `app/Http/Controllers/POSController.php:33-123`, `app/Http/Controllers/CashShiftController.php:64-86`]**:
  - **Description**: The active shift is selected before checkout transaction processing and is incremented later. Shift closing reads and updates the same row without a transaction or lock. A close request and checkout request can interleave.
  - **Triggers**: 1. Cashier opens the close-shift modal. 2. A checkout request is still running, retried, or submitted from another tab. 3. Close-shift calculates `difference` from the old expected cash. 4. Checkout increments `expected_closing_cash` after or during close.
  - **Impact**: The drawer difference can be wrong, and a closed shift may receive additional expected cash after its actual cash has been recorded.

- **[Admin can enter POS but checkout fails without active shift / `app/Http/Middleware/EnforceOpenShift.php:19-34`, `app/Http/Controllers/POSController.php:28-42`]**:
  - **Description**: The shift middleware intentionally exempts admins, so admins can open `/pos`. The checkout controller then requires an active shift for every user, including admins.
  - **Triggers**: 1. Admin clicks POS Checkout from the layout. 2. Admin adds items and submits checkout without opening a shift. 3. Controller returns JSON 422.
  - **Impact**: The UI allows a workflow that is guaranteed to fail at payment time. This is a runtime user-facing error on an important path.

## 2. LOGICAL & ACCOUNTING FLAWS (Medium Severity)
*Issues where code runs without throwing errors, but produces incorrect business/financial data.*
- **[Stock movement audit trail likely never records changes / `app/Observers/ProductObserver.php:16-39`]**:
  - **Description**: The observer checks `$product->isDirty('stock')` inside the `updated` event. In Laravel, after the model update has completed, `isDirty()` is generally false; `wasChanged('stock')` is the correct post-update check. This violates the `.cursorrules` requirement that stock changes create audit rows.
  - **Scenario**: A checkout decrements stock or internal supply usage consumes stock. The product row changes, but no `stock_movements` row is created, leaving no reliable stock audit trail.

- **[Per-transaction report ignores price-locking snapshot / `resources/views/admin/reports.blade.php:116-124`]**:
  - **Description**: The report summary uses `transaction_details.buying_price`, but the visible transaction breakdown calculates COGS using `$d->product->buying_price`. That violates mandatory price locking for historical profit.
  - **Scenario**: A pen was sold when buying price was Rp 2.000. Later the product master buying price changes to Rp 3.000. The report table shows the old sale with inflated COGS and understated profit, even though the summary cards may be correct.

- **[Internal supply expenses are retroactively recalculated / `app/Http/Controllers/DashboardController.php:88-92`, `app/Http/Controllers/InternalSupplyController.php:61-68`]**:
  - **Description**: Internal supply logs store quantity only, while reports multiply log quantity by the current `products.buying_price`. If buying price changes after usage, historical operational expense changes.
  - **Scenario**: The shop consumes 1 ream of paper when cost is Rp 45.000. Next month the product buying price is updated to Rp 55.000. The old usage now reports as Rp 55.000 expense.

- **[Bundle sales do not consume child inventory / `app/Http/Controllers/POSController.php:100-119`, `app/Http/Controllers/InventoryController.php:96-107`]**:
  - **Description**: Bundles can be configured with `bundle_items`, but checkout treats every product as a standalone item and decrements only the parent product stock. Child products are not validated or decremented.
  - **Scenario**: A “Paket Sekolah” contains 1 notebook and 1 pen. Selling the bundle decreases only the bundle product stock, while notebook and pen stock remain unchanged.

- **[Bundle component list can include unsuitable products / `app/Http/Controllers/InventoryController.php:69-71`, `app/Http/Controllers/InventoryController.php:130-135`]**:
  - **Description**: Product creation excludes products that already have bundle items, but editing only excludes the current product. Neither path blocks services, internal supplies, duplicate child rows, or nested bundle recursion robustly.
  - **Scenario**: A service or another bundle is selected as a child item. Checkout cannot correctly calculate physical stock consumption for the resulting bundle.

- **[Soft-deleted product barcodes remain permanently blocked / `database/migrations/2026_06_13_000002_create_products_table.php:17`, `database/migrations/2026_06_14_000010_add_soft_deletes_to_catalog.php:14-20`, `app/Http/Controllers/InventoryController.php:80`]**:
  - **Description**: `products.barcode` is globally unique and product deletion is soft-delete. Validation also checks all rows, including soft-deleted products. A deleted product's barcode cannot be reused for a corrected/recreated product.
  - **Scenario**: Admin deletes a wrongly entered product, then tries to add the real product with the same barcode. Validation rejects it even though the old item is no longer active.

- **[Refunded sales do not adjust cash shift expected cash / `app/Http/Controllers/TransactionController.php:39-50`]**:
  - **Description**: Checkout increases `expected_closing_cash`, but refund only marks the transaction as refunded and writes a refund log. If cash is actually returned to the customer during the same shift, expected drawer cash remains too high.
  - **Scenario**: Cashier sells Rp 50.000, then refunds and returns Rp 50.000 cash. End-of-shift expected cash still includes the refunded sale, causing an artificial deficit.

- **[Dashboard and low-stock counts include service/internal-supply rows / `app/Http/Controllers/DashboardController.php:33`, `resources/views/layouts/app.blade.php:120`, `app/Http/Controllers/InventoryController.php:186-190`]**:
  - **Description**: Low-stock queries use `whereColumn('stock', '<', 'min_stock_threshold')` without excluding services or possibly internal-only items. Services are set to stock `0`, threshold `0`, so they do not usually match, but bad legacy/service rows or internal supplies can pollute retail stock alerts.
  - **Scenario**: A service accidentally has threshold `5`, or internal paper stock drops below threshold. Retail low-stock warning mixes operational supplies and sellable products.

## 3. UI/UX & INTERACTIVITY EDGE CASES (Low Severity)
*Frontend glitches, Alpine.js race conditions, or scanning input issues.*
- **[Offline runtime depends on external CDN assets / `resources/views/layouts/app.blade.php:9-27`]**:
  - **Description**: Fonts, Alpine.js, and Lucide are loaded from Google/CDN URLs, but `.cursorrules` says the deployment is offline-first. If the cashier machine has no internet and assets are not cached, Alpine interactions and icons may fail.

- **[POS catalog loads all products into the browser / `app/Http/Controllers/POSController.php:17-20`, `resources/views/pos/checkout.blade.php:379-380`]**:
  - **Description**: The POS screen serializes all products, categories, bundle children, and product metadata into one page. On a 32-bit Windows target this can slow initial load, consume memory, and make scanner input lag as the catalog grows.

- **[Report transaction list is unpaginated / `app/Http/Controllers/DashboardController.php:61-65`]**:
  - **Description**: Profit reports call `get()` for all transactions in the date range with details and products. A broad date range can freeze the browser or exhaust PHP memory.

- **[Held carts in localStorage become stale / `resources/views/pos/checkout.blade.php:483-533`]**:
  - **Description**: Held carts store product IDs, names, prices, stock, and service flags locally. If a product is deleted, price changes, or stock is consumed while the cart is held, recall shows stale data until checkout rejects it.

- **[Scanner focus can steal keyboard input after non-input clicks / `resources/views/pos/checkout.blade.php:391-404`]**:
  - **Description**: A document-level click handler refocuses the barcode scanner unless the active element is an input/select/textarea or a modal is open. Clicking some interactive controls can unexpectedly return focus to the scanner.

- **[Thermal receipt row uses raw `innerHTML` with product names / `resources/views/pos/checkout.blade.php:614-621`]**:
  - **Description**: Receipt rows are built with a template string assigned to `innerHTML`. Product names currently come from trusted admin input, but malformed names containing HTML can break receipt markup or render unintended HTML in the print view.

- **[Close-shift success text formats negative values awkwardly / `app/Http/Controllers/CashShiftController.php:88`]**:
  - **Description**: The message says `Selisih laci: Rp -50.000 (Defisit: Rp 50.000)`. It is not a data bug, but it is confusing for cashiers during reconciliation.

## 4. SQLITE & 32-BIT SPECIFIC HAZARDS
- **[SQLite `lockForUpdate()` is not a reliable row lock]**: `InternalSupplyController` uses `lockForUpdate()`, but SQLite does not provide MySQL-style row-level `SELECT ... FOR UPDATE`. Checkout does not lock at all. Under SQLite WAL with `transaction_mode = DEFERRED`, write conflicts appear late, and the app must use short atomic writes or explicit retry-safe patterns for stock and shift counters.

- **[Long write transactions amplify `database is locked` errors]**: Checkout performs validation reads, invoice generation, transaction insert, detail inserts, product decrements, observer side effects, and cash-shift increment in one transaction. On SQLite there is still a single writer; concurrent cashier terminals can hit the 10-second `busy_timeout` during bursts.

- **[Unbounded `get()` calls threaten 32-bit PHP memory]**: `POSController@index`, `DashboardController@profitReport`, `InternalSupplyController@index`, `InventoryController@createProduct`, and `InventoryController@editProduct` load full product/transaction lists. This conflicts with the x32 low-memory constraint and the `.cursorrules` convention to paginate large admin/history screens.

- **[Observer-created audit rows add nested writes during stock updates]**: Once the observer bug is fixed, every product stock update will also insert `stock_movements`. That is correct for auditability, but on SQLite it increases write duration during checkout/internal-supply transactions and should be considered in retry/locking design.

- **[Decimal money math is cast to floats in critical paths]**: Checkout and shift close cast monetary values to floats before arithmetic. SQLite stores decimal fields with flexible typing, and PHP float math can create rounding artifacts. The current app mostly uses whole rupiah, but decimal inputs are allowed by validation.
