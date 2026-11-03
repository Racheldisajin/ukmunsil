<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BendaharaPicPelaporanTest extends TestCase
{
    use RefreshDatabase;

    private User $bendahara;

    private Period $period;

    private Category $category;

    private Ukm $ukm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->period = Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Olahraga',
            'slug' => 'olahraga',
            'description' => 'Bidang Olahraga',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Basket Unsil',
            'slug' => 'ukm-basket-unsil',
            'category_id' => $this->category->id,
            'status' => Ukm::STATUS_PUBLISHED,
            'is_active' => true,
        ]);

        $this->bendahara = User::create([
            'name' => 'Ibu Bendahara Unsil',
            'email' => 'bendahara.pic@unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_BENDAHARA,
        ]);
    }

    public function test_bendahara_dashboard_displays_pic_pelaporan_identity_and_queues(): void
    {
        Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Turnamen Basket Mahasiswa Tahunan',
            'slug' => 'turnamen-basket-mahasiswa-tahunan',
            'event_date' => now()->addDays(5),
            'status' => 'published',
            'period_id' => $this->period->id,
        ]);

        $response = $this->actingAs($this->bendahara)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard PIC Pelaporan Kegiatan');
        $response->assertSee('Monitoring Pelaporan &amp; Bukti Kegiatan Ormawa', false);
        $response->assertSee('Turnamen Basket Mahasiswa Tahunan');
    }

    public function test_bendahara_can_access_activity_documentation_monitoring(): void
    {
        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Latihan Rutin Basket Bersama',
            'slug' => 'latihan-rutin-basket-bersama',
            'event_date' => now()->subDays(2),
            'status' => 'published',
            'period_id' => $this->period->id,
        ]);

        $response = $this->actingAs($this->bendahara)->get(route('admin.activities.index'));

        $response->assertOk();
        $response->assertSee('Latihan Rutin Basket Bersama');
        $response->assertSee('Galeri &amp; Dokumentasi Kegiatan', false);
    }

    public function test_bendahara_can_audit_receipts_and_verify_lpj(): void
    {
        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->bendahara->id,
            'title' => 'Pengadaan Perlengkapan Bola',
            'amount_requested' => 3000000,
            'amount_approved' => 3000000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
            'lpj_status' => FundingProposal::LPJ_STATUS_PENDING,
        ]);

        $receipt = FundingReceipt::create([
            'ukm_id' => $this->ukm->id,
            'funding_proposal_id' => $proposal->id,
            'user_id' => $this->bendahara->id,
            'title' => 'Pembelian 10 Bola Basket Molten',
            'receipt_number' => 'KWT-BOLA-001',
            'receipt_date' => now()->toDateString(),
            'receipt_file' => 'receipts/test-kuitansi.pdf',
            'amount' => 1500000,
            'status' => FundingReceipt::STATUS_PENDING,
        ]);

        // Access proposal detail
        $showResponse = $this->actingAs($this->bendahara)->get(route('admin.funding.show', $proposal->id));
        $showResponse->assertOk();
        $showResponse->assertSee('Pembelian 10 Bola Basket Molten');

        // Verify receipt
        $verifyReceiptResponse = $this->actingAs($this->bendahara)->post(route('admin.funding.receipts.verify', $receipt->id), [
            'status' => 'verified',
            'verification_notes' => 'Nota sah dan terverifikasi bendahara.',
        ]);
        $verifyReceiptResponse->assertSessionHas('success');
        $this->assertEquals(FundingReceipt::STATUS_VERIFIED, $receipt->fresh()->status);

        // Verify LPJ
        $verifyLpjResponse = $this->actingAs($this->bendahara)->post(route('admin.funding.lpj.verify', $proposal->id), [
            'lpj_status' => FundingProposal::LPJ_STATUS_VERIFIED,
            'realized_amount' => 1500000,
            'lpj_notes' => 'Laporan LPJ dan SPJ kuitansi pembelanjaan telah sesuai.',
        ]);
        $verifyLpjResponse->assertSessionHas('success');
        $this->assertEquals(FundingProposal::LPJ_STATUS_VERIFIED, $proposal->fresh()->lpj_status);
    }

    public function test_bendahara_can_access_financial_realization_and_performance_reports(): void
    {
        $realizationResponse = $this->actingAs($this->bendahara)->get(route('admin.reports.realization'));
        $realizationResponse->assertOk();

        $performanceResponse = $this->actingAs($this->bendahara)->get(route('admin.reports.index'));
        $performanceResponse->assertOk();

        $archiveResponse = $this->actingAs($this->bendahara)->get(route('admin.documents.index'));
        $archiveResponse->assertOk();
    }

    public function test_bendahara_is_restricted_from_master_user_management(): void
    {
        $response = $this->actingAs($this->bendahara)->get(route('admin.users.index'));
        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('error');
    }
}
