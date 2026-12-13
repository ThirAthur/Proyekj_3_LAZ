<?php

namespace Tests\Feature;

use App\Models\ChartOfAccount;
use App\Models\Program;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LazSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_page_loads_and_guest_is_redirected(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('LAZ Persis KLP Banjaran');
    }

    public function test_authenticated_pages_render_without_errors(): void
    {
        $ketua = User::where('email', 'ketua@lazbanjaran.id')->firstOrFail();
        $penghimpun = User::where('email', 'penghimpun@lazbanjaran.id')->firstOrFail();

        $this->actingAs($ketua);

        $this->get('/')->assertStatus(200)->assertSee('Dashboard');
        $this->get('/transactions')->assertStatus(200)->assertSee('KM0001');
        $this->get('/programs')->assertStatus(200)->assertSee('Program Pendidikan');
        $this->get('/disbursements')->assertStatus(200)->assertSee('KK0001');
        $this->get('/reports')->assertStatus(200);
        $this->get('/reports/lspd')->assertStatus(200)->assertSee('LAPORAN SUMBER DAN PENGGUNAAN DANA');
        $this->get('/reports/rekap')->assertStatus(200)->assertSee('Rekap Alokasi Dana');

        $this->actingAs($penghimpun);
        $this->get('/transactions/create')->assertStatus(200);
        $this->get('/muzakis')->assertStatus(200)->assertSee('H. Dedi Suryadi');
    }

    public function test_creating_zakat_transaction_calculates_allocations_after_verification(): void
    {
        $penghimpun = User::where('email', 'penghimpun@lazbanjaran.id')->firstOrFail();
        $keuangan = User::where('email', 'keuangan@lazbanjaran.id')->firstOrFail();
        $zakatCoa = ChartOfAccount::where('code', '40100002')->firstOrFail();

        $this->actingAs($penghimpun);

        $response = $this->post('/transactions', [
            'receipt_number' => 'KM9999',
            'date' => now()->format('Y-m-d'),
            'coa_id' => $zakatCoa->id,
            'muzaki_name' => 'Bapak Ahmad',
            'amount' => 1000000,
            'payment_method' => 'transfer',
            'description' => 'Zakat Maal Test',
        ]);

        $tx = Transaction::where('receipt_number', 'KM9999')->firstOrFail();
        $response->assertRedirect(route('transactions.show', $tx));
        $this->assertEquals('pending', $tx->verification_status);
        $this->assertEquals(0, $tx->allocations()->count());

        $this->actingAs($keuangan)
            ->post(route('transactions.verify', $tx))
            ->assertRedirect();

        $this->assertEquals('verified', $tx->fresh()->verification_status);
        $this->assertEquals(10, $tx->allocations()->count());
        $this->assertEquals(1000000.0, (float) $tx->allocations()->sum('amount'));
    }

    public function test_ketua_can_approve_pending_program(): void
    {
        $ketua = User::where('email', 'ketua@lazbanjaran.id')->firstOrFail();
        $pending = Program::where('status', 'pending_approval')->firstOrFail();

        $this->actingAs($ketua);

        $this->post(route('programs.approve', $pending))
            ->assertRedirect();

        $this->assertEquals('approved', $pending->fresh()->status);
    }
}
