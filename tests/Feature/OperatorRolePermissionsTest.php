<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityPermit;
use App\Models\ActivityPhoto;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\FundingReceipt;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OperatorRolePermissionsTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $operator;

    private Ukm $ukm;

    private Period $period;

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

        $category = Category::create([
            'name' => 'Teknologi & Sains',
            'slug' => 'teknologi-sains',
        ]);

        $this->superAdmin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'name' => 'Super Administrator',
            'email' => 'admin@unsil.ac.id',
        ]);

        $this->operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'name' => 'Staf Operator Kemahasiswaan',
            'email' => 'operator@unsil.ac.id',
        ]);

        $leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Ketua Robotik',
            'email' => 'ketua.robotik@unsil.ac.id',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Robotik & Otomasi',
            'slug' => 'ukm-robotik-otomasi',
            'category_id' => $category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Test Operator cannot access user management (routes are strictly protected).
     */
    public function test_operator_cannot_access_or_mutate_user_management(): void
    {
        $this->actingAs($this->operator);

        // Accessing user list should be redirected with error
        $response = $this->get(route('admin.users.index'));
        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('error');

        // Trying to create user directly should be forbidden
        $storeResponse = $this->post(route('admin.users.store'), [
            'name' => 'New User by Operator',
            'email' => 'illegal@unsil.ac.id',
            'password' => 'secret123',
            'role' => User::ROLE_MAHASISWA,
        ]);
        $this->assertContains($storeResponse->status(), [302, 403]);
        $this->assertDatabaseMissing('users', ['email' => 'illegal@unsil.ac.id']);
    }

    /**
     * Test Super Admin CAN access user management.
     */
    public function test_super_admin_can_access_user_management(): void
    {
        $this->actingAs($this->superAdmin);

        $response = $this->get(route('admin.users.index'));
        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna');
    }

    /**
     * Test Operator has read-only access to master UKM list, but cannot delete or toggle master status.
     */
    public function test_operator_is_read_only_on_master_ukm_mutations(): void
    {
        $this->actingAs($this->operator);

        // Operator can view UKM list (read-only)
        $listResponse = $this->get(route('admin.ukms.index'));
        $listResponse->assertStatus(200);
        $listResponse->assertSee('UKM Robotik');
        $listResponse->assertSee('Mode Pemantauan UKM (Read-Only)');

        // Operator cannot delete UKM
        $deleteResponse = $this->delete(route('admin.ukms.destroy', $this->ukm->id));
        $deleteResponse->assertRedirect(route('admin.ukms.index'));
        $deleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('ukms', ['id' => $this->ukm->id]);

        // Operator cannot toggle UKM status
        $toggleResponse = $this->patch(route('admin.ukms.toggle-status', $this->ukm->id));
        $toggleResponse->assertRedirect();
        $toggleResponse->assertSessionHas('error');
        $this->assertEquals(Ukm::STATUS_PUBLISHED, $this->ukm->fresh()->status);
    }

    /**
     * Test Operator can perform validation on UKM submissions and SIK permits.
     */
    public function test_operator_can_validate_submissions_and_permits(): void
    {
        $this->actingAs($this->operator);

        // 1. Validation on UKM Submissions
        $pendingUkm = Ukm::create([
            'name' => 'UKM Baru Pengajuan',
            'slug' => 'ukm-baru-pengajuan',
            'category_id' => $this->ukm->category_id,
            'status' => Ukm::STATUS_APPROVED_BY_LECTURER,
        ]);

        $publishResponse = $this->post(route('admin.submissions.publish', $pendingUkm->id), [
            'notes' => 'Dokumen lengkap dan disetujui untuk terbit resmi.',
        ]);
        $publishResponse->assertRedirect();
        $this->assertEquals(Ukm::STATUS_PUBLISHED, $pendingUkm->fresh()->status);

        // 2. Validation on SIK Permits
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->ukm->leader_id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Pameran Robotika Kampus',
            'location' => 'Auditorium Unsil',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'start_time' => '09:00',
            'participant_count' => 120,
            'person_in_charge_name' => 'Budi Santoso',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $approveResponse = $this->post(route('admin.permits.approve', $permit->id), [
            'custom_permit_number' => 'SIK/KM-UNSIL/2026/XI/099',
            'notes' => 'Permohonan SIK divalidasi dan disetujui oleh Operator Kemahasiswaan.',
        ]);
        $approveResponse->assertRedirect();
        $this->assertEquals(ActivityPermit::STATUS_APPROVED, $permit->fresh()->status);
        $this->assertEquals('SIK/KM-UNSIL/2026/XI/099', $permit->fresh()->permit_number);
    }

    /**
     * Test Operator can validate receipts and LPJ in Funding module.
     */
    public function test_operator_can_validate_funding_receipts_and_lpj(): void
    {
        $this->actingAs($this->operator);

        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->ukm->leader_id,
            'title' => 'Kompetisi Robot Line Follower',
            'amount_requested' => 5000000,
            'amount_approved' => 4500000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
        ]);

        $receipt = FundingReceipt::create([
            'funding_proposal_id' => $proposal->id,
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->ukm->leader_id,
            'title' => 'Pembelian modul sensor inframerah',
            'description' => 'Pembelian modul sensor inframerah',
            'amount' => 1200000,
            'receipt_file' => 'receipts/test_receipt.jpg',
            'receipt_date' => now()->toDateString(),
            'status' => FundingReceipt::STATUS_PENDING,
        ]);

        // Operator validates individual receipt
        $receiptVerifyResponse = $this->post(route('admin.funding.receipts.verify', $receipt->id), [
            'status' => FundingReceipt::STATUS_VERIFIED,
            'verification_notes' => 'Kuitansi sah dan sesuai pagu.',
        ]);
        $receiptVerifyResponse->assertRedirect();
        $this->assertEquals(FundingReceipt::STATUS_VERIFIED, $receipt->fresh()->status);

        // Operator validates final LPJ
        $lpjVerifyResponse = $this->post(route('admin.funding.lpj.verify', $proposal->id), [
            'lpj_status' => 'verified',
            'realized_amount' => 4500000,
            'lpj_verification_notes' => 'Seluruh kuitansi valid dan LPJ diterima lengkap.',
        ]);
        $lpjVerifyResponse->assertRedirect();
        $this->assertEquals(FundingProposal::STATUS_COMPLETED, $proposal->fresh()->status);
    }

    /**
     * Test Operator can add and delete digital documents archives (Arsip Ormawa).
     */
    public function test_operator_can_add_and_delete_archive_documents(): void
    {
        $this->actingAs($this->operator);

        // 1. Operator views archive list
        $indexResponse = $this->get(route('admin.documents.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Arsip Dokumen Digital Ormawa');

        // 2. Operator adds (uploads) a new official archive document
        $file = UploadedFile::fake()->create('sk_rektor_penetapan.pdf', 300, 'application/pdf');

        $storeResponse = $this->post(route('admin.documents.store'), [
            'ukm_id' => $this->ukm->id,
            'title' => 'SK Rektor Penetapan Legalitas UKM Robotik',
            'category' => UkmDocument::CATEGORY_SK_KEPENGURUSAN,
            'file' => $file,
            'description' => 'Surat Keputusan Rektor nomor 142/UNSIL/2026.',
        ]);
        $storeResponse->assertRedirect();
        $storeResponse->assertSessionHas('success');

        $document = UkmDocument::where('title', 'SK Rektor Penetapan Legalitas UKM Robotik')->first();
        $this->assertNotNull($document);
        $this->assertEquals($this->ukm->id, $document->ukm_id);

        // 3. Operator downloads the archive document
        $downloadResponse = $this->get(route('admin.documents.download', $document->id));
        $downloadResponse->assertStatus(200);

        // 4. Operator deletes an archive document
        $deleteResponse = $this->delete(route('admin.documents.destroy', $document->id));
        $deleteResponse->assertRedirect();
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('ukm_documents', ['id' => $document->id]);
    }

    /**
     * Test Operator can add and delete activity photo documentation archives.
     */
    public function test_operator_can_add_and_delete_activity_photo_archives(): void
    {
        $this->actingAs($this->operator);

        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'title' => 'Workshop Robotika Cerdas',
            'slug' => 'workshop-robotika-cerdas',
            'event_date' => now()->toDateString(),
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'status' => 'selesai',
        ]);

        // Upload photo archive
        $photoFile = UploadedFile::fake()->image('dokumentasi_workshop.jpg', 600, 400);
        $uploadResponse = $this->post(route('admin.activities.photos.store', $activity->id), [
            'photos' => [$photoFile],
        ]);
        $uploadResponse->assertRedirect();

        $photo = ActivityPhoto::where('activity_id', $activity->id)->first();
        $this->assertNotNull($photo);

        // Delete photo archive
        $deleteResponse = $this->delete(route('admin.activities.photos.destroy', [$activity->id, $photo->id]));
        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('activity_photos', ['id' => $photo->id]);
    }
}
