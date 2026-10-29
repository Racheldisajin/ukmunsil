<?php

namespace Tests\Feature;

use App\Mail\AppNotificationMail;
use App\Models\AppNotification;
use App\Models\User;
use App\Services\WhatsAppNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MultiChannelNotificationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Fajar Pratama',
            'email' => 'fajar@student.unsil.ac.id',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'nip_nim' => '220101088',
            'phone' => '081234567890',
        ]);
    }

    /**
     * Test AppNotificationMail mailable renders subject, body, and button URL.
     */
    public function test_notification_mailable_renders_properly(): void
    {
        $mailable = new AppNotificationMail(
            title: 'Proposal Dana Disetujui WR 3',
            messageText: 'Usulan dana kegiatan seminar Anda telah disetujui sebesar Rp 5.000.000.',
            type: 'funding_approved',
            url: 'http://localhost:8000/mahasiswa/funding/1',
            recipientName: 'Fajar Pratama'
        );

        $mailable->assertHasSubject('[SIM-UKM UNSIL] Proposal Dana Disetujui WR 3');
        $html = $mailable->render();

        $this->assertStringContainsString('Proposal Dana Disetujui WR 3', $html);
        $this->assertStringContainsString('Halo, Fajar Pratama', $html);
        $this->assertStringContainsString('http://localhost:8000/mahasiswa/funding/1', $html);
        $this->assertStringContainsString('FUNDING APPROVED', $html);
    }

    /**
     * Test WhatsApp service cleans and normalizes phone numbers.
     */
    public function test_whatsapp_service_normalizes_phone_numbers(): void
    {
        $service = new WhatsAppNotificationService;

        $this->assertEquals('6281234567890', $service->normalizePhoneNumber('081234567890'));
        $this->assertEquals('6281234567890', $service->normalizePhoneNumber('81234567890'));
        $this->assertEquals('6281234567890', $service->normalizePhoneNumber('+62 812-3456-7890'));
        $this->assertEquals('6285799887766', $service->normalizePhoneNumber('0857-9988-7766'));
    }

    /**
     * Test AppNotification::send dispatches database record, mail, and runs safely.
     */
    public function test_app_notification_send_dispatches_multi_channel(): void
    {
        Mail::fake();

        $notif = AppNotification::send(
            user: $this->user,
            title: 'Jadwal Peminjaman Ruangan Disetujui',
            message: 'Peminjaman Auditorium Mandala telah disetujui oleh admin Sarpras.',
            type: 'facility_approved',
            url: 'http://localhost:8000/mahasiswa/facilities/1',
            channels: ['database', 'mail', 'whatsapp']
        );

        $this->assertDatabaseHas('app_notifications', [
            'id' => $notif->id,
            'user_id' => $this->user->id,
            'title' => 'Jadwal Peminjaman Ruangan Disetujui',
            'is_read' => false,
        ]);

        Mail::assertSent(AppNotificationMail::class, function (AppNotificationMail $mail) {
            return $mail->hasTo('fajar@student.unsil.ac.id') &&
                   $mail->title === 'Jadwal Peminjaman Ruangan Disetujui';
        });
    }

    /**
     * Test authenticated user can trigger a test dispatch from notifications page.
     */
    public function test_user_can_trigger_test_dispatch(): void
    {
        Mail::fake();

        $response = $this->actingAs($this->user)->post(route('notifications.test'));
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('app_notifications', [
            'user_id' => $this->user->id,
            'type' => 'system_test',
        ]);

        Mail::assertSent(AppNotificationMail::class, function (AppNotificationMail $mail) {
            return $mail->hasTo('fajar@student.unsil.ac.id');
        });
    }

    /**
     * Test notifications index page shows multi-channel status cards.
     */
    public function test_notifications_index_shows_channels_info(): void
    {
        $response = $this->actingAs($this->user)->get(route('notifications.index'));
        $response->assertStatus(200);
        $response->assertSee('In-App Dashboard');
        $response->assertSee('Email Mailable');
        $response->assertSee('WhatsApp Gateway');
        $response->assertSee('fajar@student.unsil.ac.id');
    }
}
