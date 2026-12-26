<?php

namespace Tests\Feature;

use App\Models\ChartOfAccount;
use App\Models\Disbursement;
use App\Models\Muzaki;
use App\Models\Program;
use App\Models\Transaction;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RoleAccessAndVerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $ketua;
    private User $penghimpun;
    private User $penyalur;
    private User $keuangan;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->ketua      = User::where('email', 'ketua@lazbanjaran.id')->firstOrFail();
        $this->penghimpun = User::where('email', 'penghimpun@lazbanjaran.id')->firstOrFail();
        $this->penyalur   = User::where('email', 'penyalur@lazbanjaran.id')->firstOrFail();
        $this->keuangan   = User::where('email', 'keuangan@lazbanjaran.id')->firstOrFail();
    }

    public function test_guest_is_redirected_to_login_for_all_protected_routes(): void
    {
        foreach (['/', '/transactions', '/programs', '/disbursements', '/muzakis', '/reports'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_authenticated_user_cannot_visit_login_page(): void
    {
        $this->actingAs($this->ketua)
            ->get(route('login'))
            ->assertRedirect('/');
    }

    public function test_program_management_and_approval_roles(): void
    {
        $pendingProgram = Program::where('status', 'pending_approval')->firstOrFail();

        // Non-ketua cannot edit, update, destroy, approve, or reject
        foreach ([$this->penghimpun, $this->penyalur, $this->keuangan] as $user) {
            $this->actingAs($user)->get(route('programs.edit', $pendingProgram))->assertForbidden();
            $this->actingAs($user)->post(route('programs.approve', $pendingProgram))->assertForbidden();
            $this->actingAs($user)->post(route('programs.reject', $pendingProgram), ['rejection_reason' => 'Test'])->assertForbidden();
        }

        // Penyalur creating a program gets pending_approval
        $this->actingAs($this->penyalur)->post(route('programs.store'), [
            'name' => 'Program Test Penyalur',
            'category' => 'pendidikan',
            'target_fund' => 1000000,
        ])->assertRedirect();

        $this->assertDatabaseHas('programs', [
            'name' => 'Program Test Penyalur',
            'status' => 'pending_approval',
        ]);

        // Ketua creating a program gets approved automatically
        $this->actingAs($this->ketua)->post(route('programs.store'), [
            'name' => 'Program Test Ketua',
            'category' => 'dakwah',
            'target_fund' => 2000000,
        ])->assertRedirect();

        $this->assertDatabaseHas('programs', [
            'name' => 'Program Test Ketua',
            'status' => 'approved',
        ]);

        // Ketua can approve pending program
        $this->actingAs($this->ketua)
            ->post(route('programs.approve', $pendingProgram))
            ->assertRedirect();

        $this->assertSame('approved', $pendingProgram->fresh()->status);
    }

    public function test_transaction_role_matrix_and_verification_workflow(): void
    {
        $tx = Transaction::firstOrFail();
        $coa = ChartOfAccount::where('type', 'penerimaan')->firstOrFail();
        $muzaki = Muzaki::firstOrFail();

        // All 4 roles can view index & show
        foreach ([$this->ketua, $this->penghimpun, $this->penyalur, $this->keuangan] as $user) {
            $this->actingAs($user)->get(route('transactions.index'))->assertOk();
            $this->actingAs($user)->get(route('transactions.show', $tx))->assertOk();
        }

        // Non-penghimpun cannot create/store
        foreach ([$this->ketua, $this->penyalur, $this->keuangan] as $user) {
            $this->actingAs($user)->get(route('transactions.create'))->assertForbidden();
        }

        // Penghimpun creates a transaction -> pending, no allocations yet
        $this->actingAs($this->penghimpun)->post(route('transactions.store'), [
            'receipt_number' => 'KM9999',
            'date' => now()->format('Y-m-d'),
            'coa_id' => $coa->id,
            'muzaki_id' => $muzaki->id,
            'amount' => 1000000,
            'payment_method' => 'transfer',
        ])->assertRedirect();

        $newTx = Transaction::where('receipt_number', 'KM9999')->firstOrFail();
        $this->assertSame('pending', $newTx->verification_status);
        $this->assertCount(0, $newTx->allocations);

        // Non-keuangan cannot verify/reject
        foreach ([$this->ketua, $this->penghimpun, $this->penyalur] as $user) {
            $this->actingAs($user)->post(route('transactions.verify', $newTx))->assertForbidden();
            $this->actingAs($user)->post(route('transactions.reject', $newTx), ['verification_note' => 'Alasan'])->assertForbidden();
        }

        // Keuangan rejects without note -> validation error
        $this->actingAs($this->keuangan)
            ->post(route('transactions.reject', $newTx), ['verification_note' => ''])
            ->assertSessionHasErrors('verification_note');

        // Keuangan rejects with note
        $this->actingAs($this->keuangan)
            ->post(route('transactions.reject', $newTx), ['verification_note' => 'Nominal tidak sesuai mutasi'])
            ->assertRedirect();

        $newTx->refresh();
        $this->assertSame('rejected', $newTx->verification_status);
        $this->assertSame('Nominal tidak sesuai mutasi', $newTx->verification_note);

        // Penghimpun edits rejected transaction -> status resets to pending
        $this->actingAs($this->penghimpun)->put(route('transactions.update', $newTx), [
            'receipt_number' => 'KM9999',
            'date' => now()->format('Y-m-d'),
            'coa_id' => $coa->id,
            'muzaki_id' => $muzaki->id,
            'amount' => 1200000,
            'payment_method' => 'transfer',
        ])->assertRedirect();

        $newTx->refresh();
        $this->assertSame('pending', $newTx->verification_status);
        $this->assertNull($newTx->verification_note);

        // Keuangan verifies transaction -> verified & allocations created
        $this->actingAs($this->keuangan)
            ->post(route('transactions.verify', $newTx))
            ->assertRedirect();

        $newTx->refresh();
        $this->assertSame('verified', $newTx->verification_status);
        $this->assertGreaterThan(0, $newTx->allocations()->count());

        // Verified transaction is locked from edit/update/delete by penghimpun
        $this->actingAs($this->penghimpun)->get(route('transactions.edit', $newTx))->assertForbidden();
        $this->actingAs($this->penghimpun)->put(route('transactions.update', $newTx), [
            'receipt_number' => 'KM9999',
            'date' => now()->format('Y-m-d'),
            'coa_id' => $coa->id,
            'amount' => 1500000,
            'payment_method' => 'transfer',
        ])->assertForbidden();
        $this->actingAs($this->penghimpun)->delete(route('transactions.destroy', $newTx))->assertForbidden();
    }

    public function test_disbursement_muzaki_and_report_role_restrictions(): void
    {
        $disbursement = Disbursement::firstOrFail();
        $muzaki = Muzaki::firstOrFail();

        // Disbursements: ketua, penyalur, penghimpun can view; keuangan forbidden
        foreach ([$this->ketua, $this->penyalur, $this->penghimpun] as $user) {
            $this->actingAs($user)->get(route('disbursements.index'))->assertOk();
            $this->actingAs($user)->get(route('disbursements.show', $disbursement))->assertOk();
        }
        $this->actingAs($this->keuangan)->get(route('disbursements.index'))->assertForbidden();

        // Disbursements manage: only penyalur
        $this->actingAs($this->penyalur)->get(route('disbursements.create'))->assertOk();
        foreach ([$this->ketua, $this->penghimpun, $this->keuangan] as $user) {
            $this->actingAs($user)->get(route('disbursements.create'))->assertForbidden();
            $this->actingAs($user)->get(route('disbursements.edit', $disbursement))->assertForbidden();
        }

        // Muzaki: semua role bisa melihat (index & show), hanya penghimpun yang bisa mengelola
        foreach ([$this->ketua, $this->penghimpun, $this->penyalur, $this->keuangan] as $user) {
            $this->actingAs($user)->get(route('muzakis.index'))->assertOk();
            $this->actingAs($user)->get(route('muzakis.show', $muzaki))->assertOk();
        }
        $this->actingAs($this->penghimpun)->get(route('muzakis.create'))->assertOk();
        foreach ([$this->ketua, $this->penyalur, $this->keuangan] as $user) {
            $this->actingAs($user)->get(route('muzakis.create'))->assertForbidden();
            $this->actingAs($user)->post(route('muzakis.store'), ['name' => 'Test', 'type' => 'individu'])->assertForbidden();
            $this->actingAs($user)->get(route('muzakis.edit', $muzaki))->assertForbidden();
            $this->actingAs($user)->put(route('muzakis.update', $muzaki), ['name' => 'Test', 'type' => 'individu'])->assertForbidden();
            $this->actingAs($user)->delete(route('muzakis.destroy', $muzaki))->assertForbidden();
        }

        // Reports: ketua, penghimpun, keuangan; penyalur forbidden
        foreach ([$this->ketua, $this->penghimpun, $this->keuangan] as $user) {
            $this->actingAs($user)->get(route('reports.index'))->assertOk();
            $this->actingAs($user)->get(route('reports.lspd'))->assertOk();
            $this->actingAs($user)->get(route('reports.rekap'))->assertOk();
        }
        $this->actingAs($this->penyalur)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($this->penyalur)->get(route('reports.lspd'))->assertForbidden();
        $this->actingAs($this->penyalur)->get(route('reports.rekap'))->assertForbidden();
    }

    public function test_rupiah_formatted_inputs_are_normalized_on_store(): void
    {
        $coaIn = ChartOfAccount::where('type', 'penerimaan')->firstOrFail();
        $coaOut = ChartOfAccount::where('type', 'penyaluran')->firstOrFail();
        $program = Program::where('status', 'approved')->firstOrFail();

        $this->actingAs($this->penghimpun)->post(route('transactions.store'), [
            'receipt_number' => 'KM8888',
            'date' => now()->format('Y-m-d'),
            'coa_id' => $coaIn->id,
            'amount' => '1.500.000,00',
            'payment_method' => 'transfer',
        ])->assertRedirect();

        $this->assertEquals(1500000.00, (float) Transaction::where('receipt_number', 'KM8888')->firstOrFail()->amount);

        $this->actingAs($this->penyalur)->post(route('disbursements.store'), [
            'voucher_number' => 'KK8888',
            'program_id' => $program->id,
            'coa_id' => $coaOut->id,
            'recipient_name' => 'Mustahik Uji',
            'amount' => '250.000,50',
            'date' => now()->format('Y-m-d'),
            'payment_method' => 'tunai',
        ])->assertRedirect();

        $this->assertEquals(250000.50, (float) Disbursement::where('voucher_number', 'KK8888')->firstOrFail()->amount);

        $this->actingAs($this->ketua)->post(route('programs.store'), [
            'name' => 'Program Format Rupiah',
            'category' => 'soskes',
            'target_fund' => '10.000.000,00',
        ])->assertRedirect();

        $this->assertEquals(10000000.00, (float) Program::where('name', 'Program Format Rupiah')->firstOrFail()->target_fund);
    }

    public function test_optional_proof_upload_for_transactions_and_disbursements(): void
    {
        Storage::fake('public');

        $coaIn = ChartOfAccount::where('type', 'penerimaan')->firstOrFail();
        $coaOut = ChartOfAccount::where('type', 'penyaluran')->firstOrFail();
        $program = Program::where('status', 'approved')->firstOrFail();

        // Upload JPG pada penerimaan (penghimpun)
        $jpg = UploadedFile::fake()->create('bukti-transfer.jpg', 100, 'image/jpeg');
        $this->actingAs($this->penghimpun)->post(route('transactions.store'), [
            'receipt_number' => 'KM7777',
            'date' => now()->format('Y-m-d'),
            'coa_id' => $coaIn->id,
            'amount' => '500.000,00',
            'payment_method' => 'transfer',
            'proof_file' => $jpg,
        ])->assertRedirect(route('transactions.index'));

        $tx = Transaction::where('receipt_number', 'KM7777')->firstOrFail();
        $this->assertNotNull($tx->proof_path);
        Storage::disk('public')->assertExists($tx->proof_path);

        // Upload PDF pada penyaluran (penyalur)
        $pdf = UploadedFile::fake()->create('kwitansi.pdf', 200, 'application/pdf');
        $this->actingAs($this->penyalur)->post(route('disbursements.store'), [
            'voucher_number' => 'KK7777',
            'program_id' => $program->id,
            'coa_id' => $coaOut->id,
            'recipient_name' => 'Mustahik Lampiran',
            'amount' => '300.000,00',
            'date' => now()->format('Y-m-d'),
            'payment_method' => 'tunai',
            'proof_file' => $pdf,
        ])->assertRedirect(route('disbursements.index'));

        $disb = Disbursement::where('voucher_number', 'KK7777')->firstOrFail();
        $this->assertNotNull($disb->proof_path);
        $this->assertTrue($disb->isProofPdf());
        Storage::disk('public')->assertExists($disb->proof_path);

        // Format selain jpg/jpeg/png/pdf ditolak validasi
        $txt = UploadedFile::fake()->create('catatan.txt', 10, 'text/plain');
        $this->actingAs($this->penghimpun)->post(route('transactions.store'), [
            'receipt_number' => 'KM7778',
            'date' => now()->format('Y-m-d'),
            'coa_id' => $coaIn->id,
            'amount' => '100.000,00',
            'payment_method' => 'tunai',
            'proof_file' => $txt,
        ])->assertSessionHasErrors('proof_file');
    }

    public function test_allocations_follow_persentase_penerimaan_rules(): void
    {
        $infaqUmumCoa = ChartOfAccount::where('code', '40200001')->firstOrFail();
        $zakatFitrahCoa = ChartOfAccount::where('code', '40100003')->firstOrFail();
        $kemanusiaanCoa = ChartOfAccount::where('code', '40300005.2')->firstOrFail();

        // 1. Infaq Umum -> 13 pos (sama dengan Zakat Maal di PERSENTASE PENERIMAAN)
        $txInfaq = Transaction::create([
            'receipt_number' => 'KM6001',
            'type' => 'masuk',
            'date' => now(),
            'coa_id' => $infaqUmumCoa->id,
            'amount' => 400000,
            'payment_method' => 'tunai',
            'classification' => 'INFAQ UMUM',
            'recorded_by' => $this->penghimpun->id,
            'verification_status' => 'verified',
        ]);
        $txInfaq->calculateAllocations();
        $this->assertCount(13, $txInfaq->allocations);
        $this->assertEquals(12000.0, (float) $txInfaq->allocations()->where('pos_key', 'sabilillah_pc_persis')->value('amount'));
        $this->assertEquals(400000.0, (float) $txInfaq->allocations()->sum('amount'));

        // 2. Zakat Fitrah -> 100% Program
        $txFitrah = Transaction::create([
            'receipt_number' => 'KM6002',
            'type' => 'masuk',
            'date' => now(),
            'coa_id' => $zakatFitrahCoa->id,
            'amount' => 100000,
            'payment_method' => 'tunai',
            'classification' => 'DAKWAH/ZAKAT FITRAH',
            'recorded_by' => $this->penghimpun->id,
            'verification_status' => 'verified',
        ]);
        $txFitrah->calculateAllocations();
        $this->assertCount(1, $txFitrah->allocations);
        $this->assertEquals(100000.0, (float) $txFitrah->allocations()->where('pos_key', 'program')->value('amount'));

        // 3. Kemanusiaan Umum -> 90% Program / 10% OPS
        $txKemanusiaan = Transaction::create([
            'receipt_number' => 'KM6003',
            'type' => 'masuk',
            'date' => now(),
            'coa_id' => $kemanusiaanCoa->id,
            'amount' => 250000,
            'payment_method' => 'tunai',
            'classification' => 'KEMANUSIAAN UMUM',
            'recorded_by' => $this->penghimpun->id,
            'verification_status' => 'verified',
        ]);
        $txKemanusiaan->calculateAllocations();
        $this->assertCount(2, $txKemanusiaan->allocations);
        $this->assertEquals(225000.0, (float) $txKemanusiaan->allocations()->where('pos_key', 'program')->value('amount'));
        $this->assertEquals(25000.0, (float) $txKemanusiaan->allocations()->where('pos_key', 'ops')->value('amount'));
    }
}
