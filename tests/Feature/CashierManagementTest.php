<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\CashShift;
use App\Models\CashierLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CashierManagementTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $cashier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@toko.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->cashier = User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@toko.com',
            'password' => Hash::make('password123'),
            'role' => 'cashier',
        ]);
    }

    public function test_admin_can_access_cashier_management_dashboard()
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('admin.cashiers.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen');
        $response->assertSee('Rekonsiliasi Kasir');
    }

    public function test_cashier_cannot_access_cashier_management_dashboard()
    {
        $this->actingAs($this->cashier);

        $response = $this->get(route('admin.cashiers.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_create_new_cashier()
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.cashiers.store'), [
            'name' => 'New Cashier',
            'email' => 'new@toko.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('admin.cashiers.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'New Cashier',
            'email' => 'new@toko.com',
            'role' => 'cashier'
        ]);
    }

    public function test_cashier_shift_reconciliation_workflow()
    {
        $this->actingAs($this->cashier);

        // 1. Open Shift
        $responseOpen = $this->post(route('cashier.shift-open'), [
            'opening_cash' => 50000
        ]);
        $responseOpen->assertRedirect(route('cashier.pos'));

        $shift = CashShift::where('user_id', $this->cashier->id)->where('status', 'open')->first();
        $this->assertNotNull($shift);
        $this->assertEquals(50000, $shift->opening_cash);

        $this->assertDatabaseHas('cashier_logs', [
            'user_id' => $this->cashier->id,
            'action_type' => 'SHIFT_OPEN'
        ]);

        // 2. Close Shift with deficit discrepancy
        $responseClose = $this->post(route('cashier.shift-close'), [
            'actual_physical_cash' => 45000,
            'note' => 'Drawer deficit Rp 5.000'
        ]);
        $responseClose->assertRedirect(route('login'));

        $shift->refresh();
        $this->assertEquals('close', $shift->status);
        $this->assertEquals(45000, $shift->actual_physical_cash);
        $this->assertEquals(-5000, $shift->discrepancy);
        $this->assertEquals('Drawer deficit Rp 5.000', $shift->notes);

        $this->assertDatabaseHas('cashier_logs', [
            'user_id' => $this->cashier->id,
            'action_type' => 'SHIFT_CLOSE'
        ]);
    }

    public function test_admin_can_filter_cashier_shifts_and_logs()
    {
        $this->actingAs($this->admin);

        // Create a closed shift with discrepancy
        CashShift::create([
            'user_id' => $this->cashier->id,
            'opened_at' => now()->subDays(2),
            'closed_at' => now()->subDays(2),
            'opening_cash' => 50000,
            'system_expected_cash' => 50000,
            'actual_physical_cash' => 48000, // discrepancy -2000
            'discrepancy' => -2000,
            'status' => 'close',
            'notes' => 'SesiDefisitDuaRibu'
        ]);

        // Create a clean closed shift
        CashShift::create([
            'user_id' => $this->cashier->id,
            'opened_at' => now(),
            'closed_at' => now(),
            'opening_cash' => 100000,
            'system_expected_cash' => 100000,
            'actual_physical_cash' => 100000, // discrepancy 0
            'discrepancy' => 0,
            'status' => 'close',
            'notes' => 'ShiftSelesaiSempurna'
        ]);

        // 1. Filter by discrepancy only
        $response = $this->get(route('admin.cashiers.index', [
            'filter_discrepancy' => 'only_tekor'
        ]));
        $response->assertStatus(200);
        $response->assertSee('SesiDefisitDuaRibu');
        $response->assertDontSee('ShiftSelesaiSempurna');

        // 2. Filter by user_id
        $responseUser = $this->get(route('admin.cashiers.index', [
            'user_id' => $this->cashier->id
        ]));
        $responseUser->assertStatus(200);
        $responseUser->assertSee('SesiDefisitDuaRibu');
        $responseUser->assertSee('ShiftSelesaiSempurna');
    }
}
