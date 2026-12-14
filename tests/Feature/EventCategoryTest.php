<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Category;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCategoryTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public events page renders correctly with free and paid categories.
     */
    public function test_public_event_page_displays_and_filters_gratis_and_berbayar_events(): void
    {
        $category = Category::create([
            'name' => 'Seni & Budaya',
            'slug' => 'seni-budaya',
        ]);

        $period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
        ]);

        $ukm = Ukm::create([
            'name' => 'Teater 28 Siliwangi',
            'slug' => 'teater-28',
            'category_id' => $category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // Create 1 Free event
        $freeEvent = Activity::create([
            'ukm_id' => $ukm->id,
            'period_id' => $period->id,
            'title' => 'Pentas Terbuka Seni Teater Kampus',
            'slug' => 'pentas-terbuka-seni-teater',
            'description' => 'Pementasan terbuka gratis untuk seluruh civitas akademika.',
            'location' => 'Pelataran Rektorat',
            'event_date' => now()->addDays(7),
            'status' => 'upcoming',
            'is_paid' => false,
            'ticket_price' => 0,
            'ticket_url' => null,
        ]);

        // Create 1 Paid event
        $paidEvent = Activity::create([
            'ukm_id' => $ukm->id,
            'period_id' => $period->id,
            'title' => 'Masterclass Seni Peran & Acting 2026',
            'slug' => 'masterclass-acting-2026',
            'description' => 'Workshop intensif bersama aktor nasional bersertifikat SKPI.',
            'location' => 'Auditorium Gedung Rektorat Lt. 3',
            'event_date' => now()->addDays(14),
            'status' => 'upcoming',
            'is_paid' => true,
            'ticket_price' => 50000,
            'ticket_url' => null,
        ]);

        // 1. Visit /event (Semua Event)
        $responseAll = $this->get(route('events.index'));
        $responseAll->assertOk();
        $responseAll->assertSee('Event Hits &amp; Agenda Trend UKM', false);
        $responseAll->assertSee('Semua Event');
        $responseAll->assertSee('Event Gratis');
        $responseAll->assertSee('Event Berbayar');
        $responseAll->assertSee('Pentas Terbuka Seni Teater Kampus');
        $responseAll->assertSee('Masterclass Seni Peran &amp; Acting 2026', false);
        $responseAll->assertSee('Free Entry:');
        $responseAll->assertSee('Pemberitahuan HTM:');
        $responseAll->assertSee('Rp 50.000');
        $responseAll->assertDontSee('Bayar di Tempat (OTS)');
        $responseAll->assertDontSee('Beli Tiket');
        $responseAll->assertDontSee('Formulir RSVP');
        $responseAll->assertDontSee('Daftar Event');

        // 2. Filter by Gratis
        $responseGratis = $this->get(route('events.index', ['pricing' => 'gratis']));
        $responseGratis->assertOk();
        $responseGratis->assertSee('Pentas Terbuka Seni Teater Kampus');
        $responseGratis->assertDontSee('Masterclass Seni Peran &amp; Acting 2026', false);

        // 3. Filter by Berbayar
        $responseBerbayar = $this->get(route('events.index', ['pricing' => 'berbayar']));
        $responseBerbayar->assertOk();
        $responseBerbayar->assertSee('Masterclass Seni Peran &amp; Acting 2026', false);
        $responseBerbayar->assertSee('Pemberitahuan HTM:');
        $responseBerbayar->assertSee('Rp 50.000');
        $responseBerbayar->assertDontSee('Bayar di Tempat (OTS)');
        $responseBerbayar->assertDontSee('Free Entry:');
        $responseBerbayar->assertDontSee('Beli Tiket');
        $responseBerbayar->assertDontSee('Formulir RSVP');
        $responseBerbayar->assertDontSee('Daftar Event');
        $responseBerbayar->assertDontSee('Pentas Terbuka Seni Teater Kampus');
    }

    /**
     * Test Mahasiswa representative can create a paid event with price and ticket link.
     */
    public function test_mahasiswa_can_create_paid_event(): void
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
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Bola Basket Siliwangi',
            'slug' => 'ukm-bola-basket',
            'category_id' => $category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $response = $this->actingAs($leader)->post(route('mahasiswa.activities.store'), [
            'title' => 'Siliwangi Basketball Cup 2026',
            'event_date' => '2026-11-20',
            'status' => 'upcoming',
            'location' => 'GOR Siliwangi',
            'period_id' => $period->id,
            'description' => 'Turnamen basket bergengsi antar mahasiswa dan umum.',
            'impact_categories' => ['sosial', 'ekonomi'],
            'impact_description' => 'Mendorong sportivitas mahasiswa dan menggerakkan ekonomi UMKM bazar acara.',
            'is_paid' => '1',
            'ticket_price' => 25000,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('activities', [
            'ukm_id' => $ukm->id,
            'title' => 'Siliwangi Basketball Cup 2026',
            'is_paid' => true,
            'ticket_price' => 25000,
            'ticket_url' => null,
        ]);

        /** @var Activity $created */
        $created = Activity::where('title', 'Siliwangi Basketball Cup 2026')->first();
        $this->assertTrue($created->isPaid());
        $this->assertFalse($created->isFree());
        $this->assertSame('Rp 25.000', $created->formatted_price);
        $this->assertNull($created->ticket_url);
    }

    /**
     * Test Mahasiswa representative can create and update a free event.
     */
    public function test_mahasiswa_can_create_free_event_and_update_it(): void
    {
        $category = Category::create([
            'name' => 'Penalaran',
            'slug' => 'penalaran',
        ]);

        $period = Period::create([
            'name' => '2025/2026',
            'start_year' => 2025,
            'end_year' => 2026,
            'is_active' => true,
        ]);

        $leader = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
        ]);

        $ukm = Ukm::create([
            'name' => 'UKM Robotika & IoT',
            'slug' => 'ukm-robotika',
            'category_id' => $category->id,
            'leader_id' => $leader->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        // 1. Create free event
        $this->actingAs($leader)->post(route('mahasiswa.activities.store'), [
            'title' => 'Sharing Session Pemrograman Arduino',
            'event_date' => '2026-11-15',
            'status' => 'upcoming',
            'location' => 'Lab Komputer 2',
            'period_id' => $period->id,
            'description' => 'Belajar dasar mikrokontroler bersama divisi riset.',
            'impact_categories' => ['kurikulum'],
            'impact_description' => 'Meningkatkan keterampilan praktis pemrograman mikrokontroler mahasiswa.',
            'is_paid' => '0',
        ]);

        $activity = Activity::where('title', 'Sharing Session Pemrograman Arduino')->first();
        $this->assertNotNull($activity);
        $this->assertFalse($activity->isPaid());
        $this->assertSame('Gratis', $activity->formatted_price);

        // 2. Update event to Paid
        $this->actingAs($leader)->put(route('mahasiswa.activities.update', $activity->id), [
            'title' => 'Sharing Session Pemrograman Arduino (Modul & Kit Berbayar)',
            'event_date' => '2026-11-15',
            'status' => 'upcoming',
            'location' => 'Lab Komputer 2',
            'period_id' => $period->id,
            'description' => 'Mendapatkan starter kit Arduino Nano resmi.',
            'impact_categories' => ['kurikulum', 'ekonomi'],
            'impact_description' => 'Memberikan kit praktik sekaligus menumbuhkan minat kewirausahaan IoT.',
            'is_paid' => '1',
            'ticket_price' => 75000,
        ]);

        $activity->refresh();
        $this->assertTrue($activity->isPaid());
        $this->assertSame(75000, $activity->ticket_price);
        $this->assertNull($activity->ticket_url);
        $this->assertSame('Rp 75.000', $activity->formatted_price);
    }
}
