<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class DosenPaginationTest extends TestCase
{
    use RefreshDatabase;

    private User $dosen;

    private Category $category;

    private Period $period;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dosen = User::factory()->create([
            'role' => User::ROLE_DOSEN,
            'name' => 'Prof. Dr. Ir. Budi Santoso, M.Kom.',
            'nip_nim' => '197505122001121001',
        ]);

        $this->category = Category::factory()->create([
            'name' => 'Sains & Teknologi',
            'slug' => 'sains-dan-teknologi',
        ]);

        $this->period = Period::factory()->create([
            'name' => '2026/2027 Gasal',
            'is_active' => true,
        ]);
    }

    public function test_dosen_dashboard_paginates_ukm_list_to_six_items(): void
    {
        // Create 14 UKMs supervised by this dosen
        for ($i = 1; $i <= 14; $i++) {
            $ukm = Ukm::factory()->create([
                'category_id' => $this->category->id,
                'name' => "UKM Robotika Unit {$i}",
                'status' => Ukm::STATUS_PUBLISHED,
                'advisor_id' => $this->dosen->id,
            ]);
            $ukm->advisors()->attach($this->dosen->id);
        }

        $response = $this->actingAs($this->dosen)->get(route('dosen.dashboard'));

        $response->assertStatus(200);
        $response->assertViewHas('ukms');

        /** @var LengthAwarePaginator $ukms */
        $ukms = $response->viewData('ukms');
        $this->assertEquals(6, $ukms->perPage());
        $this->assertEquals(14, $ukms->total());
        $this->assertEquals(3, $ukms->lastPage());
        $this->assertCount(6, $ukms->items());

        // Check that pagination controls and anchor link are rendered
        $response->assertSee('Daftar UKM Bimbingan Anda');
        $response->assertSee('Buka Direktori Lengkap UKM');
        $response->assertSee('#daftar-ukm');
    }

    public function test_dosen_dashboard_supports_filtering_and_search(): void
    {
        $targetUkm = Ukm::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'UKM Astronomi Amatir Galaksi',
            'status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
            'advisor_id' => $this->dosen->id,
        ]);
        $targetUkm->advisors()->attach($this->dosen->id);

        $otherUkm = Ukm::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'UKM Robotika Otonom',
            'status' => Ukm::STATUS_PUBLISHED,
            'advisor_id' => $this->dosen->id,
        ]);
        $otherUkm->advisors()->attach($this->dosen->id);

        // Filter by search query
        $searchResponse = $this->actingAs($this->dosen)->get(route('dosen.dashboard', ['q' => 'Astronomi']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('UKM Astronomi Amatir Galaksi');
        $searchResponse->assertDontSee('UKM Robotika Otonom');

        // Filter by status query
        $statusResponse = $this->actingAs($this->dosen)->get(route('dosen.dashboard', ['status' => Ukm::STATUS_SUBMITTED_TO_LECTURER]));
        $statusResponse->assertStatus(200);
        $statusResponse->assertSee('UKM Astronomi Amatir Galaksi');
        $statusResponse->assertDontSee('UKM Robotika Otonom');
    }

    public function test_dedicated_ukm_directory_paginates_and_filters(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $ukm = Ukm::factory()->create([
                'category_id' => $this->category->id,
                'name' => "UKM Sains Club {$i}",
                'status' => $i <= 4 ? Ukm::STATUS_SUBMITTED_TO_LECTURER : Ukm::STATUS_PUBLISHED,
                'advisor_id' => $this->dosen->id,
            ]);
            $ukm->advisors()->attach($this->dosen->id);
        }

        $response = $this->actingAs($this->dosen)->get(route('dosen.ukms.index'));

        $response->assertStatus(200);
        $response->assertViewIs('dosen.ukms.index');
        $response->assertViewHas('ukms');

        /** @var LengthAwarePaginator $ukms */
        $ukms = $response->viewData('ukms');
        $this->assertEquals(9, $ukms->perPage());
        $this->assertEquals(12, $ukms->total());
        $this->assertCount(9, $ukms->items());

        // Test filtering by status
        $filterResponse = $this->actingAs($this->dosen)->get(route('dosen.ukms.index', ['status' => Ukm::STATUS_SUBMITTED_TO_LECTURER]));
        $filterResponse->assertStatus(200);
        $filterUkms = $filterResponse->viewData('ukms');
        $this->assertEquals(4, $filterUkms->total());
    }

    public function test_dedicated_funding_proposals_page_paginates_and_filters(): void
    {
        $ukm = Ukm::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'UKM Sains Terapan',
            'status' => Ukm::STATUS_PUBLISHED,
            'advisor_id' => $this->dosen->id,
        ]);
        $ukm->advisors()->attach($this->dosen->id);

        $activity = Activity::factory()->create([
            'ukm_id' => $ukm->id,
            'title' => 'Kompetisi Robot Nasional',
        ]);

        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        for ($i = 1; $i <= 15; $i++) {
            FundingProposal::create([
                'ukm_id' => $ukm->id,
                'activity_id' => $activity->id,
                'user_id' => $student->id,
                'period_id' => $this->period->id,
                'title' => "Usulan Dana Operasional {$i}",
                'description' => "Deskripsi proposal kegiatan ke-{$i}",
                'amount_requested' => 5000000 * $i,
                'status' => $i <= 5 ? FundingProposal::STATUS_SUBMITTED : FundingProposal::STATUS_REVIEWED_BY_LECTURER,
            ]);
        }

        $response = $this->actingAs($this->dosen)->get(route('dosen.funding.index'));

        $response->assertStatus(200);
        $response->assertViewIs('dosen.funding.index');
        $response->assertViewHas('proposals');

        /** @var LengthAwarePaginator $proposals */
        $proposals = $response->viewData('proposals');
        $this->assertEquals(10, $proposals->perPage());
        $this->assertEquals(15, $proposals->total());
        $this->assertCount(10, $proposals->items());

        // Test filter by status
        $pendingResponse = $this->actingAs($this->dosen)->get(route('dosen.funding.index', [
            'status' => FundingProposal::STATUS_SUBMITTED,
        ]));
        $pendingResponse->assertStatus(200);
        $pendingProposals = $pendingResponse->viewData('proposals');
        $this->assertEquals(5, $pendingProposals->total());
    }
}
