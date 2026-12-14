<?php

namespace Tests\Feature\Mahasiswa;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ActivityPhotoTest extends TestCase
{
    use RefreshDatabase;

    private Period $period;

    private Category $category;

    private User $leader;

    private Ukm $ukm;

    private Activity $activity;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $this->category = Category::create([
            'name' => 'Olahraga & Seni',
            'slug' => 'olahraga-seni',
        ]);

        $this->leader = User::factory()->create([
            'name' => 'Ahmad Farhan',
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220102001',
            'email' => 'ahmad@unsil.ac.id',
        ]);

        $advisor = User::factory()->create([
            'name' => 'Pembina UKM',
            'role' => User::ROLE_DOSEN,
            'email' => 'pembina@unsil.ac.id',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Taekwondo Siliwangi',
            'slug' => 'ukm-taekwondo',
            'category_id' => $this->category->id,
            'leader_id' => $this->leader->id,
            'advisor_id' => $advisor->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $this->activity = Activity::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'title' => 'Kejuaraan Taekwondo Antar Mahasiswa',
            'slug' => 'kejuaraan-taekwondo',
            'description' => 'Kompetisi taekwondo tahunan universitas.',
            'location' => 'Hall Beladiri PKM',
            'event_date' => now()->toDateString(),
            'status' => 'completed',
        ]);
    }

    public function test_authorized_student_can_upload_documentation_photos(): void
    {
        $file1 = UploadedFile::fake()->image('dokumentasi-1.jpg', 800, 600);
        $file2 = UploadedFile::fake()->image('dokumentasi-2.png', 800, 600);

        $response = $this->actingAs($this->leader)
            ->post(route('mahasiswa.activities.photos.store', $this->activity->id), [
                'photos' => [$file1, $file2],
                'caption' => 'Penyerahan medali juara 1',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseCount('activity_photos', 2);
        $this->assertDatabaseHas('activity_photos', [
            'activity_id' => $this->activity->id,
            'caption' => 'Penyerahan medali juara 1',
        ]);

        $photo = $this->activity->photos()->first();
        Storage::disk('public')->assertExists($photo->photo_path);
    }

    public function test_authorized_student_cannot_delete_documentation_photo_only_pembina_can(): void
    {
        $file = UploadedFile::fake()->image('foto-hapus.jpg');
        $path = $file->store('activity_photos', 'public');

        $photo = $this->activity->photos()->create([
            'photo_path' => $path,
            'caption' => 'Foto dokumentasi versi 1',
            'version' => 1,
        ]);

        Storage::disk('public')->assertExists($path);

        // Mahasiswa/Pengurus is forbidden from deleting documentation photos
        $this->actingAs($this->leader)
            ->delete(route('mahasiswa.activities.photos.destroy', [$this->activity->id, $photo->id]))
            ->assertForbidden();

        $this->assertDatabaseHas('activity_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertExists($path);

        // Pembina deletes documentation photo successfully
        $advisor = User::findOrFail($this->ukm->advisor_id);
        $response = $this->actingAs($advisor)
            ->delete(route('dosen.prokers.photos.destroy', [$this->activity->id, $photo->id]));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('activity_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_unauthorized_user_cannot_upload_activity_photos(): void
    {
        $otherLeader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'email' => 'other@unsil.ac.id',
        ]);

        Ukm::create([
            'name' => 'UKM Lain',
            'slug' => 'ukm-lain',
            'category_id' => $this->category->id,
            'leader_id' => $otherLeader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $file = UploadedFile::fake()->image('dokumentasi.jpg');

        $response = $this->actingAs($otherLeader)
            ->post(route('mahasiswa.activities.photos.store', $this->activity->id), [
                'photos' => [$file],
            ]);

        $response->assertForbidden();
    }

    public function test_student_without_ukm_is_redirected_to_dashboard(): void
    {
        $unrelatedUser = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'email' => 'tanpaukm@unsil.ac.id',
        ]);

        $file = UploadedFile::fake()->image('dokumentasi.jpg');

        $response = $this->actingAs($unrelatedUser)
            ->post(route('mahasiswa.activities.photos.store', $this->activity->id), [
                'photos' => [$file],
            ]);

        $response->assertRedirect(route('mahasiswa.dashboard'));
    }
}
