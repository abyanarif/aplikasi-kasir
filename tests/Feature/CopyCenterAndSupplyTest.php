<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\CashShift;
use App\Models\Transaction;
use App\Models\InternalSupplyLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CopyCenterAndSupplyTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cashier;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->cashier = User::create([
            'name' => 'Cashier Test',
            'email' => 'cashier@test.com',
            'password' => bcrypt('password'),
            'role' => 'cashier',
        ]);

        $this->category = Category::create([
            'name' => 'Alat Tulis',
            'slug' => 'alat-tulis',
        ]);
    }

    public function test_it_can_create_a_service_product_without_a_barcode()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.products.store'), [
            'category_id' => $this->category->id,
            'name' => 'Print Full Warna',
            'buying_price' => 500,
            'selling_price' => 2000,
            'is_service' => 1,
        ]);

        $response->assertRedirect(route('admin.products'));
        $this->assertDatabaseHas('products', [
            'name' => 'Print Full Warna',
            'barcode' => null,
            'is_service' => 1,
            'stock' => 0,
        ]);
    }

    public function test_it_bypasses_stock_checks_and_decrements_for_services_during_checkout()
    {
        // 1. Create a service product
        $service = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Print Full Warna',
            'barcode' => null,
            'buying_price' => 500,
            'selling_price' => 2000,
            'stock' => 0,
            'min_stock_threshold' => 0,
            'is_service' => true,
        ]);

        // 2. Open cash shift for cashier
        $shift = CashShift::create([
            'user_id' => $this->cashier->id,
            'opened_at' => now(),
            'opening_cash' => 100000,
            'system_expected_cash' => 100000,
            'status' => 'open',
        ]);

        $this->actingAs($this->cashier);

        // 3. Perform POS checkout with the service product
        $response = $this->postJson(route('cashier.checkout'), [
            'cart' => [
                [
                    'id' => $service->id,
                    'quantity' => 10,
                    'selling_price' => 2000,
                ],
            ],
            'paid_amount' => 20000,
        ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);

        // 4. Verify stock remains 0
        $this->assertEquals(0, $service->refresh()->stock);

        // 5. Verify expected closing cash is increased
        $this->assertEquals(120000, $shift->refresh()->system_expected_cash);
    }

    public function test_it_allows_admin_to_log_internal_supply_usage_which_decrements_stock()
    {
        // 1. Create internal supply product
        $supply = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Kertas A4',
            'barcode' => '8990004',
            'buying_price' => 40000,
            'selling_price' => 48000,
            'stock' => 20,
            'min_stock_threshold' => 5,
            'is_internal_supply' => true,
        ]);

        $this->actingAs($this->admin);

        // 2. Log usage
        $response = $this->post(route('admin.internal-supply.log'), [
            'product_id' => $supply->id,
            'quantity' => 5,
            'notes' => 'Diambil untuk mesin copy',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('internal_supply_logs', [
            'product_id' => $supply->id,
            'quantity' => 5,
            'notes' => 'Diambil untuk mesin copy',
            'user_id' => $this->admin->id,
        ]);

        // 3. Verify stock decremented
        $this->assertEquals(15, $supply->refresh()->stock);
    }

    public function test_it_calculates_internal_supply_usage_as_operational_expenses_and_factors_into_net_profit()
    {
        // 1. Create products
        $supply = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Kertas A4',
            'barcode' => '8990004',
            'buying_price' => 40000,
            'selling_price' => 48000,
            'stock' => 20,
            'min_stock_threshold' => 5,
            'is_internal_supply' => true,
        ]);

        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Pulpen',
            'barcode' => '8990001',
            'buying_price' => 2000,
            'selling_price' => 3000,
            'stock' => 10,
            'min_stock_threshold' => 2,
        ]);

        // 2. Log internal supply usage
        InternalSupplyLog::create([
            'product_id' => $supply->id,
            'user_id' => $this->admin->id,
            'quantity' => 2, // 2 * 40000 = 80000 Operational Expenses
            'notes' => 'Internal usage',
            'created_at' => now(),
        ]);

        // 3. Perform a sale transaction
        $transaction = Transaction::create([
            'invoice_number' => 'INV-TEST-0001',
            'user_id' => $this->cashier->id,
            'total_amount' => 6000, // 2 items sold @ 3000
            'paid_amount' => 10000,
            'change_amount' => 4000,
            'status' => 'success',
            'created_at' => now(),
        ]);

        $transaction->details()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'buying_price' => 2000,
            'selling_price' => 3000,
            'subtotal' => 6000,
        ]);

        $this->actingAs($this->admin);

        // 4. Retrieve dashboard report statistics
        // Profit calculation details:
        // Revenue (omset) = 6000
        // COGS (HPP) = 2 * 2000 = 4000
        // Operational Expenses = 2 * 40000 = 80000
        // Net Profit = Revenue (6000) - COGS (4000) - Operational Expenses (80000) = -78000 (Loss)

        $response = $this->get(route('admin.reports'));
        $response->assertOk();

        // Get view variables
        $stats = $response->viewData('stats');
        
        $this->assertEquals(6000, $stats['revenue']);
        $this->assertEquals(4000, $stats['cogs']);
        $this->assertEquals(80000, $stats['operational_expenses']);
        $this->assertEquals(-78000, $stats['net_profit']);
    }

    public function test_it_generates_collision_resistant_invoice_number_and_decrements_stock_safely()
    {
        // 1. Create a physical product
        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Buku Tulis',
            'barcode' => '8990002',
            'buying_price' => 3000,
            'selling_price' => 5000,
            'stock' => 10,
            'min_stock_threshold' => 2,
            'is_service' => false,
        ]);

        // 2. Open cash shift
        $shift = CashShift::create([
            'user_id' => $this->cashier->id,
            'opened_at' => now(),
            'opening_cash' => 100000,
            'system_expected_cash' => 100000,
            'status' => 'open',
        ]);

        $this->actingAs($this->cashier);

        // 3. Checkout
        $response = $this->postJson(route('cashier.checkout'), [
            'cart' => [
                [
                    'id' => $product->id,
                    'quantity' => 3,
                    'selling_price' => 5000,
                ],
            ],
            'paid_amount' => 15000,
        ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);

        // Verify stock is decremented
        $this->assertEquals(7, $product->refresh()->stock);

        // Verify invoice number starts with INV- and has correct format
        $invoiceNumber = $response->json('invoice_number');
        $this->assertStringStartsWith('INV-', $invoiceNumber);
        
        // Assert matches regex for INV-YYYYMMDDHis-Microseconds-Random
        $this->assertMatchesRegularExpression('/^INV-\d{14}-\d{6}-\d{4}$/', $invoiceNumber);
    }

    public function test_it_fails_checkout_if_physical_product_has_insufficient_stock()
    {
        // 1. Create a physical product with limited stock
        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Buku Gambar',
            'barcode' => '8990003',
            'buying_price' => 5000,
            'selling_price' => 8000,
            'stock' => 2,
            'min_stock_threshold' => 1,
            'is_service' => false,
        ]);

        // 2. Open cash shift
        $shift = CashShift::create([
            'user_id' => $this->cashier->id,
            'opened_at' => now(),
            'opening_cash' => 100000,
            'system_expected_cash' => 100000,
            'status' => 'open',
        ]);

        $this->actingAs($this->cashier);

        // 3. Checkout with quantity greater than stock
        $response = $this->postJson(route('cashier.checkout'), [
            'cart' => [
                [
                    'id' => $product->id,
                    'quantity' => 3, // stock is 2
                    'selling_price' => 8000,
                ],
            ],
            'paid_amount' => 24000,
        ]);

        $response->assertStatus(422);
        $response->assertJsonPath('success', false);
        $response->assertJsonPath('message', 'Gagal memproses transaksi. Stok produk telah berubah atau tidak mencukupi di laci database. Silakan periksa kembali.');
        
        // Verify stock has not changed
        $this->assertEquals(2, $product->refresh()->stock);
    }

    public function test_it_allows_admin_to_download_financial_export_in_excel_format()
    {
        // 1. Log internal supply usage and make a transaction to ensure we have data
        $product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Pulpen Baru',
            'barcode' => '8991001',
            'buying_price' => 2000,
            'selling_price' => 3000,
            'stock' => 10,
            'min_stock_threshold' => 2,
        ]);

        // Create transaction details
        $transaction = Transaction::create([
            'invoice_number' => 'INV-20260627-9999',
            'user_id' => $this->admin->id,
            'total_amount' => 3000,
            'paid_amount' => 5000,
            'change_amount' => 2000,
            'status' => 'success',
        ]);

        $transaction->details()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'buying_price' => 2000,
            'selling_price' => 3000,
            'subtotal' => 3000,
        ]);

        $this->actingAs($this->admin);

        // 2. Hit the export financials route
        $response = $this->get(route('admin.export-financials', [
            'start_date' => today()->subDay()->toDateString(),
            'end_date' => today()->addDay()->toDateString(),
        ]));
        $response->assertOk();
        $response->assertHeader('content-disposition', 'attachment; filename=Laporan-Keuangan-' . today()->subDay()->format('Ymd') . '-to-' . today()->addDay()->format('Ymd') . '.xlsx');
    }
}
