<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppNotificationService
{
    /**
     * Send a WhatsApp message to a specific Indonesian phone number.
     */
    public function send(string $phoneNumber, string $title, string $message, ?string $url = null): bool
    {
        $cleanPhone = $this->normalizePhoneNumber($phoneNumber);

        if (empty($cleanPhone)) {
            Log::warning("[WhatsAppNotificationService] Phone number is empty or invalid: '{$phoneNumber}'");

            return false;
        }

        $formattedMessage = $this->buildFormattedMessage($title, $message, $url);

        $config = config('services.whatsapp', []);
        $enabled = (bool) ($config['enabled'] ?? false);
        $gatewayUrl = $config['gateway_url'] ?? null;
        $apiKey = $config['api_key'] ?? null;

        // If not enabled or no gateway URL configured, record in log (simulation mode)
        if (! $enabled || empty($gatewayUrl)) {
            Log::info("[WhatsAppNotificationService] [SIMULATED] WA dispatched to {$cleanPhone}:\n{$formattedMessage}");

            return true;
        }

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'Authorization' => $apiKey,
                ])
                ->post($gatewayUrl, [
                    'target' => $cleanPhone,
                    'message' => $formattedMessage,
                    'phone' => $cleanPhone,
                ]);

            if ($response->successful()) {
                Log::info("[WhatsAppNotificationService] WA sent successfully to {$cleanPhone}");

                return true;
            }

            Log::error("[WhatsAppNotificationService] Gateway returned error: {$response->status()} - {$response->body()}");

            return false;
        } catch (\Throwable $e) {
            Log::error("[WhatsAppNotificationService] Exception while sending WA to {$cleanPhone}: {$e->getMessage()}");

            return false;
        }
    }

    /**
     * Normalize Indonesian phone number to international format (628...).
     */
    public function normalizePhoneNumber(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return $digits;
    }

    /**
     * Format message with clean WhatsApp markdown.
     */
    private function buildFormattedMessage(string $title, string $message, ?string $url = null): string
    {
        $text = "*📢 [SIM-UKM UNIVERSITAS SILIWANGI]*\n\n";
        $text .= "*{$title}*\n\n";
        $text .= "{$message}\n";

        if ($url) {
            $text .= "\n🔗 *Tautan Langsung:*\n{$url}\n";
        }

        $text .= "\n_Pemberitahuan resmi otomatis Biro Kemahasiswaan & Ormawa UNSIL._";

        return $text;
    }
}
