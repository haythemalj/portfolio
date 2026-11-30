<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_uses_shared_styles()
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('--nav-w', $html);
        $this->assertSame(1, substr_count($html, ':root{--red:#e50000'));
    }

    public function test_cv_page_has_the_cv_sections()
    {
        $html = $this->get('/cv')->assertOk()->getContent();
        foreach (['about', 'experience', 'resume', 'certs', 'leadership'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        $this->assertStringContainsString('/CV_Haythem_Aljane.pdf', $html);
        $this->assertStringContainsString('<link rel="canonical" href="'.rtrim(config('app.url'), '/').'/cv">', $html);
        $this->assertStringContainsString('"@type":"Person"', $html);
    }

    public function test_about_redirects_to_cv()
    {
        $this->get('/about')->assertRedirect('/cv');
    }

    public function test_sitemap_lists_cv()
    {
        $this->assertStringContainsString('<loc>https://haythemdev.site/cv</loc>', file_get_contents(public_path('sitemap.xml')));
    }
}
