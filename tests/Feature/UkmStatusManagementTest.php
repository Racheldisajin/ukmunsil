<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\ApprovalLog;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UkmStatusManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $dosen;

    private User $mahasiswa;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->dosen = User::factory()->create([
            'role' => User::ROLE_DOSEN,
        ]);

        $this->mahasiswa = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
        ]);

        $this->category = Category::factory()->create();
    }

    public function test_admin_can_view_ukm_management_page_with_stats_and_filters(): void
    {
        Ukm::factory()->create([
            'category_id' => $this->category->id,
            'leader_id' => $this->mahasiswa->id,
            'advisor_id' => $this->dosen->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        Ukm::factory()->create([
            'category_id' => $this->category->id,
            'status' => Ukm::STATUS_INACTIVE,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.ukms.index'));

        $response->assertOk();
        $response->assertSee('Kelola Status & Data UKM');
        $response->assertSee('Aktif &amp; Publik', false);
        $response->assertSee('Non-Aktif / Beku');
        $response->assertSee('Tetapkan Status');
    }

    public function test_admin_can_quick_toggle_ukm_status_from_published_to_inactive_and_back(): void
    {
        $ukm = Ukm::factory()->create([
            'category_id' => $this->category->id,
            'leader_id' => $this->mahasiswa->id,
            'advisor_id' => $this->dosen->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // Toggle from published -> inactive
        $response = $this->actingAs($this->admin)->patch(route('admin.ukms.toggle-status', $ukm->id));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $ukm->refresh();
        $this->assertEquals(Ukm::STATUS_INACTIVE, $ukm->status);
        $this->assertTrue($ukm->isInactive());
        $this->assertFalse($ukm->isActive());

        // Check ApprovalLog
        $this->assertDatabaseHas('approval_logs', [
            'ukm_id' => $ukm->id,
            'user_id' => $this->admin->id,
            'from_status' => Ukm::STATUS_PUBLISHED,
            'to_status' => Ukm::STATUS_INACTIVE,
            'action' => 'admin_deactivate',
        ]);

        // Check AppNotification for leader and advisor
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->mahasiswa->id,
            'type' => 'approval',
        ]);
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->dosen->id,
            'type' => 'approval',
        ]);

        // Toggle back from inactive -> published
        $response2 = $this->actingAs($this->admin)->patch(route('admin.ukms.toggle-status', $ukm->id));

        $response2->assertRedirect();
        $response2->assertSessionHas('success');

        $ukm->refresh();
        $this->assertEquals(Ukm::STATUS_PUBLISHED, $ukm->status);
        $this->assertTrue($ukm->isActive());
        $this->assertNotNull($ukm->published_at);

        $this->assertDatabaseHas('approval_logs', [
            'ukm_id' => $ukm->id,
            'user_id' => $this->admin->id,
            'from_status' => Ukm::STATUS_INACTIVE,
            'to_status' => Ukm::STATUS_PUBLISHED,
            'action' => 'admin_activate',
        ]);
    }

    public function test_admin_can_explicitly_set_any_ukm_status_with_evaluation_notes(): void
    {
        $ukm = Ukm::factory()->create([
            'category_id' => $this->category->id,
            'leader_id' => $this->mahasiswa->id,
            'advisor_id' => $this->dosen->id,
            'status' => Ukm::STATUS_DRAFT,
        ]);

        $evaluationNote = 'Dibekukan sementara karena belum menyelesaikan administrasi LPJ tahunan.';

        $response = $this->actingAs($this->admin)->put(route('admin.ukms.update-status', $ukm->id), [
            'status' => Ukm::STATUS_INACTIVE,
            'admin_notes' => $evaluationNote,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $ukm->refresh();
        $this->assertEquals(Ukm::STATUS_INACTIVE, $ukm->status);
        $this->assertEquals($evaluationNote, $ukm->admin_notes);

        $this->assertDatabaseHas('approval_logs', [
            'ukm_id' => $ukm->id,
            'user_id' => $this->admin->id,
            'from_status' => Ukm::STATUS_DRAFT,
            'to_status' => Ukm::STATUS_INACTIVE,
            'action' => 'admin_deactivate',
            'notes' => $evaluationNote,
        ]);

        // Now set directly to published
        $publishResponse = $this->actingAs($this->admin)->put(route('admin.ukms.update-status', $ukm->id), [
            'status' => Ukm::STATUS_PUBLISHED,
            'admin_notes' => 'Telah lolos verifikasi berkas dan aktif kembali.',
        ]);

        $publishResponse->assertRedirect();
        $ukm->refresh();
        $this->assertEquals(Ukm::STATUS_PUBLISHED, $ukm->status);
        $this->assertNotNull($ukm->published_at);
    }

    public function test_inactive_ukm_is_hidden_from_public_directory_and_direct_access(): void
    {
        $ukm = Ukm::factory()->create([
            'category_id' => $this->category->id,
            'name' => 'UKM Robotika Unsik',
            'slug' => 'ukm-robotika-unsik',
            'status' => Ukm::STATUS_INACTIVE,
        ]);

        // Public index should not show inactive UKM
        $responseIndex = $this->get('/ukm');
        $responseIndex->assertOk();
        $responseIndex->assertDontSee('UKM Robotika Unsik');

        // Direct show by slug should return 404
        $responseShow = $this->get('/ukm/ukm-robotika-unsik');
        $responseShow->assertNotFound();

        // When set to published, it becomes accessible
        $ukm->update(['status' => Ukm::STATUS_PUBLISHED]);

        $responseIndexActive = $this->get('/ukm');
        $responseIndexActive->assertOk();
        $responseIndexActive->assertSee('UKM Robotika Unsik');

        $responseShowActive = $this->get('/ukm/ukm-robotika-unsik');
        $responseShowActive->assertOk();
        $responseShowActive->assertSee('UKM Robotika Unsik');
    }

    public function test_non_admin_cannot_toggle_or_set_ukm_status(): void
    {
        $ukm = Ukm::factory()->create([
            'category_id' => $this->category->id,
            'leader_id' => $this->mahasiswa->id,
            'advisor_id' => $this->dosen->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // As mahasiswa: redirected with error
        $this->actingAs($this->mahasiswa)
            ->patch(route('admin.ukms.toggle-status', $ukm->id))
            ->assertRedirect(route('mahasiswa.dashboard'));

        $this->actingAs($this->mahasiswa)
            ->put(route('admin.ukms.update-status', $ukm->id), ['status' => Ukm::STATUS_INACTIVE])
            ->assertRedirect(route('mahasiswa.dashboard'));

        // As dosen: redirected with error
        $this->actingAs($this->dosen)
            ->patch(route('admin.ukms.toggle-status', $ukm->id))
            ->assertRedirect(route('dosen.dashboard'));

        $this->actingAs($this->dosen)
            ->put(route('admin.ukms.update-status', $ukm->id), ['status' => Ukm::STATUS_INACTIVE])
            ->assertRedirect(route('dosen.dashboard'));
    }
}
