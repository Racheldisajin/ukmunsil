<?php

namespace Tests\Feature;

use App\Models\Period;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesOverviewTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $dosen;

    private User $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'email' => 'admin@ukm.ac.id',
        ]);

        $this->dosen = User::factory()->create([
            'role' => User::ROLE_DOSEN,
            'email' => 'dosen@ukm.ac.id',
        ]);

        $this->mahasiswa = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'email' => 'mahasiswa@ukm.ac.id',
        ]);
    }

    public function test_guest_can_access_roles_overview_page(): void
    {
        $response = $this->get(route('roles.index'));

        $response->assertOk();
        $response->assertSee('Rekapan Peran &amp; Hak Akses Pengguna', false);
        $response->assertSee('Admin Kemahasiswaan');
        $response->assertSee('Dosen Pembina');
        $response->assertSee('Ketua UKM');
        $response->assertSee('Matriks Wewenang &amp; Hak Akses Peran', false);
    }

    public function test_authenticated_user_can_access_roles_overview_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('roles.index'));

        $response->assertOk();
        $response->assertSee('Ke Dashboard Saya');
        $response->assertSee('Login Cepat');
    }

    public function test_roles_overview_can_be_filtered_by_role_group(): void
    {
        $responseMahasiswa = $this->get(route('roles.index', ['role' => 'mahasiswa']));
        $responseMahasiswa->assertOk();
        $responseMahasiswa->assertSee($this->mahasiswa->name);

        $responseDosen = $this->get(route('roles.index', ['role' => 'dosen']));
        $responseDosen->assertOk();
        $responseDosen->assertSee($this->dosen->name);
    }

    public function test_quick_login_redirects_appropriately_for_each_role(): void
    {
        $responseAdmin = $this->get(route('quick-login', 'admin'));
        $responseAdmin->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);

        $responseDosen = $this->get(route('quick-login', 'dosen'));
        $responseDosen->assertRedirect(route('dosen.dashboard'));
        $this->assertAuthenticatedAs($this->dosen);

        $responseMahasiswa = $this->get(route('quick-login', 'mahasiswa'));
        $responseMahasiswa->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticatedAs($this->mahasiswa);
    }
}
