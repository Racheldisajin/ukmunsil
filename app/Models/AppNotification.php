<?php

namespace App\Models;

use App\Mail\AppNotificationMail;
use App\Services\WhatsAppNotificationService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppNotification extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'url',
        'is_read',
        'read_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    /**
     * Get the user this notification belongs to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper to send a multi-channel notification to a user (Database, Email & WhatsApp).
     *
     * @param  list<string>  $channels
     */
    public static function send(
        User|int $user,
        string $title,
        string $message,
        string $type = 'info',
        ?string $url = null,
        array $channels = ['database', 'mail', 'whatsapp']
    ): self {
        $userModel = $user instanceof User ? $user : User::find($user);
        $userId = $userModel ? $userModel->id : (int) $user;

        // 1. Channel Database (Always persisted)
        $notification = self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'url' => $url,
            'is_read' => false,
        ]);

        if (! $userModel) {
            return $notification;
        }

        // 2. Channel Mail
        if (in_array('mail', $channels, true) && ! empty($userModel->email)) {
            try {
                Mail::to($userModel->email)
                    ->send(new AppNotificationMail(
                        title: $title,
                        messageText: $message,
                        type: $type,
                        url: $url,
                        recipientName: $userModel->name
                    ));
            } catch (\Throwable $e) {
                Log::error("[AppNotification] Failed to send email to {$userModel->email}: {$e->getMessage()}");
            }
        }

        // 3. Channel WhatsApp
        if (in_array('whatsapp', $channels, true) && ! empty($userModel->phone)) {
            try {
                app(WhatsAppNotificationService::class)->send(
                    phoneNumber: $userModel->phone,
                    title: $title,
                    message: $message,
                    url: $url
                );
            } catch (\Throwable $e) {
                Log::error("[AppNotification] Failed to dispatch WA to {$userModel->phone}: {$e->getMessage()}");
            }
        }

        return $notification;
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(): void
    {
        if (! $this->is_read) {
            $this->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
    }
}
