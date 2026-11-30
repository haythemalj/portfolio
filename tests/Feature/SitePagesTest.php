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

    public function test_homepage_speaks_to_business_owners()
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Websites for small businesses', $html);
        foreach (['hero', 'services', 'pricing', 'projects', 'process', 'why', 'contact', 'hire'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        $this->assertStringContainsString('href="/cv"', $html);
        $this->assertStringContainsString('id="contactForm"', $html);
        $this->assertStringContainsString(route('contact.send'), $html);
    }

    public function test_homepage_no_longer_holds_the_cv()
    {
        $html = $this->get('/')->getContent();
        foreach (['experience', 'resume', 'certs', 'leadership', 'stats'] as $id) {
            $this->assertStringNotContainsString('id="'.$id.'"', $html);
        }
        $this->assertStringNotContainsString('Open to Web', $html);
        $this->assertStringNotContainsString('typed-text', $html);
    }

    public function test_old_cv_anchors_forward_to_cv_page()
    {
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString("['about','experience','resume','certs','leadership']", $html);
    }

    /** @dataProvider locales */
    public function test_translated_pages_have_how_it_works($locale)
    {
        $html = $this->get('/'.$locale)->assertOk()->getContent();
        $this->assertStringContainsString('id="process"', $html);
        $this->assertSame(4, substr_count($html, 'class="card step"'));
        $this->assertStringNotContainsString('href="/CV_Haythem_Aljane.pdf"', $html);
        $this->assertStringContainsString('href="/cv"', $html);
        if ($locale === 'ar') {
            $this->assertStringContainsString('dir="rtl"', $html);
        }
    }

    public function locales(): array
    {
        return [['fr'], ['ar'], ['tr']];
    }

    public function test_sections_display_in_the_order_they_are_written()
    {
        // CSS "order" rules once pinned old section ids, which pushed new sections
        // (process, why) below the contact form and the CV's education to the end.
        foreach (['/', '/cv'] as $path) {
            $html = $this->get($path)->getContent();
            $this->assertDoesNotMatchRegularExpression('/\.portfolio-main>[^{]*\{order:/', $html, $path);
        }
    }

    public function test_quote_button_keeps_its_label_after_an_error()
    {
        $html = $this->get('/')->getContent();
        $this->assertStringNotContainsString('Send Message', $html);
    }

    public function test_delivery_claim_matches_the_packages()
    {
        // Landing page 5 days, business site 10, shop 15 (config/pricing.php).
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('<h3>5–15</h3><p>Days to launch</p>', $html);
    }

    /** @dataProvider locales */
    public function test_translated_pages_describe_the_same_service($locale)
    {
        $html = $this->get('/'.$locale)->getContent();
        $this->assertStringContainsString('"name":"Haythem Aljane, Web Design"', $html);
        $this->assertStringNotContainsString('Game UI design', $html);
    }

    /** @dataProvider locales */
    public function test_translated_why_list_speaks_to_business_owners($locale)
    {
        $why = config('landing.'.$locale.'.why');
        $this->assertCount(5, $why);
        foreach (['jeux', 'الألعاب', 'oyun'] as $gameWord) {
            $this->assertStringNotContainsString($gameWord, implode(' ', $why));
        }
        $html = $this->get('/'.$locale)->getContent();
        $this->assertStringContainsString(e($why[0]), $html);
    }
}
