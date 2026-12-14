<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmFinancialTransaction;
use App\Models\UkmMemberDue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InternalFinanceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $studentLeader;

    private User $memberUser;

    private Ukm $ukm;

    private Period $period;

    private OrganizationMember $member1;

    private OrganizationMember $member2;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->period = Period::create([
            'name' => 'Periode 2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Seni & Budaya',
            'slug' => 'seni-budaya',
            'description' => 'Kategori bidang kesenian',
        ]);

        $this->studentLeader = User::create([
            'name' => 'Siti Khadijah',
            'email' => 'bendahara@ukm.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220202001',
            'phone' => '081234567890',
        ]);

        $this->memberUser = User::create([
            'name' => 'Reza Pratama',
            'email' => 'reza@student.unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '230202011',
            'phone' => '082123456789',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Paduan Suara Mahasiswa',
            'slug' => 'ukm-paduan-suara-mahasiswa',
            'category_id' => $category->id,
            'leader_id' => $this->studentLeader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $this->member1 = OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->studentLeader->id,
            'name' => $this->studentLeader->name,
            'nim' => $this->studentLeader->nip_nim,
            'position' => 'Bendahara Umum',
            'level' => 1,
            'can_upload' => true,
            'can_upload_activity' => true,
            'can_upload_document' => true,
        ]);

        $this->member2 = OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->memberUser->id,
            'name' => $this->memberUser->name,
            'nim' => $this->memberUser->nip_nim,
            'position' => 'Anggota Divisi Sopran',
            'level' => 3,
        ]);
    }

    /**
     * Test student officer can view internal finance dashboard.
     */
    public function test_student_officer_can_view_finance_dashboard(): void
    {
        $response = $this->actingAs($this->studentLeader)->get(route('mahasiswa.finance.index'));
        $response->assertStatus(200);
        $response->assertSee('Bendahara (Khusus)');
        $response->assertSee('Saldo Kas Saat Ini');
        $response->assertSee('Buku Kas');
    }

    /**
     * Test student officer can record income transaction with receipt upload.
     */
    public function test_student_officer_can_record_income_transaction(): void
    {
        $receipt = UploadedFile::fake()->image('nota-sponsor.jpg', 600, 400);

        $response = $this->actingAs($this->studentLeader)->post(route('mahasiswa.finance.transactions.store'), [
            'type' => 'income',
            'category' => 'Sponsor & Kemitraan',
            'title' => 'Sponsorship Konser Tahunan',
            'amount' => 1000000,
            'transaction_date' => now()->toDateString(),
            'receipt' => $receipt,
            'notes' => 'Penerimaan dana sponsorship termin 1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('ukm_financial_transactions', [
            'ukm_id' => $this->ukm->id,
            'type' => UkmFinancialTransaction::TYPE_INCOME,
            'title' => 'Sponsorship Konser Tahunan',
            'amount' => 1000000,
        ]);

        $trx = UkmFinancialTransaction::where('title', 'Sponsorship Konser Tahunan')->first();
        $this->assertNotNull($trx->receipt_path);
        Storage::disk('public')->assertExists($trx->receipt_path);

        $this->assertEquals(1000000, $this->ukm->currentBalance());
    }

    /**
     * Test student officer can record expense and balance is correctly recalculated.
     */
    public function test_student_officer_can_record_expense_transaction(): void
    {
        // First add income
        UkmFinancialTransaction::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->studentLeader->id,
            'type' => UkmFinancialTransaction::TYPE_INCOME,
            'category' => 'Kas Awal',
            'title' => 'Saldo Kas Awal',
            'amount' => 500000,
            'transaction_date' => now()->toDateString(),
        ]);

        // Then record expense
        $response = $this->actingAs($this->studentLeader)->post(route('mahasiswa.finance.transactions.store'), [
            'type' => 'expense',
            'category' => 'Konsumsi Rapat / Acara',
            'title' => 'Snack Rapat Evaluasi',
            'amount' => 150000,
            'transaction_date' => now()->toDateString(),
            'notes' => 'Snack untuk 15 orang',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('ukm_financial_transactions', [
            'ukm_id' => $this->ukm->id,
            'type' => UkmFinancialTransaction::TYPE_EXPENSE,
            'amount' => 150000,
        ]);

        $this->assertEquals(350000, $this->ukm->currentBalance());
    }

    /**
     * Test student officer can delete a cash transaction.
     */
    public function test_student_officer_can_delete_transaction(): void
    {
        $trx = UkmFinancialTransaction::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->studentLeader->id,
            'type' => UkmFinancialTransaction::TYPE_INCOME,
            'category' => 'Lain-lain',
            'title' => 'Transaksi Keliru',
            'amount' => 50000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($this->studentLeader)->delete(route('mahasiswa.finance.transactions.destroy', $trx->id));
        $response->assertRedirect();

        $this->assertDatabaseMissing('ukm_financial_transactions', [
            'id' => $trx->id,
        ]);
    }

    /**
     * Test student officer can issue mass dues bills to all active members.
     */
    public function test_student_officer_can_issue_mass_dues_bills(): void
    {
        $response = $this->actingAs($this->studentLeader)->post(route('mahasiswa.finance.dues.store'), [
            'target_type' => 'all',
            'title' => 'Iuran Wajib Kas November 2026',
            'amount' => 20000,
            'due_date' => now()->addDays(14)->toDateString(),
            'notes' => 'Bisa transfer atau setor tunai',
        ]);

        $response->assertRedirect();

        // 2 members created in setUp
        $this->assertDatabaseCount('ukm_member_dues', 2);
        $this->assertDatabaseHas('ukm_member_dues', [
            'ukm_id' => $this->ukm->id,
            'organization_member_id' => $this->member1->id,
            'title' => 'Iuran Wajib Kas November 2026',
            'status' => UkmMemberDue::STATUS_UNPAID,
        ]);
        $this->assertDatabaseHas('ukm_member_dues', [
            'ukm_id' => $this->ukm->id,
            'organization_member_id' => $this->member2->id,
            'title' => 'Iuran Wajib Kas November 2026',
            'status' => UkmMemberDue::STATUS_UNPAID,
        ]);
    }

    /**
     * Test student officer can mark due as paid and automatically record income into cash book.
     */
    public function test_student_officer_can_mark_due_as_paid_and_record_to_cashbook(): void
    {
        $due = UkmMemberDue::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'organization_member_id' => $this->member2->id,
            'title' => 'Iuran Seragam Paduan Suara',
            'amount' => 75000,
            'status' => UkmMemberDue::STATUS_UNPAID,
        ]);

        $receipt = UploadedFile::fake()->image('bukti-transfer.jpg', 400, 400);

        $response = $this->actingAs($this->studentLeader)->put(route('mahasiswa.finance.dues.pay', $due->id), [
            'payment_method' => 'transfer_bank',
            'paid_at' => now()->toDateString(),
            'record_to_cashbook' => '1',
            'receipt' => $receipt,
        ]);

        $response->assertRedirect();

        $due->refresh();
        $this->assertTrue($due->isPaid());
        $this->assertEquals('transfer_bank', $due->payment_method);
        $this->assertNotNull($due->receipt_path);

        // Auto recorded as income in cash book
        $this->assertDatabaseHas('ukm_financial_transactions', [
            'ukm_id' => $this->ukm->id,
            'type' => UkmFinancialTransaction::TYPE_INCOME,
            'category' => 'Iuran Anggota',
            'amount' => 75000,
        ]);

        $this->assertEquals(75000, $this->ukm->currentBalance());
    }

    /**
     * Test printable financial statement renders properly.
     */
    public function test_printable_cash_ledger_report_is_accessible(): void
    {
        UkmFinancialTransaction::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->studentLeader->id,
            'type' => UkmFinancialTransaction::TYPE_INCOME,
            'category' => 'Iuran',
            'title' => 'Pemasukan Kas Sample',
            'amount' => 100000,
            'transaction_date' => now()->toDateString(),
        ]);

        $response = $this->actingAs($this->studentLeader)->get(route('mahasiswa.finance.print'));
        $response->assertStatus(200);
        $response->assertSee('BUKU KAS UMUM');
        $response->assertSee('REKAPITULASI ARUS KAS');
        $response->assertSee('UKM Paduan Suara Mahasiswa');
        $response->assertSee('Pemasukan Kas Sample');
    }
}
