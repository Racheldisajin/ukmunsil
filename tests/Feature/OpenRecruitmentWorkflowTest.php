<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmApplicant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OpenRecruitmentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $studentLeader;

    private User $applicantUser;

    private Ukm $ukm;

    private Period $period;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->period = Period::create([
            'name' => 'Periode 2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Olahraga & Kebugaran',
            'slug' => 'olahraga-kebugaran',
            'description' => 'Kategori bidang olahraga',
        ]);

        $this->studentLeader = User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'fauzi@ukm.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101001',
            'phone' => '081234567890',
        ]);

        $this->applicantUser = User::create([
            'name' => 'Dimas Prayoga',
            'email' => 'dimas.prayoga@student.unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '230101099',
            'phone' => '082233445566',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Bola Basket Unsil',
            'slug' => 'ukm-bola-basket-unsil',
            'category_id' => $category->id,
            'leader_id' => $this->studentLeader->id,
            'status' => Ukm::STATUS_PUBLISHED,
            'is_recruitment_open' => true,
            'recruitment_title' => 'Open Recruitment Atlet & Pengurus Angkatan 2026',
            'recruitment_start_date' => now()->subDays(2),
            'recruitment_end_date' => now()->addDays(14),
            'recruitment_requirements' => 'Mahasiswa aktif semester 1 - 4 yang memiliki minat di basket.',
            'recruitment_contact' => '081234567890',
        ]);

        OrganizationMember::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->studentLeader->id,
            'name' => $this->studentLeader->name,
            'nim' => $this->studentLeader->nip_nim,
            'position' => 'Ketua Umum',
            'level' => 1,
            'can_upload' => true,
            'can_upload_activity' => true,
            'can_upload_document' => true,
        ]);
    }

    /**
     * Test public oprec catalog page renders properly.
     */
    public function test_public_oprec_portal_is_accessible(): void
    {
        $response = $this->get(route('oprec.index'));
        $response->assertStatus(200);
        $response->assertSee('UKM Bola Basket Unsil');
        $response->assertSee('Open Recruitment Atlet');
        $response->assertSee('Portal Rekrutmen Terpadu');
    }

    /**
     * Test public oprec detail and registration page renders.
     */
    public function test_public_oprec_detail_page_is_accessible(): void
    {
        $response = $this->get(route('oprec.show', $this->ukm->slug));
        $response->assertStatus(200);
        $response->assertSee('UKM Bola Basket Unsil');
        $response->assertSee('Formulir Resmi');
        $response->assertSee('Pendaftaran Calon Anggota Baru');
    }

    /**
     * Test prospective student can apply with optional KTM and CV uploads.
     */
    public function test_student_can_apply_for_ukm_with_optional_files(): void
    {
        $ktmFile = UploadedFile::fake()->image('ktm-card.jpg', 600, 400);
        $cvFile = UploadedFile::fake()->create('curriculum-vitae.pdf', 300, 'application/pdf');

        $response = $this->post(route('ukm.apply', $this->ukm->slug), [
            'name' => 'Dimas Prayoga',
            'nim' => '230101099',
            'email' => 'dimas.prayoga@student.unsil.ac.id',
            'phone' => '082233445566',
            'faculty' => 'Fakultas Teknik',
            'department' => 'Informatika',
            'semester' => 2,
            'division_preference' => 'Humas & Media',
            'reason' => 'Ingin mengembangkan kemampuan media dan olahraga.',
            'ktm' => $ktmFile,
            'cv' => $cvFile,
        ]);

        $response->assertRedirect(route('oprec.check-status', ['nim' => '230101099']));

        $this->assertDatabaseHas('ukm_applicants', [
            'ukm_id' => $this->ukm->id,
            'name' => 'Dimas Prayoga',
            'nim' => '230101099',
            'status' => UkmApplicant::STATUS_PENDING,
            'division_preference' => 'Humas & Media',
        ]);

        $applicant = UkmApplicant::where('nim', '230101099')->first();
        $this->assertNotNull($applicant->ktm_path);
        $this->assertNotNull($applicant->cv_path);

        Storage::disk('public')->assertExists($applicant->ktm_path);
        Storage::disk('public')->assertExists($applicant->cv_path);
    }

    /**
     * Test public check status page displays application and stages.
     */
    public function test_public_check_status_is_accessible_and_filters_by_nim(): void
    {
        $applicant = UkmApplicant::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'name' => 'Rina Salsabila',
            'nim' => '230404011',
            'email' => 'rina@student.unsil.ac.id',
            'phone' => '081299887766',
            'faculty' => 'FKIP',
            'department' => 'Pendidikan Matematika',
            'semester' => 2,
            'division_preference' => 'Kaderisasi',
            'status' => UkmApplicant::STATUS_INTERVIEW,
            'interview_schedule' => now()->addDays(2)->setTime(10, 0),
            'interview_location' => 'Gedung PKM Ruang 102',
            'interview_notes' => 'Membawa alat tulis dan berpakaian rapi.',
        ]);

        $response = $this->get(route('oprec.check-status', ['nim' => '230404011']));
        $response->assertStatus(200);
        $response->assertSee('Rina Salsabila');
        $response->assertSee('UKM Bola Basket Unsil');
        $response->assertSee('Tahap Wawancara');
        $response->assertSee('Gedung PKM Ruang 102');
    }

    /**
     * Test UKM officer can view applicants and filter by status.
     */
    public function test_ukm_officer_can_view_applicants_list(): void
    {
        UkmApplicant::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'name' => 'Budi Santoso',
            'nim' => '230101005',
            'email' => 'budi@student.unsil.ac.id',
            'phone' => '081234567891',
            'status' => UkmApplicant::STATUS_PENDING,
        ]);

        $response = $this->actingAs($this->studentLeader)->get(route('mahasiswa.applicants.index'));
        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('Manajemen Rekrutmen Anggota Baru');
    }

    /**
     * Test UKM officer can update oprec settings.
     */
    public function test_ukm_officer_can_update_oprec_settings(): void
    {
        $response = $this->actingAs($this->studentLeader)->put(route('mahasiswa.applicants.settings.update'), [
            'is_recruitment_open' => '1',
            'recruitment_title' => 'Oprec Gelombang 2 Basketball 2026',
            'recruitment_start_date' => now()->format('Y-m-d'),
            'recruitment_end_date' => now()->addDays(30)->format('Y-m-d'),
            'recruitment_requirements' => 'Harus memiliki dedikasi tinggi.',
            'recruitment_contact' => '089988776655',
        ]);

        $response->assertRedirect();
        $this->ukm->refresh();

        $this->assertTrue($this->ukm->is_recruitment_open);
        $this->assertEquals('Oprec Gelombang 2 Basketball 2026', $this->ukm->recruitment_title);
        $this->assertEquals('089988776655', $this->ukm->recruitment_contact);
    }

    /**
     * Test UKM officer can schedule an interview for applicant.
     */
    public function test_ukm_officer_can_schedule_interview(): void
    {
        $applicant = UkmApplicant::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'name' => 'Dimas Prayoga',
            'nim' => '230101099',
            'email' => 'dimas.prayoga@student.unsil.ac.id',
            'phone' => '082233445566',
            'status' => UkmApplicant::STATUS_PENDING,
        ]);

        $interviewTime = now()->addDays(3)->setTime(14, 0, 0);

        $response = $this->actingAs($this->studentLeader)->put(route('mahasiswa.applicants.update-status', $applicant->id), [
            'status' => 'interview',
            'interview_schedule' => $interviewTime->format('Y-m-d\TH:i'),
            'interview_location' => 'Laboratorium Multimedia',
            'interview_notes' => 'Harap membawa kartu tanda mahasiswa.',
        ]);

        $response->assertRedirect();

        $applicant->refresh();
        $this->assertEquals(UkmApplicant::STATUS_INTERVIEW, $applicant->status);
        $this->assertEquals('Laboratorium Multimedia', $applicant->interview_location);
        $this->assertEquals('Harap membawa kartu tanda mahasiswa.', $applicant->interview_notes);
    }

    /**
     * Test UKM officer can accept applicant and add them into the organization structure.
     */
    public function test_ukm_officer_can_accept_applicant_and_add_to_structure(): void
    {
        $applicant = UkmApplicant::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'name' => 'Dimas Prayoga',
            'nim' => '230101099',
            'email' => 'dimas.prayoga@student.unsil.ac.id',
            'phone' => '082233445566',
            'division_preference' => 'Humas',
            'status' => UkmApplicant::STATUS_INTERVIEW,
        ]);

        $response = $this->actingAs($this->studentLeader)->put(route('mahasiswa.applicants.update-status', $applicant->id), [
            'status' => 'accepted',
            'notes' => 'Lolos memuaskan',
            'add_to_structure' => '1',
            'position' => 'Staf Bidang Humas',
        ]);

        $response->assertRedirect();

        $applicant->refresh();
        $this->assertEquals(UkmApplicant::STATUS_ACCEPTED, $applicant->status);

        $this->assertDatabaseHas('organization_members', [
            'ukm_id' => $this->ukm->id,
            'name' => 'Dimas Prayoga',
            'nim' => '230101099',
            'position' => 'Staf Bidang Humas',
        ]);
    }
}
