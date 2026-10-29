<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSubmissionVerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $dosen1;

    private User $dosen2;

    private User $leader;

    private Category $category;

    private Period $period;

    private Ukm $ukm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'name' => 'Admin Kemahasiswaan',
        ]);

        $this->dosen1 = User::factory()->create([
            'role' => User::ROLE_DOSEN,
            'name' => 'Dr. Ir. Budi Santoso, M.Kom.',
            'nip_nim' => '197505122001121001',
            'department' => 'Informatika',
        ]);

        $this->dosen2 = User::factory()->create([
            'role' => User::ROLE_DOSEN,
            'name' => 'Dra. Hj. Siti Rahma, M.Pd.',
            'nip_nim' => '198003152005012003',
            'department' => 'Pendidikan Bahasa',
        ]);

        $this->leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Dewi Lestari',
            'nip_nim' => '227006001',
            'department' => 'Informatika',
            'phone' => '081234567890',
        ]);

        $this->category = Category::create([
            'name' => 'Seni & Kebudayaan',
            'slug' => 'seni-dan-kebudayaan',
            'color_theme' => 'amber',
        ]);

        $this->period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Teater & Sastra Panggung 28',
            'slug' => 'ukm-teater-dan-sastra-panggung-28',
            'category_id' => $this->category->id,
            'leader_id' => $this->leader->id,
            'advisor_id' => $this->dosen1->id,
            'slogan' => 'Cermin Kehidupan di Atas Panggung',
            'short_description' => 'Laboratorium seni peran dan sastra panggung.',
            'description' => 'Eksplorasi teater realis dan sastra pentas mahasiswa.',
            'vision' => 'Menjadi pusat seni panggung kritis dan berbudaya.',
            'mission' => '1. Olah tubuh dan vokal. 2. Pementasan tahunan.',
            'room_location' => 'Gedung PKM Lt. 1',
            'email' => 'teater28@unsil.ac.id',
            'status' => Ukm::STATUS_APPROVED_BY_LECTURER,
            'submission_notes' => 'Mohon izin telaah berkas pengesahan kepengurusan periode baru.',
            'lecturer_notes' => 'Telah diperiksa berkas AD/ART dan kepengurusan, direkomendasikan untuk divalidasi.',
            'submitted_at' => now()->subDays(2),
            'reviewed_by_lecturer_at' => now()->subDay(),
        ]);

        // Attach multi-advisors
        $this->ukm->advisors()->attach([$this->dosen1->id, $this->dosen2->id]);
    }

    /**
     * Test admin can view detail with legal documents, multi-advisors, and checklist.
     */
    public function test_admin_can_view_submission_detail_with_legal_documents_and_multi_advisors(): void
    {
        Storage::fake('public');

        // Create sample legal documents
        $skDoc = UkmDocument::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'title' => 'SK Kepengurusan Periode 2025/2026',
            'category' => UkmDocument::CATEGORY_SK_KEPENGURUSAN,
            'file_path' => 'documents/sk_kepengurusan.pdf',
            'file_name' => 'sk_kepengurusan_2025.pdf',
            'file_size' => 1024 * 500, // 500 KB
            'file_type' => 'pdf',
        ]);

        $adArtDoc = UkmDocument::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'title' => 'AD/ART Teater 28 Hasil Mubes V',
            'category' => UkmDocument::CATEGORY_AD_ART,
            'file_path' => 'documents/ad_art.pdf',
            'file_name' => 'ad_art_teater28.pdf',
            'file_size' => 1024 * 350,
            'file_type' => 'pdf',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.submissions.show', $this->ukm->id));

        $response->assertStatus(200);
        $response->assertSee('UKM Teater &amp; Sastra Panggung 28', false);
        $response->assertSee('Dr. Ir. Budi Santoso, M.Kom.');
        $response->assertSee('Dra. Hj. Siti Rahma, M.Pd.');
        $response->assertSee('Pembina 1 (Utama)');
        $response->assertSee('Dewi Lestari');

        // Check Stepper Stages
        $response->assertSee('Pengajuan Berkas Legalitas');
        $response->assertSee('Telaah & Rekomendasi Pembina');
        $response->assertSee('Verifikasi Kemahasiswaan');
        $response->assertSee('Pengesahan & Publikasi');

        // Check Legal Documents Section
        $response->assertSee('Berkas Legalitas & Kelengkapan Dokumen Ormawa');
        $response->assertSee('SK Kepengurusan Organisasi');
        $response->assertSee('SK Kepengurusan Periode 2025/2026');
        $response->assertSee('AD / ART Organisasi');
        $response->assertSee('AD/ART Teater 28 Hasil Mubes V');
        $response->assertSee('Program Kerja & Kalender Kegiatan');
        $response->assertSee('Lembar Rekomendasi & Kesediaan Pembina');

        // Check Administrative Feasibility Checklist
        $response->assertSee('Checklist Kelayakan Administratif Ormawa');
        $response->assertSee('1. SK Kepengurusan & Masa Berlaku Sah');
        $response->assertSee('2. AD / ART Ormawa Selaras Statuta');
        $response->assertSee('3. Kesediaan Dosen Pembimbing Terpenuhi');
        $response->assertSee('4. Struktur Pengurus Inti (KSB) Lengkap');
        $response->assertSee('5. Kalender Program Kerja (Proker) Terjadwal');
        $response->assertSee('6. Sekretariat PKM & Kontak Resmi Jelas');
    }

    /**
     * Test admin can validate & publish submission and send notifications to leader & all advisors.
     */
    public function test_admin_can_publish_submission_and_notifies_leader_and_all_advisors(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.submissions.publish', $this->ukm->id), [
            'notes' => 'Dokumen legalitas SK dan AD/ART telah diverifikasi lengkap dan sah.',
        ]);

        $response->assertRedirect(route('admin.submissions.index'));
        $response->assertSessionHas('success');

        $this->ukm->refresh();
        $this->assertEquals(Ukm::STATUS_PUBLISHED, $this->ukm->status);
        $this->assertNotNull($this->ukm->published_at);
        $this->assertStringContainsString('diverifikasi lengkap', $this->ukm->admin_notes);

        // Check Approval Log
        $this->assertDatabaseHas('approval_logs', [
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->admin->id,
            'action' => 'admin_publish',
            'to_status' => Ukm::STATUS_PUBLISHED,
        ]);

        // Check notifications sent to leader and both advisors
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->leader->id,
            'type' => 'approval',
        ]);

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->dosen1->id,
            'type' => 'approval',
        ]);

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->dosen2->id,
            'type' => 'approval',
        ]);
    }

    /**
     * Test admin can reject and return submission for revision with notes.
     */
    public function test_admin_can_reject_submission_for_revision(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.submissions.reject', $this->ukm->id), [
            'notes' => 'Mohon lampirkan AD/ART versi terbaru hasil Mubes V dengan cap ormawa.',
        ]);

        $response->assertRedirect(route('admin.submissions.index'));
        $response->assertSessionHas('warning');

        $this->ukm->refresh();
        $this->assertEquals(Ukm::STATUS_REVISION_REQUIRED, $this->ukm->status);
        $this->assertEquals('Mohon lampirkan AD/ART versi terbaru hasil Mubes V dengan cap ormawa.', $this->ukm->admin_notes);

        $this->assertDatabaseHas('approval_logs', [
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->admin->id,
            'action' => 'admin_reject',
            'to_status' => Ukm::STATUS_REVISION_REQUIRED,
        ]);

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->leader->id,
            'type' => 'revision',
        ]);
    }

    /**
     * Test authenticated users can download uploaded legal documents.
     */
    public function test_authenticated_users_can_download_legal_documents(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('ad_art_resmi.pdf', 500, 'application/pdf');
        $path = $file->store('ukm_documents/'.$this->ukm->slug, 'public');

        $doc = UkmDocument::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'title' => 'AD/ART Teater 28 Resmi',
            'category' => UkmDocument::CATEGORY_AD_ART,
            'file_path' => $path,
            'file_name' => 'ad_art_resmi.pdf',
            'file_size' => 500 * 1024,
            'file_type' => 'pdf',
        ]);

        // 1. Admin can download
        $responseAdmin = $this->actingAs($this->admin)->get(route('documents.download', $doc->id));
        $responseAdmin->assertStatus(200);

        // 2. Dosen can download
        $responseDosen = $this->actingAs($this->dosen1)->get(route('documents.download', $doc->id));
        $responseDosen->assertStatus(200);

        // 3. Mahasiswa can download
        $responseMhs = $this->actingAs($this->leader)->get(route('documents.download', $doc->id));
        $responseMhs->assertStatus(200);

        // 4. Missing physical file returns back with flash error instead of 500 crash
        $missingDoc = UkmDocument::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'title' => 'Berkas Hilang',
            'category' => UkmDocument::CATEGORY_LAINNYA,
            'file_path' => 'documents/missing_file.pdf',
            'file_name' => 'missing_file.pdf',
        ]);

        $responseMissing = $this->actingAs($this->admin)->get(route('documents.download', $missingDoc->id));
        $responseMissing->assertRedirect();
        $responseMissing->assertSessionHas('error');
    }

    /**
     * Test unauthenticated guests are redirected to login when attempting to download.
     */
    public function test_unauthenticated_guests_cannot_download_documents(): void
    {
        $doc = UkmDocument::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'title' => 'Dokumen Rahasia',
            'category' => UkmDocument::CATEGORY_SK_KEPENGURUSAN,
            'file_path' => 'documents/test.pdf',
            'file_name' => 'test.pdf',
        ]);

        $this->get(route('documents.download', $doc->id))->assertRedirect(route('login'));
    }
}
