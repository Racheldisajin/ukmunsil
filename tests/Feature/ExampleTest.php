<?php

namespace Tests\Feature;

use App\Models\Period;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Test the login page renders successfully with native authentication elements.
     */
    public function test_login_page_renders_with_native_auth(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Universitas Siliwangi');
        $response->assertSee('Alamat Email Kampus');
        $response->assertSee('Masuk ke Akun');
    }

    /**
     * Test period management by admin.
     */
    public function test_admin_can_manage_periods(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        // View periods page
        $response = $this->get('/admin/periods');
        $response->assertStatus(200);
        $response->assertSee('Tahun Periode Kepengurusan');

        // Store new period
        $storeResponse = $this->post('/admin/periods', [
            'name' => '2027/2028',
            'start_year' => 2027,
            'end_year' => 2028,
            'is_active' => false,
        ]);
        $storeResponse->assertRedirect();
        $this->assertDatabaseHas('periods', ['name' => '2027/2028']);

        $period = Period::where('name', '2027/2028')->first();

        // Update period
        $updateResponse = $this->put("/admin/periods/{$period->id}", [
            'name' => '2027/2028 Revisi',
            'start_year' => 2027,
            'end_year' => 2028,
            'is_active' => true,
        ]);
        $updateResponse->assertRedirect();
        $this->assertDatabaseHas('periods', ['name' => '2027/2028 Revisi', 'is_active' => true]);
    }
}
