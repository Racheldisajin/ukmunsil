<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiAdvisorAndRepresentativeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_ukm_with_multiple_dosen_advisors(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::create(['name' => 'Olahraga', 'slug' => 'olahraga']);

        $dosen1 = User::factory()->create(['role' => User::ROLE_DOSEN, 'name' => 'Dosen A']);
        $dosen2 = User::factory()->create(['role' => User::ROLE_DOSEN, 'name' => 'Dosen B']);
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'name' => 'Mahasiswa Ketua']);

        Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.ukms.store'), [
            'name' => 'UKM Bulutangkis',
            'category_id' => $category->id,
            'advisor_ids' => [$dosen1->id, $dosen2->id],
            'leader_id' => $student->id,
            'status' => 'draft',
        ]);

        $response->assertRedirect(route('admin.ukms.index'));

        $ukm = Ukm::where('name', 'UKM Bulutangkis')->first();
        $this->assertNotNull($ukm);
        $this->assertEquals($student->id, $ukm->leader_id);
        $this->assertCount(2, $ukm->advisors);
        $this->assertTrue($ukm->hasAdvisor($dosen1));
        $this->assertTrue($ukm->hasAdvisor($dosen2));
    }

    public function test_each_ukm_only_has_one_active_student_representative(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::create(['name' => 'Seni', 'slug' => 'seni']);

        $student1 = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $student2 = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $ukm = Ukm::create([
            'name' => 'UKM Musik',
            'slug' => 'ukm-musik',
            'category_id' => $category->id,
            'leader_id' => $student1->id,
            'status' => 'draft',
        ]);

        $this->assertEquals($student1->id, $ukm->fresh()->leader_id);

        // Assign student2 as leader of UKM Musik
        $this->actingAs($admin)->put(route('admin.ukms.update', $ukm->id), [
            'name' => 'UKM Musik',
            'category_id' => $category->id,
            'leader_id' => $student2->id,
            'status' => 'draft',
        ]);

        // UKM Musik now has student2 as exclusive representative
        $this->assertEquals($student2->id, $ukm->fresh()->leader_id);

        // Student1 is no longer leader of any UKM
        $this->assertNull($student1->fresh()->ukmAsLeader);
    }

    public function test_all_assigned_dosen_can_view_and_approve_ukm(): void
    {
        $category = Category::create(['name' => 'Sains', 'slug' => 'sains']);

        $dosen1 = User::factory()->create(['role' => User::ROLE_DOSEN]);
        $dosen2 = User::factory()->create(['role' => User::ROLE_DOSEN]);
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $ukm = Ukm::create([
            'name' => 'UKM Robotika',
            'slug' => 'ukm-robotika',
            'category_id' => $category->id,
            'leader_id' => $student->id,
            'status' => Ukm::STATUS_SUBMITTED_TO_LECTURER,
            'vision' => 'Visi Robotika',
            'mission' => 'Misi Robotika',
        ]);

        $ukm->advisors()->sync([$dosen1->id, $dosen2->id]);

        // Dosen 1 sees UKM on dashboard
        $this->actingAs($dosen1)
            ->get(route('dosen.dashboard'))
            ->assertStatus(200)
            ->assertSee('UKM Robotika');

        // Dosen 2 also sees UKM on dashboard
        $this->actingAs($dosen2)
            ->get(route('dosen.dashboard'))
            ->assertStatus(200)
            ->assertSee('UKM Robotika');

        // Dosen 2 can review detail
        $this->actingAs($dosen2)
            ->get(route('dosen.ukm.show', $ukm->id))
            ->assertStatus(200)
            ->assertSee('UKM Robotika');

        // Dosen 2 approves the submission
        $this->actingAs($dosen2)
            ->post(route('dosen.ukm.approve', $ukm->id), [
                'notes' => 'Disetujui oleh dosen kedua',
            ])
            ->assertRedirect(route('dosen.dashboard'));

        $this->assertEquals(Ukm::STATUS_APPROVED_BY_LECTURER, $ukm->fresh()->status);
    }

    public function test_student_submission_notifies_all_assigned_dosen(): void
    {
        $category = Category::create(['name' => 'Khusus', 'slug' => 'khusus']);

        $dosen1 = User::factory()->create(['role' => User::ROLE_DOSEN]);
        $dosen2 = User::factory()->create(['role' => User::ROLE_DOSEN]);
        $student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Pramuka',
            'slug' => 'ukm-pramuka',
            'category_id' => $category->id,
            'leader_id' => $student->id,
            'status' => Ukm::STATUS_DRAFT,
            'vision' => 'Visi Pramuka',
            'mission' => 'Misi Pramuka',
        ]);

        $ukm->advisors()->sync([$dosen1->id, $dosen2->id]);

        $this->actingAs($student)
            ->post(route('mahasiswa.submit'), [
                'submission_notes' => 'Siap direview',
            ])
            ->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertEquals(Ukm::STATUS_SUBMITTED_TO_LECTURER, $ukm->fresh()->status);

        // Verify both lecturers received notification
        $this->assertTrue(AppNotification::where('user_id', $dosen1->id)->where('type', 'submission')->exists());
        $this->assertTrue(AppNotification::where('user_id', $dosen2->id)->where('type', 'submission')->exists());
    }

    public function test_admin_can_assign_multiple_ukms_to_dosen_in_user_management(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::create(['name' => 'Umum', 'slug' => 'umum']);

        $ukm1 = Ukm::create(['name' => 'UKM A', 'slug' => 'ukm-a', 'category_id' => $category->id, 'status' => 'draft']);
        $ukm2 = Ukm::create(['name' => 'UKM B', 'slug' => 'ukm-b', 'category_id' => $category->id, 'status' => 'draft']);

        $dosen = User::factory()->create([
            'role' => User::ROLE_DOSEN,
            'email' => 'dosen.multi@unsil.ac.id',
        ]);

        $this->actingAs($admin)->put(route('admin.users.update', $dosen->id), [
            'name' => $dosen->name,
            'email' => $dosen->email,
            'role' => 'dosen',
            'guided_ukm_ids' => [$ukm1->id, $ukm2->id],
        ]);

        $this->assertCount(2, $dosen->fresh()->advisedUkms);
        $this->assertTrue($ukm1->fresh()->hasAdvisor($dosen));
        $this->assertTrue($ukm2->fresh()->hasAdvisor($dosen));
    }

    public function test_admin_users_index_renders_clean_role_badges(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'name' => 'Admin Utama']);
        $dosen = User::factory()->create(['role' => User::ROLE_DOSEN, 'name' => 'Dosen Utama']);
        $mhs = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'name' => 'Mahasiswa Utama']);

        $response = $this->actingAs($admin)->get(route('admin.users.index'));

        $response->assertStatus(200);
        $response->assertSee('Admin Kemahasiswaan');
        $response->assertSee('Dosen Pembimbing');
        $response->assertSee('Mahasiswa Pengurus');
        $response->assertSee('whitespace-nowrap');
        $response->assertSee('inline-flex');
    }

    public function test_admin_can_create_and_update_users_with_expanded_institutional_roles(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        // 1. Create a Katim Kemahasiswaan
        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Drs. H. Maman Suherman',
            'email' => 'katim.baru@ukm.ac.id',
            'password' => 'password123',
            'role' => User::ROLE_KATIM,
            'nip_nim' => '196904101994031002',
            'department' => 'Biro Kemahasiswaan',
            'phone' => '081122334455',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'email' => 'katim.baru@ukm.ac.id',
            'role' => User::ROLE_KATIM,
        ]);

        $createdUser = User::where('email', 'katim.baru@ukm.ac.id')->first();

        // 2. Update to WR 3
        $this->actingAs($admin)->put(route('admin.users.update', $createdUser), [
            'name' => 'Prof. Dr. Ir. H. Maman Suherman',
            'email' => 'katim.baru@ukm.ac.id',
            'role' => User::ROLE_WR3,
            'nip_nim' => '196904101994031002',
            'department' => 'Rektorat',
            'phone' => '081122334455',
        ])->assertRedirect();

        $this->assertEquals(User::ROLE_WR3, $createdUser->fresh()->role);

        // 3. Test filter by staff role
        $indexResponse = $this->actingAs($admin)->get(route('admin.users.index', ['role' => 'staff']));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Wakil Rektor III');
    }
}
