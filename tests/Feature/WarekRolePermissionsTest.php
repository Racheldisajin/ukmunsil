<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityPermit;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WarekRolePermissionsTest extends TestCase
{
    use RefreshDatabase;

    private User $wr3;

    private User $superAdmin;

    private Ukm $ukm;

    private Period $period;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->period = Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Penalaran & Riset',
            'slug' => 'penalaran-riset',
        ]);

        $this->wr3 = User::factory()->create([
            'role' => User::ROLE_WR3,
            'name' => 'Prof. Dr. Ir. H. Wakil Rektor III, M.P.',
            'email' => 'wr3@unsil.ac.id',
            'nip_nim' => '197001011995031001',
        ]);

        $this->superAdmin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'name' => 'Admin Kemahasiswaan',
            'email' => 'admin@unsil.ac.id',
        ]);

        $leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Ketua Ormawa Penelitian',
            'email' => 'ketua.riset@unsil.ac.id',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Riset & Inovasi Mahasiswa',
            'slug' => 'ukm-riset-inovasi-mahasiswa',
            'category_id' => $this->category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Test Warek can access the Executive Dashboard with complete metrics.
     */
    public function test_warek_can_access_executive_dashboard(): void
    {
        $this->actingAs($this->wr3);

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Dashboard Eksekutif');
        $response->assertSee('WAKIL REKTOR 3');
    }

    /**
     * Test Warek has comprehensive read-only oversight across all modules.
     */
    public function test_warek_has_read_only_oversight_across_all_modules(): void
    {
        $this->actingAs($this->wr3);

        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'title' => 'Simposium Inovasi Sains 2026',
            'slug' => 'simposium-inovasi-sains-2026',
            'event_date' => now()->toDateString(),
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'status' => 'selesai',
        ]);

        $document = UkmDocument::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->superAdmin->id,
            'title' => 'SK Kepengurusan Riset 2026',
            'category' => UkmDocument::CATEGORY_SK_KEPENGURUSAN,
            'file_path' => 'docs/sk.pdf',
            'file_name' => 'sk.pdf',
            'file_size' => 1024,
            'file_type' => 'pdf',
        ]);

        // 1. Direktori UKM
        $ukmIndex = $this->get(route('admin.ukms.index'));
        $ukmIndex->assertStatus(200);
        $ukmIndex->assertSee('Mode Pemantauan UKM (Read-Only)');

        // 2. Galeri & Bukti Kegiatan
        $activityIndex = $this->get(route('admin.activities.index'));
        $activityIndex->assertStatus(200);
        $activityShow = $this->get(route('admin.activities.show', $activity->id));
        $activityShow->assertStatus(200);

        // 3. Arsip Dokumen Ormawa
        $docIndex = $this->get(route('admin.documents.index'));
        $docIndex->assertStatus(200);
        $docIndex->assertSee('Akses Pengawasan Arsip');

        // 4. Laporan Kinerja & Realisasi
        $reportIndex = $this->get(route('admin.reports.index'));
        $reportIndex->assertStatus(200);
        $realizationIndex = $this->get(route('admin.reports.realization'));
        $realizationIndex->assertStatus(200);

        // 5. Validasi SIK & Pendanaan & Submissions
        $permitsIndex = $this->get(route('admin.permits.index'));
        $permitsIndex->assertStatus(200);
        $fundingIndex = $this->get(route('admin.funding.index'));
        $fundingIndex->assertStatus(200);
        $submissionsIndex = $this->get(route('admin.submissions.index'));
        $submissionsIndex->assertStatus(200);
    }

    /**
     * Test Warek CAN execute executive validation actions.
     */
    public function test_warek_can_execute_validation_actions(): void
    {
        $this->actingAs($this->wr3);

        // 1. Validasi & Disposisi Bantuan Dana UKM (Tahap 3 WR 3)
        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->ukm->leader_id,
            'period_id' => $this->period->id,
            'title' => 'Riset Robotika Nasional 2026',
            'amount_requested' => 15000000,
            'amount_approved' => 12500000,
            'katim_approved_at' => now(),
            'status' => FundingProposal::STATUS_APPROVED_BY_KATIM,
        ]);

        $dispositionResponse = $this->post(route('admin.funding.wr3.approve', $proposal->id), [
            'wr3_notes' => 'Disetujui dan disahkan oleh Wakil Rektor 3 untuk pencairan.',
        ]);
        $dispositionResponse->assertRedirect();
        $dispositionResponse->assertSessionHas('success');

        $proposal->refresh();
        $this->assertEquals(FundingProposal::STATUS_APPROVED_BY_ADMIN, $proposal->status);
        $this->assertNotNull($proposal->wr3_approved_at);

        // 2. Validasi Permohonan Surat Izin Kegiatan (SIK)
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->ukm->leader_id,
            'title' => 'Lomba Karya Ilmiah Mahasiswa Regional Jawa Barat',
            'type' => ActivityPermit::TYPE_EXTERNAL,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'location' => 'Bandung Creative Hub',
            'person_in_charge_name' => 'Ahmad Peneliti',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $approvePermitResponse = $this->post(route('admin.permits.approve', $permit->id), [
            'notes' => 'Permohonan SIK disetujui pimpinan universitas.',
        ]);
        $approvePermitResponse->assertRedirect();
        $approvePermitResponse->assertSessionHas('success');

        $permit->refresh();
        $this->assertEquals(ActivityPermit::STATUS_APPROVED, $permit->status);
        $this->assertNotNull($permit->permit_number);
        $this->assertEquals($this->wr3->id, $permit->reviewed_by);

        // 3. Validasi & Pengesahan Profil UKM Baru
        $newUkm = Ukm::create([
            'name' => 'UKM Komputasi Quantum',
            'slug' => 'ukm-komputasi-quantum',
            'category_id' => $this->category->id,
            'leader_id' => $this->ukm->leader_id,
            'status' => Ukm::STATUS_APPROVED_BY_LECTURER,
        ]);

        $publishResponse = $this->post(route('admin.submissions.publish', $newUkm->id), [
            'notes' => 'Profil UKM dan kelengkapan organisasi disahkan oleh Warek.',
        ]);
        $publishResponse->assertRedirect(route('admin.submissions.index'));
        $publishResponse->assertSessionHas('success');

        $newUkm->refresh();
        $this->assertEquals(Ukm::STATUS_PUBLISHED, $newUkm->status);
    }

    /**
     * Test Warek is BLOCKED from mutating master data and user management.
     */
    public function test_warek_is_blocked_from_operational_mutations_and_user_management(): void
    {
        $this->actingAs($this->wr3);

        // 1. User Management blocked
        $userIndex = $this->get(route('admin.users.index'));
        $userIndex->assertRedirect(route('admin.dashboard'));
        $userIndex->assertSessionHas('error');

        $userStore = $this->post(route('admin.users.store'), [
            'name' => 'Ilegal User',
            'email' => 'ilegal.user@unsil.ac.id',
            'password' => 'secret123',
            'role' => User::ROLE_MAHASISWA,
        ]);
        $this->assertContains($userStore->status(), [302, 403]);
        $this->assertDatabaseMissing('users', ['email' => 'ilegal.user@unsil.ac.id']);

        // 2. UKM Master Mutating blocked
        $ukmCreate = $this->get(route('admin.ukms.create'));
        $ukmCreate->assertRedirect(route('admin.ukms.index'));
        $ukmCreate->assertSessionHas('error');

        $ukmStore = $this->post(route('admin.ukms.store'), [
            'name' => 'UKM Baru Illegal',
            'category_id' => $this->category->id,
        ]);
        $ukmStore->assertRedirect(route('admin.ukms.index'));
        $this->assertDatabaseMissing('ukms', ['name' => 'UKM Baru Illegal']);

        $ukmEdit = $this->get(route('admin.ukms.edit', $this->ukm->id));
        $ukmEdit->assertRedirect(route('admin.ukms.index'));
        $ukmEdit->assertSessionHas('error');

        $ukmDestroy = $this->delete(route('admin.ukms.destroy', $this->ukm->id));
        $ukmDestroy->assertRedirect(route('admin.ukms.index'));
        $this->assertDatabaseHas('ukms', ['id' => $this->ukm->id]);

        $ukmToggle = $this->patch(route('admin.ukms.toggle-status', $this->ukm->id));
        $ukmToggle->assertRedirect(route('admin.ukms.index'));

        // 3. Archive Document Mutating blocked
        $doc = UkmDocument::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->superAdmin->id,
            'title' => 'Arsip Resmi Kampus',
            'category' => UkmDocument::CATEGORY_SK_KEPENGURUSAN,
            'file_path' => 'docs/arsip.pdf',
            'file_name' => 'arsip.pdf',
            'file_size' => 1024,
            'file_type' => 'pdf',
        ]);

        $docStore = $this->post(route('admin.documents.store'), [
            'ukm_id' => $this->ukm->id,
            'title' => 'Arsip Ilegal Warek',
            'category' => UkmDocument::CATEGORY_SK_KEPENGURUSAN,
            'file' => UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf'),
        ]);
        $docStore->assertRedirect(route('admin.documents.index'));
        $docStore->assertSessionHas('error');
        $this->assertDatabaseMissing('ukm_documents', ['title' => 'Arsip Ilegal Warek']);

        $docDestroy = $this->delete(route('admin.documents.destroy', $doc->id));
        $docDestroy->assertRedirect(route('admin.documents.index'));
        $docDestroy->assertSessionHas('error');
        $this->assertDatabaseHas('ukm_documents', ['id' => $doc->id]);

        // 4. Data Master Kategori & Periode blocked
        $catStore = $this->post(route('admin.categories.store'), [
            'name' => 'Kategori Baru',
        ]);
        $catStore->assertRedirect();
        $this->assertDatabaseMissing('categories', ['name' => 'Kategori Baru']);

        $periodStore = $this->post(route('admin.periods.store'), [
            'name' => '2030/2031',
            'start_year' => 2030,
            'end_year' => 2031,
        ]);
        $periodStore->assertRedirect();
        $this->assertDatabaseMissing('periods', ['name' => '2030/2031']);
    }
}
