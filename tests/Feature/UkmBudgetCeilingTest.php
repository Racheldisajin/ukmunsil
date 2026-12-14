<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmBudget;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UkmBudgetCeilingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $bendahara;

    private User $student;

    private User $dosen;

    private Ukm $ukm;

    private Period $period;

    protected function setUp(): void
    {
        parent::setUp();

        $this->period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Seni Musik',
            'slug' => 'seni-musik',
            'description' => 'Bidang musik',
        ]);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->bendahara = User::factory()->create([
            'role' => User::ROLE_BENDAHARA,
        ]);

        $this->student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220102001',
            'phone' => '081234567890',
        ]);

        $this->dosen = User::factory()->create([
            'role' => User::ROLE_DOSEN,
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Paduan Suara',
            'slug' => 'ukm-paduan-suara',
            'description' => 'Paduan suara mahasiswa',
            'category_id' => $category->id,
            'leader_id' => $this->student->id,
            'advisor_id' => $this->dosen->id,
            'status' => Ukm::STATUS_PUBLISHED,
            'is_active' => true,
        ]);

        UkmPeriodRepresentative::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'name' => $this->student->name,
            'nim' => $this->student->nip_nim,
            'phone' => $this->student->phone,
            'position' => 'Ketua / Penanggung Jawab',
        ]);
    }

    public function test_admin_and_bendahara_can_access_budget_index(): void
    {
        $responseAdmin = $this->actingAs($this->admin)->get(route('admin.budgets.index'));
        $responseAdmin->assertOk();
        $responseAdmin->assertSee('Plafon Pagu Anggaran Tahunan UKM');
        $responseAdmin->assertSee($this->ukm->name);

        $responseBendahara = $this->actingAs($this->bendahara)->get(route('admin.budgets.index'));
        $responseBendahara->assertOk();
        $responseBendahara->assertSee('Plafon Pagu Anggaran Tahunan UKM');
    }

    public function test_non_finance_staff_cannot_access_budget_index(): void
    {
        $responseStudent = $this->actingAs($this->student)->get(route('admin.budgets.index'));
        $responseStudent->assertRedirect(route('mahasiswa.dashboard'));

        $responseDosen = $this->actingAs($this->dosen)->get(route('admin.budgets.index'));
        $responseDosen->assertRedirect(route('dosen.dashboard'));
    }

    public function test_admin_can_update_individual_ukm_budget_ceiling(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.budgets.update', $this->ukm), [
            'period_id' => $this->period->id,
            'allocated_amount' => 25000000,
            'notes' => 'Pagu pagelaran festival dan operasional tahunan',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('ukm_budgets', [
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'allocated_amount' => 25000000,
            'notes' => 'Pagu pagelaran festival dan operasional tahunan',
            'set_by' => $this->admin->id,
        ]);

        $this->assertEquals(25000000, $this->ukm->getAllocatedBudget($this->period));
        $this->assertEquals(25000000, $this->ukm->getRemainingBudget($this->period));
    }

    public function test_admin_can_batch_update_budget_ceilings(): void
    {
        $category = Category::first();
        $ukm2 = Ukm::create([
            'name' => 'UKM Teater Kampus',
            'slug' => 'ukm-teater-kampus',
            'description' => 'Teater mahasiswa',
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.budgets.batch'), [
            'period_id' => $this->period->id,
            'default_amount' => 15000000,
            'apply_to' => 'all',
            'notes' => 'Pagu standar bantuan ormawa',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('ukm_budgets', [
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'allocated_amount' => 15000000,
            'notes' => 'Pagu standar bantuan ormawa',
        ]);

        $this->assertDatabaseHas('ukm_budgets', [
            'ukm_id' => $ukm2->id,
            'period_id' => $this->period->id,
            'allocated_amount' => 15000000,
            'notes' => 'Pagu standar bantuan ormawa',
        ]);
    }

    public function test_student_sees_budget_quota_on_funding_create(): void
    {
        // Alokasikan pagu 20 juta
        UkmBudget::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'allocated_amount' => 20000000,
            'set_by' => $this->admin->id,
        ]);

        // Catat proposal yang sudah disahkan 5 juta
        FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'title' => 'Pengadaan Kostum Padus',
            'description' => 'Pengadaan seragam panggung paduan suara',
            'amount_requested' => 5000000,
            'amount_approved' => 5000000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
        ]);

        $response = $this->actingAs($this->student)->get(route('mahasiswa.funding.create'));
        $response->assertOk();
        $response->assertSee('Status Pagu Anggaran Tahunan UKM');
        $response->assertSee('Rp 20.000.000'); // Plafon Pagu
        $response->assertSee('Rp 5.000.000');  // Telah Digunakan
        $response->assertSee('Rp 15.000.000'); // Sisa Pagu
        $response->assertSee('25%');           // Persentase penggunaan
    }

    public function test_admin_sees_budget_context_and_overbudget_warning_on_funding_show(): void
    {
        // Alokasikan pagu 10 juta
        UkmBudget::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'allocated_amount' => 10000000,
            'set_by' => $this->admin->id,
        ]);

        // Proposal lama 8 juta sudah disetujui
        FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'title' => 'Festival Paduan Suara Tahap 1',
            'description' => 'Tahap persiapan festival',
            'amount_requested' => 8000000,
            'amount_approved' => 8000000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
        ]);

        // Proposal baru 5 juta (akan overbudget karena total 8+5 = 13 juta > 10 juta)
        $newProposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'title' => 'Konser Dies Natalis',
            'description' => 'Penyelenggaraan konser padus',
            'amount_requested' => 5000000,
            'amount_approved' => null,
            'status' => FundingProposal::STATUS_REVIEWED_BY_LECTURER,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.funding.show', $newProposal));
        $response->assertOk();
        $response->assertSee('Plafon Pagu Anggaran');
        $response->assertSee('Rp 10.000.000'); // Total pagu
        $response->assertSee('Rp 8.000.000');  // Realisasi lain
        $response->assertSee('Peringatan Overbudget: Usulan ini melampaui plafon tahunan UKM!');
        $response->assertSee('Rp 3.000.000');  // Overbudget amount: (8 + 5) - 10 = 3 juta
    }

    public function test_budget_calculations_and_overbudget_detection_accuracy(): void
    {
        $budget = UkmBudget::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'allocated_amount' => 50000000,
            'set_by' => $this->admin->id,
        ]);

        $this->assertEquals(50000000, $budget->allocated_amount);
        $this->assertEquals(0, $budget->used_amount);
        $this->assertEquals(50000000, $budget->remaining_amount);
        $this->assertEquals(0.0, $budget->usage_percentage);
        $this->assertFalse($budget->isOverbudget());

        // Tambah proposal disahkan 20 juta
        FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'title' => 'Latihan Gabungan',
            'description' => 'Biaya pelatih dan aula',
            'amount_requested' => 20000000,
            'amount_approved' => 20000000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
        ]);

        $this->assertEquals(20000000, $budget->fresh()->used_amount);
        $this->assertEquals(30000000, $budget->fresh()->remaining_amount);
        $this->assertEquals(40.0, $budget->fresh()->usage_percentage);
        $this->assertFalse($budget->fresh()->isOverbudget());

        // Tambah proposal disahkan lagi 35 juta (total 55 juta -> overbudget 5 juta)
        FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->student->id,
            'title' => 'Tur Konser Nasional',
            'description' => 'Akomodasi tur',
            'amount_requested' => 35000000,
            'amount_approved' => 35000000,
            'status' => FundingProposal::STATUS_COMPLETED,
        ]);

        $this->assertEquals(55000000, $budget->fresh()->used_amount);
        $this->assertEquals(0, $budget->fresh()->remaining_amount);
        $this->assertEquals(110.0, $budget->fresh()->usage_percentage);
        $this->assertTrue($budget->fresh()->isOverbudget());
    }
}
