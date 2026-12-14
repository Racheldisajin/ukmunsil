<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RealizationReportExportTest extends TestCase
{
    use RefreshDatabase;

    private User $bendahara;

    private User $wr3;

    private User $katim;

    private User $student;

    private Ukm $ukmMusic;

    private Ukm $ukmSport;

    private Period $activePeriod;

    private Period $pastPeriod;

    protected function setUp(): void
    {
        parent::setUp();

        $this->activePeriod = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $this->pastPeriod = Period::create([
            'name' => '2024/2025',
            'start_year' => 2024,
            'end_year' => 2025,
            'is_active' => false,
        ]);

        $categoryArt = Category::create([
            'name' => 'Seni Musik',
            'slug' => 'seni-musik',
        ]);

        $categorySport = Category::create([
            'name' => 'Olahraga',
            'slug' => 'olahraga',
        ]);

        $this->bendahara = User::factory()->create([
            'role' => User::ROLE_BENDAHARA,
            'name' => 'Dra. Hj. Nunung Rohimah, M.M.',
            'nip_nim' => '197103141998022001',
            'email' => 'bendahara@unsil.ac.id',
        ]);

        $this->wr3 = User::factory()->create([
            'role' => User::ROLE_WR3,
            'name' => 'Prof. Dr. Ir. H. Asep Hidayat, M.Si.',
            'nip_nim' => '196805121994031002',
            'email' => 'wr3@unsil.ac.id',
        ]);

        $this->katim = User::factory()->create([
            'role' => User::ROLE_KATIM,
            'name' => 'Drs. H. Maman Suherman, M.Pd.',
            'email' => 'katim@unsil.ac.id',
        ]);

        $this->student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Ahmad Pengurus UKM',
            'email' => 'ahmad@student.unsil.ac.id',
        ]);

        $this->ukmMusic = Ukm::create([
            'name' => 'UKM Seni Musik Gita Bahana',
            'slug' => 'ukm-seni-musik-gita-bahana',
            'category_id' => $categoryArt->id,
            'description' => 'Unit kegiatan mahasiswa bidang olah vokal dan instrumen.',
            'status' => 'published',
            'period_id' => $this->activePeriod->id,
            'budget_currency' => 'IDR',
        ]);

        $this->ukmSport = Ukm::create([
            'name' => 'UKM Bola Basket Unsil',
            'slug' => 'ukm-bola-basket-unsil',
            'category_id' => $categorySport->id,
            'description' => 'Unit kegiatan mahasiswa olahraga bola basket.',
            'status' => 'published',
            'period_id' => $this->activePeriod->id,
            'budget_currency' => 'IDR',
        ]);

        // Create sample activities and funding proposals
        $activityLomba = Activity::create([
            'ukm_id' => $this->ukmMusic->id,
            'period_id' => $this->activePeriod->id,
            'title' => 'Konser Paduan Suara Mahasiswa Tingkat Nasional',
            'slug' => 'konser-paduan-suara-nasional',
            'category' => Activity::CATEGORY_LOMBA,
            'description' => 'Keikutsertaan kompetisi nasional paduan suara.',
            'location' => 'Bandung, Jawa Barat',
            'event_date' => now()->addDays(10),
            'status' => 'approved',
        ]);

        FundingProposal::create([
            'ukm_id' => $this->ukmMusic->id,
            'activity_id' => $activityLomba->id,
            'period_id' => $this->activePeriod->id,
            'user_id' => $this->student->id,
            'title' => 'Proposal Dana Kompetisi Paduan Suara Nasional',
            'amount_requested' => 12000000,
            'amount_approved' => 10000000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
            'lpj_status' => FundingProposal::LPJ_STATUS_VERIFIED,
            'lpj_verified_at' => now(),
            'lpj_verified_by' => $this->bendahara->id,
        ]);

        $activityPelatihan = Activity::create([
            'ukm_id' => $this->ukmSport->id,
            'period_id' => $this->activePeriod->id,
            'title' => 'Pelatihan Wasit dan Pertandingan Persahabatan',
            'slug' => 'pelatihan-wasit-basket',
            'category' => Activity::CATEGORY_PELATIHAN,
            'description' => 'Pelatihan kompetensi wasit internal UKM basket.',
            'location' => 'GOR Siliwangi Tasikmalaya',
            'event_date' => now()->addDays(20),
            'status' => 'approved',
        ]);

        FundingProposal::create([
            'ukm_id' => $this->ukmSport->id,
            'activity_id' => $activityPelatihan->id,
            'period_id' => $this->activePeriod->id,
            'user_id' => $this->student->id,
            'title' => 'Proposal Pelatihan Wasit Basket Unsil',
            'amount_requested' => 6000000,
            'amount_approved' => 5000000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
            'lpj_status' => FundingProposal::LPJ_STATUS_PENDING,
        ]);
    }

    public function test_unauthenticated_user_cannot_access_export(): void
    {
        $response = $this->get(route('admin.reports.realization.export'));

        $response->assertRedirect(route('login'));
    }

    public function test_student_cannot_access_export(): void
    {
        $response = $this->actingAs($this->student)->get(route('admin.reports.realization.export'));

        // Student is redirected away by RoleMiddleware to student dashboard
        $response->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_bendahara_can_export_realization_as_excel_spreadsheet(): void
    {
        $response = $this->actingAs($this->bendahara)
            ->get(route('admin.reports.realization.export', ['format' => 'xls']));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');
        $this->assertStringContainsString('.xls', (string) $response->headers->get('content-disposition'));

        $content = $response->streamedContent();

        $this->assertStringContainsString('REKAPITULASI REALISASI ANGGARAN & LPJ ORMAWA / UKM', $content);
        $this->assertStringContainsString('UKM Seni Musik Gita Bahana', $content);
        $this->assertStringContainsString('UKM Bola Basket Unsil', $content);
        $this->assertStringContainsString('Proposal Dana Kompetisi Paduan Suara Nasional', $content);
        $this->assertStringContainsString('TOTAL KESELURUHAN', $content);
    }

    public function test_bendahara_can_export_realization_as_csv_file(): void
    {
        $response = $this->actingAs($this->bendahara)
            ->get(route('admin.reports.realization.export', ['format' => 'csv']));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('.csv', (string) $response->headers->get('content-disposition'));

        $content = $response->streamedContent();

        // Check UTF-8 BOM
        $bom = chr(0xEF).chr(0xBB).chr(0xBF);
        $this->assertStringStartsWith($bom, $content);

        // Check content rows
        $this->assertStringContainsString('REKAPITULASI REALISASI ANGGARAN & LPJ ORMAWA / UKM', $content);
        $this->assertStringContainsString('UKM Seni Musik Gita Bahana', $content);
        $this->assertStringContainsString('UKM Bola Basket Unsil', $content);
        $this->assertStringContainsString('10000000', $content);
        $this->assertStringContainsString('5000000', $content);
        $this->assertStringContainsString('TOTAL KESELURUHAN', $content);
    }

    public function test_wr3_and_katim_can_also_export_realization(): void
    {
        $responseWr3 = $this->actingAs($this->wr3)
            ->get(route('admin.reports.realization.export', ['format' => 'xls']));
        $responseWr3->assertOk();

        $responseKatim = $this->actingAs($this->katim)
            ->get(route('admin.reports.realization.export', ['format' => 'csv']));
        $responseKatim->assertOk();
    }

    public function test_export_respects_ukm_filter(): void
    {
        $response = $this->actingAs($this->bendahara)
            ->get(route('admin.reports.realization.export', [
                'format' => 'csv',
                'ukm_id' => $this->ukmMusic->id,
            ]));

        $response->assertOk();
        $content = $response->streamedContent();

        $this->assertStringContainsString('UKM Seni Musik Gita Bahana', $content);
        $this->assertStringNotContainsString('UKM Bola Basket Unsil', $content);
    }

    public function test_export_respects_category_filter(): void
    {
        $response = $this->actingAs($this->bendahara)
            ->get(route('admin.reports.realization.export', [
                'format' => 'csv',
                'category' => Activity::CATEGORY_LOMBA,
            ]));

        $response->assertOk();
        $content = $response->streamedContent();

        $this->assertStringContainsString('Proposal Dana Kompetisi Paduan Suara Nasional', $content);
        $this->assertStringNotContainsString('Proposal Pelatihan Wasit Basket Unsil', $content);
    }
}
