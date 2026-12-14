<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Models\Category;
use App\Models\LandingSlide;
use App\Models\News;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\UkmDocument;
use App\Models\UkmPartner;
use App\Models\UkmPeriodReport;
use App\Models\UkmVirtualAccount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TwentyPointRevisionTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    private Period $period;

    private User $admin;

    private User $operator;

    private User $wr3;

    private User $bendahara;

    private User $pembina;

    private User $student;

    private Ukm $ukm;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->category = Category::create([
            'name' => 'Olahraga & Penalaran',
            'slug' => 'olahraga-penalaran',
        ]);

        $this->period = Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);
        $this->wr3 = User::factory()->create(['role' => User::ROLE_WR3]);
        $this->bendahara = User::factory()->create(['role' => User::ROLE_BENDAHARA]);
        $this->pembina = User::factory()->create(['role' => User::ROLE_DOSEN]);
        $this->student = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Inovasi & Riset',
            'slug' => 'ukm-inovasi-riset',
            'category_id' => $this->category->id,
            'leader_id' => $this->student->id,
            'advisor_id' => $this->pembina->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $this->ukm->advisors()->attach($this->pembina->id);
    }

    public function test_public_portal_shows_custom_slides_news_proker_event_hits_and_partners(): void
    {
        LandingSlide::create([
            'badge' => 'DUTA KAMPUS',
            'title' => 'Duta Kampus Siliwangi Showcase',
            'subtitle' => 'Inspirasi mahasiswa berprestasi.',
            'image_path' => 'images/duta-kampus.png',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        News::create([
            'title' => 'Juara 1 Inovasi Nasional 2026',
            'slug' => 'juara-1-inovasi-nasional-2026',
            'category' => 'Prestasi',
            'excerpt' => 'Mahasiswa meraih medali emas.',
            'content' => 'Konten berita lengkap prestasi UKM.',
            'ukm_id' => $this->ukm->id,
            'author_id' => $this->admin->id,
            'is_published' => true,
            'published_at' => now(),
        ]);

        UkmPartner::create([
            'ukm_id' => $this->ukm->id,
            'name' => 'PT Mitra Teknologi',
            'partner_type' => 'industri',
            'cooperation_field' => 'Riset & Sponsorship',
            'is_active' => true,
        ]);

        Activity::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'title' => 'Seminar Nasional Event Hits',
            'slug' => 'seminar-nasional-event-hits',
            'program_type' => Activity::PROGRAM_TYPE_NON_LOMBA,
            'impact_categories' => ['kurikulum', 'ekonomi'],
            'impact_description' => 'Meningkatkan literasi inovasi dan kewirausahaan.',
            'is_trending_event' => true,
            'event_date' => now()->addDays(5),
            'status' => Activity::STATUS_UPCOMING,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Duta Kampus Siliwangi Showcase')
            ->assertSee('Event Hits')
            ->assertSee('Juara 1 Inovasi Nasional 2026')
            ->assertSee('PT Mitra Teknologi');

        $this->get(route('prokers.index'))
            ->assertOk()
            ->assertSee('Seminar Nasional Event Hits');

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee('Juara 1 Inovasi Nasional 2026');

        $this->get(route('news.show', 'juara-1-inovasi-nasional-2026'))
            ->assertOk()
            ->assertSee('Konten berita lengkap prestasi UKM.');

        // UKM Detail shows Event Hits Monthly box instead of green Open Recruitment widget + Mitra UKM
        $this->get(route('ukm.show', $this->ukm->slug))
            ->assertOk()
            ->assertSee('Event Hits UKM')
            ->assertSee('PT Mitra Teknologi')
            ->assertDontSee('Pendaftaran Anggota Dibuka!');
    }

    public function test_proker_validation_requires_impact_integrates_funding_and_locks_for_pembina(): void
    {
        // Activities form lists standalone single-concept categories without combined slashes
        $this->actingAs($this->student)
            ->get(route('mahasiswa.activities.index'))
            ->assertOk()
            ->assertSee('Partisipasi Lomba')
            ->assertSee('Pelatihan')
            ->assertSee('Workshop')
            ->assertSee('Seminar')
            ->assertSee('Kegiatan Rutin')
            ->assertSee('Kegiatan Umum')
            ->assertDontSee('Pelatihan / Workshop / Seminar');

        // Missing impact_categories/description fails validation
        $this->actingAs($this->student)
            ->post(route('mahasiswa.activities.store'), [
                'title' => 'Proker Tanpa Dampak',
                'category' => Activity::CATEGORY_WORKSHOP,
                'status' => 'upcoming',
            ])
            ->assertSessionHasErrors(['impact_categories', 'impact_description']);

        // Valid creation with multi-impact + integrated funding proposal
        $this->actingAs($this->student)
            ->post(route('mahasiswa.activities.store'), [
                'title' => 'Kompetisi Riset Terapan 2026',
                'program_type' => Activity::PROGRAM_TYPE_LOMBA,
                'category' => Activity::CATEGORY_LOMBA,
                'impact_categories' => ['ekonomi', 'sosial', 'lingkungan'],
                'impact_description' => 'Dampak ekonomi sirkular bagi UMKM kampus dan masyarakat.',
                'event_date' => now()->addDays(15)->toDateString(),
                'status' => Activity::STATUS_UPCOMING,
                'request_funding' => '1',
                'amount_requested' => '3.500.000',
                'funding_description' => 'Dana prototipe dan pendaftaran lomba.',
            ])
            ->assertRedirect();

        $activity = Activity::where('title', 'Kompetisi Riset Terapan 2026')->firstOrFail();
        $this->assertSame(Activity::PROGRAM_TYPE_LOMBA, $activity->program_type);
        $this->assertCount(3, $activity->impact_categories);
        $this->assertDatabaseHas('funding_proposals', [
            'activity_id' => $activity->id,
            'ukm_id' => $this->ukm->id,
            'amount_requested' => 3500000,
        ]);

        // Pembina pages render cleanly without Blade compile errors (VA hidden when disabled)
        $this->actingAs($this->pembina)
            ->get(route('dosen.prokers.index'))
            ->assertOk()
            ->assertDontSee('Virtual Account Rektorat');
        $this->actingAs($this->pembina)
            ->get(route('dosen.virtual-accounts.index'))
            ->assertRedirect(route('dosen.dashboard'));

        // Pembina evaluates & locks proker
        $this->actingAs($this->pembina)
            ->post(route('dosen.prokers.evaluate', $activity), [
                'decision' => 'approve',
                'validation_notes' => 'Disahkan untuk pelaksanaan.',
                'achievement_title' => 'Juara 1 Tingkat Nasional',
                'achievement_level' => 'Nasional',
            ])
            ->assertRedirect();

        $activity->refresh();
        $this->assertTrue($activity->isLockedByPembina());

        // Student cannot update or delete locked proker (403 Forbidden)
        $this->actingAs($this->student)
            ->put(route('mahasiswa.activities.update', $activity), [
                'title' => 'Diubah Mahasiswa',
                'status' => 'upcoming',
                'impact_categories' => ['ekonomi'],
                'impact_description' => 'Coba ubah dampak.',
            ])
            ->assertForbidden();

        $this->actingAs($this->student)
            ->delete(route('mahasiswa.activities.destroy', $activity))
            ->assertForbidden();

        // Student can still upload versioned documentation photos, but cannot delete them
        $this->actingAs($this->student)
            ->post(route('mahasiswa.activities.photos.store', $activity), [
                'photos' => [UploadedFile::fake()->image('doc1.jpg')],
                'caption' => 'Sesi Presentasi',
                'version_note' => 'Dokumentasi Awal',
            ])
            ->assertRedirect();

        $photo = ActivityPhoto::where('activity_id', $activity->id)->firstOrFail();
        $this->assertSame(1, $photo->version);

        $this->actingAs($this->student)
            ->delete(route('mahasiswa.activities.photos.destroy', [$activity->id, $photo->id]))
            ->assertForbidden();

        // Only Pembina can delete documentation
        $this->actingAs($this->pembina)
            ->delete(route('dosen.prokers.photos.destroy', [$activity->id, $photo->id]))
            ->assertRedirect();

        $this->assertDatabaseMissing('activity_photos', ['id' => $photo->id]);
    }

    public function test_official_ukm_documents_bendahara_khusus_va_and_single_report_with_igu(): void
    {
        $this->assertSame(
            ['sk_kepengurusan', 'foto_pengurus', 'mou', 'pks'],
            array_keys(UkmDocument::OFFICIAL_CATEGORIES)
        );

        // Partner CRUD by Mahasiswa
        $this->actingAs($this->student)
            ->post(route('mahasiswa.partners.store'), [
                'name' => 'Mitra Industri Maju',
                'partner_type' => 'industri',
                'cooperation_field' => 'Sponsorship',
                'is_active' => '1',
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('ukm_partners', ['name' => 'Mitra Industri Maju']);

        // Bendahara Khusus UI renders disposition details and hides VA UI while RECTORATE_VA_ENABLED=false
        $this->actingAs($this->student)
            ->get(route('mahasiswa.finance.index'))
            ->assertOk()
            ->assertSee('Bendahara (Khusus)')
            ->assertSee('Detail Disposisi Dana Bantuan')
            ->assertDontSee('Virtual Account ke Rekening Rektorat');

        // Enable Rectorate VA feature flag to test full bank/QRIS integration
        config(['services.rectorate_va.enabled' => true]);
        $this->actingAs($this->pembina)->get(route('dosen.virtual-accounts.index'))->assertOk();

        // Pembina creates & confirms Virtual Account into Rectorate
        $this->actingAs($this->pembina)
            ->post(route('dosen.virtual-accounts.store'), [
                'ukm_id' => $this->ukm->id,
                'bank_name' => 'Bank BSI Rektorat',
                'account_name' => 'Rektorat Universitas',
                'purpose' => 'Setoran IGU',
                'target_amount' => '2.000.000',
            ])
            ->assertRedirect();

        $va = UkmVirtualAccount::where('ukm_id', $this->ukm->id)->firstOrFail();

        // VA automatically appears inside Mahasiswa Bendahara (Khusus) along with QRIS & payment channels
        $this->actingAs($this->student)
            ->get(route('mahasiswa.finance.index'))
            ->assertOk()
            ->assertSee($va->va_number)
            ->assertSee('Virtual Account ke Rekening Rektorat (Terintegrasi)')
            ->assertSee('Bayar / Lihat VA &amp; QRIS', false)
            ->assertSee('QRIS (All App)');

        // QRIS SVG endpoint returns valid EMVCo QRIS SVG
        $this->assertStringStartsWith('000201010212', $va->qris_payload);
        $this->assertStringContainsString('5802ID', $va->qris_payload);
        $this->actingAs($this->student)
            ->get(route('virtual-accounts.qris', $va))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml; charset=UTF-8')
            ->assertSee('<svg', false);

        $this->actingAs($this->pembina)
            ->post(route('dosen.virtual-accounts.mark-paid', $va), [
                'paid_amount' => '2.000.000',
            ])
            ->assertRedirect();
        $this->assertSame(2000000, $va->fresh()->paid_amount);

        // Settlement automatically synchronizes UKM Period Report (IGU) and Bendahara Khusus transaction ledger
        $this->assertDatabaseHas('ukm_period_reports', [
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'igu_amount' => 2000000,
        ]);
        $this->assertDatabaseHas('ukm_financial_transactions', [
            'ukm_id' => $this->ukm->id,
            'transaction_code' => 'VA-'.$va->va_number,
            'amount' => 2000000,
        ]);

        // Second VA settled directly via Bank / Payment Gateway Webhook Callback API
        $this->actingAs($this->pembina)
            ->post(route('dosen.virtual-accounts.store'), [
                'ukm_id' => $this->ukm->id,
                'bank_name' => 'Bank Mandiri Rektorat',
                'account_name' => 'Rektorat Universitas',
                'purpose' => 'Setoran IGU Sponsorship',
                'target_amount' => '1.000.000',
            ])
            ->assertRedirect();

        $va2 = UkmVirtualAccount::where('ukm_id', $this->ukm->id)->where('id', '!=', $va->id)->firstOrFail();
        config(['services.rectorate_va.webhook_secret' => 'test-va-secret']);

        $payload = json_encode([
            'va_number' => $va2->va_number,
            'paid_amount' => 1000000,
            'notes' => 'Auto-settled by bank webhook',
        ], JSON_THROW_ON_ERROR);

        $this->withHeaders(['X-Signature' => 'invalid-signature'])
            ->postJson(route('api.virtual-accounts.callback'), json_decode($payload, true))
            ->assertStatus(401);

        $validSig = hash_hmac('sha256', $payload, 'test-va-secret');
        $this->call(
            'POST',
            route('api.virtual-accounts.callback'),
            [],
            [],
            [],
            ['HTTP_X_SIGNATURE' => $validSig, 'CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'],
            $payload
        )->assertOk()
            ->assertJsonPath('data.status', UkmVirtualAccount::STATUS_PAID)
            ->assertJsonPath('data.paid_amount', 1000000);

        // Accumulated IGU now equals 2.000.000 + 1.000.000 = 3.000.000
        $this->assertDatabaseHas('ukm_period_reports', [
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'igu_amount' => 3000000,
        ]);

        // Admin/Bendahara uploads 1 consolidated UKM report with presentation % + IGU
        $reportFile = UploadedFile::fake()->create('laporan-resmi.pdf', 200, 'application/pdf');
        $this->actingAs($this->bendahara)
            ->post(route('admin.reports.ukm-report.store', $this->ukm), [
                'period_id' => $this->period->id,
                'report_title' => 'Laporan Konsolidasi UKM Inovasi',
                'presentation_percent' => 92,
                'igu_amount' => '4.500.000',
                'report_file' => $reportFile,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('ukm_period_reports', [
            'ukm_id' => $this->ukm->id,
            'presentation_percent' => 92,
            'igu_amount' => 4500000,
        ]);
        $this->assertSame(1, UkmPeriodReport::where('ukm_id', $this->ukm->id)->count());
    }

    public function test_wr3_dashboard_and_detailed_monitoring_show_achievements_active_ukm_and_unproposed_prokers(): void
    {
        Activity::create([
            'ukm_id' => $this->ukm->id,
            'period_id' => $this->period->id,
            'title' => 'Proker Berjalan Belum Diusulkan',
            'slug' => 'proker-berjalan-belum-diusulkan',
            'program_type' => Activity::PROGRAM_TYPE_LOMBA,
            'impact_categories' => ['kurikulum'],
            'impact_description' => 'Capaian lomba nasional.',
            'achievement_title' => 'Juara 1 Nasional',
            'achievement_level' => 'Nasional',
            'status' => Activity::STATUS_ONGOING,
        ]);

        $this->actingAs($this->wr3)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Capaian Total Prestasi UKM')
            ->assertSee('UKM Paling Aktif')
            ->assertSee('Proker yang Belum Diusulkan')
            ->assertSee('Proker Berjalan Belum Diusulkan')
            ->assertSee('Monitoring Detail WR 3');

        $this->actingAs($this->wr3)
            ->get(route('admin.monitoring', ['program_type' => 'lomba']))
            ->assertOk()
            ->assertSee('Proker Berjalan Belum Diusulkan')
            ->assertSee('1 Prestasi');

        $this->actingAs($this->operator)
            ->get(route('admin.slides.index'))
            ->assertOk();

        $this->actingAs($this->operator)
            ->get(route('admin.news.index'))
            ->assertOk();

        $this->actingAs($this->student)
            ->get(route('mahasiswa.partners.index'))
            ->assertOk();

        // Operator/Admin CMS for Slides & News
        $this->actingAs($this->operator)
            ->post(route('admin.slides.store'), [
                'badge' => 'DUTA KAMPUS',
                'title' => 'Slide Baru Duta Kampus',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('landing_slides', ['title' => 'Slide Baru Duta Kampus']);

        $this->actingAs($this->operator)
            ->post(route('admin.news.store'), [
                'title' => 'Berita Kampus Terkini',
                'category' => 'Berita UKM',
                'content' => 'Isi berita terkini.',
                'is_published' => '1',
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('news', ['title' => 'Berita Kampus Terkini']);
    }
}
