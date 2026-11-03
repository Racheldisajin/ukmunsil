<?php

namespace Tests\Feature;

use App\Models\ActivityPermit;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ActivityPermitWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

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
            'name' => 'Kesenian & Budaya',
            'slug' => 'kesenian-budaya',
        ]);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'name' => 'Staf Kemahasiswaan',
            'email' => 'admin.kemahasiswaan@unsil.ac.id',
        ]);

        $this->student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Ketua Teater 28',
            'email' => 'ketua.teater@unsil.ac.id',
            'phone' => '081234567890',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Teater 28',
            'slug' => 'ukm-teater-28',
            'category_id' => $category->id,
            'leader_id' => $this->student->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);
    }

    /**
     * Test public SIK verification page is accessible.
     */
    public function test_public_sik_verification_page_is_accessible(): void
    {
        $response = $this->get(route('sik.verify'));
        $response->assertStatus(200);
        $response->assertSee('Verifikasi Surat Izin Kegiatan (SIK)');
    }

    /**
     * Test student can view SIK list and create form.
     */
    public function test_student_can_view_sik_list_and_create_form(): void
    {
        $this->actingAs($this->student);

        $indexResponse = $this->get(route('mahasiswa.permits.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Surat Izin Kegiatan (SIK)');

        $createResponse = $this->get(route('mahasiswa.permits.create'));
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Formulir Pengajuan Surat Izin Kegiatan');
    }

    /**
     * Test student can submit internal SIK request.
     */
    public function test_student_can_submit_internal_sik_request(): void
    {
        $this->actingAs($this->student);

        $proposal = UploadedFile::fake()->create('proposal_pentas.pdf', 500, 'application/pdf');
        $coverLetter = UploadedFile::fake()->create('surat_pengantar.pdf', 300, 'application/pdf');

        $data = [
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Pementasan Teater Tahunan 2026',
            'description' => 'Pementasan drama musikal tahunan untuk mahasiswa baru.',
            'location' => 'Gedung Kesenian Kampus Unsil',
            'start_date' => now()->addDays(14)->toDateString(),
            'end_date' => now()->addDays(15)->toDateString(),
            'start_time' => '13:00',
            'end_time' => '21:00',
            'participant_count' => 250,
            'target_audience' => 'Mahasiswa Universitas Siliwangi & Umum',
            'person_in_charge_name' => 'Budi Santoso',
            'person_in_charge_nim' => '227006001',
            'person_in_charge_phone' => '081234567899',
            'proposal_file' => $proposal,
            'cover_letter_file' => $coverLetter,
        ];

        $response = $this->post(route('mahasiswa.permits.store'), $data);
        $permit = ActivityPermit::where('title', 'Pementasan Teater Tahunan 2026')->first();
        $this->assertNotNull($permit);
        $response->assertRedirect(route('mahasiswa.permits.show', $permit->id));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('activity_permits', [
            'ukm_id' => $this->ukm->id,
            'title' => 'Pementasan Teater Tahunan 2026',
            'type' => ActivityPermit::TYPE_INTERNAL,
            'status' => ActivityPermit::STATUS_PENDING,
            'person_in_charge_name' => 'Budi Santoso',
        ]);
    }

    /**
     * Test student can submit external SIK request with external invitation.
     */
    public function test_student_can_submit_external_sik_request(): void
    {
        $this->actingAs($this->student);

        $proposal = UploadedFile::fake()->create('proposal_festival_nasional.pdf', 600, 'application/pdf');
        $invitation = UploadedFile::fake()->create('undangan_panitia_bandung.pdf', 400, 'application/pdf');

        $data = [
            'type' => ActivityPermit::TYPE_EXTERNAL,
            'title' => 'Delegasi Festival Teater Mahasiswa Nasional',
            'description' => 'Pengiriman kontingen delegasi teater ke Festival Nasional di Bandung.',
            'location' => 'Gedung Sunan Ambu ISBI Bandung',
            'start_date' => now()->addDays(20)->toDateString(),
            'end_date' => now()->addDays(23)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '22:00',
            'participant_count' => 18,
            'target_audience' => 'Delegasi Mahasiswa Unsil',
            'person_in_charge_name' => 'Siti Rahma',
            'person_in_charge_nim' => '227006015',
            'person_in_charge_phone' => '081298765432',
            'proposal_file' => $proposal,
            'external_invitation_file' => $invitation,
        ];

        $response = $this->post(route('mahasiswa.permits.store'), $data);
        $permit = ActivityPermit::where('title', 'Delegasi Festival Teater Mahasiswa Nasional')->first();
        $this->assertNotNull($permit);
        $response->assertRedirect(route('mahasiswa.permits.show', $permit->id));

        $this->assertDatabaseHas('activity_permits', [
            'ukm_id' => $this->ukm->id,
            'title' => 'Delegasi Festival Teater Mahasiswa Nasional',
            'type' => ActivityPermit::TYPE_EXTERNAL,
            'status' => ActivityPermit::STATUS_PENDING,
        ]);
    }

    /**
     * Test student can cancel pending SIK.
     */
    public function test_student_can_cancel_pending_sik(): void
    {
        $this->actingAs($this->student);

        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Latihan Gabungan',
            'location' => 'Aula PKM',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'start_time' => '09:00',
            'participant_count' => 30,
            'person_in_charge_name' => 'Ketua Pelaksana',
            'person_in_charge_phone' => '08111222333',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $response = $this->post(route('mahasiswa.permits.cancel', $permit->id));
        $response->assertRedirect(route('mahasiswa.permits.index'));

        $this->assertDatabaseHas('activity_permits', [
            'id' => $permit->id,
            'status' => ActivityPermit::STATUS_CANCELLED,
        ]);
    }

    /**
     * Test admin can view SIK management queue and details.
     */
    public function test_admin_can_view_sik_queue_and_details(): void
    {
        $this->actingAs($this->admin);

        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Workshop Penulisan Naskah Drama',
            'location' => 'Ruang Teater PKM',
            'start_date' => now()->addDays(7)->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'start_time' => '10:00',
            'participant_count' => 50,
            'person_in_charge_name' => 'Ketua Divisi Litbang',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $queueResponse = $this->get(route('admin.permits.index'));
        $queueResponse->assertStatus(200);
        $queueResponse->assertSee('Workshop Penulisan Naskah Drama');

        $detailResponse = $this->get(route('admin.permits.show', $permit->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Tinjauan Permohonan Izin Kegiatan (SIK)');
    }

    /**
     * Test admin can approve SIK, issue permit number, and view printable slip.
     */
    public function test_admin_can_approve_sik_and_print_official_permit(): void
    {
        $this->actingAs($this->admin);

        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Festival Teater Mahasiswa',
            'location' => 'Gedung Kesenian Kampus',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'start_time' => '08:00',
            'participant_count' => 100,
            'person_in_charge_name' => 'Budi Santoso',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $approveResponse = $this->post(route('admin.permits.approve', $permit->id), [
            'custom_permit_number' => 'SIK/KM-UNSIL/2026/XI/007',
            'notes' => 'Disetujui untuk dilaksanakan dengan tetap mematuhi tata tertib kampus.',
        ]);

        $approveResponse->assertRedirect();
        $approveResponse->assertSessionHas('success');

        $this->assertDatabaseHas('activity_permits', [
            'id' => $permit->id,
            'permit_number' => 'SIK/KM-UNSIL/2026/XI/007',
            'status' => ActivityPermit::STATUS_APPROVED,
            'reviewed_by' => $this->admin->id,
        ]);

        // Test admin can view printable SIK sheet
        $printResponse = $this->get(route('admin.permits.print', $permit->id));
        $printResponse->assertStatus(200);
        $printResponse->assertSee('SIK/KM-UNSIL/2026/XI/007');
        $printResponse->assertSee('Surat Izin Kegiatan');

        // Test student can view printable SIK sheet
        $this->actingAs($this->student);
        $studentPrintResponse = $this->get(route('mahasiswa.permits.print', $permit->id));
        $studentPrintResponse->assertStatus(200);
        $studentPrintResponse->assertSee('SIK/KM-UNSIL/2026/XI/007');

        // Test public verification portal verifies this approved permit
        $verifyResponse = $this->get(route('sik.verify', ['q' => 'SIK/KM-UNSIL/2026/XI/007']));
        $verifyResponse->assertStatus(200);
        $verifyResponse->assertSee('Dokumen Terverifikasi');
        $verifyResponse->assertSee('Festival Teater Mahasiswa');
    }

    /**
     * Test admin can reject SIK with revision notes.
     */
    public function test_admin_can_reject_sik_with_notes(): void
    {
        $this->actingAs($this->admin);

        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_EXTERNAL,
            'title' => 'Studi Banding Luar Kota',
            'location' => 'Universitas Indonesia Depok',
            'start_date' => now()->addDays(12)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'start_time' => '07:00',
            'participant_count' => 20,
            'person_in_charge_name' => 'Budi Santoso',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $rejectResponse = $this->post(route('admin.permits.reject', $permit->id), [
            'notes' => 'Harap lampirkan surat konfirmasi resmi penerimaan kunjungan dari kampus tujuan.',
        ]);

        $rejectResponse->assertRedirect();
        $rejectResponse->assertSessionHas('success');

        $this->assertDatabaseHas('activity_permits', [
            'id' => $permit->id,
            'status' => ActivityPermit::STATUS_REJECTED,
            'admin_notes' => 'Harap lampirkan surat konfirmasi resmi penerimaan kunjungan dari kampus tujuan.',
        ]);
    }

    /**
     * Test admin can mark approved SIK as completed.
     */
    public function test_admin_can_complete_sik(): void
    {
        $this->actingAs($this->admin);

        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Latihan Rutin',
            'location' => 'PKM',
            'start_date' => now()->subDay()->toDateString(),
            'end_date' => now()->subDay()->toDateString(),
            'start_time' => '15:00',
            'participant_count' => 15,
            'person_in_charge_name' => 'Budi',
            'person_in_charge_phone' => '081234567890',
            'permit_number' => 'SIK/KM-UNSIL/2026/XI/008',
            'status' => ActivityPermit::STATUS_APPROVED,
        ]);

        $response = $this->post(route('admin.permits.complete', $permit->id));
        $response->assertRedirect();

        $this->assertDatabaseHas('activity_permits', [
            'id' => $permit->id,
            'status' => ActivityPermit::STATUS_COMPLETED,
        ]);
    }

    /**
     * Test admin and operator can manually input SIK for non-UKM organization.
     */
    public function test_admin_and_operator_can_manually_input_sik_for_non_ukm_organization(): void
    {
        $this->actingAs($this->admin);

        // 1. Form create is accessible
        $resCreate = $this->get(route('admin.permits.create'));
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Input &amp; Pendaftaran Surat Izin Kegiatan (SIK) Manual', false);

        // 2. Submit manual non-UKM SIK with direct approve
        $data = [
            'organizer_type' => 'non_ukm',
            'organizer_name' => 'Himpunan Mahasiswa Informatika (HIMA-IF)',
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Informatics Expo & Hackathon 2026',
            'location' => 'Auditorium Utama & Laboratorium Komputer',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(7)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'participant_count' => 300,
            'target_audience' => 'Mahasiswa & Pelajar Se-Priangan Timur',
            'person_in_charge_name' => 'Rizky Pratama',
            'person_in_charge_nim' => '227006099',
            'person_in_charge_phone' => '082123456789',
            'direct_approve' => '1',
            'admin_notes' => 'Disetujui untuk penggunaan auditorium lantai 1 dan 2.',
        ];

        $response = $this->post(route('admin.permits.store'), $data);

        $permit = ActivityPermit::where('title', 'Informatics Expo & Hackathon 2026')->first();
        $this->assertNotNull($permit);
        $this->assertNull($permit->ukm_id);
        $this->assertEquals('Himpunan Mahasiswa Informatika (HIMA-IF)', $permit->organizer_name);
        $this->assertEquals('Himpunan Mahasiswa Informatika (HIMA-IF)', $permit->organizer_display);
        $this->assertEquals(ActivityPermit::STATUS_APPROVED, $permit->status);
        $this->assertNotNull($permit->permit_number);

        $response->assertRedirect(route('admin.permits.show', $permit->id));
        $response->assertSessionHas('success');

        // 3. Print view renders manual organizer name
        $printRes = $this->get(route('admin.permits.print', $permit->id));
        $printRes->assertStatus(200);
        $printRes->assertSee('Himpunan Mahasiswa Informatika (HIMA-IF)');
    }

    /**
     * Test student can manually submit SIK for non-UKM committee.
     */
    public function test_student_can_manually_submit_sik_for_non_ukm_committee(): void
    {
        $independentStudent = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Fajar Nugraha',
        ]);

        $this->actingAs($independentStudent);

        $data = [
            'organizer_type' => 'non_ukm',
            'organizer_name' => 'Panitia Dies Natalis FKIP 2026',
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Gebyar Dies Natalis FKIP',
            'location' => 'Gedung Kesenian Unsil',
            'start_date' => now()->addDays(12)->toDateString(),
            'end_date' => now()->addDays(13)->toDateString(),
            'participant_count' => 500,
            'person_in_charge_name' => 'Fajar Nugraha',
            'person_in_charge_phone' => '085712345678',
        ];

        $response = $this->post(route('mahasiswa.permits.store'), $data);

        $permit = ActivityPermit::where('title', 'Gebyar Dies Natalis FKIP')->first();
        $this->assertNotNull($permit);
        $this->assertNull($permit->ukm_id);
        $this->assertEquals('Panitia Dies Natalis FKIP 2026', $permit->organizer_display);
        $this->assertEquals(ActivityPermit::STATUS_PENDING, $permit->status);

        $response->assertRedirect(route('mahasiswa.permits.show', $permit->id));
    }

    /**
     * Test warek cannot create manual SIK due to read-only rule.
     */
    public function test_warek_cannot_create_manual_sik_due_to_read_only_rule(): void
    {
        $warek = User::factory()->create([
            'role' => User::ROLE_WR3,
            'name' => 'Prof. Dr. Wakil Rektor 3',
        ]);

        $response = $this->actingAs($warek)->get(route('admin.permits.create'));
        $response->assertRedirect(route('admin.permits.index'));
        $response->assertSessionHas('error');
    }
}
