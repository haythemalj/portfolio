<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentDeskKitTest extends TestCase
{
    use RefreshDatabase;

    public function test_agent_desk_kit_page_is_a_free_noindex_download()
    {
        $response = $this->get('/agent-desk-kit');
        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringContainsString('<meta name="robots" content="noindex">', $html);
        $this->assertStringContainsString('Claude Agent Desk Kit', $html);
        $this->assertStringContainsString('href="/downloads/claude-agent-desk-kit.zip"', $html);
        $this->assertStringContainsString('href="/downloads/Agent-Desk-Setup-Guide.pdf"', $html);
        $this->assertStringContainsString('download="claude-agent-desk-kit.zip"', $html);
        $this->assertStringContainsString('download="Agent-Desk-Setup-Guide.pdf"', $html);
        $this->assertStringContainsString('href="/demos/ai-operations-desk/"', $html);
        $this->assertStringContainsString('href="/#contact"', $html);
        $this->assertStringContainsString('https://www.instagram.com/ah_web_design/', $html);

        $this->assertFileExists(public_path('downloads/claude-agent-desk-kit.zip'));
        $this->assertFileExists(public_path('downloads/Agent-Desk-Setup-Guide.pdf'));
        $this->assertGreaterThan(0, filesize(public_path('downloads/claude-agent-desk-kit.zip')));
        $this->assertGreaterThan(0, filesize(public_path('downloads/Agent-Desk-Setup-Guide.pdf')));

        $this->assertStringNotContainsString('$', $html);
        $this->assertStringNotContainsString('€', $html);
        $this->assertStringNotContainsString(config('portfolio.whatsapp'), $html);
        $this->assertStringNotContainsString('wa.me', $html);

        // Phone checks look at visible markup. Shared layout scripts include a
        // cookie max-age, which is not a phone number.
        $visible = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', $html);
        $this->assertDoesNotMatchRegularExpression('/\d{8,}/', $visible);
        $this->assertDoesNotMatchRegularExpression('/\+\d[\d\s().-]{6,}\d/', $visible);
        $this->assertDoesNotMatchRegularExpression('/\btel:/i', $visible);

        $this->assertStringNotContainsString('/agent-desk-kit', file_get_contents(public_path('sitemap.xml')));
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('/agent-desk-kit', $home);
        $navStart = strpos($html, '<nav aria-label="Main menu">');
        $this->assertNotFalse($navStart);
        $nav = substr($html, $navStart, strpos($html, '</nav>', $navStart) - $navStart);
        $this->assertStringNotContainsString('/agent-desk-kit', $nav);
    }
}
