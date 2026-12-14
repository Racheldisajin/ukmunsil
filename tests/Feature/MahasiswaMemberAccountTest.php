<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmDocument;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MahasiswaMemberAccountTest extends TestCase
{
    use RefreshDatabase;

    private Period $period;

    private Category $category;

    private User $leaderA;

    private Ukm $ukmA;

    private User $leaderB;

    private Ukm $ukmB;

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
            'name' => 'Kesenian',
            'slug' => 'kesenian',
            'color_theme' => 'emerald',
        ]);

        $this->leaderA = User::factory()->create([
            'name' => 'Ketua UKM Tari',
            'email' => 'ketua.tari@student.unsil.ac.id',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101001',
        ]);

        $this->ukmA = Ukm::create([
            'name' => 'UKM Tari Tradisional',
            'slug' => 'ukm-tari-tradisional',
            'category_id' => $this->category->id,
            'leader_id' => $this->leaderA->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        UkmPeriodRepresentative::create([
            'period_id' => $this->period->id,
            'ukm_id' => $this->ukmA->id,
            'user_id' => $this->leaderA->id,
            'name' => $this->leaderA->name,
            'nim' => $this->leaderA->nip_nim,
            'email' => $this->leaderA->email,
            'position' => 'Ketua Umum',
        ]);

        $this->leaderB = User::factory()->create([
            'name' => 'Ketua UKM Musik',
            'email' => 'ketua.musik@student.unsil.ac.id',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101002',
        ]);

        $this->ukmB = Ukm::create([
            'name' => 'UKM Musik Kampus',
            'slug' => 'ukm-musik-kampus',
            'category_id' => $this->category->id,
            'leader_id' => $this->leaderB->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);
    }

    public function test_leader_can_create_member_and_officer_accounts_and_they_can_log_in(): void
    {
        $this->actingAs($this->leaderA);

        $this->get(route('mahasiswa.accounts.index'))
            ->assertStatus(200)
            ->assertSee('Tambah Akun Anggota');

        // 1. Create Sekretaris account with Document upload access
        $this->post(route('mahasiswa.accounts.store'), [
            'name' => 'Nadia Sekretaris',
            'email' => 'nadia.sekre@student.unsil.ac.id',
            'password' => 'rahasia123',
            'nip_nim' => '230101055',
            'department' => 'Pendidikan Bahasa',
            'phone' => '081234567890',
            'position' => 'Sekretaris Umum',
            'department_division' => 'BPH',
            'level' => 2,
            'can_upload_document' => '1',
            'upload_role_notes' => 'Pengelola arsip SK dan proposal',
        ])->assertRedirect();

        $sekreUser = User::where('email', 'nadia.sekre@student.unsil.ac.id')->first();
        $this->assertNotNull($sekreUser);
        $this->assertSame(User::ROLE_MAHASISWA, $sekreUser->role);
        $this->assertTrue(Hash::check('rahasia123', $sekreUser->password));

        $this->assertDatabaseHas('organization_members', [
            'ukm_id' => $this->ukmA->id,
            'period_id' => $this->period->id,
            'user_id' => $sekreUser->id,
            'position' => 'Sekretaris Umum',
            'can_upload_document' => true,
            'can_upload_activity' => false,
        ]);

        // 2. Create Anggota Biasa account without upload permissions
        $this->post(route('mahasiswa.accounts.store'), [
            'name' => 'Raka Anggota',
            'email' => 'raka.anggota@student.unsil.ac.id',
            'password' => 'member123',
            'nip_nim' => '240101088',
            'position' => 'Anggota Biasa',
            'department_division' => 'Anggota',
            'level' => 4,
        ])->assertRedirect();

        $anggotaUser = User::where('email', 'raka.anggota@student.unsil.ac.id')->first();
        $this->assertNotNull($anggotaUser);

        // Verify Sekretaris can log in, see UKM dashboard, upload documents, but CANNOT manage accounts
        $this->actingAs($sekreUser);
        $this->get(route('mahasiswa.dashboard'))
            ->assertStatus(200)
            ->assertSee($this->ukmA->name);
        $this->get(route('mahasiswa.documents.index'))->assertStatus(200);
        $this->get(route('mahasiswa.accounts.index'))->assertRedirect(route('mahasiswa.dashboard'));

        // Verify Anggota Biasa can access dashboard, but cannot access accounts or structure
        $this->actingAs($anggotaUser);
        $this->get(route('mahasiswa.dashboard'))->assertStatus(200);
        $this->get(route('mahasiswa.accounts.index'))->assertRedirect(route('mahasiswa.dashboard'));
        $this->get(route('mahasiswa.structure.index'))->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_leader_can_provision_account_for_existing_structure_member_update_password_and_delete(): void
    {
        $memberWithoutUser = OrganizationMember::create([
            'ukm_id' => $this->ukmA->id,
            'period_id' => $this->period->id,
            'name' => 'Bagus Bendahara',
            'nim' => '230101077',
            'position' => 'Bendahara Umum',
            'department_division' => 'BPH',
            'level' => 2,
            'order' => 1,
        ]);

        $this->actingAs($this->leaderA);

        // Provision account for existing structure member
        $this->post(route('mahasiswa.accounts.store'), [
            'member_id' => $memberWithoutUser->id,
            'name' => 'Bagus Bendahara',
            'email' => 'bagus.bendahara@student.unsil.ac.id',
            'password' => 'awal1234',
            'nip_nim' => '230101077',
            'department' => 'Akuntansi',
            'position' => 'Bendahara Umum',
            'department_division' => 'BPH',
            'level' => 2,
            'can_upload_activity' => '1',
            'can_upload_document' => '1',
        ])->assertRedirect();

        $memberWithoutUser->refresh();
        $this->assertNotNull($memberWithoutUser->user_id);
        $this->assertTrue((bool) $memberWithoutUser->can_upload);

        // Update profile & reset password
        $this->put(route('mahasiswa.accounts.update', $memberWithoutUser), [
            'name' => 'Bagus Bendahara Utama',
            'email' => 'bagus.bendahara@student.unsil.ac.id',
            'password' => 'baru5678',
            'nip_nim' => '230101077',
            'department' => 'Akuntansi',
            'position' => 'Bendahara I',
            'department_division' => 'BPH',
            'level' => 2,
        ])->assertRedirect();

        $createdUser = $memberWithoutUser->user()->firstOrFail();
        $this->assertSame('Bagus Bendahara Utama', $createdUser->name);
        $this->assertTrue(Hash::check('baru5678', $createdUser->password));
        $this->assertSame('Bendahara I', $memberWithoutUser->fresh()->position);

        // Delete member & unused student user cleanly
        $this->delete(route('mahasiswa.accounts.destroy', $memberWithoutUser))->assertRedirect();
        $this->assertDatabaseMissing('organization_members', ['id' => $memberWithoutUser->id]);
        $this->assertDatabaseMissing('users', ['id' => $createdUser->id]);
    }

    public function test_deleting_member_with_authored_documents_preserves_user_and_ukm_documents(): void
    {
        $memberUser = User::factory()->create([
            'name' => 'Humas Tari',
            'email' => 'humas.tari@student.unsil.ac.id',
            'role' => User::ROLE_MAHASISWA,
        ]);

        $member = OrganizationMember::create([
            'ukm_id' => $this->ukmA->id,
            'period_id' => $this->period->id,
            'user_id' => $memberUser->id,
            'name' => $memberUser->name,
            'email' => $memberUser->email,
            'position' => 'Kepala Divisi Humas',
            'department_division' => 'Humas',
            'level' => 3,
            'can_upload_document' => true,
        ]);

        $doc = UkmDocument::create([
            'ukm_id' => $this->ukmA->id,
            'user_id' => $memberUser->id,
            'title' => 'SK Pengurus Tari',
            'category' => 'SK',
            'file_path' => 'documents/sk-tari.pdf',
            'file_name' => 'sk-tari.pdf',
            'file_size' => 1024,
        ]);

        $this->actingAs($this->leaderA)
            ->delete(route('mahasiswa.accounts.destroy', $member))
            ->assertRedirect();

        $this->assertDatabaseMissing('organization_members', ['id' => $member->id]);
        $this->assertDatabaseHas('ukm_documents', ['id' => $doc->id]);
        $this->assertDatabaseHas('users', ['id' => $memberUser->id]);
    }

    public function test_leader_cannot_modify_or_delete_members_from_another_ukm(): void
    {
        $otherMemberUser = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'email' => 'member.a@student.unsil.ac.id',
        ]);

        $memberA = OrganizationMember::create([
            'ukm_id' => $this->ukmA->id,
            'period_id' => $this->period->id,
            'user_id' => $otherMemberUser->id,
            'name' => $otherMemberUser->name,
            'email' => $otherMemberUser->email,
            'position' => 'Anggota Biasa',
            'department_division' => 'Anggota',
            'level' => 4,
        ]);

        $this->actingAs($this->leaderB);

        $this->put(route('mahasiswa.accounts.update', $memberA), [
            'name' => 'Dibajak',
            'email' => $otherMemberUser->email,
            'position' => 'Anggota Biasa',
            'department_division' => 'Anggota',
            'level' => 4,
        ])->assertStatus(403);

        $this->delete(route('mahasiswa.accounts.destroy', $memberA))
            ->assertStatus(403);
    }
}
