<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ActivityGalleryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $operator;

    private User $wr3;

    private User $katim;

    private User $bendahara;

    private User $dosen;

    private User $mahasiswa;

    private Ukm $ukm;

    private Period $period;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->period = Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Seni Musik',
            'slug' => 'seni-musik',
        ]);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR,
        ]);

        $this->wr3 = User::factory()->create([
            'role' => User::ROLE_WR3,
        ]);

        $this->katim = User::factory()->create([
            'role' => User::ROLE_KATIM,
        ]);

        $this->bendahara = User::factory()->create([
            'role' => User::ROLE_BENDAHARA,
        ]);

        $this->dosen = User::factory()->create([
            'role' => User::ROLE_DOSEN,
        ]);

        $this->mahasiswa = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Musik Unsil',
            'slug' => 'ukm-musik-unsil',
            'category_id' => $category->id,
            'status' => Ukm::STATUS_PUBLISHED,
            'leader_id' => $this->mahasiswa->id,
        ]);
    }

    public function test_all_university_staff_roles_can_access_activity_gallery_monitoring(): void
    {
        $rolesToTest = [
            $this->admin,
            $this->operator,
            $this->wr3,
            $this->katim,
            $this->bendahara,
        ];

        foreach ($rolesToTest as $user) {
            $response = $this->actingAs($user)->get(route('admin.activities.index'));
            $response->assertOk();
            $response->assertSee('Galeri & Dokumentasi Kegiatan');
            $response->assertSee('Total Agenda');
        }
    }

    public function test_dosen_pembina_is_prohibited_from_accessing_admin_activity_gallery(): void
    {
        // Dosen Pembina is excluded as requested ("kecuali dosen bina")
        $response = $this->actingAs($this->dosen)->get(route('admin.activities.index'));
        $response->assertRedirect(route('dosen.dashboard'));
    }

    public function test_mahasiswa_can_upload_documentation_photos_with_metadata(): void
    {
        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Konser Perdana Kampus 2026',
            'slug' => 'konser-perdana-2026',
            'category' => Activity::CATEGORY_LAINNYA,
            'status' => 'completed',
        ]);

        $photoFile1 = UploadedFile::fake()->image('foto1.jpg', 800, 600);
        $photoFile2 = UploadedFile::fake()->image('foto2.jpg', 800, 600);

        $response = $this->actingAs($this->mahasiswa)->post(route('mahasiswa.activities.photos.store', $activity->id), [
            'photos' => [$photoFile1, $photoFile2],
            'caption' => 'Penampilan Utama Band UKM',
        ]);

        $response->assertSessionHas('success');
        $this->assertCount(2, $activity->fresh()->photos);
        $this->assertEquals('Penampilan Utama Band UKM', $activity->fresh()->photos->first()->caption);
    }

    public function test_admin_can_download_and_delete_inappropriate_photos(): void
    {
        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Festival Budaya 2026',
            'slug' => 'festival-budaya-2026',
            'category' => Activity::CATEGORY_LAINNYA,
            'status' => 'completed',
        ]);

        $path = UploadedFile::fake()->image('test.jpg')->store('activity_photos', 'public');
        $photo = $activity->photos()->create([
            'photo_path' => $path,
            'caption' => 'Foto Dokumentasi Acara',
            'order' => 0,
        ]);

        // Download
        $downloadResponse = $this->actingAs($this->admin)->get(route('admin.activities.photos.download', $photo->id));
        $downloadResponse->assertOk();

        // Delete
        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.activities.photos.destroy', [$activity->id, $photo->id]));
        $deleteResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('activity_photos', ['id' => $photo->id]);
    }

    public function test_staff_can_upload_documentation_photos_directly_from_monitoring(): void
    {
        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Workshop Musik Eksperimental 2026',
            'slug' => 'workshop-musik-2026',
            'category' => Activity::CATEGORY_PELATIHAN,
            'status' => 'completed',
        ]);

        $file1 = UploadedFile::fake()->image('doc1.jpg', 600, 600);
        $file2 = UploadedFile::fake()->image('doc2.png', 600, 600);

        // Upload directly from admin monitoring endpoint
        $response = $this->actingAs($this->operator)->post(route('admin.activities.photos.store', $activity->id), [
            'photos' => [$file1, $file2],
            'caption' => 'Dokumentasi Sesi Pelatihan Mahasiswa',
        ]);

        $response->assertSessionHas('success');
        $this->assertCount(2, $activity->fresh()->photos);
        $this->assertEquals('Dokumentasi Sesi Pelatihan Mahasiswa', $activity->fresh()->photos->first()->caption);
    }

    public function test_monitoring_page_shows_detail_inspection_buttons(): void
    {
        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Pameran Fotografi Seni 2026',
            'slug' => 'pameran-foto-2026',
            'category' => Activity::CATEGORY_LAINNYA,
            'status' => 'upcoming',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.activities.index'));
        $response->assertOk();
        $response->assertSee('Lihat Detail Unggahan');
        $response->assertSee(route('admin.activities.show', $activity->id));
    }

    public function test_admin_can_view_detailed_activity_uploads(): void
    {
        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Festival Tari Tradisional 2026',
            'slug' => 'festival-tari-2026',
            'category' => Activity::CATEGORY_PELAKSANAAN_LOMBA,
            'status' => 'completed',
            'description' => 'Festival tari tahunan tingkat kampus.',
        ]);

        $photo = $activity->photos()->create([
            'photo_path' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=800&q=80',
            'caption' => 'Juara 1 Lomba Tari Jaipong',
            'order' => 0,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.activities.show', $activity->id));
        $response->assertOk();
        $response->assertSee('Festival Tari Tradisional 2026');
        $response->assertSee('Juara 1 Lomba Tari Jaipong');
        $response->assertSee('Seluruh Foto Dokumentasi yang Diunggah');
        $response->assertSee('1 Berkas Foto Tersimpan');
    }

    public function test_admin_can_send_documentation_upload_reminder_to_ukm(): void
    {
        $activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'title' => 'Lomba Debat Mahasiswa 2026',
            'slug' => 'lomba-debat-2026',
            'category' => Activity::CATEGORY_LOMBA,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.activities.remind', $activity->id));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->ukm->leader_id,
            'type' => 'activity',
        ]);
    }

    public function test_public_oprec_page_renders_cleanly_with_spacious_filter_bar(): void
    {
        $response = $this->get(route('oprec.index'));
        $response->assertOk();
        $response->assertSee('Portal Rekrutmen Terpadu Ormawa');
        $response->assertSee('Cari nama UKM atau tema pendaftaran');
        $response->assertSee('Semua Kategori');
        $response->assertDontSee('no-scrollbar');
    }
}
