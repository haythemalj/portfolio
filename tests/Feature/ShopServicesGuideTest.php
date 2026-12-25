<?php

namespace Tests\Feature;

use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ShopServicesGuideTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_lists_every_product_with_its_price_and_how_to_buy()
    {
        $html = $this->get('/shop')->assertOk()->getContent();
        $items = config('products.items');
        $this->assertCount(16, $items);
        $ordered = ['lumen-website-kit', 'hearth-social-pack', 'strikeline-game-ui-kit', 'keystone-wordpress-theme', 'mercato-shopify-sections', 'juniper-brand-kit', 'ledger-freelancer-toolkit', 'smoke-and-meat-restaurant-template', 'darna-guest-house-template', 'tidekeep-game-ui-kit', 'nova-cafe-shop-template', 'animated-portfolio-template'];
        foreach ($items as $slug => $p) {
            $this->assertStringContainsString('id="'.$slug.'"', $html);
            $this->assertStringContainsString('$'.($p['launch_price'] ?? $p['price']), $html, $slug);
            $this->assertStringContainsString('href="'.$p['page'].'"', $html, $slug);
            // nsave links can be paid only once, so none goes in buy_url.
            $this->assertNull($p['buy_url'], $slug);
            $this->assertSame(in_array($slug, $ordered, true), ! empty($p['order']), $slug);
            $this->assertFileExists(public_path(ltrim($p['image'], '/')), $slug);
            if ($p['page'] === '/shop') {
                $this->assertSame('/shop', $p['page'], $slug);
            } else {
                $this->assertFileExists(public_path(trim($p['page'], '/').'/index.html'), $slug);
            }
        }
        $this->assertSame(12, substr_count($html, 'data-order="'));
        $this->assertSame(4, substr_count($html, 'data-buy="'));
        $this->assertStringContainsString('href="mailto:'.config('portfolio.contact_email').'?subject=Order%3A%20Lumen%20%28%2439%29', $html);
        $this->assertStringContainsString('Recording now', $html);
        $this->assertStringNotContainsString('Buy now', $html);
        $this->assertStringNotContainsString('instant download', $html);
        $this->assertStringContainsString('"@type":"ItemList"', $html);
    }

    public function test_a_reusable_checkout_link_replaces_the_order_button()
    {
        config(['products.items.lumen-website-kit.buy_url' => 'https://example.com/pay/lumen']);
        $html = $this->get('/shop')->assertOk()->getContent();
        $this->assertStringContainsString('href="https://example.com/pay/lumen"', $html);
        $this->assertStringContainsString('Buy now', $html);
        $this->assertSame(11, substr_count($html, 'data-order="'));
    }

    public function test_product_pages_offer_email_orders_when_ready()
    {
        foreach (['lumen-website-kit', 'hearth-social-pack', 'strikeline-game-ui-kit', 'keystone-wordpress-theme', 'mercato-shopify-sections', 'juniper-brand-kit', 'ledger-freelancer-toolkit'] as $slug) {
            $product = config('products.items.'.$slug);
            $price = $product['launch_price'] ?? $product['price'];
            $html = file_get_contents(public_path('demos/'.$slug.'/index.html'));
            $this->assertStringContainsString('<span>$'.$price.'</span>', $html, $slug);
            $this->assertStringContainsString('>Order by email</a>', $html, $slug);
            $this->assertStringContainsString('data-order="'.$slug.'"', $html, $slug);
            $this->assertStringContainsString('mailto:haythem@haythemdev.site?subject='.rawurlencode('Order: '.$product['name'].' ($'.$price.')'), $html, $slug);
            preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $ld);
            $this->assertNotEmpty($ld[1] ?? '', $slug);
            $this->assertDoesNotMatchRegularExpression('/"offers"\s*:|"price"\s*:|"priceCurrency"\s*:/', $ld[1], $slug);
        }
        foreach (glob(public_path('demos/*/index.html')) as $file) {
            $this->assertStringNotContainsString('instant download', file_get_contents($file), $file);
        }
    }

    public function test_shop_lists_the_six_new_digital_products()
    {
        $html = $this->get('/shop')->assertOk()->getContent();
        $expected = [
            'smoke-and-meat-restaurant-template' => ['Smoke & Meat', 25, '/demos/smoke-and-meat/', true],
            'darna-guest-house-template' => ['Darna', 35, '/demos/darna-guest-house/', true],
            'tidekeep-game-ui-kit' => ['Tidekeep', 29, '/demos/tidekeep-game-ui/', true],
            'nova-cafe-shop-template' => ['Nova Café', 27, '/demos/react-store/', true],
            'animated-portfolio-template' => ['Animated Portfolio', 35, '/demos/animated-portfolio/', true],
            'restaurant-instagram-pack' => ['Restaurant Instagram Pack', 19, '/shop', false],
        ];
        $keys = array_keys(config('products.items'));
        $blueprintAt = array_search('blueprint-figma-course', $keys, true);
        $this->assertSame(array_keys($expected), array_slice($keys, $blueprintAt + 1));
        foreach ($expected as $slug => [$name, $price, $page, $order]) {
            $product = config('products.items.'.$slug);
            $this->assertSame($name, $product['name'], $slug);
            $this->assertSame($price, $product['price'], $slug);
            $this->assertSame($page, $product['page'], $slug);
            $this->assertSame($order, ! empty($product['order']), $slug);
            $this->assertSame('/images/products/'.$slug.'/card.webp', $product['image'], $slug);
            $this->assertFileExists(public_path('images/products/'.$slug.'/card.webp'));
            $this->assertStringContainsString('id="'.$slug.'"', $html);
            $this->assertStringContainsString(e($name), $html);
            $this->assertStringContainsString('$'.$price, $html);
            $this->assertStringNotContainsString('[CONFIRM', $html);
        }
        $this->assertStringContainsString('Coming soon', $html);
        $this->assertStringNotContainsString('data-order="restaurant-instagram-pack"', $html);
        $this->assertStringContainsString('data-buy="restaurant-instagram-pack"', $html);
        foreach (['/demos/darna-guest-house/', '/demos/tidekeep-game-ui/', '/demos/react-store/', '/demos/animated-portfolio/'] as $demo) {
            $this->assertFileExists(public_path(trim($demo, '/').'/index.html'), $demo);
        }
        $this->assertStringNotContainsString('€49', $html);
        $this->assertStringNotContainsString('Website Audit', $html);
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
        $this->assertStringContainsString('Website audit &amp; speed/SEO check', $html);
        $this->assertStringContainsString('A review of speed, mobile layout, SEO basics, broken links and forms, with a written priority fix list. Small fixes are possible.', $html);
        $this->assertStringContainsString('Monthly care', $html);
        $this->assertStringContainsString('Logo design', $html);
        $this->assertStringContainsString('Brand identity kit', $html);
        $this->assertStringContainsString('€49', $html);
        $this->assertStringContainsString('€150', $html);
        $this->assertStringContainsString('€450', $html);
        $this->assertSame(1, substr_count($html, 'Website audit &amp; speed/SEO check'));
        $this->assertSame(1, substr_count($html, '€49'));
        $this->assertStringNotContainsString('Website fix or speed check', $html);
        $this->assertStringNotContainsString('Website Audit &amp; Speed/SEO Check', $html);
        $this->assertSame(1, substr_count($html, '>Monthly care</h3>'));
        $this->assertSame(1, substr_count($html, '>Logo design</h3>'));
        $this->assertSame(1, substr_count($html, '>Brand identity kit</h3>'));
        $this->assertStringNotContainsString('"@type":"OfferCatalog"', $html);
        $this->assertDoesNotMatchRegularExpression('/"offers"\s*:|"priceRange"\s*:|"minPrice"\s*:/', $html);
    }

    public function test_shop_links_to_euro_services_without_listing_them_as_usd_products()
    {
        $html = $this->get('/shop')->assertOk()->getContent();
        $this->assertStringContainsString('href="/services"', $html);
        $this->assertStringContainsString('See services', $html);
        foreach (config('products.items') as $slug => $product) {
            $this->assertArrayNotHasKey('currency', $product, $slug);
            $this->assertNotSame('Website audit & speed/SEO check', $product['name'], $slug);
            $this->assertNotSame('Website Audit & Speed/SEO Check', $product['name'], $slug);
            $this->assertNotSame('Monthly Website Care Plan', $product['name'], $slug);
        }
        $this->assertStringNotContainsString('€49', $html);
        $this->assertStringNotContainsString('€39', $html);
        $this->assertStringNotContainsString('€150', $html);
        $this->assertStringNotContainsString('€450', $html);
    }

    public function test_homepage_shop_row_keeps_the_existing_product_links()
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertSame(1, preg_match('/<p class="case-links">Shop:(.*?)<\/p>/s', $html, $match));
        $row = $match[1];
        foreach (config('products.items') as $slug => $product) {
            if (($product['home'] ?? true) === false) {
                $this->assertStringNotContainsString('>'.e($product['name']).'</a>', $row, $slug);
                continue;
            }
            $this->assertStringContainsString('href="'.$product['page'].'"', $row, $slug);
            $this->assertStringContainsString('>'.e($product['name']).'</a>', $row, $slug);
        }
        $this->assertStringContainsString('All products', $row);
        $shop = $this->get('/shop')->assertOk()->getContent();
        foreach (['smoke-and-meat-restaurant-template', 'darna-guest-house-template', 'tidekeep-game-ui-kit', 'nova-cafe-shop-template', 'animated-portfolio-template', 'restaurant-instagram-pack'] as $slug) {
            $this->assertFalse(config('products.items.'.$slug.'.home'), $slug);
            $this->assertStringContainsString('id="'.$slug.'"', $shop, $slug);
        }
    }

    public function test_card_reveal_observes_each_card_and_keeps_the_no_js_fallback()
    {
        $html = $this->get('/shop')->assertOk()->getContent();
        $this->assertStringContainsString('threshold: 0, rootMargin:', $html);
        $this->assertStringContainsString('obs.observe(card)', $html);
        $this->assertStringContainsString('obs.observe(grid)', $html);
        $this->assertStringContainsString("grid.classList.contains('row-phone')", $html);
        $this->assertStringNotContainsString('threshold: 0.1', $html);
        $this->assertStringContainsString("prefers-reduced-motion: reduce", $html);
        $this->assertStringContainsString('.card.pre{opacity:0', $html);
        foreach (['/services', '/case-studies', '/restaurant-websites'] as $page) {
            $other = $this->get($page)->assertOk()->getContent();
            $this->assertStringContainsString('obs.observe(card)', $other, $page);
            $this->assertStringContainsString('obs.observe(grid)', $other, $page);
        }
        $restaurant = $this->get('/restaurant-websites')->assertOk()->getContent();
        $this->assertStringContainsString('class="grid row-phone"', $restaurant);
        $this->assertStringContainsString('Smoke &amp; Meat', $restaurant);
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
