<?php

namespace Tests\Feature;

use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ShopServicesGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_lists_every_product_with_its_price_and_no_buy_link_yet()
    {
        $html = $this->get('/shop')->assertOk()->getContent();
        $items = config('products.items');
        $this->assertCount(10, $items);
        foreach ($items as $slug => $p) {
            $this->assertStringContainsString('id="'.$slug.'"', $html);
            $this->assertStringContainsString('$'.($p['launch_price'] ?? $p['price']), $html, $slug);
            $this->assertStringContainsString('href="'.$p['page'].'"', $html, $slug);
            $this->assertNull($p['buy_url'], $slug);
            $this->assertFileExists(public_path(ltrim($p['image'], '/')), $slug);
            $this->assertFileExists(public_path(trim($p['page'], '/').'/index.html'), $slug);
        }
        $this->assertSame(10, substr_count($html, 'data-buy="'));
        $this->assertStringContainsString('Recording now', $html);
        $this->assertStringNotContainsString('Buy now', $html);
        $this->assertStringContainsString('"@type":"ItemList"', $html);
    }

    public function test_shop_shows_a_buy_button_once_a_payment_link_is_set()
    {
        config(['products.items.found-website-guide.buy_url' => 'https://example.com/pay/found']);
        $html = $this->get('/shop')->assertOk()->getContent();
        $this->assertStringContainsString('href="https://example.com/pay/found"', $html);
        $this->assertSame(9, substr_count($html, 'data-buy="'));
    }

    public function test_services_page_lists_every_digital_service_with_from_prices()
    {
        $html = $this->get('/services')->assertOk()->getContent();
        foreach (['Web design and development', 'UI/UX design', 'E-commerce', 'SEO', 'Branding', 'Social media content'] as $group) {
            $this->assertStringContainsString($group, $html);
        }
        // Website prices come from config/pricing.php, so both pages always agree.
        $this->assertStringContainsString('€'.number_format(config('pricing.packages.business.price')), $html);
        $this->assertStringContainsString('€'.number_format(config('pricing.extras.care.price')).'<em>/month</em>', $html);
        $this->assertStringContainsString('"@type":"OfferCatalog"', $html);
    }

    public function test_nav_footer_and_sitemap_link_the_new_pages()
    {
        foreach (['/', '/case-studies'] as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            foreach (['/services', '/shop', '/free-guide'] as $path) {
                $this->assertStringContainsString('href="'.$path.'"', $html, $page);
            }
        }
        $sitemap = file_get_contents(public_path('sitemap.xml'));
        foreach (['/services', '/shop', '/free-guide', '/demos/keystone-wordpress-theme/'] as $path) {
            $this->assertStringContainsString('https://haythemdev.site'.$path.'<', $sitemap);
        }
    }

    public function test_new_products_are_seeded_as_projects()
    {
        $this->seed(\Database\Seeders\ProjectSeeder::class);
        foreach (['blueprint-figma-course', 'keystone-wordpress-theme', 'mercato-shopify-sections', 'juniper-brand-kit', 'ledger-freelancer-toolkit', 'found-website-guide'] as $slug) {
            $project = \App\Models\Project::where('url', '/demos/'.$slug.'/')->firstOrFail();
            $this->assertTrue((bool) $project->active, $slug);
            $this->assertFileExists(public_path('images/projects/'.$slug.'.webp'));
        }
        // The UI kit shares the existing Strikeline card instead of adding a second one.
        $this->assertSame(1, \App\Models\Project::where('title', 'like', 'Strikeline%')->count());
        $this->assertStringContainsString('UI kit', \App\Models\Project::where('title', 'like', 'Strikeline%')->first()->description);
    }

    public function test_free_guide_form_needs_a_valid_email_and_consent()
    {
        $this->get('/free-guide')->assertOk()->assertSee('Get the free guide')->assertSee('name="consent"', false);
        $this->post('/free-guide', ['email' => 'not-an-email', 'consent' => '1'])->assertSessionHasErrors('email');
        $this->post('/free-guide', ['email' => 'owner@example.com'])->assertSessionHasErrors('consent');
        $this->assertSame(0, Lead::count());
    }

    public function test_honeypot_stores_nothing()
    {
        $this->post('/free-guide', ['email' => 'bot@example.com', 'consent' => '1', 'website' => 'spam'])->assertRedirect('/free-guide');
        $this->assertSame(0, Lead::count());
    }

    public function test_sign_up_stores_the_email_once_and_gives_a_signed_download()
    {
        $res = $this->post('/free-guide', ['name' => 'Sam', 'email' => 'Owner@Example.com', 'consent' => '1']);
        $res->assertRedirect();
        $this->assertStringContainsString('signature=', $res->headers->get('Location'));
        $this->post('/free-guide', ['email' => 'owner@example.com', 'consent' => '1']);
        $this->assertSame(1, Lead::count());
        $lead = Lead::first();
        $this->assertSame('owner@example.com', $lead->email);
        $this->assertSame('Sam', $lead->name);
        $this->assertNotNull($lead->consented_at);

        $thanks = $this->get($res->headers->get('Location'))->assertOk()->getContent();
        $this->assertStringContainsString('noindex, nofollow', $thanks);
        preg_match('#href="([^"]*/free-guide/download/[^"]+)"#', $thanks, $m);
        $this->assertNotEmpty($m);
        $download = $this->get(html_entity_decode($m[1]));
        $download->assertOk();
        $this->assertSame('application/pdf', $download->headers->get('Content-Type'));
        $this->assertSame(1, $lead->fresh()->downloads);
    }

    public function test_download_without_a_valid_signature_is_refused()
    {
        $lead = Lead::create(['email' => 'a@example.com', 'source' => 'found-quick-start', 'consented_at' => now()]);
        $this->get('/free-guide/download/'.$lead->id)->assertStatus(403);
        $expired = URL::temporarySignedRoute('free-guide.download', now()->subMinute(), ['lead' => $lead->id]);
        $this->get($expired)->assertStatus(403);
        $this->assertFalse(is_file(public_path('lead-magnets/found-quick-start.pdf')));
    }

    public function test_only_editors_see_sign_ups_and_only_owners_export()
    {
        Lead::create(['email' => 'a@example.com', 'source' => 'found-quick-start', 'consented_at' => now()]);
        $this->get('/admin/leads')->assertRedirect('/login');
        $viewer = \App\Models\User::factory()->create(['role' => 'viewer']);
        $this->actingAs($viewer)->get('/admin/leads')->assertStatus(403);
        $editor = \App\Models\User::factory()->create(['role' => 'editor']);
        $this->actingAs($editor)->get('/admin/leads')->assertOk()->assertSee('a@example.com');
        $this->actingAs($editor)->get('/admin/leads/export')->assertStatus(403);
        $owner = \App\Models\User::factory()->create(['role' => 'owner']);
        $this->actingAs($owner)->get('/admin/leads/export')->assertOk();
    }
}
