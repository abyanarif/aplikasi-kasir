<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\CashShift;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@tokoatk.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->cashier = User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@tokoatk.com',
            'password' => bcrypt('password'),
            'role' => 'cashier',
        ]);
    }

    public function test_admin_is_redirected_away_from_pos_and_shift_setup()
    {
        $this->actingAs($this->admin);

        // Accessing POS page
        $response = $this->get(route('cashier.pos'));
        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('error', 'Akses Ditolak: Akun Administrator tidak mengelola transaksi POS dan Shift Kasir.');

        // Post checkout action should also be blocked
        $response = $this->post(route('cashier.checkout'), ['cart' => []]);
        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('error', 'Akses Ditolak: Akun Administrator tidak mengelola transaksi POS dan Shift Kasir.');

        // Attempting to post checkout expecting JSON
        $response = $this->postJson(route('cashier.checkout'), ['cart' => []]);
        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'message' => 'Akses Ditolak: Akun Administrator tidak mengelola transaksi POS dan Shift Kasir.'
        ]);
    }

    public function test_admin_cannot_access_shift_management()
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('cashier.shift-setup'));
        $response->assertStatus(403);

        $response = $this->post(route('cashier.shift-open'));
        $response->assertStatus(403);

        $response = $this->post(route('cashier.shift-close'));
        $response->assertStatus(403);
    }

    public function test_cashier_without_open_shift_is_redirected_to_shift_setup()
    {
        $this->actingAs($this->cashier);

        // Accessing POS page
        $response = $this->get(route('cashier.pos'));
        $response->assertRedirect(route('cashier.shift-setup'));
        $response->assertSessionHas('error', 'Harap masukkan modal awal laci kasir (Open Shift) terlebih dahulu.');
    }

    public function test_cashier_with_open_shift_can_access_pos()
    {
        $shift = CashShift::create([
            'user_id' => $this->cashier->id,
            'opened_at' => now(),
            'opening_cash' => 50000,
            'system_expected_cash' => 50000,
            'status' => 'open',
        ]);

        $this->actingAs($this->cashier);

        $response = $this->get(route('cashier.pos'));
        $response->assertStatus(200);
    }

    public function test_cashier_cannot_access_admin_dashboard_or_products()
    {
        $this->actingAs($this->cashier);

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(403);

        $response = $this->get(route('admin.products'));
        $response->assertStatus(403);
    }
}
