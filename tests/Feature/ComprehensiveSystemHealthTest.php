<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Facility;
use App\Models\FundingProposal;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComprehensiveSystemHealthTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;

    private User $operatorUser;

    private User $katimUser;

    private User $wr3User;

    private User $bendaharaUser;

    private User $dosenUser;

    private User $leaderUser;

    private User $memberUser;

    private Ukm $ukm;

    private Period $period;

    private Category $category;

    private Facility $facility;

    private Activity $activity;

    private FundingProposal $proposal;

    protected function setUp(): void
    {
        parent::setUp();

        $this->period = Period::create([
            'name' => 'Periode 2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Olahraga & Kesehatan',
            'slug' => 'olahraga-kesehatan',
            'description' => 'Unit kegiatan bidang olahraga',
        ]);

        // Users for each role
        $this->adminUser = User::create([
            'name' => 'Admin Kemahasiswaan',
            'email' => 'admin@unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_ADMIN,
            'nip_nim' => 'ADM-001',
        ]);

        $this->operatorUser = User::create([
            'name' => 'Operator Kemahasiswaan',
            'email' => 'operator@unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_OPERATOR,
            'nip_nim' => 'OPR-001',
        ]);

        $this->katimUser = User::create([
            'name' => 'Ketua Tim Kemahasiswaan',
            'email' => 'katim@unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_KATIM,
            'nip_nim' => 'KTM-001',
        ]);

        $this->wr3User = User::create([
            'name' => 'Wakil Rektor 3',
            'email' => 'wr3@unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_WR3,
            'nip_nim' => 'WR3-001',
        ]);

        $this->bendaharaUser = User::create([
            'name' => 'Bendahara Universitas',
            'email' => 'bendahara@unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_BENDAHARA,
            'nip_nim' => 'BND-001',
        ]);

        $this->dosenUser = User::create([
            'name' => 'Dr. Pembimbing M.Kom',
            'email' => 'dosen@unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_DOSEN,
            'nip_nim' => 'DSN-001',
        ]);

        $this->leaderUser = User::create([
            'name' => 'Ketua UKM Basket',
            'email' => 'ketua.basket@student.unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101001',
        ]);

        $this->memberUser = User::create([
            'name' => 'Pengurus Upload Basket',
            'email' => 'member.basket@student.unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101002',
        ]);

        // Published UKM
        $this->ukm = Ukm::create([
            'name' => 'UKM Basket Siliwangi',
            'slug' => 'ukm-basket-siliwangi',
            'category_id' => $this->category->id,
            'leader_id' => $this->leaderUser->id,
            'advisor_id' => $this->dosenUser->id,
            'status' => Ukm::STATUS_PUBLISHED,
            'description' => 'Unit kegiatan basket kampus',
            'is_recruitment_open' => true,
            'recruitment_title' => 'Open Recruitment Basket 2026',
            'recruitment_start_date' => now()->subDay(),
            'recruitment_end_date' => now()->addDays(14),
            'recruitment_requirements' => 'Mahasiswa aktif tingkat 1-3.',
            'recruitment_contact' => '08123456789',
        ]);

        // Attach advisor
        $this->ukm->advisors()->attach($this->dosenUser->id);

        // Setup members
        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->leaderUser->id,
            'name' => $this->leaderUser->name,
            'nim' => $this->leaderUser->nip_nim,
            'position' => 'Ketua Umum',
            'level' => 1,
            'can_upload' => true,
            'can_upload_activity' => true,
            'can_upload_document' => true,
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->memberUser->id,
            'name' => $this->memberUser->name,
            'nim' => $this->memberUser->nip_nim,
            'position' => 'Divisi Dokumentasi',
            'level' => 3,
            'can_upload' => true,
            'can_upload_activity' => true,
            'can_upload_document' => true,
        ]);

        // Facility
        $this->facility = Facility::create([
            'name' => 'GOR Siliwangi Indoor',
            'slug' => 'gor-siliwangi-indoor',
            'category' => 'Gedung Olahraga',
            'capacity' => 500,
            'location' => 'Kampus 1 Lantai 1',
            'is_active' => true,
        ]);

        // Activity
        $this->activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Turnamen Antar Jurusan',
            'slug' => 'turnamen-antar-jurusan',
            'description' => 'Turnamen basket tahunan',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(7),
            'location' => 'GOR Siliwangi Indoor',
            'is_public' => true,
            'category' => 'Kompetisi',
        ]);

        // Proposal
        $this->proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->leaderUser->id,
            'title' => 'Usulan Turnamen Basket',
            'event_name' => 'Turnamen Antar Jurusan',
            'amount_requested' => 5000000,
            'status' => FundingProposal::STATUS_SUBMITTED,
        ]);
    }

    /**
     * Test all public pages load with HTTP 200 without error.
     */
    public function test_all_public_pages_render_without_error(): void
    {
        $publicRoutes = [
            'home' => route('home'),
            'ukm.index' => route('ukm.index'),
            'ukm.show' => route('ukm.show', $this->ukm->slug),
            'events.index' => route('events.index'),
            'activities.index' => route('activities.index'),
            'sik.verify' => route('sik.verify'),
            'oprec.index' => route('oprec.index'),
            'oprec.check-status' => route('oprec.check-status'),
            'oprec.show' => route('oprec.show', $this->ukm->slug),
            'login' => route('login'),
            'roles.index' => route('roles.index'),
        ];

        foreach ($publicRoutes as $name => $url) {
            $response = $this->get($url);
            $response->assertStatus(200, "Failed accessing public route: {$name} at {$url}");
        }
    }

    /**
     * Test quick login route for each role redirects successfully to appropriate dashboard.
     */
    public function test_quick_login_works_for_all_roles(): void
    {
        $roleEndpoints = [
            'admin' => route('admin.dashboard'),
            'operator' => route('admin.dashboard'),
            'katim' => route('admin.dashboard'),
            'wr3' => route('admin.dashboard'),
            'bendahara' => route('admin.dashboard'),
            'dosen' => route('dosen.dashboard'),
            'ketua' => route('mahasiswa.dashboard'),
            'mahasiswa' => route('mahasiswa.dashboard'),
        ];

        foreach ($roleEndpoints as $roleKey => $expectedDestination) {
            $response = $this->get(route('quick-login', ['role' => $roleKey]));
            $response->assertRedirect($expectedDestination, "Quick login for {$roleKey} did not redirect to {$expectedDestination}");
        }
    }

    /**
     * Test all Mahasiswa pages load with HTTP 200 for UKM Leader.
     */
    public function test_all_mahasiswa_pages_render_for_leader(): void
    {
        $this->actingAs($this->leaderUser);

        $routes = [
            'mahasiswa.dashboard' => route('mahasiswa.dashboard'),
            'mahasiswa.profile.edit' => route('mahasiswa.profile.edit'),
            'mahasiswa.structure.index' => route('mahasiswa.structure.index'),
            'mahasiswa.applicants.index' => route('mahasiswa.applicants.index'),
            'mahasiswa.activities.index' => route('mahasiswa.activities.index'),
            'mahasiswa.documents.index' => route('mahasiswa.documents.index'),
            'mahasiswa.funding.index' => route('mahasiswa.funding.index'),
            'mahasiswa.funding.create' => route('mahasiswa.funding.create'),
            'mahasiswa.funding.show' => route('mahasiswa.funding.show', $this->proposal->id),
            'mahasiswa.permits.index' => route('mahasiswa.permits.index'),
            'mahasiswa.permits.create' => route('mahasiswa.permits.create'),
            'mahasiswa.finance.index' => route('mahasiswa.finance.index'),
            'notifications.index' => route('notifications.index'),
        ];

        foreach ($routes as $name => $url) {
            $response = $this->get($url);
            $response->assertStatus(200, "Leader failed accessing: {$name} at {$url}");
        }
    }

    /**
     * Test all Dosen pages load with HTTP 200 for Advisor.
     */
    public function test_all_dosen_pages_render_for_advisor(): void
    {
        $this->actingAs($this->dosenUser);

        $routes = [
            'dosen.dashboard' => route('dosen.dashboard'),
            'dosen.ukms.index' => route('dosen.ukms.index'),
            'dosen.ukm.show' => route('dosen.ukm.show', $this->ukm->id),
            'dosen.funding.index' => route('dosen.funding.index'),
            'dosen.funding.show' => route('dosen.funding.show', $this->proposal->id),
            'notifications.index' => route('notifications.index'),
        ];

        foreach ($routes as $name => $url) {
            $response = $this->get($url);
            $response->assertStatus(200, "Dosen failed accessing: {$name} at {$url}");
        }
    }

    /**
     * Test all Admin pages load with HTTP 200 for Admin and Staff roles.
     */
    public function test_all_admin_pages_render_for_admin(): void
    {
        $this->actingAs($this->adminUser);

        $routes = [
            'admin.dashboard' => route('admin.dashboard'),
            'admin.submissions.index' => route('admin.submissions.index'),
            'admin.submissions.show' => route('admin.submissions.show', $this->ukm->id),
            'admin.ukms.index' => route('admin.ukms.index'),
            'admin.categories.index' => route('admin.categories.index'),
            'admin.periods.index' => route('admin.periods.index'),
            'admin.users.index' => route('admin.users.index'),
            'admin.funding.index' => route('admin.funding.index'),
            'admin.funding.show' => route('admin.funding.show', $this->proposal->id),
            'admin.reports.index' => route('admin.reports.index'),
            'admin.reports.realization' => route('admin.reports.realization'),
            'admin.activities.index' => route('admin.activities.index'),
            'admin.activities.show' => route('admin.activities.show', $this->activity->id),
            'admin.documents.index' => route('admin.documents.index'),
            'admin.permits.index' => route('admin.permits.index'),
            'notifications.index' => route('notifications.index'),
        ];

        foreach ($routes as $name => $url) {
            $response = $this->get($url);
            $response->assertStatus(200, "Admin failed accessing: {$name} at {$url}");
        }
    }

    /**
     * Test university executive roles (WR3, Katim, Bendahara, Operator) can access their respective views without crash.
     */
    public function test_university_executive_roles_render_dashboard_and_pages(): void
    {
        $staffMembers = [
            $this->operatorUser,
            $this->katimUser,
            $this->wr3User,
            $this->bendaharaUser,
        ];

        foreach ($staffMembers as $staff) {
            $this->actingAs($staff);

            $dashResponse = $this->get(route('admin.dashboard'));
            $dashResponse->assertStatus(200, "Role {$staff->role} failed to load admin.dashboard");

            $fundingResponse = $this->get(route('admin.funding.index'));
            $fundingResponse->assertStatus(200, "Role {$staff->role} failed to load admin.funding.index");

            $realizationResponse = $this->get(route('admin.reports.realization'));
            $realizationResponse->assertStatus(200, "Role {$staff->role} failed to load admin.reports.realization");

            $galleryResponse = $this->get(route('admin.activities.index'));
            $galleryResponse->assertStatus(200, "Role {$staff->role} failed to load admin.activities.index");
        }
    }
}
