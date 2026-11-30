<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OpenBotWebhookTest extends TestCase
{
    use RefreshDatabase;

    private const URL = 'https://signal.openbot.run/v1/webhooks/test-routine';
    private const SECRET = 'test-signing-secret';

    private function enableOpenBot(): void
    {
        config([
            'services.openbot.webhook_url' => self::URL,
            'services.openbot.webhook_secret' => self::SECRET,
        ]);
        Http::fake([self::URL => Http::response('', 202)]);
    }

    public function test_contact_form_is_sent_to_openbot_with_a_valid_signature()
    {
        $this->enableOpenBot();

        $this->postJson('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Project inquiry',
            'message' => 'I would like a quote for a shop.',
        ])->assertOk();

        Http::assertSent(function (Request $request) {
            $timestamp = $request->header('x-openbot-timestamp')[0];
            $deliveryId = $request->header('x-openbot-delivery-id')[0];
            $expected = 'sha256=' . hash_hmac('sha256', "{$timestamp}.{$deliveryId}.{$request->body()}", self::SECRET);
            $data = json_decode($request->body(), true);

            return $request->url() === self::URL
                && $request->header('x-openbot-signature')[0] === $expected
                && abs(time() - (int) $timestamp) < 60
                && $data['type'] === 'contact_form.submitted'
                && $data['data'] === [
                    'name' => 'Jane Doe',
                    'email' => 'jane@example.com',
                    'subject' => 'Project inquiry',
                    'message' => 'I would like a quote for a shop.',
                ];
        });
    }

    public function test_contact_form_still_works_when_openbot_is_offline()
    {
        $this->enableOpenBot();
        Http::fake([self::URL => Http::response('', 503)]);

        $this->postJson('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Project inquiry',
            'message' => 'Hello',
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertDatabaseHas('contact_messages', ['email' => 'jane@example.com']);
    }

    public function test_nothing_is_sent_when_openbot_is_not_configured()
    {
        Http::fake();

        $this->postJson('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Project inquiry',
            'message' => 'Hello',
        ])->assertOk();

        Http::assertNothingSent();
    }

    public function test_chat_message_with_an_email_is_sent_to_openbot_as_a_lead()
    {
        $this->enableOpenBot();
        config(['chatbot.api_key' => null]);

        $this->postJson('/chat', [
            'history' => [
                ['role' => 'user', 'content' => 'How much is an online shop?'],
                ['role' => 'assistant', 'content' => 'Online shops start from €990.'],
            ],
            'message' => 'Great, contact me at sam@example.com',
        ])->assertOk();

        Http::assertSent(function (Request $request) {
            $data = json_decode($request->body(), true)['data'];

            return $data['email'] === 'sam@example.com'
                && $data['subject'] === 'Lead from the website chat'
                && str_contains($data['message'], 'Visitor: How much is an online shop?')
                && str_contains($data['message'], 'Visitor: Great, contact me at sam@example.com');
        });
    }

    public function test_chat_message_without_contact_details_is_not_sent()
    {
        $this->enableOpenBot();
        config(['chatbot.api_key' => null]);

        $this->postJson('/chat', ['message' => 'What do you build?'])->assertOk();

        Http::assertNothingSent();
    }
}
