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
     * Test authenticated student accesses SIK verification within dashboard layout.
     */
    public function test_authenticated_student_accesses_sik_verification_within_dashboard(): void
    {
        $this->actingAs($this->student);

        $response = $this->get(route('sik.verify'));
        $response->assertStatus(200);
        $response->assertSee('Verifikasi Surat Izin Kegiatan (SIK)');
        $response->assertSee('Daftar SIK Saya');
        $response->assertSee('Pengajuan Izin Kegiatan (SIK)');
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
        $resCreate->assertSee('UKM Teater 28');
        $resCreate->assertSee('Pilih UKM Terdaftar (1 UKM)');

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

    /**
     * Test SIK manager can access official letter editor and update draft.
     */
    public function test_sik_manager_can_access_official_letter_editor_and_update_draft(): void
    {
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'period_id' => $this->period->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Gebyar Teater Tahunan 2026',
            'location' => 'Gedung Rektorat Lt. 2',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(11)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'participant_count' => 150,
            'person_in_charge_name' => 'Budi Santoso',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $this->actingAs($this->admin);

        // 1. Can view editor
        $response = $this->get(route('admin.permits.letter.edit', $permit->id));
        $response->assertStatus(200);
        $response->assertSee('Surat Balasan Izin Kegiatan (SIK)');
        $response->assertSee('Nurul Hiron');

        // 2. Can update draft
        $updateData = [
            'letter_number' => '0192/UN58/KM.01.00/2026',
            'letter_date' => now()->toDateString(),
            'letter_attachment' => '-',
            'letter_subject' => 'Izin Kegiatan Gebyar Teater',
            'letter_recipient' => 'Ketua Umum Forum KIP-K di Universitas Siliwangi',
            'reference_letter_number' => '019/B/SPM/RK-UNSIL/IX/2026',
            'letter_schedule_day_date' => 'Sabtu, 28 September 2026',
            'letter_schedule_time' => '08.00 s.d. selesai',
            'letter_schedule_place' => 'Gedung Rektorat Lt. 2 Universitas Siliwangi',
            'letter_conditions' => implode("\n", ActivityPermit::defaultConditions()),
            'signatory_title' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'signatory_name' => 'Nurul Hiron',
            'signatory_nip' => '197508192021211003',
        ];

        $updateResponse = $this->put(route('admin.permits.letter.update', $permit->id), $updateData);
        $updateResponse->assertRedirect();
        $updateResponse->assertSessionHas('success');

        $permit->refresh();
        $this->assertEquals('0192/UN58/KM.01.00/2026', $permit->letter_number);
        $this->assertEquals('Izin Kegiatan Gebyar Teater', $permit->letter_subject);
        $this->assertEquals(ActivityPermit::LETTER_STATUS_DRAFT, $permit->letter_status);
    }

    /**
     * Test SIK manager can send official letter and student can print it.
     */
    public function test_sik_manager_can_send_official_letter_and_student_can_print_it(): void
    {
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'period_id' => $this->period->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Lomba Puisi Nasional',
            'location' => 'Gedung Rektorat Lt. 2',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'participant_count' => 100,
            'person_in_charge_name' => 'Budi Santoso',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $this->actingAs($this->admin);

        $sendData = [
            'letter_number' => '0250/UN58/KM.01.00/2026',
            'letter_date' => now()->toDateString(),
            'letter_attachment' => '-',
            'letter_subject' => 'Izin Kegiatan',
            'letter_recipient' => 'Ketua Pelaksana Lomba Puisi',
            'reference_letter_number' => '005/LP/UNSIL/2026',
            'letter_schedule_day_date' => 'Senin, 10 November 2026',
            'letter_schedule_time' => '08.00 s.d. selesai',
            'letter_schedule_place' => 'Auditorium Unsil',
            'letter_conditions' => implode("\n", ActivityPermit::defaultConditions()),
            'signatory_title' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'signatory_name' => 'Nurul Hiron',
            'signatory_nip' => '197508192021211003',
        ];

        $sendResponse = $this->post(route('admin.permits.letter.send', $permit->id), $sendData);
        $sendResponse->assertRedirect(route('admin.permits.show', $permit->id));
        $sendResponse->assertSessionHas('success');

        $permit->refresh();
        $this->assertEquals(ActivityPermit::LETTER_STATUS_SENT, $permit->letter_status);
        $this->assertEquals(ActivityPermit::STATUS_APPROVED, $permit->status);
        $this->assertNotNull($permit->letter_sent_at);

        // Student can now access the print view
        $this->actingAs($this->student);
        $printResponse = $this->get(route('mahasiswa.permits.letter.print', $permit->id));
        $printResponse->assertStatus(200);
        $printResponse->assertSee('0250/UN58/KM.01.00/2026');
        $printResponse->assertSee('Nurul Hiron');
        $printResponse->assertSee('Ketua Pelaksana Lomba Puisi');
    }

    /**
     * Test unauthorized roles cannot access SIK letter editor.
     */
    public function test_bendahara_cannot_access_sik_letter_editor(): void
    {
        $bendahara = User::factory()->create([
            'role' => User::ROLE_BENDAHARA,
            'name' => 'Bendahara Universitas',
        ]);

        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'period_id' => $this->period->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Festival Musik Kampus',
            'location' => 'Stadion Unsil',
            'start_date' => now()->addDays(7)->toDateString(),
            'end_date' => now()->addDays(8)->toDateString(),
            'participant_count' => 300,
            'person_in_charge_name' => 'Budi Santoso',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $response = $this->actingAs($bendahara)->get(route('admin.permits.letter.edit', $permit->id));
        $response->assertRedirect(route('admin.funding.index'));
        $response->assertSessionHas('error');
    }

    /**
     * Test student can submit direct SIK application with custom reference number and print request letter.
     */
    public function test_student_can_submit_direct_sik_and_print_request_letter(): void
    {
        $this->actingAs($this->student);

        $data = [
            'organizer_type' => 'my_ukm',
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Campus League Futsal 2026',
            'reference_letter_number' => '020/KM/UN58.33.4/2026',
            'location' => 'Gor ITB Jatinangor, Jawa Barat',
            'start_date' => now()->addDays(14)->toDateString(),
            'end_date' => now()->addDays(20)->toDateString(),
            'start_time' => '08:00',
            'end_time' => '17:00',
            'participant_count' => 64,
            'person_in_charge_name' => 'Kapten Tim Futsal',
            'person_in_charge_nim' => '227006088',
            'person_in_charge_phone' => '081299887766',
        ];

        $postResponse = $this->post(route('mahasiswa.permits.store'), $data);
        $postResponse->assertRedirect();
        $postResponse->assertSessionHas('success');

        $permit = ActivityPermit::where('title', 'Campus League Futsal 2026')->first();
        $this->assertNotNull($permit);
        $this->assertEquals('020/KM/UN58.33.4/2026', $permit->reference_letter_number);
        $this->assertEquals(ActivityPermit::STATUS_PENDING, $permit->status);

        // Student can print the request letter immediately
        $printReqResponse = $this->get(route('mahasiswa.permits.request.print', $permit->id));
        $printReqResponse->assertStatus(200);
        $printReqResponse->assertSee('020/KM/UN58.33.4/2026');
        $printReqResponse->assertSee('Permohonan Izin Kegiatan');
        $printReqResponse->assertSee('Campus League Futsal 2026');
        $printReqResponse->assertSee('Gor ITB Jatinangor, Jawa Barat');

        // Student can update manual letter number, schedule date, and approver signature
        $updateReqResponse = $this->postJson(route('mahasiswa.permits.request.update', $permit->id), [
            'reference_letter_number' => '099/MANUAL/UKM/XI/2026',
            'letter_schedule_day_date' => 'Kamis - Senin, 5 - 9 November 2026',
            'approver_title' => 'Ketua Umum Futsal Siliwangi',
            'approver_name' => 'Faris Pratama',
            'approver_nim' => '220102099',
        ]);
        $updateReqResponse->assertStatus(200);
        $updateReqResponse->assertJson([
            'success' => true,
            'data' => [
                'reference_letter_number' => '099/MANUAL/UKM/XI/2026',
                'letter_schedule_day_date' => 'Kamis - Senin, 5 - 9 November 2026',
                'approver_title' => 'Ketua Umum Futsal Siliwangi',
                'approver_name' => 'Faris Pratama',
                'approver_nim' => '220102099',
            ],
        ]);

        $permit->refresh();
        $this->assertEquals('099/MANUAL/UKM/XI/2026', $permit->reference_letter_number);
        $this->assertEquals('Kamis - Senin, 5 - 9 November 2026', $permit->letter_schedule_day_date);
        $this->assertEquals('Ketua Umum Futsal Siliwangi', $permit->approver_title);
        $this->assertEquals('Faris Pratama', $permit->approver_name);
        $this->assertEquals('220102099', $permit->approver_nim);

        // Printing again shows the updated manual letter number, schedule date, and approver
        $printReqResponse2 = $this->get(route('mahasiswa.permits.request.print', $permit->id));
        $printReqResponse2->assertStatus(200);
        $printReqResponse2->assertSee('099/MANUAL/UKM/XI/2026');
        $printReqResponse2->assertSee('Kamis - Senin, 5 - 9 November 2026');
        $printReqResponse2->assertSee('Ketua Umum Futsal Siliwangi');
        $printReqResponse2->assertSee('Faris Pratama');
        $printReqResponse2->assertSee('220102099');

        // Test automatic date range formatting (e.g. 5 - 9 November 2026)
        $rangePermit = new ActivityPermit([
            'start_date' => '2026-11-05',
            'end_date' => '2026-11-09',
        ]);
        $this->assertEquals('Kamis - Senin, 5 - 9 November 2026', $rangePermit->getDefaultScheduleDayDate());
    }

    /**
     * Test full Warek 3 signature flow: Operator sends to WR3 -> WR3 signs -> Operator sends to student.
     */
    public function test_operator_sends_letter_to_wr3_wr3_signs_and_returns_then_operator_sends_to_student(): void
    {
        $operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'name' => 'Operator Kemahasiswaan',
            'email' => 'operator.sik@unsil.ac.id',
        ]);

        $wr3 = User::factory()->create([
            'role' => User::ROLE_WR3,
            'name' => 'Dr. Nurul Hiron',
            'email' => 'wr3@unsil.ac.id',
        ]);

        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'period_id' => $this->period->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Campus League Futsal 2026',
            'reference_letter_number' => '020/KM/UN58.33.4/2026',
            'location' => 'Gor ITB Jatinangor, Jawa Barat',
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'participant_count' => 120,
            'person_in_charge_name' => 'Ketua Umum UKM Futsal',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        // 1. Operator prepares letter and sends to Warek 3
        $letterData = [
            'letter_number' => '1933/UN58/KM.01.00/2026',
            'letter_date' => now()->toDateString(),
            'letter_attachment' => '-',
            'letter_subject' => 'Izin Kegiatan',
            'letter_recipient' => "Yth. Ketua Umum UKM Futsal\ndi Universitas Siliwangi",
            'reference_letter_number' => '020/KM/UN58.33.4/2026',
            'letter_schedule_day_date' => 'Kamis s.d Senin, 29 Oktober s.d 9 November 2026',
            'letter_schedule_time' => 'Sesuai Jadwal',
            'letter_schedule_place' => 'Gor ITB Jatinangor, Jawa Barat',
            'letter_conditions' => implode("\n", ActivityPermit::defaultConditions()),
            'signatory_title' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
            'signatory_name' => 'Nurul Hiron',
            'signatory_nip' => '197508192021211003',
        ];

        $sendWr3Response = $this->actingAs($operator)
            ->post(route('admin.permits.letter.send-wr3', $permit->id), $letterData);

        $sendWr3Response->assertRedirect();
        $sendWr3Response->assertSessionHas('success');

        $permit->refresh();
        $this->assertEquals(ActivityPermit::LETTER_STATUS_SENT_TO_WR3, $permit->letter_status);
        $this->assertTrue($permit->isLetterWaitingWr3());

        // 2. Warek 3 digitally signs the letter
        $signResponse = $this->actingAs($wr3)
            ->post(route('admin.permits.letter.sign-wr3', $permit->id), [
                'letter_wr3_notes' => 'Disetujui dan ditandatangani secara digital.',
            ]);

        $signResponse->assertRedirect();
        $signResponse->assertSessionHas('success');

        $permit->refresh();
        $this->assertEquals(ActivityPermit::LETTER_STATUS_SIGNED, $permit->letter_status);
        $this->assertTrue($permit->isLetterSigned());
        $this->assertEquals($wr3->id, $permit->letter_signed_by);
        $this->assertNotNull($permit->letter_signed_at);
        $this->assertEquals(ActivityPermit::STATUS_APPROVED, $permit->status);

        // 3. Operator sends the signed letter to the student
        $sendMhsResponse = $this->actingAs($operator)
            ->post(route('admin.permits.letter.send', $permit->id), $letterData);

        $sendMhsResponse->assertRedirect(route('admin.permits.show', $permit->id));
        $sendMhsResponse->assertSessionHas('success');

        $permit->refresh();
        $this->assertEquals(ActivityPermit::LETTER_STATUS_SENT, $permit->letter_status);
        $this->assertNotNull($permit->letter_sent_at);

        // 4. Student can view and print the official signed letter
        $studentPrintResponse = $this->actingAs($this->student)
            ->get(route('mahasiswa.permits.letter.print', $permit->id));

        $studentPrintResponse->assertStatus(200);
        $studentPrintResponse->assertSee('1933/UN58/KM.01.00/2026');
        $studentPrintResponse->assertSee('Nurul Hiron');
        $studentPrintResponse->assertSee('197508192021211003');
    }

    /**
     * Test Warek 3 can return letter for revision and Operator can recall to draft.
     */
    public function test_wr3_can_return_letter_with_revision_notes_and_operator_can_recall_draft(): void
    {
        $operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'name' => 'Operator Kemahasiswaan',
        ]);

        $wr3 = User::factory()->create([
            'role' => User::ROLE_WR3,
            'name' => 'Wakil Rektor III',
        ]);

        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'period_id' => $this->period->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Latihan Gabungan Beladiri',
            'location' => 'GOR Siliwangi',
            'start_date' => now()->addDays(7)->toDateString(),
            'end_date' => now()->addDays(8)->toDateString(),
            'participant_count' => 50,
            'person_in_charge_name' => 'Ketua Pelaksana',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
            'letter_status' => ActivityPermit::LETTER_STATUS_SENT_TO_WR3,
        ]);

        // WR3 returns for revision
        $revisionResponse = $this->actingAs($wr3)
            ->post(route('admin.permits.letter.return-revision', $permit->id), [
                'letter_wr3_notes' => 'Mohon sesuaikan nomor surat pengantar dari UKM terkait.',
            ]);

        $revisionResponse->assertRedirect();
        $revisionResponse->assertSessionHas('warning');

        $permit->refresh();
        $this->assertEquals(ActivityPermit::LETTER_STATUS_REVISION, $permit->letter_status);
        $this->assertTrue($permit->isLetterRevision());
        $this->assertEquals('Mohon sesuaikan nomor surat pengantar dari UKM terkait.', $permit->letter_wr3_notes);

        // Operator recalls to draft
        $recallResponse = $this->actingAs($operator)
            ->post(route('admin.permits.letter.recall-draft', $permit->id));

        $recallResponse->assertRedirect();
        $recallResponse->assertSessionHas('info');

        $permit->refresh();
        $this->assertEquals(ActivityPermit::LETTER_STATUS_DRAFT, $permit->letter_status);
        $this->assertTrue($permit->isLetterDraft());
    }

    /**
     * Test regular operator or student cannot sign the letter as WR3.
     */
    public function test_non_wr3_cannot_sign_or_return_revision(): void
    {
        $operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'name' => 'Operator Biasa',
        ]);

        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'period_id' => $this->period->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Workshop Jurnalistik',
            'location' => 'Gedung Rektorat Lt 2',
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
            'participant_count' => 40,
            'person_in_charge_name' => 'PJ Workshop',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
            'letter_status' => ActivityPermit::LETTER_STATUS_SENT_TO_WR3,
        ]);

        $signResponse = $this->actingAs($operator)
            ->post(route('admin.permits.letter.sign-wr3', $permit->id));

        $signResponse->assertStatus(403);

        $revisionResponse = $this->actingAs($operator)
            ->post(route('admin.permits.letter.return-revision', $permit->id), [
                'letter_wr3_notes' => 'Catatan revisi',
            ]);

        $revisionResponse->assertStatus(403);
    }

    /**
     * Test digital and drawn signatures can be stored and cleared for student request and admin official letters.
     */
    public function test_digital_signature_can_be_saved_and_cleared_for_letters(): void
    {
        $permit = ActivityPermit::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'period_id' => $this->period->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Latihan Rutin Taekwondo',
            'location' => 'GOR Siliwangi',
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'participant_count' => 30,
            'person_in_charge_name' => 'Ketua Pelaksana',
            'person_in_charge_phone' => '081234567890',
            'person_in_charge_nim' => '220102001',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        $fakeBase64Sig = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

        // 1. Student updates request letter with digital signatures
        $response = $this->actingAs($this->student)
            ->postJson(route('mahasiswa.permits.request.update', $permit->id), [
                'reference_letter_number' => '001/UKM-TKD/XI/2026',
                'letter_schedule_day_date' => 'Kamis - Senin, 5 - 9 November 2026',
                'person_in_charge_name' => 'Ahmad Farhan',
                'person_in_charge_nim' => '220102001',
                'approver_title' => 'Ketua Umum UKM Taekwondo Siliwangi',
                'approver_name' => 'Budi Santoso',
                'approver_nim' => '220102002',
                'pic_signature' => $fakeBase64Sig,
                'approver_signature' => $fakeBase64Sig,
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.pic_signature_url', $fakeBase64Sig)
            ->assertJsonPath('data.approver_signature_url', $fakeBase64Sig);

        $permit->refresh();
        $this->assertEquals($fakeBase64Sig, $permit->pic_signature);
        $this->assertEquals($fakeBase64Sig, $permit->approver_signature);
        $this->assertEquals($fakeBase64Sig, $permit->pic_signature_url);
        $this->assertEquals($fakeBase64Sig, $permit->approver_signature_url);

        // 2. Admin saves official letter with Warek 3 signature
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'name' => 'Admin Kemahasiswaan',
        ]);

        $adminResponse = $this->actingAs($admin)
            ->put(route('admin.permits.letter.update', $permit->id), [
                'letter_number' => '1940/UN58/KM.01.00/2026',
                'letter_date' => now()->toDateString(),
                'letter_attachment' => '-',
                'letter_subject' => 'Izin Kegiatan',
                'letter_recipient' => 'Yth. Ketua Umum UKM Taekwondo Siliwangi',
                'reference_letter_number' => '001/UKM-TKD/XI/2026',
                'letter_schedule_day_date' => 'Kamis - Senin, 5 - 9 November 2026',
                'letter_schedule_time' => '08:00 WIB s.d Selesai',
                'letter_schedule_place' => 'GOR Siliwangi',
                'letter_conditions' => implode("\n", ActivityPermit::defaultConditions()),
                'signatory_title' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
                'signatory_name' => 'Dr. Nurul Hiron',
                'signatory_nip' => '197508192021211003',
                'signatory_signature' => $fakeBase64Sig,
            ]);

        $adminResponse->assertRedirect();
        $permit->refresh();
        $this->assertEquals($fakeBase64Sig, $permit->signatory_signature);
        $this->assertEquals($fakeBase64Sig, $permit->signatory_signature_url);

        // 3. Clear signature (reverts to manual wet ink)
        $this->actingAs($admin)
            ->put(route('admin.permits.letter.update', $permit->id), [
                'letter_number' => '1940/UN58/KM.01.00/2026',
                'letter_date' => now()->toDateString(),
                'letter_attachment' => '-',
                'letter_subject' => 'Izin Kegiatan',
                'letter_recipient' => 'Yth. Ketua Umum UKM Taekwondo Siliwangi',
                'reference_letter_number' => '001/UKM-TKD/XI/2026',
                'letter_schedule_day_date' => 'Kamis - Senin, 5 - 9 November 2026',
                'letter_schedule_time' => '08:00 WIB s.d Selesai',
                'letter_schedule_place' => 'GOR Siliwangi',
                'letter_conditions' => implode("\n", ActivityPermit::defaultConditions()),
                'signatory_title' => 'Wakil Rektor Bidang Kemahasiswaan dan Alumni',
                'signatory_name' => 'Dr. Nurul Hiron',
                'signatory_nip' => '197508192021211003',
                'signatory_signature' => '',
            ]);

        $permit->refresh();
        $this->assertNull($permit->signatory_signature);
        $this->assertNull($permit->signatory_signature_url);
    }
}
