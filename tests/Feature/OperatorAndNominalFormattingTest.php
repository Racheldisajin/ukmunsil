<?php

namespace Tests\Feature;

use App\Models\ActivityPermit;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperatorAndNominalFormattingTest extends TestCase
{
    use RefreshDatabase;

    private Period $period;

    private Category $category;

    private User $operator;

    private User $leader;

    private Ukm $ukm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->period = Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Olahraga',
            'slug' => 'olahraga',
            'color_theme' => 'emerald',
        ]);

        $this->operator = User::factory()->create([
            'name' => 'Operator Kemahasiswaan',
            'email' => 'operator@ukm.ac.id',
            'role' => User::ROLE_OPERATOR,
        ]);

        $this->leader = User::factory()->create([
            'name' => 'Ketua Taekwondo',
            'email' => 'ketua.tkd@student.unsil.ac.id',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101010',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Taekwondo Siliwangi',
            'slug' => 'ukm-taekwondo-siliwangi',
            'category_id' => $this->category->id,
            'leader_id' => $this->leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        UkmPeriodRepresentative::create([
            'period_id' => $this->period->id,
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->leader->id,
            'name' => $this->leader->name,
            'nim' => $this->leader->nip_nim,
            'email' => $this->leader->email,
            'position' => 'Ketua Umum',
        ]);
    }

    public function test_operator_can_log_in_and_render_dashboard_with_pending_non_ukm_permit(): void
    {
        ActivityPermit::create([
            'permit_number' => 'SIK-2026-NONUKM',
            'ukm_id' => null,
            'organizer_name' => 'Kepanitiaan Lomba Nasional',
            'organizer_type' => ActivityPermit::ORGANIZER_NON_UKM,
            'period_id' => $this->period->id,
            'user_id' => $this->leader->id,
            'type' => ActivityPermit::TYPE_INTERNAL,
            'title' => 'Seminar Kepemimpinan Mahasiswa',
            'location' => 'Gedung Mandala',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(5),
            'participant_count' => 120,
            'person_in_charge_name' => 'Ketua Taekwondo',
            'person_in_charge_nim' => '220101010',
            'person_in_charge_phone' => '081234567890',
            'status' => ActivityPermit::STATUS_PENDING,
        ]);

        // Login via standard login form
        $this->post(route('login.post'), [
            'email' => 'operator@ukm.ac.id',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Kepanitiaan Lomba Nasional');

        $this->get(route('admin.permits.index'))
            ->assertStatus(200)
            ->assertSee('Kepanitiaan Lomba Nasional');
    }

    public function test_mahasiswa_funding_show_renders_valid_lpj_route_for_approved_proposal(): void
    {
        $proposal = FundingProposal::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'user_id' => $this->leader->id,
            'title' => 'Kejuaraan Daerah Taekwondo',
            'amount_requested' => 5000000,
            'amount_approved' => 4500000,
            'status' => FundingProposal::STATUS_APPROVED_BY_ADMIN,
            'lpj_status' => FundingProposal::LPJ_STATUS_PENDING,
        ]);

        $this->actingAs($this->leader)
            ->get(route('mahasiswa.funding.show', $proposal))
            ->assertStatus(200)
            ->assertSee(route('mahasiswa.funding.lpj', $proposal), false)
            ->assertSee('data-nominal-input', false);
    }

    public function test_dot_formatted_nominal_inputs_are_normalized_across_funding_budget_finance_and_activity(): void
    {
        // 1. Operator sets UKM budget with dots
        $this->actingAs($this->operator)
            ->put(route('admin.budgets.update', $this->ukm), [
                'period_id' => $this->period->id,
                'allocated_amount' => '25.000.000',
                'notes' => 'Pagu TA 2026',
            ])->assertRedirect();

        $this->assertDatabaseHas('ukm_budgets', [
            'ukm_id' => $this->ukm->id,
            'allocated_amount' => 25000000,
        ]);

        // 2. Mahasiswa submits funding proposal, cash transaction, and paid activity with dots
        $this->actingAs($this->leader);

        $this->post(route('mahasiswa.funding.store'), [
            'title' => 'Pengajuan Dana Try Out',
            'amount_requested' => '5.500.000',
            'description' => 'Kebutuhan operasional kegiatan dan konsumsi atlet.',
        ])->assertRedirect();

        $this->assertDatabaseHas('funding_proposals', [
            'ukm_id' => $this->ukm->id,
            'amount_requested' => 5500000,
        ]);

        $this->post(route('mahasiswa.finance.transactions.store'), [
            'type' => 'income',
            'category' => 'Iuran Kas',
            'title' => 'Setoran kas pengurus',
            'amount' => '150.000',
            'transaction_date' => now()->format('Y-m-d'),
        ])->assertRedirect();

        $this->assertDatabaseHas('ukm_financial_transactions', [
            'ukm_id' => $this->ukm->id,
            'amount' => 150000,
        ]);

        $this->post(route('mahasiswa.activities.store'), [
            'title' => 'Kejuaraan Terbuka',
            'category' => 'lomba',
            'status' => 'upcoming',
            'impact_categories' => ['ekonomi'],
            'impact_description' => 'Pemasukan acara dan keterlibatan sponsor lokal.',
            'is_paid' => '1',
            'ticket_price' => '25.000',
        ])->assertRedirect();

        $this->assertDatabaseHas('activities', [
            'ukm_id' => $this->ukm->id,
            'ticket_price' => 25000,
        ]);
    }
}
