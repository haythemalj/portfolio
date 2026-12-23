<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarDesVedettesDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_bar_des_vedettes_demo_is_noindex_and_renders_key_sections()
    {
        $response = $this->get('/demos/bar-des-vedettes');

        $response->assertOk();
        $this->assertSame('noindex, nofollow', $response->headers->get('X-Robots-Tag'));

        $html = $response->getContent();
        $this->assertStringContainsString('<html lang="fr">', $html);
        $this->assertStringContainsString('<meta name="robots" content="noindex, nofollow">', $html);
        $this->assertStringContainsString('Aperçu conceptuel non officiel', $html);
        $this->assertStringContainsString('AH Web Design', $html);
        $this->assertStringContainsString('haythemdev.site', $html);
        $this->assertStringContainsString('Le Bar des Vedettes', $html);
        $this->assertStringContainsString('146 rue Saint-Dizier', $html);
        $this->assertStringContainsString('id="carte"', $html);
        $this->assertStringContainsString('id="soirees"', $html);
        $this->assertStringContainsString('id="reserver"', $html);
        $this->assertStringContainsString('Démo — n’envoie rien', $html);
        $this->assertStringContainsString('menu-1.png', $html);
        $this->assertStringContainsString('menu-7.png', $html);
        $this->assertStringContainsString('LISKO', $html);
        $this->assertStringContainsString('Chicken Diamond', $html);

        // Never claim a paid client relationship, and keep Haythem's WhatsApp out of the page.
        $this->assertStringNotContainsString('client payant', $html);
        $this->assertStringNotContainsString((string) config('portfolio.whatsapp'), $html);

        // Meta / social tags must not advertise euro prices.
        $this->assertDoesNotMatchRegularExpression('/<title>[^<]*€/', $html);
        $this->assertDoesNotMatchRegularExpression('/<meta name="description"[^>]*€/', $html);
        $this->assertDoesNotMatchRegularExpression('/property="og:(?:title|description)"[^>]*€/', $html);
        $this->assertDoesNotMatchRegularExpression('/name="twitter:(?:title|description)"[^>]*€/', $html);

        // Keep this preview off the public sitemap.
        $this->assertStringNotContainsString(
            '/demos/bar-des-vedettes',
            file_get_contents(public_path('sitemap.xml'))
        );

        // Local assets must exist so the gallery has zero broken image links.
        foreach (range(1, 7) as $page) {
            $this->assertFileExists(public_path('demos/bar-des-vedettes/assets/menu-'.$page.'.png'));
        }
        $this->assertFileExists(public_path('demos/bar-des-vedettes/assets/bar-shelves.jpg'));
        $this->assertFileExists(public_path('demos/bar-des-vedettes/assets/letters-logo.png'));

        // Directory index keeps php -S (production entrypoint) from 404ing this path.
        $this->assertFileExists(public_path('demos/bar-des-vedettes/index.php'));
    }
}
