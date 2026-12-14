<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityPermit;
use App\Models\AppNotification;
use App\Models\ApprovalLog;
use App\Models\Category;
use App\Models\FundingProposal;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmApplicant;
use App\Models\UkmDocument;
use App\Models\UkmFinancialTransaction;
use App\Models\UkmMemberDue;
use App\Models\User;
use Database\Seeders\ZeroDummySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ZeroDummyStateTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_pages_render_with_zero_dummy_transactions_and_active_ukm_menus(): void
    {
        $this->seed(ZeroDummySeeder::class);

        // Master data & 1-to-1 UKM <-> Pengurus / Dosen Pembimbing assignments preserved (33 each)
        $this->assertGreaterThan(0, User::count());
        $this->assertSame(33, Ukm::count());
        $this->assertSame(33, User::where('role', User::ROLE_MAHASISWA)->count());
        $this->assertSame(33, User::whereIn('role', [User::ROLE_DOSEN, User::ROLE_PEMBINA])->count());
        $this->assertSame(33, Ukm::whereNotNull('leader_id')->distinct('leader_id')->count('leader_id'));
        $this->assertSame(33, Ukm::whereNotNull('advisor_id')->distinct('advisor_id')->count('advisor_id'));
        $this->assertGreaterThan(0, Category::count());
        $this->assertGreaterThan(0, Period::count());

        // All transactional / dummy counts are 0
        $this->assertSame(0, Activity::count());
        $this->assertSame(0, ActivityPermit::count());
        $this->assertSame(0, FundingProposal::count());
        $this->assertSame(0, OrganizationMember::count());
        $this->assertSame(0, UkmDocument::count());
        $this->assertSame(0, UkmApplicant::count());
        $this->assertSame(0, UkmFinancialTransaction::count());
        $this->assertSame(0, UkmMemberDue::count());
        $this->assertSame(0, ApprovalLog::count());
        $this->assertSame(0, AppNotification::count());

        // Public routes
        foreach ([
            route('home'),
            route('ukm.index'),
            route('events.index'),
            route('activities.index'),
            route('sik.verify'),
            route('oprec.index'),
            route('oprec.check-status'),
            route('login'),
            route('roles.index'),
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }

        // Admin routes
        $admin = User::where('email', 'admin@ukm.ac.id')->firstOrFail();
        $this->actingAs($admin);

        foreach ([
            route('admin.dashboard'),
            route('admin.submissions.index'),
            route('admin.ukms.index'),
            route('admin.categories.index'),
            route('admin.periods.index'),
            route('admin.users.index'),
            route('admin.funding.index'),
            route('admin.budgets.index'),
            route('admin.reports.index'),
            route('admin.reports.realization'),
            route('admin.activities.index'),
            route('admin.documents.index'),
            route('admin.permits.index'),
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }

        // Dosen routes (each seeded lecturer holds strictly 1 UKM, not all 33)
        $dosen = User::where('email', 'dosen@ukm.ac.id')->firstOrFail();
        $dosen2 = User::where('email', 'dosen2@ukm.ac.id')->firstOrFail();
        $this->assertSame(1, $dosen->advisedUkms()->count());
        $this->assertSame(1, Ukm::where('advisor_id', $dosen->id)->count());
        $this->assertSame(1, $dosen2->advisedUkms()->count());
        $this->assertSame(1, Ukm::where('advisor_id', $dosen2->id)->count());

        $this->actingAs($dosen);

        foreach ([
            route('dosen.dashboard'),
            route('dosen.ukms.index'),
            route('dosen.funding.index'),
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }

        // Mahasiswa routes (each student leader holds strictly 1 UKM)
        $mahasiswa = User::where('email', 'mahasiswa@ukm.ac.id')->firstOrFail();
        $this->assertSame(1, Ukm::where('leader_id', $mahasiswa->id)->count());
        $this->actingAs($mahasiswa);

        $this->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertDontSee('Akun Anda Belum Terdaftar Sebagai Perwakilan UKM')
            ->assertSee('Edit Profil UKM');

        foreach ([
            route('mahasiswa.profile.edit'),
            route('mahasiswa.structure.index'),
            route('mahasiswa.accounts.index'),
            route('mahasiswa.applicants.index'),
            route('mahasiswa.activities.index'),
            route('mahasiswa.documents.index'),
            route('mahasiswa.funding.index'),
            route('mahasiswa.funding.create'),
            route('mahasiswa.permits.index'),
            route('mahasiswa.permits.create'),
            route('mahasiswa.finance.index'),
            route('sik.verify'),
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }
}
