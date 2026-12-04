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

    public function test_whatsapp_opens_the_business_chat_with_a_brand_greeting()
    {
        foreach (['en', 'fr', 'ar', 'tr'] as $lang) {
            $location = $this->get('/whatsapp?lang='.$lang)->assertStatus(302)->headers->get('Location');
            $this->assertStringStartsWith('https://wa.me/'.config('portfolio.whatsapp').'?text=', $location);
            $text = rawurldecode(substr($location, strpos($location, '?text=') + 6));
            $this->assertStringContainsString('AH Web Design', $text);
            $this->assertStringNotContainsString('Haythem', $text);
        }
    }

    public function test_whatsapp_number_is_the_turkish_business_line()
    {
        $this->assertStringStartsWith('90', config('portfolio.whatsapp'));
    }

    public function test_social_links_point_to_the_business_accounts()
    {
        foreach (['/', '/cv', '/fr', '/ar', '/tr', '/case-studies'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('facebook.com/haythem.aljane', $html, $url);
            $this->assertStringNotContainsString('instagram.com/haythem_alj', $html, $url);
        }
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('https://www.facebook.com/ahwebdesign.studio', $home);
        $this->assertStringContainsString('https://www.instagram.com/ah_web_design/', $home);
    }

    public function test_new_tab_links_use_noopener()
    {
        foreach (['/', '/cv', '/fr', '/ar', '/tr', '/case-studies'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match_all('/<a\b[^>]*target=["\']_blank["\'][^>]*>/i', $html, $links);
            foreach ($links[0] as $link) {
                $this->assertMatchesRegularExpression('/rel=["\'][^"\']*noopener[^"\']*noreferrer|rel=["\'][^"\']*noreferrer[^"\']*noopener/i', $link, "$url: $link");
            }
        }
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

    public function test_projects_scroll_sideways_in_one_row()
    {
        $user = \App\Models\User::factory()->create();
        foreach (['First project', 'Second project'] as $title) {
            \App\Models\Project::create(['user_id' => $user->id, 'title' => $title, 'description' => 'Demo', 'active' => true]);
        }
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('id="projectsRow"', $html);
        $this->assertSame(2, substr_count($html, 'class="project-card"'));
        $this->assertStringContainsString('aria-label="Next projects"', $html);
        $this->assertStringContainsString('aria-label="Previous projects"', $html);
    }

    public function test_how_it_works_and_why_swipe_on_phones()
    {
        $html = $this->get('/')->getContent();
        $this->assertSame(2, substr_count($html, 'reveal-stagger phone-swipe'));
        foreach (['fr', 'ar', 'tr'] as $locale) {
            // Projects and How it works become phone swipe rows; services stay a grid.
            $this->assertSame(2, substr_count($this->get('/'.$locale)->getContent(), 'class="grid row-phone"'), $locale);
        }
    }

    public function test_animations_respect_reduced_motion()
    {
        foreach (['/', '/cv', '/fr', '/case-studies'] as $path) {
            $this->assertStringContainsString('prefers-reduced-motion', $this->get($path)->getContent(), $path);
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
