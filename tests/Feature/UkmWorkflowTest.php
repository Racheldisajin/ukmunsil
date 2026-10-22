<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UkmWorkflowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public pages are accessible.
     */
    public function test_public_pages_can_be_rendered(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Universitas Siliwangi');

        $responseCatalog = $this->get('/ukm');
        $responseCatalog->assertStatus(200);

        $responseKegiatan = $this->get('/kegiatan');
        $responseKegiatan->assertStatus(200);
    }

    /**
     * Test login redirects users according to their role.
     */
    public function test_login_redirects_to_role_specific_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'password' => bcrypt('password'),
        ]);

        $dosen = User::factory()->create([
            'role' => User::ROLE_DOSEN,
            'password' => bcrypt('password'),
        ]);

        $mhs = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'password' => bcrypt('password'),
        ]);

        // Admin login
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));

        // Dosen login
        $this->post('/login', ['email' => $dosen->email, 'password' => 'password'])
            ->assertRedirect(route('dosen.dashboard'));

        // Mahasiswa login
        $this->post('/login', ['email' => $mhs->email, 'password' => 'password'])
            ->assertRedirect(route('mahasiswa.dashboard'));
    }

    /**
     * Test complete 3-role approval workflow:
     * Mahasiswa submits -> Dosen reviews & requests revision -> Mahasiswa re-submits -> Dosen approves -> Admin publishes.
     */
    public function test_complete_three_role_approval_workflow(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $dosen = User::factory()->create(['role' => User::ROLE_DOSEN]);
        $mhs = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $category = Category::create([
            'name' => 'Teknologi',
            'slug' => 'teknologi',
            'color_theme' => 'indigo',
        ]);

        $period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Robotika Inovasi',
            'slug' => 'ukm-robotika-inovasi',
            'category_id' => $category->id,
            'leader_id' => $mhs->id,
            'advisor_id' => $dosen->id,
            'vision' => 'Menjadi pusat riset robotika terkemuka.',
            'mission' => '1. Pelatihan mikrokontroler. 2. Kejuaraan robot.',
            'status' => Ukm::STATUS_DRAFT,
        ]);

        // 1. Mahasiswa Submits Draft to Lecturer
        $this->actingAs($mhs)
            ->post(route('mahasiswa.submit'), ['submission_notes' => 'Pengajuan profil awal untuk diperiksa.'])
            ->assertRedirect(route('mahasiswa.dashboard'));

        $ukm->refresh();
        $this->assertEquals(Ukm::STATUS_SUBMITTED_TO_LECTURER, $ukm->status);
        $this->assertDatabaseHas('approval_logs', [
            'ukm_id' => $ukm->id,
            'action' => 'submit',
            'to_status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
        ]);

        // 2. Dosen Reviews and Requests Revision
        $this->actingAs($dosen)
            ->post(route('dosen.ukm.reject', $ukm->id), [
                'notes' => 'Tolong lengkapi visi dengan indikator capaian nasional.',
            ])
            ->assertRedirect(route('dosen.dashboard'));

        $ukm->refresh();
        $this->assertEquals(Ukm::STATUS_REVISION_REQUIRED, $ukm->status);
        $this->assertDatabaseHas('approval_logs', [
            'ukm_id' => $ukm->id,
            'action' => 'lecturer_reject',
            'to_status' => Ukm::STATUS_REVISION_REQUIRED,
        ]);

        // 3. Mahasiswa fixes profile and re-submits
        $this->actingAs($mhs)
            ->put(route('mahasiswa.profile.update'), [
                'vision' => 'Menjadi pusat riset robotika terkemuka di tingkat nasional dan ASEAN.',
                'mission' => '1. Pelatihan intensif. 2. Kompetisi KRI.',
            ]);

        $this->actingAs($mhs)
            ->post(route('mahasiswa.submit'), ['submission_notes' => 'Sudah direvisi sesuai masukan Bapak Dosen.'])
            ->assertRedirect(route('mahasiswa.dashboard'));

        $ukm->refresh();
        $this->assertEquals(Ukm::STATUS_SUBMITTED_TO_LECTURER, $ukm->status);

        // 4. Dosen Approves and forwards to Admin
        $this->actingAs($dosen)
            ->post(route('dosen.ukm.approve', $ukm->id), [
                'notes' => 'Revisi sudah sesuai. Disetujui untuk diteruskan ke Admin Kemahasiswaan.',
            ])
            ->assertRedirect(route('dosen.dashboard'));

        $ukm->refresh();
        $this->assertEquals(Ukm::STATUS_APPROVED_BY_LECTURER, $ukm->status);
        $this->assertDatabaseHas('approval_logs', [
            'ukm_id' => $ukm->id,
            'action' => 'lecturer_approve',
            'to_status' => Ukm::STATUS_APPROVED_BY_LECTURER,
        ]);

        // 5. Admin Validates and Publishes to Public Portal
        $this->actingAs($admin)
            ->post(route('admin.submissions.publish', $ukm->id), [
                'notes' => 'Verifikasi administratif selesai. Resmi dipublikasikan.',
            ])
            ->assertRedirect(route('admin.submissions.index'));

        $ukm->refresh();
        $this->assertEquals(Ukm::STATUS_PUBLISHED, $ukm->status);
        $this->assertNotNull($ukm->published_at);
        $this->assertDatabaseHas('approval_logs', [
            'ukm_id' => $ukm->id,
            'action' => 'admin_publish',
            'to_status' => Ukm::STATUS_PUBLISHED,
        ]);

        // 6. Public visitor can view the published profile
        $this->get(route('ukm.show', $ukm->slug))
            ->assertStatus(200)
            ->assertSee('UKM Robotika Inovasi')
            ->assertSee('Menjadi pusat riset robotika terkemuka');
    }
}
