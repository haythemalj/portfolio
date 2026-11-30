<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Sends website events to the owner's OpenBot routine, which posts them to
 * WhatsApp through the WhatsApp Orchestrator agent.
 *
 * Signing (from the routine's own instructions): the x-openbot-signature
 * header is "sha256=" + hex HMAC-SHA256 of "<timestamp>.<delivery-id>.<body>",
 * keyed with the routine's signing secret.
 *
 * Responses: 202 accepted, 200 duplicate, 401 bad signature or timestamp,
 * 503 the OpenBot computer is offline. A failed delivery never breaks the
 * page that triggered it; the event is already saved on the site.
 */
class OpenBotWebhook
{
    public function enabled(): bool
    {
        return filled(config('services.openbot.webhook_url')) && filled(config('services.openbot.webhook_secret'));
    }

    /**
     * Send one contact message. Returns true when OpenBot accepted it (or already had it).
     */
    public function sendContactMessage(string $name, string $email, string $subject, string $message): bool
    {
        if (!$this->enabled()) {
            return false;
        }

        $body = json_encode([
            'type' => 'contact_form.submitted',
            'occurredAt' => now()->utc()->format('Y-m-d\TH:i:s\Z'),
            'data' => [
                'name' => $name,
                'email' => $email,
                'subject' => $subject,
                'message' => Str::limit($message, 20000, ' …'),
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $timestamp = (string) time();
        $deliveryId = (string) Str::uuid();
        $signature = 'sha256=' . hash_hmac('sha256', "{$timestamp}.{$deliveryId}.{$body}", config('services.openbot.webhook_secret'));

        try {
            $response = Http::timeout(5)
                ->withHeaders([
                    'x-openbot-timestamp' => $timestamp,
                    'x-openbot-delivery-id' => $deliveryId,
                    'x-openbot-signature' => $signature,
                ])
                ->withBody($body, 'application/json')
                ->post(config('services.openbot.webhook_url'));
        } catch (\Throwable $e) {
            Log::warning('OpenBot webhook could not be reached.', ['error' => $e->getMessage()]);
            return false;
        }

        if (in_array($response->status(), [200, 202], true)) {
            return true;
        }

        Log::warning('OpenBot webhook refused the message.', [
            'status' => $response->status(),
            'reason' => $response->status() === 503 ? 'OpenBot computer is offline' : Str::limit($response->body(), 200),
        ]);

        return false;
    }
}
