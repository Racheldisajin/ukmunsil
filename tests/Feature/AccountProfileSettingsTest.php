<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\OrganizationMember;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmPeriodRepresentative;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountProfileSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_account_settings(): void
    {
        $this->get(route('account.edit'))
            ->assertRedirect(route('login'));

        $this->put(route('account.update'), ['name' => 'Guest'])
            ->assertRedirect(route('login'));

        $this->put(route('account.password.update'), [
            'current_password' => 'password',
            'password' => 'newpass123',
            'password_confirmation' => 'newpass123',
        ])->assertRedirect(route('login'));
    }

    public function test_all_user_roles_can_access_personal_account_settings(): void
    {
        $roles = [
            User::ROLE_ADMIN,
            User::ROLE_OPERATOR,
            User::ROLE_BENDAHARA,
            User::ROLE_KATIM,
            User::ROLE_WR3,
            User::ROLE_DOSEN,
            User::ROLE_PEMBINA,
            User::ROLE_MAHASISWA,
        ];

        foreach ($roles as $index => $role) {
            $user = User::factory()->create([
                'role' => $role,
                'email' => "role-user-{$index}@unsil.ac.id",
            ]);

            $this->actingAs($user)
                ->get(route('account.edit'))
                ->assertOk()
                ->assertSee('Biodata Pribadi Pemilik Akun')
                ->assertSee('Keamanan &amp; Kata Sandi', false)
                ->assertSee($user->name)
                ->assertSee($user->email);
        }
    }

    public function test_user_can_update_personal_biodata_and_cannot_escalate_role(): void
    {
        $otherUser = User::factory()->create([
            'email' => 'taken@unsil.ac.id',
        ]);

        $user = User::factory()->create([
            'role' => User::ROLE_DOSEN,
            'name' => 'Dosen Lama',
            'email' => 'dosen.lama@unsil.ac.id',
            'nip_nim' => '198001012005011001',
            'department' => 'Informatika',
            'phone' => '081111111111',
        ]);

        // Duplicate email rejected
        $this->actingAs($user)
            ->put(route('account.update'), [
                'name' => 'Dosen Baru',
                'email' => $otherUser->email,
            ])
            ->assertSessionHasErrors('email');

        // Valid update with attempted role tampering
        $this->actingAs($user)
            ->put(route('account.update'), [
                'name' => 'Dr. Dosen Baru, M.T.',
                'email' => 'dosen.baru@unsil.ac.id',
                'nip_nim' => '198001012005011999',
                'department' => 'Fakultas Teknik',
                'phone' => '082222222222',
                'role' => User::ROLE_ADMIN,
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('success');

        $fresh = $user->fresh();
        $this->assertSame('Dr. Dosen Baru, M.T.', $fresh->name);
        $this->assertSame('dosen.baru@unsil.ac.id', $fresh->email);
        $this->assertSame('198001012005011999', $fresh->nip_nim);
        $this->assertSame('Fakultas Teknik', $fresh->department);
        $this->assertSame('082222222222', $fresh->phone);
        $this->assertSame(User::ROLE_DOSEN, $fresh->role);
    }

    public function test_user_can_upload_replace_and_remove_circular_avatar_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'role' => User::ROLE_KATIM,
        ]);

        $firstFile = UploadedFile::fake()->image('avatar-one.jpg', 200, 200);

        $this->actingAs($user)
            ->put(route('account.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $firstFile,
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('success');

        $firstPath = $user->fresh()->avatar;
        $this->assertNotNull($firstPath);
        Storage::disk('public')->assertExists($firstPath);
        $this->assertStringContainsString('/storage/', $user->fresh()->getAvatarUrl());

        // Replace with new avatar: previous local file should be deleted
        $secondFile = UploadedFile::fake()->image('avatar-two.png', 200, 200);

        $this->actingAs($user->fresh())
            ->put(route('account.update'), [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $secondFile,
            ])
            ->assertRedirect(route('account.edit'));

        $secondPath = $user->fresh()->avatar;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Remove avatar back to initials
        $this->actingAs($user->fresh())
            ->delete(route('account.avatar.destroy'))
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('success');

        $this->assertNull($user->fresh()->avatar);
        Storage::disk('public')->assertMissing($secondPath);
        $this->assertStringContainsString('rounded=true', $user->fresh()->getAvatarUrl());
    }

    public function test_personal_biodata_update_syncs_active_period_representative_and_member_only(): void
    {
        $category = Category::create([
            'name' => 'Teknologi',
            'slug' => 'teknologi',
        ]);

        $pastPeriod = Period::create([
            'name' => '2024/2025',
            'start_year' => 2024,
            'end_year' => 2025,
            'is_active' => false,
        ]);

        $activePeriod = Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Nama Awal',
            'email' => 'awal@unsil.ac.id',
            'nip_nim' => '237006001',
            'department' => 'Informatika',
            'phone' => '081200000001',
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Robotika',
            'slug' => 'ukm-robotika',
            'category_id' => $category->id,
            'leader_id' => $student->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $pastRep = UkmPeriodRepresentative::create([
            'period_id' => $pastPeriod->id,
            'ukm_id' => $ukm->id,
            'user_id' => $student->id,
            'name' => 'Nama Arsip Lama',
            'nim' => '237006001',
            'department' => 'Informatika',
            'phone' => '081200000001',
            'email' => 'awal@unsil.ac.id',
            'position' => 'Ketua UKM',
        ]);

        $activeRep = UkmPeriodRepresentative::create([
            'period_id' => $activePeriod->id,
            'ukm_id' => $ukm->id,
            'user_id' => $student->id,
            'name' => 'Nama Awal',
            'nim' => '237006001',
            'department' => 'Informatika',
            'phone' => '081200000001',
            'email' => 'awal@unsil.ac.id',
            'position' => 'Ketua UKM',
        ]);

        $activeMember = OrganizationMember::create([
            'ukm_id' => $ukm->id,
            'period_id' => $activePeriod->id,
            'user_id' => $student->id,
            'name' => 'Nama Awal',
            'nim' => '237006001',
            'position' => 'Ketua Umum',
            'department_division' => 'BPH',
            'level' => 1,
            'order' => 1,
            'phone' => '081200000001',
            'email' => 'awal@unsil.ac.id',
        ]);

        $this->actingAs($student)
            ->put(route('account.update'), [
                'name' => 'Nama Pribadi Terkini',
                'email' => 'terkini@unsil.ac.id',
                'nip_nim' => '237006999',
                'department' => 'Sistem Informasi',
                'phone' => '085612341234',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('success');

        $this->assertSame('Nama Pribadi Terkini', $activeRep->fresh()->name);
        $this->assertSame('237006999', $activeRep->fresh()->nim);
        $this->assertSame('Sistem Informasi', $activeRep->fresh()->department);
        $this->assertSame('085612341234', $activeRep->fresh()->phone);
        $this->assertSame('terkini@unsil.ac.id', $activeRep->fresh()->email);

        $this->assertSame('Nama Pribadi Terkini', $activeMember->fresh()->name);
        $this->assertSame('237006999', $activeMember->fresh()->nim);
        $this->assertSame('085612341234', $activeMember->fresh()->phone);
        $this->assertSame('terkini@unsil.ac.id', $activeMember->fresh()->email);

        // Historical period representative should remain untouched
        $this->assertSame('Nama Arsip Lama', $pastRep->fresh()->name);
        $this->assertSame('awal@unsil.ac.id', $pastRep->fresh()->email);
    }

    public function test_user_can_update_password_only_with_valid_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($user)
            ->put(route('account.password.update'), [
                'current_password' => 'wrong-pass',
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('secret123', $user->fresh()->password));

        $this->actingAs($user)
            ->put(route('account.password.update'), [
                'current_password' => 'secret123',
                'password' => 'newsecret123',
                'password_confirmation' => 'newsecret123',
            ])
            ->assertRedirect(route('account.edit'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('newsecret123', $user->fresh()->password));
    }
}
