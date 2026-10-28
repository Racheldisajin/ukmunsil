<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Facility;
use App\Models\FacilityBooking;
use App\Models\Period;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FacilityBookingWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $student;

    private Ukm $ukm;

    private Facility $roomFacility;

    private Facility $equipmentFacility;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        Period::create([
            'name' => '2026/2027',
            'start_year' => 2026,
            'end_year' => 2027,
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Kesenian',
            'slug' => 'kesenian',
        ]);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'name' => 'Admin Sarpras',
            'email' => 'admin.sarpras@ukm.ac.id',
        ]);

        $this->student = User::factory()->create([
            'role' => User::ROLE_MAHASISWA,
            'name' => 'Ketua Teater 28',
            'email' => 'ketua.teater@ukm.ac.id',
            'phone' => '081234567890',
        ]);

        $this->ukm = Ukm::create([
            'name' => 'UKM Teater 28',
            'slug' => 'ukm-teater-28',
            'category_id' => $category->id,
            'leader_id' => $this->student->id,
            'status' => Ukm::STATUS_PUBLISHED,
        ]);

        $this->roomFacility = Facility::create([
            'name' => 'Gedung Kesenian PKM',
            'slug' => 'gedung-kesenian-pkm',
            'type' => Facility::TYPE_ROOM,
            'category' => 'Aula & Auditorium',
            'location' => 'Gedung PKM Lt. 2',
            'capacity' => 150,
            'is_active' => true,
        ]);

        $this->equipmentFacility = Facility::create([
            'name' => 'Lighting Panggung Set 4 Spot',
            'slug' => 'lighting-panggung-set',
            'type' => Facility::TYPE_EQUIPMENT,
            'category' => 'Tata Panggung',
            'location' => 'Gudang Kesenian',
            'is_active' => true,
        ]);
    }

    /**
     * Test public facility schedule page renders with 200 OK.
     */
    public function test_public_facility_schedule_is_accessible(): void
    {
        $response = $this->get(route('facilities.index'));
        $response->assertStatus(200);
        $response->assertSee('Gedung Kesenian PKM');
        $response->assertSee('Katalog Fasilitas');
        $response->assertSee('Jadwal Agenda Ruangan');
    }

    /**
     * Test student can view facilities index and creation form.
     */
    public function test_student_can_view_facilities_catalog_and_create_form(): void
    {
        $response = $this->actingAs($this->student)->get(route('mahasiswa.facilities.index'));
        $response->assertStatus(200);
        $response->assertSee('Gedung Kesenian PKM');

        $createResponse = $this->actingAs($this->student)->get(route('mahasiswa.facilities.create'));
        $createResponse->assertStatus(200);
        $createResponse->assertSee('Formulir Peminjaman Fasilitas');
        $createResponse->assertSee('Ruangan Kampus');
    }

    /**
     * Test student can successfully submit a valid booking request.
     */
    public function test_student_can_submit_valid_booking_request(): void
    {
        $startTime = now()->addDays(2)->setTime(9, 0, 0);
        $endTime = now()->addDays(2)->setTime(15, 0, 0);
        $file = UploadedFile::fake()->create('surat-izin.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->student)->post(route('mahasiswa.facilities.store'), [
            'facility_id' => $this->roomFacility->id,
            'purpose' => 'Pementasan Drama Tahunan',
            'start_time' => $startTime->format('Y-m-d\TH:i'),
            'end_time' => $endTime->format('Y-m-d\TH:i'),
            'borrower_name' => 'Ketua Teater 28',
            'borrower_phone' => '081234567890',
            'supporting_document' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('facility_bookings', [
            'facility_id' => $this->roomFacility->id,
            'ukm_id' => $this->ukm->id,
            'purpose' => 'Pementasan Drama Tahunan',
            'status' => FacilityBooking::STATUS_PENDING,
        ]);

        // File is stored
        $booking = FacilityBooking::where('purpose', 'Pementasan Drama Tahunan')->first();
        $this->assertNotNull($booking->supporting_document);
        Storage::disk('public')->assertExists($booking->supporting_document);
    }

    /**
     * CRITICAL TEST: Conflict Prevention (Anti-Bentrok Jadwal).
     * System MUST reject booking if time overlaps with an existing booking.
     */
    public function test_system_prevents_conflicting_schedule_bookings(): void
    {
        $existingStart = now()->addDays(4)->setTime(10, 0, 0);
        $existingEnd = now()->addDays(4)->setTime(14, 0, 0);

        // Pre-existing approved booking from 10:00 to 14:00
        FacilityBooking::create([
            'facility_id' => $this->roomFacility->id,
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'booking_code' => 'BK-TEST-CONF',
            'purpose' => 'Acara Eksisting',
            'start_time' => $existingStart,
            'end_time' => $existingEnd,
            'status' => FacilityBooking::STATUS_APPROVED,
            'borrower_name' => 'Fulan',
            'borrower_phone' => '0811111111',
        ]);

        // 1. Attempt Overlap: 12:00 to 16:00 (overlaps with 12:00-14:00)
        $overlapStart = now()->addDays(4)->setTime(12, 0, 0);
        $overlapEnd = now()->addDays(4)->setTime(16, 0, 0);

        $response = $this->actingAs($this->student)->from(route('mahasiswa.facilities.create'))
            ->post(route('mahasiswa.facilities.store'), [
                'facility_id' => $this->roomFacility->id,
                'purpose' => 'Acara Bentrok',
                'start_time' => $overlapStart->format('Y-m-d\TH:i'),
                'end_time' => $overlapEnd->format('Y-m-d\TH:i'),
                'borrower_name' => 'Ketua Teater',
                'borrower_phone' => '081234567890',
            ]);

        $response->assertRedirect(route('mahasiswa.facilities.create'));
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('facility_bookings', [
            'purpose' => 'Acara Bentrok',
        ]);

        // 2. Attempt Non-Overlap on SAME day: 15:00 to 18:00 (succeeds)
        $nonOverlapStart = now()->addDays(4)->setTime(15, 0, 0);
        $nonOverlapEnd = now()->addDays(4)->setTime(18, 0, 0);

        $successResponse = $this->actingAs($this->student)->post(route('mahasiswa.facilities.store'), [
            'facility_id' => $this->roomFacility->id,
            'purpose' => 'Acara Sore Bebas Bentrok',
            'start_time' => $nonOverlapStart->format('Y-m-d\TH:i'),
            'end_time' => $nonOverlapEnd->format('Y-m-d\TH:i'),
            'borrower_name' => 'Ketua Teater',
            'borrower_phone' => '081234567890',
        ]);

        $successResponse->assertRedirect();
        $this->assertDatabaseHas('facility_bookings', [
            'purpose' => 'Acara Sore Bebas Bentrok',
            'status' => FacilityBooking::STATUS_PENDING,
        ]);
    }

    /**
     * Test admin can approve booking request and student can print confirmation slip.
     */
    public function test_admin_can_approve_booking_and_student_can_print_slip(): void
    {
        $booking = FacilityBooking::create([
            'facility_id' => $this->roomFacility->id,
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'booking_code' => 'BK-APPR-001',
            'purpose' => 'Gladi Resik Teater',
            'start_time' => now()->addDays(3)->setTime(8, 0),
            'end_time' => now()->addDays(3)->setTime(12, 0),
            'status' => FacilityBooking::STATUS_PENDING,
            'borrower_name' => 'Ketua Teater',
            'borrower_phone' => '081234567890',
        ]);

        // Admin approves
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.approve', $booking), [
                'admin_notes' => 'Disetujui. Harap menjaga kebersihan panggung.',
            ])
            ->assertRedirect();

        $booking->refresh();
        $this->assertEquals(FacilityBooking::STATUS_APPROVED, $booking->status);
        $this->assertEquals($this->admin->id, $booking->approved_by);

        // Student can access printable confirmation slip
        $printResponse = $this->actingAs($this->student)->get(route('mahasiswa.facilities.print', $booking));
        $printResponse->assertStatus(200);
        $printResponse->assertSee('Surat Pengesahan Izin Peminjaman Sarana');
        $printResponse->assertSee('BK-APPR-001');
    }

    /**
     * Test admin can reject booking with mandatory reason note.
     */
    public function test_admin_can_reject_booking_with_reason(): void
    {
        $booking = FacilityBooking::create([
            'facility_id' => $this->equipmentFacility->id,
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'booking_code' => 'BK-REJ-001',
            'purpose' => 'Peminjaman Lighting',
            'start_time' => now()->addDays(2)->setTime(10, 0),
            'end_time' => now()->addDays(2)->setTime(14, 0),
            'status' => FacilityBooking::STATUS_PENDING,
            'borrower_name' => 'Ketua Teater',
            'borrower_phone' => '081234567890',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.facilities.reject', $booking), [
                'admin_notes' => 'Peralatan sedang dalam masa perbaikan teknis.',
            ])
            ->assertRedirect();

        $booking->refresh();
        $this->assertEquals(FacilityBooking::STATUS_REJECTED, $booking->status);
        $this->assertEquals('Peralatan sedang dalam masa perbaikan teknis.', $booking->admin_notes);
    }

    /**
     * Test student can cancel their own pending booking.
     */
    public function test_student_can_cancel_pending_booking(): void
    {
        $booking = FacilityBooking::create([
            'facility_id' => $this->roomFacility->id,
            'ukm_id' => $this->ukm->id,
            'user_id' => $this->student->id,
            'booking_code' => 'BK-CANCEL-001',
            'purpose' => 'Rapat Batal',
            'start_time' => now()->addDays(1)->setTime(13, 0),
            'end_time' => now()->addDays(1)->setTime(15, 0),
            'status' => FacilityBooking::STATUS_PENDING,
            'borrower_name' => 'Ketua Teater',
            'borrower_phone' => '081234567890',
        ]);

        $this->actingAs($this->student)
            ->post(route('mahasiswa.facilities.cancel', $booking))
            ->assertRedirect();

        $booking->refresh();
        $this->assertEquals(FacilityBooking::STATUS_CANCELLED, $booking->status);
    }

    /**
     * Test admin can manage master facilities (create, update, toggle active).
     */
    public function test_admin_can_manage_master_facilities(): void
    {
        // 1. Create new facility
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.store'), [
                'name' => 'Laboratorium Multimedia & Podcast',
                'type' => Facility::TYPE_ROOM,
                'category' => 'Studio & Multimedia',
                'location' => 'Gedung Rektorat Lt. 4',
                'capacity' => 20,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('facilities', [
            'name' => 'Laboratorium Multimedia & Podcast',
            'type' => 'room',
        ]);

        $newFac = Facility::where('name', 'Laboratorium Multimedia & Podcast')->first();

        // 2. Toggle active status
        $this->actingAs($this->admin)
            ->post(route('admin.facilities.toggle', $newFac))
            ->assertRedirect();

        $this->assertFalse($newFac->fresh()->is_active);
    }
}
