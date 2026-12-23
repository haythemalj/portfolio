<?php

namespace Tests\Feature;

use App\Http\Controllers\ChatController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_the_chat_widget()
    {
        $this->get('/')->assertOk()->assertSee('id="chatbotToggle"', false);
    }

    public function test_without_an_api_key_the_chat_points_to_public_contacts()
    {
        config(['chatbot.api_key' => null]);

        $this->postJson('/chat', ['message' => 'How much is a website?'])
            ->assertOk()
            ->assertJson(['offline' => true])
            ->assertJsonFragment(['reply' => "The assistant is offline right now. You can email Haythem at haythem@haythemdev.site, chat on WhatsApp at /whatsapp, order on Fiverr at /fiverr, or use the quote form at #contact."]);
    }

    public function test_chat_rejects_an_empty_message()
    {
        $this->postJson('/chat', ['message' => ''])->assertStatus(422);
    }

    public function test_assistant_knowledge_never_contains_the_phone_number_or_private_inbox()
    {
        config(['portfolio.contact_email' => 'private-inbox@example.com']);

        $method = new \ReflectionMethod(ChatController::class, 'systemPrompt');
        $method->setAccessible(true);
        $prompt = $method->invoke(new ChatController);

        $number = config('portfolio.whatsapp');
        $this->assertStringNotContainsString($number, preg_replace('/\D/', '', $prompt));
        $this->assertStringNotContainsString(substr($number, -8), preg_replace('/\D/', '', $prompt));
        $this->assertStringNotContainsString('private-inbox@example.com', $prompt);
        $this->assertStringContainsString('haythem@haythemdev.site', $prompt);
        $this->assertStringContainsString('€'.config('pricing.packages.landing.price'), $prompt);
    }
}
