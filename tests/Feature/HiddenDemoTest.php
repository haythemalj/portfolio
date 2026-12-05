<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Client prototypes in public/demo/<name>-<random>/ are shared by direct link only:
 * noindex, blocked in robots.txt, and never linked from the site.
 */
class HiddenDemoTest extends TestCase
{
    use RefreshDatabase;

    private function demoDirs(): array
    {
        return glob(public_path('demo/*'), GLOB_ONLYDIR) ?: [];
    }

    public function test_hidden_demos_are_noindex_and_blocked_in_robots()
    {
        $this->assertNotEmpty($this->demoDirs());
        foreach ($this->demoDirs() as $dir) {
            $this->assertMatchesRegularExpression('/-[a-z0-9]{6,}$/', basename($dir), 'demo folder needs a random suffix');
            $this->assertStringContainsString('name="robots" content="noindex', file_get_contents($dir.'/index.html'));
        }
        $this->assertStringContainsString('Disallow: /demo/', file_get_contents(public_path('robots.txt')));
    }

    public function test_no_page_or_sitemap_links_to_a_hidden_demo()
    {
        $sources = [file_get_contents(public_path('sitemap.xml'))];
        foreach (['/', '/fr', '/ar', '/tr', '/cv', '/case-studies'] as $url) {
            $sources[] = $this->get($url)->assertOk()->getContent();
        }
        foreach ($sources as $html) {
            $this->assertStringNotContainsString('/demo/', $html);
            foreach ($this->demoDirs() as $dir) {
                $this->assertStringNotContainsString(basename($dir), $html);
            }
        }
    }
}
