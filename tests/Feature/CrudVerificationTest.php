<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudVerificationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Period $activePeriod;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->activePeriod = Period::create([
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
    }

    public function test_admin_categories_full_crud(): void
    {
        $this->actingAs($this->admin);

        // Create
        $this->post(route('admin.categories.store'), [
            'name' => 'Seni Tari',
            'description' => 'Bidang seni tari tradisional',
            'color_theme' => 'amber',
        ])->assertRedirect();

        $created = Category::where('name', 'Seni Tari')->first();
        $this->assertNotNull($created);

        // Read
        $this->get(route('admin.categories.index'))
            ->assertStatus(200)
            ->assertSee('Seni Tari');

        // Update
        $this->put(route('admin.categories.update', $created), [
            'name' => 'Seni Tari & Musik',
            'description' => 'Updated desc',
            'color_theme' => 'teal',
        ])->assertRedirect();

        $this->assertDatabaseHas('categories', [
            'id' => $created->id,
            'name' => 'Seni Tari & Musik',
            'slug' => 'seni-tari-musik',
        ]);

        // Delete
        $this->delete(route('admin.categories.destroy', $created))->assertRedirect();
        $this->assertDatabaseMissing('categories', ['id' => $created->id]);
    }

    public function test_admin_periods_full_crud(): void
    {
        $this->actingAs($this->admin);

        // Create inactive period
        $this->post(route('admin.periods.store'), [
            'name' => '2027/2028',
            'start_year' => 2027,
            'end_year' => 2028,
            'is_active' => false,
        ])->assertRedirect();

        $period = Period::where('name', '2027/2028')->first();
        $this->assertNotNull($period);
        $this->assertFalse((bool) $period->is_active);

        // Read
        $this->get(route('admin.periods.index'))
            ->assertStatus(200)
            ->assertSee('2027/2028');

        // Update
        $this->put(route('admin.periods.update', $period), [
            'name' => '2027/2028 Revisi',
            'start_year' => 2027,
            'end_year' => 2028,
        ])->assertRedirect();

        $this->assertDatabaseHas('periods', [
            'id' => $period->id,
            'name' => '2027/2028 Revisi',
        ]);

        // Delete
        $this->delete(route('admin.periods.destroy', $period))->assertRedirect();
        $this->assertDatabaseMissing('periods', ['id' => $period->id]);
    }

    public function test_admin_users_full_crud_and_clear_dosen_guided_ukms(): void
    {
        $this->actingAs($this->admin);

        $ukm = Ukm::create([
            'name' => 'UKM Musik',
            'slug' => 'ukm-musik',
            'category_id' => $this->category->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // Create Dosen with guided UKM
        $this->post(route('admin.users.store'), [
            'name' => 'Dr. Dosen Test',
            'email' => 'dosen.crud@unsil.ac.id',
            'password' => 'secret123',
            'role' => User::ROLE_DOSEN,
            'nip_nim' => '198001012010121001',
            'guided_ukm_ids' => [$ukm->id],
        ])->assertRedirect();

        $dosen = User::where('email', 'dosen.crud@unsil.ac.id')->first();
        $this->assertNotNull($dosen);
        $this->assertCount(1, $dosen->advisedUkms);

        // Read
        $this->get(route('admin.users.index'))
            ->assertStatus(200)
            ->assertSee('Dr. Dosen Test');

        // Update with sync_guided_ukms=1 and NO guided_ukm_ids (unchecking all checkboxes)
        $this->put(route('admin.users.update', $dosen), [
            'name' => 'Dr. Dosen Updated',
            'email' => 'dosen.crud@unsil.ac.id',
            'role' => User::ROLE_DOSEN,
            'sync_guided_ukms' => '1',
        ])->assertRedirect();

        $dosen->refresh();
        $this->assertSame('Dr. Dosen Updated', $dosen->name);
        $this->assertCount(0, $dosen->advisedUkms);

        // Delete
        $this->delete(route('admin.users.destroy', $dosen))->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $dosen->id]);
    }

    public function test_admin_ukm_and_mahasiswa_activities_and_structure_crud(): void
    {
        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '230101010',
        ]);

        // Admin creates UKM
        $this->actingAs($this->admin)->post(route('admin.ukms.store'), [
            'name' => 'UKM Catur Unsil',
            'category_id' => $this->category->id,
            'leader_id' => $student->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.ukms.index'));

        $ukm = Ukm::where('name', 'UKM Catur Unsil')->first();
        $this->assertNotNull($ukm);

        // Admin updates UKM
        $this->actingAs($this->admin)->put(route('admin.ukms.update', $ukm), [
            'name' => 'UKM Catur Siliwangi',
            'category_id' => $this->category->id,
            'leader_id' => $student->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ])->assertRedirect(route('admin.ukms.index'));

        $this->assertDatabaseHas('ukms', ['id' => $ukm->id, 'name' => 'UKM Catur Siliwangi']);

        // Mahasiswa Activities CRUD
        $this->actingAs($student)->post(route('mahasiswa.activities.store'), [
            'title' => 'Turnamen Catur Internal',
            'category' => 'pelaksanaan_lomba',
            'period_id' => $this->activePeriod->id,
            'status' => 'upcoming',
            'location' => 'Aula Unsil',
            'impact_categories' => ['sosial'],
            'impact_description' => 'Membangun sportivitas dan solidaritas mahasiswa antar fakultas.',
        ])->assertRedirect();

        $activity = Activity::where('title', 'Turnamen Catur Internal')->first();
        $this->assertNotNull($activity);
        $this->assertSame($this->activePeriod->id, $activity->period_id);

        $this->actingAs($student)->put(route('mahasiswa.activities.update', $activity), [
            'title' => 'Turnamen Catur Nasional',
            'category' => 'lomba',
            'period_id' => $this->activePeriod->id,
            'status' => 'ongoing',
            'location' => 'GOR Siliwangi',
            'impact_categories' => ['sosial', 'kurikulum'],
            'impact_description' => 'Mengasah strategi analitis mahasiswa pada tingkat kejuaraan nasional.',
        ])->assertRedirect();

        $this->assertDatabaseHas('activities', [
            'id' => $activity->id,
            'title' => 'Turnamen Catur Nasional',
            'period_id' => $this->activePeriod->id,
        ]);

        $this->actingAs($student)->delete(route('mahasiswa.activities.destroy', $activity))->assertRedirect();
        $this->assertDatabaseMissing('activities', ['id' => $activity->id]);

        // Mahasiswa Structure CRUD
        $this->actingAs($student)->post(route('mahasiswa.structure.store'), [
            'period_id' => $this->activePeriod->id,
            'name' => 'Budi Pengurus',
            'nim' => '230101011',
            'position' => 'Sekretaris',
            'department_division' => 'BPH',
            'level' => 2,
        ])->assertRedirect();

        $member = OrganizationMember::where('name', 'Budi Pengurus')->first();
        $this->assertNotNull($member);

        $this->actingAs($student)->put(route('mahasiswa.structure.update', $member), [
            'period_id' => $this->activePeriod->id,
            'name' => 'Budi Sekretaris Umum',
            'nim' => '230101011',
            'position' => 'Sekretaris Umum',
            'department_division' => 'BPH',
            'level' => 2,
        ])->assertRedirect();

        $this->assertDatabaseHas('organization_members', [
            'id' => $member->id,
            'name' => 'Budi Sekretaris Umum',
        ]);

        $this->actingAs($student)->delete(route('mahasiswa.structure.destroy', $member))->assertRedirect();
        $this->assertDatabaseMissing('organization_members', ['id' => $member->id]);

        // Admin deletes UKM
        $this->actingAs($this->admin)->delete(route('admin.ukms.destroy', $ukm))->assertRedirect(route('admin.ukms.index'));
        $this->assertDatabaseMissing('ukms', ['id' => $ukm->id]);
    }
}
