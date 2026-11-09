<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeriodRepresentativeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that student access is strictly limited to the official UKM representative.
     */
    public function test_student_access_is_restricted_to_active_ukm_representative(): void
    {
        $category = Category::create([
            'name' => 'Olahraga',
            'slug' => 'olahraga',
        ]);

        $period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        // Student who is representative of UKM
        $leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220102001',
            'phone' => '081234567890',
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Basket',
            'slug' => 'ukm-basket',
            'category_id' => $category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // Student who is NOT a representative of any UKM
        $nonLeader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220102099',
            'phone' => '089999999999',
        ]);

        // 1. Leader student can access dashboard and structure
        $this->actingAs($leader)
            ->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('UKM Basket');

        $this->actingAs($leader)
            ->get(route('mahasiswa.structure.index'))
            ->assertStatus(200);

        // 2. Non-leader student cannot access structure management and gets redirected
        $this->actingAs($nonLeader)
            ->get(route('mahasiswa.structure.index'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');

        // 3. Non-leader student visiting dashboard sees the restricted notice
        $this->actingAs($nonLeader)
            ->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('Akun Anda Belum Terdaftar Sebagai Perwakilan UKM')
            ->assertSee('1 Mahasiswa Perwakilan / UKM');
    }

    /**
     * Test admin can view previous period student representatives and their contacts.
     */
    public function test_admin_can_view_previous_period_student_representatives_and_contacts(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $category = Category::create([
            'name' => 'Seni',
            'slug' => 'seni',
        ]);

        $pastPeriod = Period::create([
            'name' => '2024/2025',
            'start_year' => 2024,
            'end_year' => 2025,
            'is_active' => false,
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Karawitan',
            'slug' => 'ukm-karawitan',
            'category_id' => $category->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // Record a past representative contact for this UKM
        $rep = UkmPeriodRepresentative::create([
            'period_id' => $pastPeriod->id,
            'ukm_id' => $ukm->id,
            'name' => 'Mega Nur Anggraini',
            'nim' => '210102002',
            'department' => 'Pendidikan Bahasa',
            'phone' => '085711223302',
            'email' => 'mega@alumni.unsil.ac.id',
            'position' => 'Ketua Umum Demisioner',
        ]);

        // Admin visits past period representatives directory
        $response = $this->actingAs($admin)
            ->get(route('admin.periods.representatives', $pastPeriod->id));

        $response->assertStatus(200);
        $response->assertSee('Periode 2024/2025');
        $response->assertSee('Arsip Masa Bakti Sebelumnya');
        $response->assertSee('UKM Karawitan');
        $response->assertSee('Mega Nur Anggraini');
        $response->assertSee('210102002');
        $response->assertSee('085711223302');
        $response->assertSee('mega@alumni.unsil.ac.id');
    }

    /**
     * Test admin can update a representative contact for a period.
     */
    public function test_admin_can_update_previous_period_representative_contact(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $category = Category::create([
            'name' => 'Olahraga',
            'slug' => 'olahraga',
        ]);

        $pastPeriod = Period::create([
            'name' => '2023/2024',
            'start_year' => 2023,
            'end_year' => 2024,
            'is_active' => false,
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Taekwondo',
            'slug' => 'ukm-taekwondo',
            'category_id' => $category->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $rep = UkmPeriodRepresentative::create([
            'period_id' => $pastPeriod->id,
            'ukm_id' => $ukm->id,
            'name' => 'Nama Lama',
            'phone' => '0811111111',
            'email' => 'lama@student.unsil.ac.id',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.periods.representatives.update', [$pastPeriod->id, $rep->id]), [
                'name' => 'Bima Arya Wijaya',
                'nim' => '200102001',
                'department' => 'Pendidikan Jasmani',
                'phone' => '085712349999',
                'email' => 'bima.updated@alumni.unsil.ac.id',
                'position' => 'Ketua Umum Demisioner',
                'notes' => 'Kontak diperbarui oleh admin.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ukm_period_representatives', [
            'id' => $rep->id,
            'name' => 'Bima Arya Wijaya',
            'phone' => '085712349999',
            'email' => 'bima.updated@alumni.unsil.ac.id',
        ]);
    }

    /**
     * Test admin can register a representative contact for an UKM in a period.
     */
    public function test_admin_can_add_representative_for_ukm_in_period(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $category = Category::create([
            'name' => 'Riset',
            'slug' => 'riset',
        ]);

        $period = Period::create([
            'name' => '2024/2025',
            'start_year' => 2024,
            'end_year' => 2025,
            'is_active' => false,
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM KIM',
            'slug' => 'ukm-kim',
            'category_id' => $category->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.periods.representatives.store', $period->id), [
                'ukm_id' => $ukm->id,
                'name' => 'Saskia Larasati',
                'nim' => '210102021',
                'department' => 'Pendidikan Biologi',
                'phone' => '085711223321',
                'email' => 'saskia@alumni.unsil.ac.id',
                'position' => 'Ketua Umum Demisioner',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ukm_period_representatives', [
            'period_id' => $period->id,
            'ukm_id' => $ukm->id,
            'name' => 'Saskia Larasati',
            'nim' => '210102021',
            'phone' => '085711223321',
        ]);
    }

    /**
     * Test assigning leader in UserController syncs to active period representative.
     */
    public function test_assigning_leader_in_user_controller_syncs_to_active_period_representative(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $category = Category::create([
            'name' => 'Media',
            'slug' => 'media',
        ]);

        $activePeriod = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM SPOT Fotografi',
            'slug' => 'ukm-spot-fotografi',
            'category_id' => $category->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // Admin creates a student user and assigns this UKM
        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Dimas Arya',
                'email' => 'dimas.arya@ukm.ac.id',
                'password' => 'password123',
                'role' => User::ROLE_MAHASISWA,
                'nip_nim' => '230102007',
                'department' => 'Informatika',
                'phone' => '081234567007',
                'ukm_id' => $ukm->id,
            ])
            ->assertRedirect();

        $user = User::where('email', 'dimas.arya@ukm.ac.id')->first();
        $this->assertNotNull($user);

        // UKM leader is set
        $ukm->refresh();
        $this->assertEquals($user->id, $ukm->leader_id);

        // Active period representative is synced
        $this->assertDatabaseHas('ukm_period_representatives', [
            'period_id' => $activePeriod->id,
            'ukm_id' => $ukm->id,
            'user_id' => $user->id,
            'name' => 'Dimas Arya',
            'phone' => '081234567007',
        ]);
    }

    /**
     * Test that past period representative automatically loses management access
     * when their period is deactivated and another period becomes active.
     */
    public function test_past_period_representative_loses_management_access_when_period_becomes_inactive(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $category = Category::create([
            'name' => 'Olahraga',
            'slug' => 'olahraga-seni',
        ]);

        // Period 1: Currently active initially (2024/2025)
        $periodOld = Period::create([
            'name' => '2024/2025',
            'start_year' => 2024,
            'end_year' => 2025,
            'is_active' => true,
        ]);

        // Period 2: Future / upcoming period (2025/2026)
        $periodNew = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => false,
        ]);

        // Student A: Representative of Period Old
        $studentA = User::factory()->create([
            'name' => 'Ahmad Demisioner',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '2101001',
            'email' => 'ahmad.demis@unsil.ac.id',
        ]);

        // Student B: Representative for Period New
        $studentB = User::factory()->create([
            'name' => 'Budi Pengurus Baru',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '2201002',
            'email' => 'budi.baru@unsil.ac.id',
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Bulutangkis',
            'slug' => 'ukm-bulutangkis',
            'category_id' => $category->id,
            'leader_id' => $studentA->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // Register Student A for Period Old
        UkmPeriodRepresentative::create([
            'period_id' => $periodOld->id,
            'ukm_id' => $ukm->id,
            'user_id' => $studentA->id,
            'name' => $studentA->name,
            'nim' => $studentA->nip_nim,
            'email' => $studentA->email,
        ]);

        // Register Student B for Period New
        UkmPeriodRepresentative::create([
            'period_id' => $periodNew->id,
            'ukm_id' => $ukm->id,
            'user_id' => $studentB->id,
            'name' => $studentB->name,
            'nim' => $studentB->nip_nim,
            'email' => $studentB->email,
        ]);

        // STEP 1: While Period Old is active, Student A has full management access
        $this->actingAs($studentA)
            ->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('UKM Bulutangkis');

        $this->actingAs($studentA)
            ->get(route('mahasiswa.structure.index'))
            ->assertStatus(200);

        // STEP 2: Admin activates Period New (2025/2026)
        $this->actingAs($admin)
            ->post(route('admin.periods.set-active', $periodNew->id))
            ->assertRedirect();

        $ukm->refresh();
        $this->assertEquals($studentB->id, $ukm->leader_id);

        // STEP 3: Student A (demisioner) now CANNOT manage the UKM
        $this->actingAs($studentA)
            ->get(route('mahasiswa.structure.index'))
            ->assertRedirect(route('mahasiswa.dashboard'))
            ->assertSessionHas('error');

        // Student A sees Demisioner Card on dashboard
        $this->actingAs($studentA)
            ->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('Status: Demisioner')
            ->assertSee('Masa Bakti Kepengurusan Anda Telah Berakhir')
            ->assertSee('2024/2025');

        // STEP 4: Student B (new representative) has full active management access
        $this->actingAs($studentB)
            ->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertSee('UKM Bulutangkis')
            ->assertSee('Perwakilan Resmi (Ketua UKM)');

        $this->actingAs($studentB)
            ->get(route('mahasiswa.structure.index'))
            ->assertStatus(200);
    }

    /**
     * Test removing representative from active period clears leader_id and revokes access.
     */
    public function test_destroying_representative_in_active_period_revokes_ukm_leader_access(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $category = Category::create([
            'name' => 'Bahasa',
            'slug' => 'bahasa',
        ]);

        $period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '2301999',
            'email' => 'student.remove@unsil.ac.id',
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM English Club',
            'slug' => 'ukm-english-club',
            'category_id' => $category->id,
            'leader_id' => $student->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $rep = UkmPeriodRepresentative::create([
            'period_id' => $period->id,
            'ukm_id' => $ukm->id,
            'user_id' => $student->id,
            'name' => $student->name,
            'nim' => $student->nip_nim,
        ]);

        // Admin deletes representative from active period
        $this->actingAs($admin)
            ->delete(route('admin.periods.representatives.destroy', [$period->id, $rep->id]))
            ->assertRedirect();

        $ukm->refresh();
        $this->assertNull($ukm->leader_id);

        // Student now cannot manage structure
        $this->actingAs($student)
            ->get(route('mahasiswa.structure.index'))
            ->assertRedirect(route('mahasiswa.dashboard'));
    }
}
