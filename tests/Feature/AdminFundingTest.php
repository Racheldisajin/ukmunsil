<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFundingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $leader;

    private Ukm $ukm;

    private Period $period;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'name' => 'Admin Kemahasiswaan',
        ]);

        $this->period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Olahraga',
            'slug' => 'olahraga',
        ]);

        $this->leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Ketua Basket',
            'nip_nim' => '220102001',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Basket',
            'slug' => 'ukm-basket',
            'category_id' => $category->id,
            'leader_id' => $this->leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Test admin can view funding index and see financial metrics.
     */
    public function test_admin_can_access_funding_index(): void
    {
        FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'period_id' => $this->period->id,
            'title' => 'Proposal Turnamen Mahasiswa 2026',
            'description' => 'Rencana anggaran partisipasi turnamen.',
            'amount_requested' => 5000000,
            'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.funding.index'));

        $response->assertStatus(200);
        $response->assertSee('Pengelolaan Dana Bantuan & LPJ UKM');
        $response->assertSee('Proposal Turnamen Mahasiswa 2026');
        $response->assertSee('UKM Basket');
    }

    /**
     * Test admin can view proposal detail and approve disbursement.
     */
    public function test_admin_can_approve_proposal_and_disburse_funds(): void
    {
        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'period_id' => $this->period->id,
            'title' => 'Pengajuan Bantuan Latihan Rutin',
            'description' => 'Biaya operasional lapangan.',
            'amount_requested' => 4000000,
            'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER,
        ]);

        $showResponse = $this->actingAs($this->admin)->get(route('admin.funding.show', $proposal));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Pengajuan Bantuan Latihan Rutin');

        $approveResponse = $this->actingAs($this->admin)->post(route('admin.funding.approve', $proposal), [
            'amount_approved' => 3500000,
            'admin_notes' => 'Disetujui pencairan sebesar Rp 3.500.000.',
        ]);

        $approveResponse->assertRedirect();
        $approveResponse->assertSessionHas('success');

        $proposal->refresh();
        $this->assertEquals(FundingProposal::STATUS_APPROVED_BY_ADMIN, $proposal->status);
        $this->assertEquals(3500000, $proposal->amount_approved);
        $this->assertNotNull($proposal->approved_by_admin_at);
        $this->assertNotNull($proposal->disbursed_at);
    }

    /**
     * Test admin can request revision or reject proposal.
     */
    public function test_admin_can_request_revision_or_reject_proposal(): void
    {
        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'period_id' => $this->period->id,
            'title' => 'Proposal Ekspedisi',
            'description' => 'Deskripsi.',
            'amount_requested' => 3000000,
            'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.funding.reject', $proposal), [
            'status' => 'revision_required',
            'admin_notes' => 'RAB belum melampirkan rincian tiket.',
        ]);

        $response->assertRedirect();
        $proposal->refresh();
        $this->assertEquals('revision_required', $proposal->status);
        $this->assertEquals('RAB belum melampirkan rincian tiket.', $proposal->admin_notes);
    }

    /**
     * Test admin can audit and verify individual expense receipts (LPJ).
     */
    public function test_admin_can_verify_individual_receipt(): void
    {
        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'period_id' => $this->period->id,
            'title' => 'Proposal Kegiatan Olahraga',
            'description' => 'Deskripsi kegiatan.',
            'amount_requested' => 2000000,
            'amount_approved' => 2000000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
        ]);

        $receipt = FundingReceipt::create([
            'funding_proposal_id' => $proposal->id,
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'title' => 'Kuitansi Pembelian Bola',
            'amount' => 800000,
            'receipt_date' => now()->toDateString(),
            'receipt_file' => 'receipts/test.jpg',
            'status' => FundingReceipt::STATUS_PENDING,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.funding.receipts.verify', $receipt), [
            'status' => FundingReceipt::STATUS_VERIFIED,
            'verification_notes' => 'Nota toko sah dan berstempel.',
        ]);

        $response->assertRedirect();
        $receipt->refresh();
        $this->assertEquals(FundingReceipt::STATUS_VERIFIED, $receipt->status);
        $this->assertEquals($this->admin->id, $receipt->verified_by);
        $this->assertNotNull($receipt->verified_at);
    }

    /**
     * Test admin can view and print official Berita Acara document.
     */
    public function test_admin_can_print_official_berita_acara(): void
    {
        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'period_id' => $this->period->id,
            'title' => 'Proposal Turnamen Resmi',
            'description' => 'Deskripsi.',
            'amount_requested' => 5000000,
            'amount_approved' => 5000000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
            'approved_by_admin_at' => now(),
            'disbursed_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.funding.print', $proposal));

        $response->assertStatus(200);
        $response->assertSee('Berita Acara Penetapan Dan Pertanggungjawaban');
        $response->assertSee('UKM Basket');
    }

    /**
     * Test admin can access Executive Reports and print report.
     */
    public function test_admin_can_access_executive_reports(): void
    {
        $indexResponse = $this->actingAs($this->admin)->get(route('admin.reports.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Matriks Kinerja');
        $indexResponse->assertSee('UKM Basket');

        $printResponse = $this->actingAs($this->admin)->get(route('admin.reports.print'));
        $printResponse->assertStatus(200);
        $printResponse->assertSee('Laporan Eksekutif Kinerja');
    }

    /**
     * Test student leader can submit proposal and upload receipt.
     */
    public function test_student_can_submit_proposal_and_upload_receipt(): void
    {
        Storage::fake('public');

        // Student submits proposal
        $submitResponse = $this->actingAs($this->leader)->post(route('mahasiswa.funding.store'), [
            'title' => 'Pengajuan Dana Kegiatan Semester Genap',
            'amount_requested' => 3000000,
            'description' => 'Rencana operasional latihan dan tanding.',
            'proposal_file' => UploadedFile::fake()->create('proposal.pdf', 500, 'application/pdf'),
        ]);

        $submitResponse->assertRedirect();
        $this->assertDatabaseHas('funding_proposals', [
            'ukm_id' => $this->ukm->id,
            'title' => 'Pengajuan Dana Kegiatan Semester Genap',
            'amount_requested' => 3000000,
        ]);

        $proposal = FundingProposal::where('title', 'Pengajuan Dana Kegiatan Semester Genap')->first();

        // Admin approves it
        $proposal->update([
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
            'amount_approved' => 3000000,
            'approved_by_admin_at' => now(),
            'disbursed_at' => now(),
        ]);

        // Student uploads receipt
        $receiptResponse = $this->actingAs($this->leader)->post(route('mahasiswa.funding.receipts.store', $proposal), [
            'title' => 'Pembelian Bola Basket Baru',
            'amount' => 1200000,
            'receipt_date' => now()->toDateString(),
            'receipt_file' => UploadedFile::fake()->image('nota.jpg'),
            'notes' => 'Nota toko resmi.',
        ]);

        $receiptResponse->assertRedirect();
        $this->assertDatabaseHas('funding_receipts', [
            'funding_proposal_id' => $proposal->id,
            'title' => 'Pembelian Bola Basket Baru',
            'amount' => 1200000,
            'status' => FundingReceipt::STATUS_PENDING,
        ]);
    }

    /**
     * Test non-admin user cannot access admin funding routes.
     */
    public function test_non_admin_cannot_access_admin_funding_routes(): void
    {
        $response = $this->actingAs($this->leader)->get(route('admin.funding.index'));
        $response->assertRedirect(route('mahasiswa.dashboard'));
    }
}
