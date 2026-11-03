<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenAndKatimRolePermissionsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $operator;

    private User $katim;

    private User $wr3;

    private User $dosen1;

    private User $dosen2;

    private Period $period2025;

    private Period $period2026;

    private Category $category;

    private Ukm $ukm1;

    private Ukm $ukm2;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Periods
        $this->period2025 = Period::create([
            'name' => 'Periode 2024/2025',
            'start_year' => 2024,
            'end_year' => 2025,
            'is_active' => false,
        ]);

        $this->period2026 = Period::create([
            'name' => 'Periode 2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        // 2. Setup Category
        $this->category = Category::create([
            'name' => 'Seni dan Budaya',
            'slug' => 'seni-dan-budaya',
            'description' => 'Unit kegiatan seni musik, tari, dan teater.',
        ]);

        // 3. Setup Users
        $this->admin = User::factory()->create([
            'name' => 'Super Administrator',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->operator = User::factory()->create([
            'name' => 'Operator Kemahasiswaan',
            'role' => User::ROLE_OPERATOR,
        ]);

        $this->katim = User::factory()->create([
            'name' => 'Ketua Tim Kemahasiswaan',
            'role' => User::ROLE_KATIM,
        ]);

        $this->wr3 = User::factory()->create([
            'name' => 'Wakil Rektor 3',
            'role' => User::ROLE_WR3,
        ]);

        $this->dosen1 = User::factory()->create([
            'name' => 'Dr. Budi Santoso (Dosen 1)',
            'role' => User::ROLE_DOSEN,
        ]);

        $this->dosen2 = User::factory()->create([
            'name' => 'Dr. Siti Rahma (Dosen 2)',
            'role' => User::ROLE_DOSEN,
        ]);

        // 4. Setup UKMs
        $this->ukm1 = Ukm::create([
            'name' => 'UKM Teater 2026',
            'slug' => 'ukm-teater-2026',
            'category_id' => $this->category->id,
            'status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
            'advisor_id' => $this->dosen1->id,
            'is_active' => true,
        ]);

        // Assign Dosen 1 to UKM 1 for active period 2026
        $this->ukm1->advisors()->attach($this->dosen1->id, ['period_id' => $this->period2026->id]);

        $this->ukm2 = Ukm::create([
            'name' => 'UKM Tari Tradisional',
            'slug' => 'ukm-tari-tradisional',
            'category_id' => $this->category->id,
            'status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
            'advisor_id' => $this->dosen2->id,
            'is_active' => true,
        ]);

        // Assign Dosen 2 to UKM 2
        $this->ukm2->advisors()->attach($this->dosen2->id, ['period_id' => $this->period2026->id]);
    }

    /**
     * Dosen can only access UKM they advise.
     */
    public function test_dosen_can_only_access_their_advised_ukm(): void
    {
        // Dosen 1 accesses UKM 1 (advised) -> Allowed
        $response1 = $this->actingAs($this->dosen1)->get(route('dosen.ukm.show', $this->ukm1->id));
        $response1->assertStatus(200);

        // Dosen 1 accesses UKM 2 (not advised) -> Redirect with error message
        $response2 = $this->actingAs($this->dosen1)->get(route('dosen.ukm.show', $this->ukm2->id));
        $response2->assertRedirect(route('dosen.dashboard'));
        $response2->assertSessionHas('error');
    }

    /**
     * Dosen can only approve UKMs they advise.
     */
    public function test_dosen_cannot_approve_unadvised_ukm(): void
    {
        // Dosen 1 attempts to approve UKM 2 (belongs to Dosen 2) -> 403
        $response = $this->actingAs($this->dosen1)->post(route('dosen.ukm.approve', $this->ukm2->id));
        $response->assertStatus(403);

        // Dosen 1 approves UKM 1 -> Success
        $responseOk = $this->actingAs($this->dosen1)->post(route('dosen.ukm.approve', $this->ukm1->id));
        $responseOk->assertRedirect(route('dosen.dashboard'));

        $this->assertEquals(Ukm::STATUS_APPROVED_BY_LECTURER, $this->ukm1->fresh()->status);
    }

    /**
     * Dosen proposal review respects period and advising relationship.
     */
    public function test_dosen_can_only_review_proposals_for_their_advised_ukm_and_period(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
        ]);

        $proposal1 = FundingProposal::create([
            'user_id' => $student->id,
            'ukm_id' => $this->ukm1->id,
            'period_id' => $this->period2026->id,
            'title' => 'Pementasan Akbar Teater 2026',
            'amount_requested' => 10000000,
            'status' => FundingProposal::STATUS_SUBMITTED,
        ]);

        $proposal2 = FundingProposal::create([
            'user_id' => $student->id,
            'ukm_id' => $this->ukm2->id,
            'period_id' => $this->period2026->id,
            'title' => 'Festival Tari 2026',
            'amount_requested' => 8000000,
            'status' => FundingProposal::STATUS_SUBMITTED,
        ]);

        // Dosen 1 views Proposal 1 -> Allowed
        $res1 = $this->actingAs($this->dosen1)->get(route('dosen.funding.show', $proposal1->id));
        $res1->assertStatus(200);

        // Dosen 1 views Proposal 2 (unadvised UKM) -> Redirect with error
        $res2 = $this->actingAs($this->dosen1)->get(route('dosen.funding.show', $proposal2->id));
        $res2->assertRedirect(route('dosen.dashboard'));
        $res2->assertSessionHas('error');

        // Dosen 1 approves Proposal 1
        $resApprove = $this->actingAs($this->dosen1)->post(route('dosen.funding.approve', $proposal1->id));
        $resApprove->assertRedirect(route('dosen.dashboard'));

        $this->assertEquals(FundingProposal::STATUS_REVIEWED_BY_LECTURER, $proposal1->fresh()->status);
    }

    /**
     * Katim has higher validation hierarchy than Operator for Stage 2 RAB approval.
     */
    public function test_katim_can_approve_stage_2_funding_proposal_while_operator_is_blocked(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
        ]);

        $proposal = FundingProposal::create([
            'user_id' => $student->id,
            'ukm_id' => $this->ukm1->id,
            'period_id' => $this->period2026->id,
            'title' => 'Usulan RAB Tahap Katim',
            'amount_requested' => 5000000,
            'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER,
        ]);

        // Operator attempts to approve Stage 2 (Katim approval) -> Blocked by middleware
        $resOperator = $this->actingAs($this->operator)->post(route('admin.funding.katim.approve', $proposal->id), [
            'amount_approved' => 5000000,
            'katim_notes' => 'Catatan Operator',
        ]);
        $resOperator->assertRedirect(route('admin.funding.index'));
        $resOperator->assertSessionHas('error');

        // Status is still reviewed by lecturer (not approved by katim)
        $this->assertEquals(FundingProposal::STATUS_REVIEWED_BY_LECTURER, $proposal->fresh()->status);

        // Katim approves Stage 2 -> Success
        $resKatim = $this->actingAs($this->katim)
            ->from(route('admin.funding.index'))
            ->post(route('admin.funding.katim.approve', $proposal->id), [
                'amount_approved' => 5000000,
                'katim_notes' => 'RAB disetujui Katim Kemahasiswaan.',
            ]);
        $resKatim->assertRedirect(route('admin.funding.index'));
        $resKatim->assertSessionHas('success');

        $this->assertEquals(FundingProposal::STATUS_APPROVED_BY_KATIM, $proposal->fresh()->status);
    }

    /**
     * Katim can view master data and archives in read-only mode, but cannot mutate.
     */
    public function test_katim_can_view_master_data_and_archives_but_cannot_mutate(): void
    {
        // 1. Katim can view categories and periods index
        $this->actingAs($this->katim)->get(route('admin.categories.index'))->assertStatus(200);
        $this->actingAs($this->katim)->get(route('admin.periods.index'))->assertStatus(200);
        $this->actingAs($this->katim)->get(route('admin.documents.index'))->assertStatus(200);

        // 2. Katim CANNOT create/store category (blocked)
        $resCat = $this->actingAs($this->katim)->post(route('admin.categories.store'), [
            'name' => 'Kategori Baru',
            'description' => 'Deskripsi Kategori',
        ]);
        $resCat->assertRedirect(route('admin.categories.index'));
        $resCat->assertSessionHas('error');

        // 3. Katim CANNOT create/store period (blocked)
        $resPer = $this->actingAs($this->katim)->post(route('admin.periods.store'), [
            'name' => 'Periode 2027',
            'start_year' => 2026,
            'end_year' => 2027,
        ]);
        $resPer->assertRedirect(route('admin.periods.index'));
        $resPer->assertSessionHas('error');
    }
}
