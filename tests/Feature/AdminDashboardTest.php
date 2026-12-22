<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\PageView;
use App\Models\User;
use App\Support\SiteStats;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_uses_ah_web_design_branding()
    {
        $html = $this->get('/login')->assertOk()->getContent();

        $this->assertStringContainsString('<title>Admin Login | AH Web Design</title>', $html);
        $this->assertStringContainsString('src="/logo.png"', $html);
        $this->assertStringContainsString('AH Web Design', $html);
        $this->assertStringContainsString('family=Bebas+Neue', $html);
        $this->assertStringContainsString('#080808', $html);
        $this->assertStringNotContainsString('Haythem Aljane', $html);
        $this->assertStringNotContainsString('brand-mark', $html);
        $this->assertStringNotContainsString('Back to portfolio', $html);
    }

    public function test_admin_dashboard_matches_site_branding_and_shows_shop_and_guide_data()
    {
        $owner = User::factory()->create(['role' => 'owner', 'name' => 'Haythem']);
        Lead::create(['email' => 'guide@example.com', 'name' => 'Amina', 'source' => 'found-quick-start', 'consented_at' => now()]);
        $this->recordView('/shop');
        $this->recordView('/services');
        $this->recordView('/free-guide');
        $this->recordView('/demos/lumen-website-kit/');

        $html = $this->actingAs($owner)->get('/admin')->assertOk()->getContent();

        $this->assertStringContainsString('· AH Web Design</title>', $html);
        $this->assertStringContainsString('src="/logo.png"', $html);
        $this->assertStringContainsString('AH Web Design', $html);
        $this->assertStringContainsString("Here's how AH Web Design is doing this week.", $html);
        $this->assertStringContainsString('family=Bebas+Neue', $html);
        $this->assertStringContainsString('#080808', $html);
        $this->assertStringContainsString('View Shop', $html);
        $this->assertStringContainsString('href="/shop"', $html);
        $this->assertStringContainsString('Shop &amp; Pages', $html);
        $this->assertStringContainsString('Guide Sign-ups', $html);
        $this->assertStringContainsString((string) count(config('products.items')), $html);
        $this->assertStringContainsString('guide@example.com', $html);
        $this->assertStringContainsString('Amina', $html);
        $this->assertStringContainsString('/admin/leads', $html);
        $this->assertStringContainsString('/admin/stats', $html);
        $this->assertStringNotContainsString('Haythem Admin', $html);
        $this->assertStringNotContainsString('Haythem Dashboard', $html);
        $this->assertStringNotContainsString("Here's how your portfolio is doing this week.", $html);
        $this->assertStringNotContainsString('shop.haythemdev.site', $html);
        $this->assertStringNotContainsString('/icon-192.png" alt=""', $html);
        $this->assertDoesNotMatchRegularExpression('/\$\d+/', strip_tags($html));
    }

    public function test_dashboard_handles_empty_shop_visits_and_sign_ups()
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->get('/admin')
            ->assertOk()
            ->assertSee('No visits recorded for these pages yet')
            ->assertSee('No sign-ups yet')
            ->assertSee('Products in the shop');
    }

    public function test_viewers_do_not_see_guide_sign_up_emails_on_the_dashboard()
    {
        Lead::create(['email' => 'secret@example.com', 'name' => 'Private', 'source' => 'found-quick-start', 'consented_at' => now()]);
        $viewer = User::factory()->create(['role' => 'viewer']);

        $this->actingAs($viewer)->get('/admin')
            ->assertOk()
            ->assertSee('Shop & Pages')
            ->assertDontSee('secret@example.com')
            ->assertDontSee('Guide Sign-ups');
    }

    public function test_shop_page_visit_counts_come_from_recorded_page_views()
    {
        $this->recordView('/shop');
        $this->recordView('/shop');
        $this->recordView('/services');
        $this->recordView('/free-guide');
        $this->recordView('/free-guide/thanks/1');
        $this->recordView('/demos/hearth-social-pack/');
        $this->recordView('/');

        $counts = (new SiteStats(30))->shopPages();

        $this->assertSame(2, $counts['shop']);
        $this->assertSame(1, $counts['services']);
        $this->assertSame(2, $counts['free_guide']);
        $this->assertSame(1, $counts['demos']);
    }

    public function test_admin_pwa_files_use_ah_web_design_wording()
    {
        $manifest = json_decode(file_get_contents(public_path('admin.webmanifest')), true);
        $offline = file_get_contents(public_path('admin-offline.html'));

        $this->assertSame('AH Web Design', $manifest['name']);
        $this->assertSame('#080808', $manifest['background_color']);
        $this->assertSame('#080808', $manifest['theme_color']);
        $this->assertStringContainsString('AH Web Design', $offline);
        $this->assertStringContainsString('/logo.png', $offline);
        $this->assertStringContainsString('#080808', $offline);
        $this->assertStringNotContainsString('Haythem Dashboard', $offline);
    }

    private function recordView(string $path): void
    {
        PageView::create([
            'kind' => 'page',
            'path' => $path,
            'locale' => 'en',
            'visitor_hash' => hash('sha256', $path.uniqid('', true)),
            'created_at' => now(),
        ]);
    }
}
