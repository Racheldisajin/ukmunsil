<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmApplicant;
use App\Models\UkmDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MemberUploadRoleTest extends TestCase
{
    use RefreshDatabase;

    private Period $period;

    private Category $category;

    private User $leader;

    private Ukm $ukm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Seni dan Budaya',
            'slug' => 'seni-dan-budaya',
        ]);

        $this->leader = User::factory()->create([
            'name' => 'Ketua Perwakilan',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101001',
            'email' => 'ketua@unsil.ac.id',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Teater 28',
            'slug' => 'ukm-teater-28',
            'category_id' => $this->category->id,
            'leader_id' => $this->leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Test UKM representative can grant and toggle upload access for an organization member.
     */
    public function test_ukm_representative_can_grant_and_toggle_upload_access_to_a_member(): void
    {
        $student = User::factory()->create([
            'name' => 'Budi Anggota',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101005',
            'email' => 'budi@unsil.ac.id',
        ]);

        $member = OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'name' => 'Budi Anggota',
            'nim' => '220101005',
            'email' => 'budi@unsil.ac.id',
            'position' => 'Koordinator Publikasi & Dokumentasi',
            'department_division' => 'Divisi Kominfo',
            'level' => 2,
            'can_upload' => false,
            'user_id' => null,
        ]);

        // 1. Leader toggles upload access ON
        $response = $this->actingAs($this->leader)
            ->patch(route('mahasiswa.structure.toggle-upload', $member));

        $response->assertSessionHas('success');
        $member->refresh();

        $this->assertTrue($member->can_upload);
        $this->assertEquals($student->id, $member->user_id);

        // 2. Leader toggles upload access OFF
        $response = $this->actingAs($this->leader)
            ->patch(route('mahasiswa.structure.toggle-upload', $member));

        $response->assertSessionHas('success');
        $member->refresh();

        $this->assertFalse($member->can_upload);
    }

    /**
     * Test UKM representative can assign upload role with notes via edit form.
     */
    public function test_ukm_representative_can_assign_upload_role_with_notes_via_form(): void
    {
        $student = User::factory()->create([
            'name' => 'Citra Humas',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101010',
            'email' => 'citra@unsil.ac.id',
        ]);

        $member = OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'name' => 'Citra Humas',
            'nim' => '220101010',
            'email' => 'citra@unsil.ac.id',
            'position' => 'Staff Humas & Arsip',
            'department_division' => 'Divisi Humas',
            'level' => 3,
            'can_upload' => false,
        ]);

        $response = $this->actingAs($this->leader)
            ->put(route('mahasiswa.structure.update', $member), [
                'period_id' => $this->period->id,
                'name' => 'Citra Humas',
                'nim' => '220101010',
                'position' => 'Staff Humas & Arsip',
                'department_division' => 'Divisi Humas',
                'level' => 3,
                'can_upload' => '1',
                'upload_role_notes' => 'Diberikan mandat pengunggahan arsip SK & sertifikat kegiatan',
                'email' => 'citra@unsil.ac.id',
            ]);

        $response->assertSessionHas('success');
        $member->refresh();

        $this->assertTrue($member->can_upload);
        $this->assertEquals('Diberikan mandat pengunggahan arsip SK & sertifikat kegiatan', $member->upload_role_notes);
        $this->assertEquals($student->id, $member->user_id);
    }

    /**
     * Test delegated member with upload role can access dashboard and upload documents.
     */
    public function test_delegated_member_with_upload_role_can_access_dashboard_and_upload_documents(): void
    {
        Storage::fake('public');

        $student = User::factory()->create([
            'name' => 'Dewi Arsiparis',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101020',
            'email' => 'dewi@unsil.ac.id',
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $student->id,
            'name' => 'Dewi Arsiparis',
            'nim' => '220101020',
            'position' => 'Sekretaris II',
            'department_division' => 'BPH',
            'level' => 2,
            'can_upload' => true,
            'upload_role_notes' => 'Akses unggah SK dan LPJ',
        ]);

        // 1. Can view dashboard with delegated role notice
        $this->actingAs($student)
            ->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('UKM Teater 28')
            ->assertSee('Mandat Pengelolaan Berkas & Kegiatan', false)
            ->assertSee('Akses unggah SK dan LPJ')
            ->assertDontSee('Ajukan ke Dosen Pembimbing');

        // 2. Can view documents page
        $this->actingAs($student)
            ->get(route('mahasiswa.documents.index'))
            ->assertStatus(200)
            ->assertSee('Dokumen Resmi UKM')
            ->assertSee('Upload Dokumen');

        // 3. Can upload official document
        $file = UploadedFile::fake()->create('sk_kepengurusan.pdf', 500, 'application/pdf');

        $uploadResponse = $this->actingAs($student)
            ->post(route('mahasiswa.documents.store'), [
                'title' => 'SK Kepengurusan UKM 2025/2026',
                'category' => UkmDocument::CATEGORY_SK_STRUKTUR,
                'description' => 'SK kepengurusan lengkap ditandatangani rektorat.',
                'file' => $file,
            ]);

        $uploadResponse->assertSessionHas('success');

        $this->assertDatabaseHas('ukm_documents', [
            'ukm_id' => $this->ukm->id,
            'user_id' => $student->id,
            'title' => 'SK Kepengurusan UKM 2025/2026',
            'category' => UkmDocument::CATEGORY_SK_STRUKTUR,
        ]);
    }

    /**
     * Test delegated member with upload role can create activities.
     */
    public function test_delegated_member_with_upload_role_can_create_activity(): void
    {
        Storage::fake('public');

        $student = User::factory()->create([
            'name' => 'Eko Acara',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101030',
            'email' => 'eko@unsil.ac.id',
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $student->id,
            'name' => 'Eko Acara',
            'nim' => '220101030',
            'position' => 'Sie Acara',
            'department_division' => 'Divisi Operasional',
            'level' => 3,
            'can_upload' => true,
        ]);

        // 1. Can view activities page
        $this->actingAs($student)
            ->get(route('mahasiswa.activities.index'))
            ->assertStatus(200)
            ->assertSee('Program Kerja & Kegiatan');

        // 2. Can create activity
        $image = UploadedFile::fake()->image('poster_teater.jpg');

        $response = $this->actingAs($student)
            ->post(route('mahasiswa.activities.store'), [
                'title' => 'Pementasan Akbar Teater 2026',
                'period_id' => $this->period->id,
                'description' => 'Pementasan lakon tahunan di Gedung Kesenian.',
                'impact_categories' => ['sosial'],
                'impact_description' => 'Apresiasi seni peran untuk mahasiswa dan masyarakat Tasikmalaya.',
                'location' => 'Gedung Kesenian Tasikmalaya',
                'event_date' => '2026-05-15',
                'status' => 'upcoming',
                'image' => $image,
            ]);

        $response->assertRedirect(route('mahasiswa.activities.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('activities', [
            'ukm_id' => $this->ukm->id,
            'title' => 'Pementasan Akbar Teater 2026',
            'location' => 'Gedung Kesenian Tasikmalaya',
        ]);
    }

    /**
     * Test delegated member is strictly denied from representative-only features.
     */
    public function test_delegated_member_is_denied_from_representative_only_features(): void
    {
        $student = User::factory()->create([
            'name' => 'Fajar Anggota',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101040',
            'email' => 'fajar@unsil.ac.id',
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $student->id,
            'name' => 'Fajar Anggota',
            'nim' => '220101040',
            'position' => 'Staff Dokumentasi',
            'department_division' => 'Divisi Kominfo',
            'level' => 3,
            'can_upload' => true,
        ]);

        // 1. Denied from structure management
        $this->actingAs($student)
            ->get(route('mahasiswa.structure.index'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');

        // 2. Denied from profile edit
        $this->actingAs($student)
            ->get(route('mahasiswa.profile.edit'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');

        // 3. Denied from submitting UKM to lecturer
        $this->actingAs($student)
            ->post(route('mahasiswa.submit'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');
    }

    /**
     * Test student without upload role cannot access upload features.
     */
    public function test_student_without_upload_role_cannot_access_upload_features(): void
    {
        $unauthorizedStudent = User::factory()->create([
            'name' => 'Gita Umum',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101099',
            'email' => 'gita@unsil.ac.id',
        ]);

        // 1. Denied from documents index
        $this->actingAs($unauthorizedStudent)
            ->get(route('mahasiswa.documents.index'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');

        // 2. Denied from activities index
        $this->actingAs($unauthorizedStudent)
            ->get(route('mahasiswa.activities.index'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');

        // 3. Denied from toggling structure permissions
        $member = OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'name' => 'Hadi Anggota',
            'position' => 'Anggota Biasa',
            'department_division' => 'Divisi Seni',
            'level' => 3,
            'can_upload' => false,
        ]);

        $this->actingAs($unauthorizedStudent)
            ->patch(route('mahasiswa.structure.toggle-upload', $member))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');
    }

    /**
     * Test representative can toggle modular permissions individually.
     */
    public function test_representative_can_toggle_modular_permissions_individually(): void
    {
        $student = User::factory()->create([
            'name' => 'Ika Pengurus',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101055',
            'email' => 'ika@unsil.ac.id',
        ]);

        $member = OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $student->id,
            'name' => 'Ika Pengurus',
            'nim' => '220101055',
            'position' => 'Koordinator Divisi',
            'department_division' => 'Divisi Publikasi',
            'level' => 3,
            'can_upload_activity' => false,
            'can_upload_document' => false,
        ]);

        // Toggle activity permission ON
        $this->actingAs($this->leader)
            ->patch(route('mahasiswa.structure.toggle-upload', [$member, 'permission' => 'activity']))
            ->assertSessionHas('success');

        $member->refresh();
        $this->assertTrue($member->can_upload_activity);
        $this->assertFalse($member->can_upload_document);

        // Toggle document permission ON
        $this->actingAs($this->leader)
            ->patch(route('mahasiswa.structure.toggle-upload', [$member, 'permission' => 'document']))
            ->assertSessionHas('success');

        $member->refresh();
        $this->assertTrue($member->can_upload_activity);
        $this->assertTrue($member->can_upload_document);
    }

    /**
     * Test member with only activity upload permission can manage activities but cannot upload documents.
     */
    public function test_member_with_only_activity_permission_cannot_upload_documents(): void
    {
        Storage::fake('public');

        $student = User::factory()->create([
            'name' => 'Joko Acara',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101060',
            'email' => 'joko@unsil.ac.id',
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $student->id,
            'name' => 'Joko Acara',
            'nim' => '220101060',
            'position' => 'Sie Acara',
            'department_division' => 'Divisi Operasional',
            'level' => 3,
            'can_upload_activity' => true,
            'can_upload_document' => false,
        ]);

        // 1. Can view and create activity
        $this->actingAs($student)
            ->get(route('mahasiswa.activities.index'))
            ->assertStatus(200);

        $image = UploadedFile::fake()->image('poster.jpg');
        $this->actingAs($student)
            ->post(route('mahasiswa.activities.store'), [
                'title' => 'Lomba Teater Mahasiswa',
                'period_id' => $this->period->id,
                'event_date' => '2026-06-01',
                'status' => 'upcoming',
                'impact_categories' => ['sosial'],
                'impact_description' => 'Pengembangan kreativitas seni mahasiswa.',
                'image' => $image,
            ])
            ->assertRedirect(route('mahasiswa.activities.index'))
            ->assertSessionHas('success');

        // 2. Can view documents page in read-only mode
        $this->actingAs($student)
            ->get(route('mahasiswa.documents.index'))
            ->assertStatus(200)
            ->assertSee('Mode Baca & Unduh', false);

        // 3. Storing a document is strictly 403 Forbidden
        $file = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
        $this->actingAs($student)
            ->post(route('mahasiswa.documents.store'), [
                'title' => 'Dokumen Ilegal',
                'category' => UkmDocument::CATEGORY_SK_STRUKTUR,
                'file' => $file,
            ])
            ->assertStatus(403);
    }

    /**
     * Test member with only document upload permission can upload documents but cannot create activities.
     */
    public function test_member_with_only_document_permission_cannot_create_activities(): void
    {
        Storage::fake('public');

        $student = User::factory()->create([
            'name' => 'Kiki Sekretaris',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101070',
            'email' => 'kiki@unsil.ac.id',
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $student->id,
            'name' => 'Kiki Sekretaris',
            'nim' => '220101070',
            'position' => 'Staff Kesekretariatan',
            'department_division' => 'BPH',
            'level' => 3,
            'can_upload_activity' => false,
            'can_upload_document' => true,
        ]);

        // 1. Can view and upload document
        $file = UploadedFile::fake()->create('laporan.pdf', 100, 'application/pdf');
        $this->actingAs($student)
            ->post(route('mahasiswa.documents.store'), [
                'title' => 'Laporan Pertanggungjawaban Bulanan',
                'category' => UkmDocument::CATEGORY_LAPORAN_KEGIATAN,
                'file' => $file,
            ])
            ->assertSessionHas('success');

        // 2. Can view activities page in read-only mode
        $this->actingAs($student)
            ->get(route('mahasiswa.activities.index'))
            ->assertStatus(200)
            ->assertSee('Mode Baca (Akses Terbatas)');

        // 3. Storing an activity is strictly 403 Forbidden
        $this->actingAs($student)
            ->post(route('mahasiswa.activities.store'), [
                'title' => 'Kegiatan Tanpa Izin',
                'status' => 'upcoming',
            ])
            ->assertStatus(403);
    }

    /**
     * Test registered ordinary member can access dashboard but cannot upload anything.
     */
    public function test_registered_ordinary_member_can_access_dashboard(): void
    {
        $student = User::factory()->create([
            'name' => 'Larasati Anggota',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101080',
            'email' => 'larasati@unsil.ac.id',
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $student->id,
            'name' => 'Larasati Anggota',
            'nim' => '220101080',
            'position' => 'Anggota Aktif',
            'department_division' => 'Divisi Musik',
            'level' => 4,
            'can_upload_activity' => false,
            'can_upload_document' => false,
        ]);

        // 1. Can access dashboard as registered member
        $this->actingAs($student)
            ->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('UKM Teater 28')
            ->assertSee('Pengurus Terdaftar (Akses Baca)')
            ->assertSee('Anggota Aktif');

        // 2. Can access activities page in read-only mode
        $this->actingAs($student)
            ->get(route('mahasiswa.activities.index'))
            ->assertStatus(200)
            ->assertSee('Mode Baca (Akses Terbatas)');

        // 3. Can access documents page in read-only mode
        $this->actingAs($student)
            ->get(route('mahasiswa.documents.index'))
            ->assertStatus(200)
            ->assertSee('Mode Baca & Unduh Berkas', false);

        // 4. Denied from structure management
        $this->actingAs($student)
            ->get(route('mahasiswa.structure.index'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');
    }

    /**
     * Test accepted applicant with add_to_structure links user account.
     */
    public function test_applicant_accepted_with_add_to_structure_links_matching_user(): void
    {
        $student = User::factory()->create([
            'name' => 'Dimas Calon',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101099',
            'email' => 'dimas@unsil.ac.id',
        ]);

        $applicant = UkmApplicant::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'name' => 'Dimas Calon',
            'nim' => '220101099',
            'email' => 'dimas@unsil.ac.id',
            'phone' => '081234567890',
            'department' => 'Informatika',
            'semester' => 3,
            'division_preference' => 'Humas',
            'status' => UkmApplicant::STATUS_PENDING,
        ]);

        // Leader accepts applicant into structure
        $response = $this->actingAs($this->leader)
            ->put(route('mahasiswa.applicants.update-status', $applicant), [
                'status' => 'accepted',
                'add_to_structure' => true,
                'position' => 'Staff Humas',
            ]);

        $response->assertSessionHas('success');
        $applicant->refresh();
        $this->assertEquals(UkmApplicant::STATUS_ACCEPTED, $applicant->status);

        $member = OrganizationMember::where('ukm_id', $this->ukm->id)
            ->where('nim', '220101099')
            ->first();

        $this->assertNotNull($member);
        $this->assertEquals($student->id, $member->user_id);
        $this->assertEquals('Staff Humas', $member->position);
        $this->assertFalse($member->can_upload);

        // Student can now access dashboard
        $this->actingAs($student)
            ->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('Staff Humas')
            ->assertSee('Pengurus Terdaftar (Akses Baca)');
    }

    /**
     * Test funding receipt upload permissions (leader & uploader allowed, ordinary member forbidden).
     */
    public function test_funding_receipt_upload_is_restricted_to_authorized_roles(): void
    {
        Storage::fake('public');

        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->leader->id,
            'title' => 'Proposal Pementasan Teater Nasional',
            'description' => 'Kegiatan pementasan seni tahunan.',
            'amount_requested' => 15000000,
            'amount_approved' => 12000000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
        ]);

        $uploaderStudent = User::factory()->create([
            'name' => 'Bendahara Mandat',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101101',
            'email' => 'bendahara@unsil.ac.id',
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $uploaderStudent->id,
            'name' => 'Bendahara Mandat',
            'nim' => '220101101',
            'position' => 'Bendahara Umum',
            'department_division' => 'BPH',
            'level' => 2,
            'can_upload' => true,
            'can_upload_activity' => true,
            'can_upload_document' => true,
        ]);

        $ordinaryMember = User::factory()->create([
            'name' => 'Anggota Biasa',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101102',
            'email' => 'biasa@unsil.ac.id',
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $ordinaryMember->id,
            'name' => 'Anggota Biasa',
            'nim' => '220101102',
            'position' => 'Anggota Divisi Properti',
            'department_division' => 'Properti',
            'level' => 4,
            'can_upload' => false,
            'can_upload_activity' => false,
            'can_upload_document' => false,
        ]);

        $receiptFile = UploadedFile::fake()->create('nota.jpg', 150, 'image/jpeg');

        // 1. Ordinary member is blocked from creating proposal
        $this->actingAs($ordinaryMember)
            ->get(route('mahasiswa.funding.create'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');

        // 2. Ordinary member is blocked from uploading receipts (blocked by middleware)
        $this->actingAs($ordinaryMember)
            ->post(route('mahasiswa.funding.receipts.store', $proposal), [
                'title' => 'Nota Ilegal',
                'amount' => 500000,
                'receipt_date' => now()->toDateString(),
                'receipt_file' => $receiptFile,
            ])
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');

        // 3. Delegated uploader CAN upload receipts
        $this->actingAs($uploaderStudent)
            ->post(route('mahasiswa.funding.receipts.store', $proposal), [
                'title' => 'Sewa Panggung & Perlengkapan',
                'amount' => 3000000,
                'receipt_date' => now()->toDateString(),
                'receipt_file' => $receiptFile,
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('funding_receipts', [
            'funding_proposal_id' => $proposal->id,
            'title' => 'Sewa Panggung & Perlengkapan',
            'amount' => 3000000,
        ]);

        // 4. Leader CAN also upload receipts
        $this->actingAs($this->leader)
            ->post(route('mahasiswa.funding.receipts.store', $proposal), [
                'title' => 'Konsumsi Tim & Artis',
                'amount' => 2000000,
                'receipt_date' => now()->toDateString(),
                'receipt_file' => $receiptFile,
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('funding_receipts', [
            'funding_proposal_id' => $proposal->id,
            'title' => 'Konsumsi Tim & Artis',
            'amount' => 2000000,
        ]);
    }
}
