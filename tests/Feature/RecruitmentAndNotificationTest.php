<?php

namespace Tests\Feature;

use App\Models\AppNotification;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmApplicant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecruitmentAndNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public visitor can submit open recruitment registration and leader gets notified.
     */
    public function test_visitor_can_submit_ukm_application_and_leader_is_notified(): void
    {
        $category = Category::create([
            'name' => 'Seni Musik',
            'slug' => 'seni-musik',
        ]);

        $period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101001',
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Paduan Suara Mahasiswa',
            'slug' => 'ukm-paduan-suara',
            'category_id' => $category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // Visitor applies to the UKM
        $response = $this->post(route('ukm.apply', $ukm->slug), [
            'name' => 'Anisa Rahmawati',
            'nim' => '240102015',
            'email' => 'anisa.rahma@student.unsil.ac.id',
            'phone' => '081234567890',
            'faculty' => 'FKIP',
            'department' => 'Pendidikan Bahasa Inggris',
            'semester' => 1,
            'division_preference' => 'Soprano / Vokal',
            'reason' => 'Ingin menyalurkan hobi bernyanyi dan mengharumkan nama Universitas Siliwangi.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        // Check applicant record created in database
        $this->assertDatabaseHas('ukm_applicants', [
            'ukm_id' => $ukm->id,
            'period_id' => $period->id,
            'name' => 'Anisa Rahmawati',
            'nim' => '240102015',
            'email' => 'anisa.rahma@student.unsil.ac.id',
            'status' => UkmApplicant::STATUS_PENDING,
        ]);

        // Leader received in-app notification
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $leader->id,
            'type' => 'applicant',
            'is_read' => false,
        ]);
        $this->assertEquals(1, $leader->unreadNotificationsCount());
    }

    /**
     * Test UKM leader can view, accept applicant, and automatically add to organization structure.
     */
    public function test_ukm_leader_can_accept_applicant_and_add_to_structure(): void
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

        $leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220102005',
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Futsal',
            'slug' => 'ukm-futsal',
            'category_id' => $category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $applicant = UkmApplicant::create([
            'ukm_id' => $ukm->id,
            'period_id' => $period->id,
            'name' => 'Galih Firmansyah',
            'nim' => '240103009',
            'email' => 'galih@student.unsil.ac.id',
            'phone' => '085711223344',
            'faculty' => 'Teknik',
            'department' => 'Teknik Elektro',
            'semester' => 1,
            'division_preference' => 'Pemain / Atlet',
            'reason' => 'Pengalaman ikut kejurda SMA.',
            'status' => UkmApplicant::STATUS_PENDING,
        ]);

        // 1. Leader visits applicants page
        $this->actingAs($leader)
            ->get(route('mahasiswa.applicants.index'))
            ->assertStatus(200)
            ->assertSee('Galih Firmansyah')
            ->assertSee('240103009');

        // 2. Leader accepts applicant with add_to_structure
        $this->actingAs($leader)
            ->put(route('mahasiswa.applicants.update-status', $applicant->id), [
                'status' => 'accepted',
                'notes' => 'Lolos seleksi fisik dan wawancara.',
                'add_to_structure' => 1,
                'position' => 'Anggota Divisi Atlet',
            ])
            ->assertRedirect();

        $applicant->refresh();
        $this->assertEquals(UkmApplicant::STATUS_ACCEPTED, $applicant->status);
        $this->assertEquals('Lolos seleksi fisik dan wawancara.', $applicant->notes);

        // Verified candidate was automatically added to OrganizationMember
        $this->assertDatabaseHas('organization_members', [
            'ukm_id' => $ukm->id,
            'period_id' => $period->id,
            'name' => 'Galih Firmansyah',
            'nim' => '240103009',
            'position' => 'Anggota Divisi Atlet',
            'department_division' => 'Pemain / Atlet',
        ]);
    }

    /**
     * Test UKM leader can reject an applicant with notes.
     */
    public function test_ukm_leader_can_reject_applicant_with_notes(): void
    {
        $category = Category::create([
            'name' => 'Riset',
            'slug' => 'riset',
        ]);

        $period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220104001',
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Robotika',
            'slug' => 'ukm-robotika',
            'category_id' => $category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $applicant = UkmApplicant::create([
            'ukm_id' => $ukm->id,
            'period_id' => $period->id,
            'name' => 'Candra Wijaya',
            'nim' => '240104010',
            'email' => 'candra@student.unsil.ac.id',
            'phone' => '087812345678',
            'status' => UkmApplicant::STATUS_PENDING,
        ]);

        $this->actingAs($leader)
            ->put(route('mahasiswa.applicants.update-status', $applicant->id), [
                'status' => 'rejected',
                'notes' => 'Kuota divisi mikrokontroler telah terpenuhi.',
            ])
            ->assertRedirect();

        $applicant->refresh();
        $this->assertEquals(UkmApplicant::STATUS_REJECTED, $applicant->status);
        $this->assertEquals('Kuota divisi mikrokontroler telah terpenuhi.', $applicant->notes);
    }

    /**
     * Test UKM leader can export applicants to CSV.
     */
    public function test_ukm_leader_can_export_applicants_to_csv(): void
    {
        $category = Category::create([
            'name' => 'Media',
            'slug' => 'media',
        ]);

        $period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220105001',
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Pers Kampus',
            'slug' => 'ukm-pers-kampus',
            'category_id' => $category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        UkmApplicant::create([
            'ukm_id' => $ukm->id,
            'period_id' => $period->id,
            'name' => 'Dewi Anggita',
            'nim' => '240105020',
            'email' => 'dewi@student.unsil.ac.id',
            'phone' => '089912345678',
            'status' => UkmApplicant::STATUS_PENDING,
        ]);

        $response = $this->actingAs($leader)
            ->get(route('mahasiswa.applicants.export'));

        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'text/csv'));
    }

    /**
     * Test notifications center can mark notification as read and redirect.
     */
    public function test_notification_can_be_marked_as_read_and_redirects(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $notification = AppNotification::send(
            $user->id,
            'Pengajuan Disetujui Dosen Pembimbing',
            'Data UKM telah disetujui.',
            'approval',
            route('mahasiswa.dashboard')
        );

        $this->assertFalse($notification->is_read);

        // Click read
        $this->actingAs($user)
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('mahasiswa.dashboard'));

        $notification->refresh();
        $this->assertTrue($notification->is_read);
        $this->assertNotNull($notification->read_at);
    }

    /**
     * Test marking all notifications as read.
     */
    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_DOSEN]);

        AppNotification::send($user->id, 'Notif 1', 'Pesan 1');
        AppNotification::send($user->id, 'Notif 2', 'Pesan 2');

        $this->assertEquals(2, $user->unreadNotificationsCount());

        $this->actingAs($user)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertEquals(0, $user->unreadNotificationsCount());
    }
}
