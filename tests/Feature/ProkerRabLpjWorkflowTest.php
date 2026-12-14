<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProkerRabLpjWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;

    private User $bendahara;

    private User $katim;

    private User $wr3;

    private User $pembina;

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
            'name' => 'Penalaran & Riset',
            'slug' => 'penalaran-riset',
        ]);

        $this->operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'email' => 'operator.test@ukm.ac.id',
            'name' => 'Operator Kemahasiswaan',
        ]);

        $this->bendahara = User::factory()->create([
            'role' => User::ROLE_BENDAHARA,
            'email' => 'bendahara.test@ukm.ac.id',
            'name' => 'Bendahara Universitas',
        ]);

        $this->katim = User::factory()->create([
            'role' => User::ROLE_KATIM,
            'email' => 'katim.test@ukm.ac.id',
            'name' => 'Ketua Tim Kemahasiswaan',
        ]);

        $this->wr3 = User::factory()->create([
            'role' => User::ROLE_WR3,
            'email' => 'wr3.test@ukm.ac.id',
            'name' => 'Wakil Rektor III',
        ]);

        $this->pembina = User::factory()->create([
            'role' => User::ROLE_PEMBINA,
            'email' => 'pembina.test@ukm.ac.id',
            'name' => 'Dr. Pembina UKM, M.Kom.',
        ]);

        $this->student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'email' => 'student.test@ukm.ac.id',
            'name' => 'Ketua Mahasiswa UKM',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Robotika & Riset',
            'slug' => 'ukm-robotika-riset',
            'description' => 'UKM pengembangan teknologi robotika.',
            'category_id' => $category->id,
            'leader_id' => $this->student->id,
            'advisor_id' => $this->pembina->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $this->ukm->advisors()->attach($this->pembina->id);

        UkmPeriodRepresentative::create([
            'period_id' => $this->period->id,
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'name' => $this->student->name,
            'nim' => '220102001',
            'position' => 'Ketua Umum',
        ]);
    }

    public function test_student_can_create_proker_with_specific_category(): void
    {
        $response = $this->actingAs($this->student)
            ->from(route('mahasiswa.activities.index'))
            ->post(route('mahasiswa.activities.store'), [
                'title' => 'Lomba Robotika Nasional 2026',
                'description' => 'Kompetisi robot cerdas tingkat nasional.',
                'impact_categories' => ['kurikulum', 'ekonomi'],
                'impact_description' => 'Penguatan riset robotika terapan mahasiswa dan peluang hilirisasi.',
                'category' => Activity::CATEGORY_LOMBA,
                'event_date' => now()->addDays(14)->toDateString(),
                'location' => 'Gedung Rektorat Lt. 2',
                'status' => 'upcoming',
            ]);

        $response->assertRedirect(route('mahasiswa.activities.index'));
        $this->assertDatabaseHas('activities', [
            'title' => 'Lomba Robotika Nasional 2026',
            'category' => Activity::CATEGORY_LOMBA,
            'ukm_id' => $this->ukm->id,
        ]);
    }

    public function test_tiered_rab_and_lpj_lifecycle(): void
    {
        // 1. Create Activity (Pelatihan)
        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Pelatihan IoT & Embedded System',
            'slug' => 'pelatihan-iot-embedded-system',
            'description' => 'Workshop intensif IoT untuk anggota baru.',
            'category' => Activity::CATEGORY_PELATIHAN,
            'event_date' => now()->addDays(10),
            'status' => 'upcoming',
        ]);

        // 2. Mahasiswa submits RAB linked to activity
        $rabFile = UploadedFile::fake()->create('rab_proposal.pdf', 300, 'application/pdf');
        $submitResponse = $this->actingAs($this->student)->post(route('mahasiswa.funding.store'), [
            'title' => 'Pengajuan Dana Workshop IoT 2026',
            'description' => 'RAB untuk komponen mikrokontroler dan konsumsi pemateri.',
            'amount_requested' => 5000000,
            'activity_id' => $activity->id,
            'rab_file' => $rabFile,
        ]);

        $proposal = FundingProposal::where('title', 'Pengajuan Dana Workshop IoT 2026')->first();
        $this->assertNotNull($proposal);
        $submitResponse->assertRedirect(route('mahasiswa.funding.show', $proposal));
        $this->assertEquals(FundingProposal::STATUS_SUBMITTED, $proposal->status);
        $this->assertEquals($activity->id, $proposal->activity_id);
        $this->assertNotNull($proposal->rab_file);

        // 3. Pembina approves proposal (Stage 1: Dosen Pembina)
        $pembinaReview = $this->actingAs($this->pembina)->post(route('dosen.funding.approve', $proposal), [
            'notes' => 'RAB telah dikaji dan dinilai relevan dengan program kerja.',
        ]);
        $pembinaReview->assertRedirect(route('dosen.dashboard'));
        $proposal->refresh();
        $this->assertEquals(FundingProposal::STATUS_REVIEWED_BY_LECTURER, $proposal->status);
        $this->assertNotNull($proposal->reviewed_by_lecturer_at);

        // 4. Ketua Tim Kemahasiswaan evaluates RAB (Stage 2: Katim Kemahasiswaan)
        // Katim decides to adjust amount to 4,500,000 (smaller amount rationalized)
        $katimApproval = $this->actingAs($this->katim)
            ->from(route('admin.funding.show', $proposal))
            ->post(route('admin.funding.katim.approve', $proposal), [
                'amount_approved' => 4500000,
                'katim_notes' => 'RAB dievaluasi dan disetujui rasionalisasi Rp 4.500.000. Diteruskan ke Pak WR 3.',
            ]);
        $katimApproval->assertRedirect(route('admin.funding.show', $proposal));
        $proposal->refresh();
        $this->assertEquals(FundingProposal::STATUS_APPROVED_BY_KATIM, $proposal->status);
        $this->assertEquals(4500000, $proposal->amount_approved);
        $this->assertNotNull($proposal->katim_approved_at);
        $this->assertEquals('smaller', $proposal->comparison_badge['type']);

        // 5. Wakil Rektor 3 reviews & grants final disposition approval (Stage 3: Pak WR 3)
        $wr3Approval = $this->actingAs($this->wr3)
            ->from(route('admin.funding.show', $proposal))
            ->post(route('admin.funding.wr3.approve', $proposal), [
                'wr3_notes' => 'Disetujui dan disahkan pencairan dana bantuan Rp 4.500.000. Laksanakan proker dengan amanah.',
            ]);
        $wr3Approval->assertRedirect(route('admin.funding.show', $proposal));
        $proposal->refresh();
        $this->assertEquals(FundingProposal::STATUS_APPROVED_BY_ADMIN, $proposal->status);
        $this->assertNotNull($proposal->wr3_approved_at);
        $this->assertNotNull($proposal->approved_by_admin_at);
        $this->assertNotNull($proposal->disbursed_at);

        // 6. Mahasiswa submits LPJ and inputs realized amount (Stage 4: Pelaksanaan & LPJ)
        $lpjFile = UploadedFile::fake()->create('lpj_workshop_final.pdf', 500, 'application/pdf');
        $lpjSubmission = $this->actingAs($this->student)
            ->from(route('mahasiswa.funding.show', $proposal))
            ->post(route('mahasiswa.funding.lpj', $proposal), [
                'realized_amount' => 4350000,
                'lpj_notes' => 'Kegiatan telah terlaksana sukses dengan 45 peserta. Realisasi belanja Rp 4.350.000.',
                'lpj_file' => $lpjFile,
            ]);
        $lpjSubmission->assertRedirect(route('mahasiswa.funding.show', $proposal));
        $proposal->refresh();
        $this->assertEquals(FundingProposal::LPJ_STATUS_PENDING, $proposal->lpj_status);
        $this->assertEquals(4350000, $proposal->realized_amount);
        $this->assertNotNull($proposal->lpj_file);

        // 7. Operator verifies and validates the LPJ (Audit Keuangan)
        $verifyResponse = $this->actingAs($this->operator)
            ->from(route('admin.funding.show', $proposal))
            ->post(route('admin.funding.lpj.verify', $proposal), [
                'lpj_status' => FundingProposal::LPJ_STATUS_VERIFIED,
                'realized_amount' => 4350000,
                'lpj_verification_notes' => 'LPJ dan bukti kuitansi dinyatakan valid, lengkap, dan sah.',
            ]);
        $verifyResponse->assertRedirect(route('admin.funding.show', $proposal));
        $proposal->refresh();
        $this->assertEquals(FundingProposal::LPJ_STATUS_VERIFIED, $proposal->lpj_status);
        $this->assertEquals(FundingProposal::STATUS_COMPLETED, $proposal->status);
        $this->assertEquals($this->operator->id, $proposal->lpj_verified_by);
    }

    public function test_university_roles_can_access_year_end_realization_recap(): void
    {
        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'period_id' => $this->period->id,
            'title' => 'Kompetisi Lomba Robotik Regional',
            'description' => 'Kegiatan lomba regional',
            'amount_requested' => 10000000,
            'amount_approved' => 10000000,
            'status' => FundingProposal::STATUS_COMPLETED,
            'lpj_status' => FundingProposal::LPJ_STATUS_VERIFIED,
            'realized_amount' => 9800000,
            'disbursed_at' => now()->subMonths(2),
        ]);

        // Operator Kemahasiswaan
        $this->actingAs($this->operator)
            ->get(route('admin.reports.realization', ['period_id' => $this->period->id]))
            ->assertStatus(200)
            ->assertSee('Rekapitulasi Realisasi Anggaran & LPJ Akhir Tahun')
            ->assertSee('Rp 10.000.000');

        // Bendahara Universitas
        $this->actingAs($this->bendahara)
            ->get(route('admin.reports.realization', ['period_id' => $this->period->id]))
            ->assertStatus(200);

        // Katim Kemahasiswaan
        $this->actingAs($this->katim)
            ->get(route('admin.reports.realization', ['period_id' => $this->period->id]))
            ->assertStatus(200);

        // Wakil Rektor 3
        $this->actingAs($this->wr3)
            ->get(route('admin.reports.realization', ['period_id' => $this->period->id]))
            ->assertStatus(200);

        // Print official report renders 4 signatures
        $this->actingAs($this->operator)
            ->get(route('admin.reports.realization.print', ['period_id' => $this->period->id]))
            ->assertStatus(200)
            ->assertSee('BERITA ACARA REKAPITULASI REALISASI ANGGARAN')
            ->assertSee('Operator Kemahasiswaan')
            ->assertSee('Bendahara Universitas')
            ->assertSee('Ketua Tim Kemahasiswaan')
            ->assertSee('Wakil Rektor Bidang Kemahasiswaan');
    }

    public function test_role_access_boundaries_for_bendahara_wr3_and_student(): void
    {
        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'period_id' => $this->period->id,
            'title' => 'Proposal Riset AI 2026',
            'amount_requested' => 8000000,
            'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER,
        ]);

        // 1. Bendahara Universitas CANNOT access User Management or Master Data
        $this->actingAs($this->bendahara)
            ->get(route('admin.users.index'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');

        $this->actingAs($this->bendahara)
            ->get(route('admin.categories.index'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('error');

        // Bendahara CANNOT approve initial funding disbursement or Katim/WR3 approvals
        $this->actingAs($this->bendahara)
            ->post(route('admin.funding.approve', $proposal), ['amount_approved' => 8000000])
            ->assertRedirect(route('admin.funding.index'))
            ->assertSessionHas('error');

        $this->actingAs($this->bendahara)
            ->post(route('admin.funding.katim.approve', $proposal), ['amount_approved' => 8000000])
            ->assertRedirect(route('admin.funding.index'))
            ->assertSessionHas('error');

        $this->actingAs($this->bendahara)
            ->post(route('admin.funding.wr3.approve', $proposal), ['wr3_notes' => 'Catatan'])
            ->assertRedirect(route('admin.funding.index'))
            ->assertSessionHas('error');

        // But Bendahara CAN verify LPJ
        $proposal->update([
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
            'amount_approved' => 8000000,
            'lpj_status' => FundingProposal::LPJ_STATUS_PENDING,
            'realized_amount' => 7900000,
        ]);

        $this->actingAs($this->bendahara)
            ->from(route('admin.funding.show', $proposal))
            ->post(route('admin.funding.lpj.verify', $proposal), [
                'lpj_status' => FundingProposal::LPJ_STATUS_VERIFIED,
                'realized_amount' => 7900000,
                'lpj_verification_notes' => 'Diverifikasi sah oleh Bendahara Universitas.',
            ])
            ->assertRedirect(route('admin.funding.show', $proposal))
            ->assertSessionHas('success');

        // 2. Katim CANNOT approve WR 3 final stage
        $this->actingAs($this->katim)
            ->post(route('admin.funding.wr3.approve', $proposal), ['wr3_notes' => 'Disetujui'])
            ->assertRedirect(route('admin.funding.index'))
            ->assertSessionHas('error');

        // 3. WR 3 CANNOT approve Katim stage and CANNOT verify LPJ
        $this->actingAs($this->wr3)
            ->post(route('admin.funding.katim.approve', $proposal), ['amount_approved' => 8000000])
            ->assertRedirect(route('admin.funding.index'))
            ->assertSessionHas('error');

        $this->actingAs($this->wr3)
            ->post(route('admin.funding.lpj.verify', $proposal), ['lpj_status' => FundingProposal::LPJ_STATUS_VERIFIED, 'realized_amount' => 7900000])
            ->assertRedirect(route('admin.funding.index'))
            ->assertSessionHas('error');

        // 4. Mahasiswa CANNOT access admin area
        $this->actingAs($this->student)
            ->get(route('admin.funding.index'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');

        // 5. Pembina CANNOT access admin area
        $this->actingAs($this->pembina)
            ->get(route('admin.reports.realization'))
            ->assertRedirect(route('dosen.dashboard'))
            ->assertSessionHas('error');
    }
}
