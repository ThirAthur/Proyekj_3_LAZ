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
        $response->assertRedirect(route('transactions.index'));
        $this->assertEquals('pending', $tx->verification_status);
        $this->assertEquals(0, $tx->allocations()->count());

        $this->actingAs($keuangan)
            ->post(route('transactions.verify', $tx))
            ->assertRedirect();

        $this->assertEquals('verified', $tx->fresh()->verification_status);
        $this->assertEquals(13, $tx->allocations()->count());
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

    public function test_optional_nik_for_donor_and_recipient(): void
    {
        $penghimpun = User::where('email', 'penghimpun@lazbanjaran.id')->firstOrFail();
        $penyalur = User::where('email', 'penyalur@lazbanjaran.id')->firstOrFail();
        $coaIn = ChartOfAccount::where('code', '40100002')->firstOrFail();
        $coaOut = ChartOfAccount::where('code', '50300100')->firstOrFail();
        $program = Program::where('status', 'approved')->firstOrFail();

        // Penerimaan dengan NIK & tanpa NIK
        $this->actingAs($penghimpun)->post('/transactions', [
            'receipt_number' => 'KM8801',
            'date' => now()->format('Y-m-d'),
            'coa_id' => $coaIn->id,
            'muzaki_name' => 'Donatur Ber-NIK',
            'donor_nik' => '3204123456780001',
            'amount' => 500000,
            'payment_method' => 'tunai',
        ])->assertRedirect();

        $this->actingAs($penghimpun)->post('/transactions', [
            'receipt_number' => 'KM8802',
            'date' => now()->format('Y-m-d'),
            'coa_id' => $coaIn->id,
            'muzaki_name' => 'Donatur Tanpa NIK',
            'amount' => 250000,
            'payment_method' => 'tunai',
        ])->assertRedirect();

        $this->assertEquals('3204123456780001', Transaction::where('receipt_number', 'KM8801')->value('donor_nik'));
        $this->assertNull(Transaction::where('receipt_number', 'KM8802')->value('donor_nik'));

        // Penyaluran dengan NIK & tanpa NIK
        $this->actingAs($penyalur)->post('/disbursements', [
            'voucher_number' => 'KK8801',
            'program_id' => $program->id,
            'coa_id' => $coaOut->id,
            'recipient_name' => 'Penerima Ber-NIK',
            'recipient_nik' => '3204987654320002',
            'amount' => 300000,
            'date' => now()->format('Y-m-d'),
            'payment_method' => 'tunai',
        ])->assertRedirect();

        $this->actingAs($penyalur)->post('/disbursements', [
            'voucher_number' => 'KK8802',
            'program_id' => $program->id,
            'coa_id' => $coaOut->id,
            'recipient_name' => 'Penerima Tanpa NIK',
            'amount' => 150000,
            'date' => now()->format('Y-m-d'),
            'payment_method' => 'tunai',
        ])->assertRedirect();

        $this->assertEquals('3204987654320002', \App\Models\Disbursement::where('voucher_number', 'KK8801')->value('recipient_nik'));
        $this->assertNull(\App\Models\Disbursement::where('voucher_number', 'KK8802')->value('recipient_nik'));
    }

    public function test_mustahik_disbursement_fields_and_excel_export(): void
    {
        $penyalur = User::where('email', 'penyalur@lazbanjaran.id')->firstOrFail();
        $coaOut = ChartOfAccount::where('code', '50300100')->firstOrFail();
        $program = Program::where('status', 'approved')->firstOrFail();

        $this->actingAs($penyalur)->post('/disbursements', [
            'voucher_number' => 'KK9901',
            'program_id' => $program->id,
            'program_code' => 'PRG-EDU-01',
            'program_type' => 'langsung',
            'coa_id' => $coaOut->id,
            'recipient_name' => 'Siti Aminah',
            'recipient_kk' => '3204010101010009',
            'recipient_nik' => '3204010101900001',
            'ktp_address' => 'Jl. Raya Banjaran No. 10',
            'ktp_subdistrict' => 'Banjaran',
            'domicile_address' => 'Kp. Bugel Girang RT 02',
            'domicile_subdistrict' => 'Kamasan',
            'birth_date' => '1990-05-12',
            'gender' => 'P',
            'religion' => 'Islam',
            'amount' => 750000,
            'date' => '2026-12-29',
            'payment_method' => 'tunai',
            'description' => 'Bantuan pendidikan langsung',
        ])->assertRedirect();

        $disb = \App\Models\Disbursement::where('voucher_number', 'KK9901')->firstOrFail();
        $this->assertEquals('PRG-EDU-01', $disb->program_code);
        $this->assertEquals('langsung', $disb->program_type);
        $this->assertEquals('3204010101010009', $disb->recipient_kk);
        $this->assertEquals('Kamasan', $disb->domicile_subdistrict);
        $this->assertEquals('Islam', $disb->religion);

        $exportResponse = $this->actingAs($penyalur)->get(route('disbursements.export'));
        $exportResponse->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $exportResponse->headers->get('Content-Type')
        );
    }
}
