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

    public function test_nav_shows_the_logo()
    {
        $logo = '<img src="/logo.png" alt="AH Web Design" width="76" height="40">';
        foreach (['/shop', '/services', '/case-studies', '/free-guide'] as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            $this->assertStringContainsString('<a class="brand notranslate" translate="no" href="/">'.$logo.'</a>', $html, $page);
            $this->assertStringNotContainsString('HAYTHEM <span>ALJANE</span>', $html, $page);
        }
        foreach (['/', '/cv'] as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            $this->assertStringContainsString('class="nav-logo-img" src="/logo.png" alt="AH Web Design" width="76" height="40"', $html, $page);
            $this->assertStringContainsString('href="/"', $html, $page);
        }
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

    private function whatsappText(string $query): string
    {
        $location = $this->get('/whatsapp?'.$query)->assertStatus(302)->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/'.config('portfolio.whatsapp').'?text=', $location);
        return rawurldecode(substr($location, strpos($location, '?text=') + 6));
    }

    public function test_whatsapp_greets_haythem_in_english()
    {
        $this->assertStringStartsWith('Hi Haythem, I saw your website', $this->whatsappText('lang=en'));
        // Old links with another language still get the English greeting.
        foreach (['en', 'fr', 'ar', 'tr'] as $lang) {
            $this->assertStringStartsWith('Hi Haythem, I saw your website', $this->whatsappText('lang='.$lang));
            $this->assertStringNotContainsString('AH Web Design', $this->whatsappText('lang='.$lang));
        }
    }

    public function test_whatsapp_names_a_client_project_only_from_the_known_list()
    {
        $this->assertStringContainsString('I would like a site like "Sushi by Skhiri".', $this->whatsappText('lang=en&project=sushi-by-skhiri'));
        $this->assertSame($this->whatsappText('lang=en'), $this->whatsappText('lang=en&project=anything%20else'));
    }

    public function test_no_project_is_shown_as_client_work()
    {
        foreach (['/' => 'I want a site like this'] as $url => $cta) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('id="clientWork"', $html, $url);
            $this->assertStringNotContainsString('mbs.com.eg', $html, $url);
            $conceptAt = strpos($html, 'id="conceptWork"');
            $this->assertNotFalse($conceptAt, $url);
            $concept = substr($html, $conceptAt);
            foreach (['Sushi by Skhiri', 'Darna Guest House', 'Smoke &amp; Meat', 'Chin Chin', 'Visinova'] as $name) {
                $this->assertStringContainsString($name, $concept, $url.' '.$name);
            }
            $this->assertStringContainsString('The brands are my own ideas, not real clients.', $url === '/' ? $html : $this->get('/')->getContent());
            $this->assertStringContainsString($cta, $html, $url);
            $this->assertStringContainsString('/whatsapp?lang=en&amp;project=darna-guest-house', $concept, $url);
            $this->assertStringContainsString('/whatsapp?lang=en&amp;project=smoke-and-meat', $concept, $url);
            $this->assertStringNotContainsString('Smoke House', $html, $url);
            $this->assertStringNotContainsString('tutorial layout', $html, $url);
        }
        $case = $this->get('/case-studies/visinova-smart-glasses')->assertOk()->getContent();
        $this->assertStringContainsString('Final study project', $case);
        $this->assertStringNotContainsString('not commissioned by Visinova', $case);
        $this->assertStringContainsString('Paid client projects on the site: none.', config('chatbot.profile'));
    }

    public function test_seeded_business_sites_are_all_concepts()
    {
        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $sushi = \App\Models\Project::where('title', 'Sushi by Skhiri')->firstOrFail();
        $makhlouf = \App\Models\Project::where('title', 'Makhlouf Rent Car Website Maintenance')->firstOrFail();
        $this->assertStringContainsString('not a client project', $sushi->description);
        $this->assertStringNotContainsString('public', $sushi->description.$sushi->details);
        $this->assertStringContainsString('Not a paid client project', $sushi->details);
        $this->assertStringNotContainsString('took it over', $makhlouf->details);
        $this->assertNull($makhlouf->url);
        $this->assertStringContainsString('not a client project', \App\Models\Project::where('title', 'Darna Guest House Website')->firstOrFail()->description);
        $smoke = \App\Models\Project::where('title', 'Smoke & Meat Restaurant Website')->firstOrFail();
        $this->assertStringContainsString('not a client project', $smoke->description);
        $this->assertSame('/demos/smoke-and-meat/', $smoke->url);
        $this->assertSame('/images/projects/smoke-and-meat.webp', $smoke->image);
        $this->assertStringContainsString('not a client project', \App\Models\Project::where('title', 'Chinchin Restaurant Website')->firstOrFail()->description);
        $this->assertFalse(\App\Models\Project::where('title', 'like', 'MBS%')->exists());
        $corvane = \App\Models\Project::where('title', 'Corvane Talent Recruitment & HR Website')->firstOrFail();
        $this->assertStringContainsString('not a client project', $corvane->description);
        $this->assertSame('/demos/corvane-talent/', $corvane->url);
        $terrasses = \App\Models\Project::where('title', 'like', 'Les Terrasses de Sax%')->firstOrFail();
        $this->assertStringContainsString('fictional guest house', $terrasses->details);
        $this->assertStringNotContainsString('unsolicited', $terrasses->details);
        $visinova = \App\Models\Project::where('title', 'Smart Glasses & Vision AI Platform')->firstOrFail();
        $this->assertStringContainsString('Final study project', $visinova->description);
        $this->assertStringNotContainsString('Unofficial Visinova concept', $visinova->description);
        $bar = \App\Models\Project::where('title', 'Le Bar des Vedettes (Concept Redesign)')->firstOrFail();
        $this->assertStringContainsString('Not a client commission', $bar->description);
        $this->assertStringContainsString('unofficial', strtolower($bar->description.' '.$bar->details));
        $this->assertSame('/demos/bar-des-vedettes', $bar->url);
    }

    public function test_visinova_is_a_final_study_project_not_client_work()
    {
        $html = $this->get('/')->assertOk()->getContent();
        $conceptAt = strpos($html, 'id="conceptWork"');
        $concept = substr($html, $conceptAt);
        $this->assertStringNotContainsString('id="clientWork"', $html);
        $this->assertStringContainsString('class="cw-badge"', $concept);
        $this->assertStringContainsString('Final study project', $concept);
        $this->assertStringContainsString('Final study project: landing page, app download, accounts and a live AI camera screen.', $concept);

        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $row = \App\Models\Project::where('title', 'Smart Glasses & Vision AI Platform')->firstOrFail();
        $this->assertStringContainsString('Final study project', $row->description);
        $this->assertStringContainsString('final study project', $row->details);
        $this->assertStringNotContainsString('portfolio concept', $row->details);

        $case = $this->get('/case-studies/visinova-smart-glasses')->assertOk()->getContent();
        $this->assertStringContainsString('Final study project: landing page, app download, accounts and a live AI camera screen.', $case);
        $this->assertStringNotContainsString('Unofficial concept', $case);

        $demo = file_get_contents(public_path('demos/visinova-smart-glasses/index.html'));
        $this->assertStringContainsString('Final study project', $demo);
        $this->assertStringContainsString('Not a client commission', $demo);
        $this->assertStringNotContainsString('Unofficial Visinova concept', $demo);
        $this->assertStringContainsString('"@type": "CreativeWork"', $demo);
        $this->assertSame(1, substr_count($demo, '<h1'));
        $this->assertStringContainsString('<h1>Visinova assistive smart glasses</h1>', $demo);
        $this->assertStringContainsString('landing page, app download, accounts and a live AI camera screen', $demo);
        $this->assertStringContainsString('online preview', $demo);
        $this->assertStringContainsString('<div id="app"></div>', $demo);
        $this->assertStringContainsString('<link rel="canonical" href="https://haythemdev.site/demos/visinova-smart-glasses/">', $demo);
        $this->assertStringContainsString('<meta name="robots" content="index, follow, max-image-preview:large">', $demo);

        $brief = config('chatbot.profile');
        $this->assertStringContainsString('Visinova is his final study project', $brief);
        $this->assertStringNotContainsString('Chin Chin and Visinova', $brief);
    }

    public function test_client_projects_leave_the_other_work_row()
    {
        $user = \App\Models\User::factory()->create();
        foreach (['Sushi by Skhiri', 'Some game'] as $title) {
            \App\Models\Project::create(['user_id' => $user->id, 'title' => $title, 'description' => 'Demo', 'github_url' => 'https://github.com/x', 'active' => true]);
        }
        $html = $this->get('/')->getContent();
        $this->assertSame(1, substr_count($html, 'class="project-card"'));
        $this->assertStringContainsString('data-title="Some game"', $html);
    }

    public function test_hero_shows_prices_portrait_and_one_main_action()
    {
        $en = $this->get('/')->getContent();
        $this->assertStringContainsString('Business website from €590', $en);
        $this->assertStringContainsString('Live in 5–15 days', $en);
        $this->assertStringContainsString('Message me on WhatsApp', $en);
    }

    public function test_pricing_has_one_button_per_plan_and_no_popular_badge()
    {
        foreach (['/'] as $url) {
            $html = $this->get($url)->getContent();
            $this->assertSame(3, substr_count($html, 'class="pr-btn"'), $url);
            $this->assertStringNotContainsString('pr-badge', $html, $url);
            $this->assertStringContainsString('Website audit &amp; speed/SEO check', $html, $url);
            $this->assertStringContainsString('Small fixes are possible.', $html, $url);
            $this->assertStringNotContainsString('Website fix or speed and SEO check', $html, $url);
            foreach (['Most popular', 'Le plus choisi', 'الأكثر طلبًا', 'En çok tercih edilen'] as $badge) {
                $this->assertStringNotContainsString($badge, $html, $url);
            }
        }
    }

    public function test_contact_form_takes_an_optional_subject_and_phone()
    {
        $this->postJson('/contact', ['name' => 'Ana', 'email' => 'ana@example.com', 'phone' => '+33 6 12 34 56 78', 'message' => 'Un site pour mon salon'])
            ->assertOk();
        $saved = \App\Models\ContactMessage::latest('id')->first();
        $this->assertSame('Website enquiry', $saved->subject);
        $this->assertStringContainsString('Phone / WhatsApp: +33 6 12 34 56 78', $saved->message);
        $this->postJson('/contact', ['name' => 'Ana', 'email' => 'ana@example.com', 'phone' => '<script>', 'message' => 'x'])
            ->assertStatus(422);
        $this->assertDoesNotMatchRegularExpression('/name="subject"[^>]*required/', $this->get('/')->getContent());
    }

    public function test_freelance_platforms_sit_in_the_footer()
    {
        foreach (['/', '/restaurant-websites'] as $url) {
            $html = $this->get($url)->getContent();
            $footerAt = strpos($html, '<footer');
            $this->assertNotFalse($footerAt, $url);
            $footer = substr($html, $footerAt);
            $upwork = strpos($footer, 'upwork.com');
            $this->assertNotFalse($upwork, $url);
            $this->assertStringContainsString('href="/fiverr"', $footer, $url);
            $this->assertStringContainsString('Fiverr ↗', $footer, $url);
        }
    }

    public function test_fiverr_redirects_to_the_configured_profile()
    {
        $this->assertSame('https://www.fiverr.com/ali_onhisway', config('portfolio.fiverr'));
        $this->get('/fiverr')
            ->assertStatus(302)
            ->assertRedirect('https://www.fiverr.com/ali_onhisway');
        $this->assertStringContainsString('noindex', $this->get('/fiverr')->headers->get('X-Robots-Tag'));
    }

    public function test_fiverr_links_appear_on_english_and_old_language_homepages()
    {
        foreach (['/', '/shop', '/services', '/cv', '/restaurant-websites'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('href="/fiverr"', $html, $url);
            $this->assertStringContainsString('Fiverr', $html, $url);
            $this->assertStringNotContainsString(config('portfolio.whatsapp'), $html, $url);
        }
        // Old FR/AR/TR addresses redirect to English pages that carry the same links.
        foreach (['/fr' => '/', '/ar' => '/', '/tr' => '/'] as $old => $new) {
            $this->get($old)->assertStatus(301)->assertRedirect($new);
            $html = $this->get($new)->assertOk()->getContent();
            $this->assertStringContainsString('href="/fiverr"', $html, $old);
        }
        $this->assertStringContainsString('/fiverr', config('chatbot.profile'));
        $this->assertStringContainsString('https://www.fiverr.com/ali_onhisway', config('chatbot.profile'));
        $this->assertStringContainsString('WordPress and Elementor', config('chatbot.profile'));
    }

    public function test_muted_text_is_readable()
    {
        // #a3a3a3 on the #080808 background is about 7.9:1 (WCAG AA needs 4.5:1).
        $this->assertStringContainsString('--muted:#a3a3a3', $this->get('/')->getContent());
    }

    public function test_whatsapp_number_is_the_turkish_business_line()
    {
        $this->assertStringStartsWith('90', config('portfolio.whatsapp'));
    }

    public function test_social_links_point_to_the_business_accounts()
    {
        foreach (['/', '/cv', '/restaurant-websites', '/case-studies'] as $url) {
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
        foreach (['/', '/cv', '/restaurant-websites', '/case-studies'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match_all('/<a\b[^>]*target=["\']_blank["\'][^>]*>/i', $html, $links);
            foreach ($links[0] as $link) {
                $this->assertMatchesRegularExpression('/rel=["\'][^"\']*noopener[^"\']*noreferrer|rel=["\'][^"\']*noreferrer[^"\']*noopener/i', $link, "$url: $link");
            }
        }
    }

    public function test_nova_cafe_case_study_uses_the_brand_not_the_full_name()
    {
        $html = $this->get('/case-studies/react-store')->assertOk()->getContent();
        $this->assertStringContainsString('Nova Café', $html);
        $this->assertStringNotContainsString('Nova Store', $html);
        preg_match('/<head>.*<\/head>/s', $html, $head);
        $this->assertStringNotContainsString('Aljane', $head[0]);
        $this->assertStringContainsString('<meta name="author" content="AH Web Design">', $html);
        $this->assertStringContainsString('"author":{"@type":"Organization","name":"AH Web Design"', $html);
        $this->assertStringContainsString('>Contact us</a>', $html);

        // Other case studies keep the default author.
        $this->assertStringContainsString('<meta name="author" content="Haythem Aljane">', $this->get('/case-studies/visinova-smart-glasses')->getContent());
    }

    public function test_nova_cafe_demo_has_no_full_name()
    {
        $html = file_get_contents(public_path('demos/react-store/index.html'));
        $this->assertStringNotContainsString('Aljane', $html);
        $this->assertStringContainsString('Demo · AH Web Design', $html);
        $this->assertStringContainsString('aria-label="Sort products"', $html);
    }

    public function test_sitemap_lists_cv()
    {
        $this->assertStringContainsString('<loc>https://haythemdev.site/cv</loc>', file_get_contents(public_path('sitemap.xml')));
        $this->assertStringContainsString('<loc>https://haythemdev.site/demos/smoke-and-meat/</loc>', file_get_contents(public_path('sitemap.xml')));
        $this->assertStringNotContainsString('smoke-house', file_get_contents(public_path('sitemap.xml')));
    }

    public function test_production_server_sends_missing_demo_paths_through_laravel()
    {
        $entrypoint = file_get_contents(base_path('entrypoint.sh'));
        $this->assertStringContainsString('php -S 0.0.0.0:$PORT -t public server.php', $entrypoint);
        $this->assertFileExists(base_path('server.php'));
        $this->assertStringContainsString("return false;", file_get_contents(base_path('server.php')));
    }

    public function test_old_smoke_house_demo_urls_redirect_permanently()
    {
        foreach (['/demos/smoke-house', '/demos/smoke-house/'] as $old) {
            $redirect = $this->get($old);
            $redirect->assertStatus(301);
            $this->assertSame('/demos/smoke-and-meat/', parse_url($redirect->headers->get('Location'), PHP_URL_PATH));
        }
        $css = $this->get('/demos/smoke-house/assets/css/style.css');
        $css->assertStatus(301);
        $this->assertSame('/demos/smoke-and-meat/assets/css/style.css', parse_url($css->headers->get('Location'), PHP_URL_PATH));
        $index = $this->get('/demos/smoke-house/index.html');
        $index->assertStatus(301);
        $this->assertSame('/demos/smoke-and-meat/index.html', parse_url($index->headers->get('Location'), PHP_URL_PATH));
        $encodedSlash = $this->get('/demos/smoke-house%2F');
        $encodedSlash->assertStatus(301);
        $this->assertSame('/demos/smoke-and-meat/', parse_url($encodedSlash->headers->get('Location'), PHP_URL_PATH));
        $this->assertFileDoesNotExist(public_path('demos/smoke-and-meat/assets/images/Thumbs.db'));

        $demo = file_get_contents(public_path('demos/smoke-and-meat/index.html'));
        $this->assertFileExists(public_path('demos/smoke-and-meat/index.html'));
        $this->assertDirectoryDoesNotExist(public_path('demos/smoke-house'));
        $this->assertStringContainsString('<title>Smoke &amp; Meat Restaurant Website | Demo by Haythem Aljane</title>', $demo);
        $this->assertStringContainsString('Smoke &amp; Meat restaurant concept.', $demo);
        $this->assertStringContainsString('<link rel="canonical" href="https://haythemdev.site/demos/smoke-and-meat/">', $demo);
        $this->assertStringContainsString('https://haythemdev.site/images/projects/smoke-and-meat.webp', $demo);
        $this->assertStringContainsString('aria-label="Smoke &amp; Meat, back to top"', $demo);
        $this->assertStringContainsString('<b>Smoke &amp; Meat</b>', $demo);
        $this->assertStringNotContainsString('Smoke House', $demo);
        $this->assertStringNotContainsString('smoke-house', $demo);
        $this->assertStringContainsString('Call or WhatsApp (sample)', $demo);
        $this->assertStringNotContainsString('+216', $demo);
        $this->assertStringNotContainsString('00 000 000', $demo);
        $this->assertFileExists(public_path('images/projects/smoke-and-meat.webp'));
        $this->assertFileDoesNotExist(public_path('images/projects/smoke-house.webp'));
        $thumb = getimagesize(public_path('images/projects/smoke-and-meat.webp'));
        $this->assertSame([1200, 750], [$thumb[0], $thumb[1]]);
    }

    public function test_rename_migration_updates_the_existing_restaurant_project_row()
    {
        $user = \App\Models\User::factory()->create();
        \App\Models\Project::create([
            'user_id' => $user->id,
            'title' => 'Smoke House Restaurant Website',
            'description' => 'Smoke House restaurant concept: menus, events, a table-booking section and contact details. Smoke House is a concept brand of my own, not a client project.',
            'details' => 'Keep this details text.',
            'image' => '/images/projects/smoke-house.webp',
            'url' => '/demos/smoke-house/',
            'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/smoke-house',
            'active' => true,
            'order' => 18,
        ]);
        $shared = \App\Models\Project::create([
            'user_id' => $user->id,
            'title' => 'Shared thumbnail project',
            'description' => 'This row reuses the old restaurant image.',
            'details' => 'Leave this row alone.',
            'image' => '/images/projects/smoke-house.webp',
            'url' => '/demos/shared-thumbnail/',
            'github_url' => 'https://example.com/shared-thumbnail',
            'active' => true,
            'order' => 19,
        ]);

        if (! class_exists(\RenameWoodFireRestaurantProject::class, false)) {
            require_once database_path('migrations/2026_12_25_000001_rename_wood_fire_restaurant_project.php');
        }
        $migration = new \RenameWoodFireRestaurantProject();
        $migration->up();

        $renamed = \App\Models\Project::where('title', 'Smoke & Meat Restaurant Website')->firstOrFail();
        $this->assertSame('/demos/smoke-and-meat/', $renamed->url);
        $this->assertSame('/images/projects/smoke-and-meat.webp', $renamed->image);
        $this->assertSame('https://github.com/haythemalj/portfolio/tree/master/public/demos/smoke-and-meat', $renamed->github_url);
        $this->assertSame('Keep this details text.', $renamed->details);
        $this->assertSame('Smoke & Meat restaurant concept: menus, events, a table-booking section and contact details. Smoke & Meat is a concept brand of my own, not a client project.', $renamed->description);
        $this->assertSame(18, (int) $renamed->order);
        $this->assertFalse(\App\Models\Project::where('title', 'Smoke House Restaurant Website')->exists());

        $shared->refresh();
        $this->assertSame('Shared thumbnail project', $shared->title);
        $this->assertSame('/demos/shared-thumbnail/', $shared->url);
        $this->assertSame('/images/projects/smoke-house.webp', $shared->image);
        $this->assertSame('https://example.com/shared-thumbnail', $shared->github_url);
        $this->assertSame('This row reuses the old restaurant image.', $shared->description);
        $this->assertSame('Leave this row alone.', $shared->details);

        $migration->down();

        $restored = \App\Models\Project::where('title', 'Smoke House Restaurant Website')->firstOrFail();
        $this->assertSame('/demos/smoke-house/', $restored->url);
        $this->assertSame('/images/projects/smoke-and-meat.webp', $restored->image);
        $this->assertSame('https://github.com/haythemalj/portfolio/tree/master/public/demos/smoke-house', $restored->github_url);
        $this->assertSame('Keep this details text.', $restored->details);
        $this->assertSame('Smoke House restaurant concept: menus, events, a table-booking section and contact details. Smoke House is a concept brand of my own, not a client project.', $restored->description);

        $shared->refresh();
        $this->assertSame('Shared thumbnail project', $shared->title);
        $this->assertSame('/demos/shared-thumbnail/', $shared->url);
        $this->assertSame('/images/projects/smoke-house.webp', $shared->image);
        $this->assertSame('https://example.com/shared-thumbnail', $shared->github_url);
    }

    public function test_rename_migration_removes_the_old_name_from_the_homepage()
    {
        $user = \App\Models\User::factory()->create();
        \App\Models\Project::create([
            'user_id' => $user->id,
            'title' => 'Smoke House Restaurant Website',
            'description' => 'Smoke House restaurant concept: menus, events, a table-booking section and contact details. Smoke House is a concept brand of my own, not a client project.',
            'image' => '/images/projects/smoke-house.webp',
            'url' => '/demos/smoke-house/',
            'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/smoke-house',
            'active' => true,
            'order' => 18,
        ]);

        if (! class_exists(\RenameWoodFireRestaurantProject::class, false)) {
            require_once database_path('migrations/2026_12_25_000001_rename_wood_fire_restaurant_project.php');
        }
        (new \RenameWoodFireRestaurantProject())->up();

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('Smoke & Meat restaurant concept: menus, events, a table-booking section and contact details. Smoke & Meat is a concept brand of my own, not a client project.', $html);
        $this->assertStringNotContainsString('Smoke House', $html);
    }

    public function test_homepage_links_the_strikeline_ui_kit()
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('href="/demos/strikeline-game-ui-kit/"', $html);
        $this->assertStringContainsString('<loc>https://haythemdev.site/demos/strikeline-game-ui-kit/</loc>', file_get_contents(public_path('sitemap.xml')));

        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $seeded = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('href="/demos/strikeline-game-ui/"', $seeded);
        $this->assertGreaterThanOrEqual(2, substr_count($seeded, 'href="/demos/strikeline-game-ui-kit/"'));
    }

    public function test_key_pages_target_haythem_web_development_and_uiux()
    {
        $home = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString('<title>Haythem Aljane | Web Developer &amp; UI/UX Designer</title>', $home);
        $this->assertStringContainsString('web developer and UI/UX designer', $home);
        $this->assertStringContainsString('Web development and UI/UX design for', $home);
        $this->assertStringContainsString('"alternateName":"Haythem"', $home);
        $this->assertStringContainsString('"jobTitle":"Web Developer and UI/UX Designer"', $home);
        $this->assertStringContainsString('"Web development"', $home);
        $this->assertStringContainsString('"UI/UX design"', $home);
        $this->assertStringContainsString('https://github.com/haythemalj', $home);
        $this->assertStringContainsString('"sameAs":["https://github.com/haythemalj"', $home);
        $this->assertStringContainsString('<link rel="canonical" href="'.rtrim(config('app.url'), '/').'/">', $home);

        foreach (['/services', '/cv', '/case-studies', '/shop', '/restaurant-websites'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('Haythem', $html, $url);
            $this->assertMatchesRegularExpression('/web developer|Web Developer|web development|Web development/i', $html, $url);
            $this->assertMatchesRegularExpression('/UI\/UX designer|UI\/UX design/i', $html, $url);
        }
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
    }

    public function test_animations_respect_reduced_motion()
    {
        foreach (['/', '/cv', '/restaurant-websites', '/case-studies'] as $path) {
            $this->assertStringContainsString('prefers-reduced-motion', $this->get($path)->getContent(), $path);
        }
        $home = $this->get('/')->getContent();
        // The ring spins. The portrait plays the same spin backwards, so the photo stays upright.
        $this->assertStringContainsString('animation:spin 20s linear infinite reverse', $home);
        $this->assertStringContainsString('.hero-img-ring,.hero-avatar{animation:none}', $home);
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
        // The figures are plain text, not headings. 5 and 15 are the package delivery bounds.
        $this->assertStringContainsString('<p class="hero-stat-value">5–15</p><p>Days to launch</p>', $html);
        $this->assertStringNotContainsString('<h3>5–15</h3>', $html);
    }


    public function test_contact_faq_is_english_only_and_only_on_the_homepage()
    {
        $html = $this->get('/')->assertOk()->getContent();
        $faq = \App\Support\Faq::text('en');
        $this->assertCount(7, $faq['items']);
        $this->assertTrue($faq['schema']);
        $this->assertSame(7, substr_count($html, 'class="faq-item"'));
        $this->assertStringContainsString('id="faq"', $html);
        $this->assertStringContainsString('min-height:44px', $html);
        $this->assertStringContainsString('summary:focus-visible', $html);
        $this->assertStringContainsString('#ff4d4d', $html);
        $this->assertStringContainsString('"@type":"FAQPage"', $html);
        $this->assertStringContainsString('"text":"The site is in English, and visitors can translate it into other languages with the globe button."', $html);
        $this->assertStringNotContainsString('"text":"I work with clients in English only."', $html);
        $this->assertStringNotContainsString('[CONFIRM', $html);
        $this->assertStringNotContainsString(config('portfolio.whatsapp'), $html);
        $this->assertStringNotContainsString('wa.me', $html);
        foreach ([
            'in English only',
            'I work with clients in English only.',
            'English only',
        ] as $line) {
            $this->assertStringContainsString($line, $html);
        }
        foreach ([
            'in English and French',
            'in English, French or Arabic',
            'Three languages',
            'I work in English, French and Arabic',
            'Up to 2 languages',
            '>3</h3><p>Languages</p>',
        ] as $old) {
            $this->assertStringNotContainsString($old, $html);
        }
        $contactAt = strpos($html, 'id="contact"');
        $contact = substr($html, $contactAt, strpos($html, '</section>', $contactAt) - $contactAt);
        $this->assertLessThan(strpos($contact, 'id="faq"'), strpos($contact, 'id="contactForm"'));
        $this->assertStringContainsString('grid-template-areas:"aside aside" "faq form"', $html);
        $this->assertStringContainsString('grid-template-areas:"aside" "form" "faq"', $html);
        $this->assertStringContainsString('padding-inline-end:56px', $html);
        $this->assertStringContainsString('aria-labelledby="faq-label faq-title"', $html);
        $this->assertStringContainsString('"knowsLanguage":["English"]', $html);
        $cv = $this->get('/cv')->assertOk()->getContent();
        $this->assertStringContainsString('"knowsLanguage":["English"]', $cv);
        $this->assertStringContainsString('English only', $cv);
        $this->assertStringNotContainsString('AR · EN · FR', $cv);
        $this->assertStringNotContainsString('"knowsLanguage":["English","French","Arabic"]', $cv);
        foreach ($faq['items'] as $item) {
            $this->assertStringContainsString(e($item['q']), $html);
            $this->assertStringContainsString(e($item['a']), $html);
        }
        $language = collect($faq['items'])->firstWhere('q', 'Which languages can the site be in?');
        $this->assertSame('The site is in English, and visitors can translate it into other languages with the globe button.', $language['a']);
    }

    public function test_contact_faq_omits_a_missing_pricing_line_instead_of_failing()
    {
        $current = collect(\App\Support\Faq::text('en')['items']);
        $this->assertStringContainsString('Easy to edit yourself.', $current->firstWhere('q', 'Can I edit the site myself?')['a']);
        $this->assertStringContainsString('Up to 5 pages (WordPress or Laravel).', $current->firstWhere('q', 'Can I edit the site myself?')['a']);
        $this->assertStringContainsString('Online shop: 30 days of support.', $current->firstWhere('q', 'What happens after the site goes live?')['a']);

        $logged = [];
        \Illuminate\Support\Facades\Event::listen(
            \Illuminate\Log\Events\MessageLogged::class,
            function ($event) use (&$logged) {
                $logged[] = $event;
            }
        );

        config([
            'pricing.text.en.packages.business.features' => ['A rewritten feature list'],
            'pricing.text.en.packages.shop.features' => ['A rewritten shop list'],
        ]);

        $faq = \App\Support\Faq::text('en');
        $items = collect($faq['items']);
        $edit = $items->firstWhere('q', 'Can I edit the site myself?');
        $after = $items->firstWhere('q', 'What happens after the site goes live?');

        $this->assertCount(7, $faq['items']);
        $this->assertStringNotContainsString('Easy to edit yourself', $edit['a']);
        $this->assertStringNotContainsString('Up to 5 pages', $edit['a']);
        $this->assertStringContainsString('You can update text, photos and prices yourself, and I show you how.', $edit['a']);
        $this->assertStringContainsString('A site you can edit yourself: change text, photos and prices without calling a developer.', $edit['a']);
        $this->assertStringNotContainsString('30 days of support', $after['a']);
        $this->assertStringNotContainsString('Online shop:', $after['a']);
        $this->assertStringContainsString('Your site goes live on your domain, and I stay available for fixes and updates.', $after['a']);
        $this->assertSame('The site is in English, and visitors can translate it into other languages with the globe button.', $items->firstWhere('q', 'Which languages can the site be in?')['a']);

        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringNotContainsString('Pricing feature not found', $html);
        $this->assertStringContainsString('You can update text, photos and prices yourself, and I show you how.', $html);

        $phrases = [];
        foreach ($logged as $event) {
            if ($event->level === 'warning' && $event->message === 'FAQ pricing feature is missing.') {
                $phrases[] = $event->context['phrase'];
            }
        }
        $this->assertEqualsCanonicalizing(
            ['Easy to edit yourself', 'Up to 5 pages', '30 days of support'],
            array_values(array_unique($phrases))
        );
        $this->assertGreaterThanOrEqual(3, count($phrases));
    }


    /** Service pages: one per kind of client, all in the sitemap, prices from config/pricing.php. */
    public function test_service_pages_render_with_live_prices_and_are_in_the_sitemap()
    {
        $sitemap = file_get_contents(public_path('sitemap.xml'));
        foreach (config('service_pages') as $slug => $page) {
            $html = $this->get($page['path'])->assertOk()->getContent();
            $this->assertStringContainsString('<html lang="'.$page['lang'].'"', $html);
            $this->assertStringContainsString('<link rel="canonical" href="'.rtrim(config('app.url'), '/').$page['path'].'">', $html);
            $this->assertSame(1, substr_count($html, '<h1'));
            $this->assertStringContainsString('"@type":"Service"', $html);
            $this->assertDoesNotMatchRegularExpression('/:(landing|business|shop|fix|care)(_days)?\b/', strip_tags(preg_replace('#<script.*?</script>#s', '', $html)));
            $this->assertStringContainsString('<loc>https://haythemdev.site'.$page['path'].'</loc>', $sitemap);
        }
        $this->get('/restaurant-websites')->assertSee('€290')->assertDontSee('hreflang="fr"', false)
            ->assertSee('hreflang="x-default"', false)
            ->assertSee('review speed, mobile layout, SEO basics, broken links and forms, from €49. Small fixes are possible.', false);
        $this->assertSame(['en'], array_values(array_unique(array_column(config('service_pages'), 'lang'))));
    }

    public function test_old_render_address_redirects_to_the_real_domain()
    {
        config(['app.url' => 'https://haythemdev.site']);
        $this->get('http://portfolio-h13d.onrender.com/cv?x=1')
            ->assertStatus(301)
            ->assertRedirect('https://haythemdev.site/cv?x=1');
        $this->get('https://haythemdev.site/cv')->assertOk();
    }

    /** The site is English only; visitors translate it with the globe button. */
    public function test_site_is_english_only_and_old_language_addresses_redirect()
    {
        foreach ([
            '/fr' => '/', '/ar' => '/', '/tr' => '/',
            '/fr/creation-site-internet-restaurant' => '/restaurant-websites',
            '/fr/creation-site-vitrine' => '/#services',
            '/fr/refonte-maintenance-site-internet' => '/#services',
        ] as $old => $new) {
            $this->get($old)->assertStatus(301)->assertRedirect($new);
        }
        $sitemap = file_get_contents(public_path('sitemap.xml'));
        $this->assertDoesNotMatchRegularExpression('#haythemdev\.site/(fr|ar|tr)(/|<)#', $sitemap);
        foreach (['/', '/cv', '/restaurant-websites', '/case-studies'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('<html lang="en"', $html, $url);
            $this->assertStringContainsString('hreflang="x-default"', $html, $url);
            $this->assertStringNotContainsString('hreflang="fr"', $html, $url);
            $this->assertStringNotContainsString('href="/fr"', $html, $url);
            $this->assertStringNotContainsString('href="/ar"', $html, $url);
            $this->assertStringNotContainsString('href="/tr"', $html, $url);
        }
        // Automatic translation stays available, French, Arabic and Turkish included.
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('id="lswBtn"', $home);
        foreach (['fr', 'ar', 'tr', 'de'] as $code) {
            $this->assertStringContainsString('data-lsw-auto="'.$code.'"', $home);
        }
        $this->assertStringNotContainsString('data-lsw-native="fr"', $home);
        $this->assertNull(config('landing'));
    }

    /** Search snippets stay English and never advertise a price before the click. */
    public function test_public_pages_use_english_snippets_without_prices()
    {
        $siteUrl = rtrim(config('app.url'), '/');
        $pages = ['/', '/cv', '/services', '/shop', '/restaurant-websites', '/case-studies', '/free-guide'];
        foreach (array_keys(config('case_studies')) as $slug) {
            $pages[] = '/case-studies/'.$slug;
        }

        foreach ($pages as $url) {
            $response = $this->withHeaders(['Accept-Language' => 'fr-FR,fr;q=0.9'])->get($url)->assertOk();
            $html = $response->getContent();
            $response->assertHeader('Content-Language', 'en');
            $this->assertStringContainsString('<html lang="en"', $html, $url);
            $this->assertStringContainsString('hreflang="x-default"', $html, $url);

            $snippets = $this->snippetFields($html);
            $this->assertNotSame('', $snippets['title'], $url);
            $this->assertNotSame('', $snippets['description'], $url);
            foreach ($snippets as $field => $value) {
                $this->assertDoesNotMatchRegularExpression('/€|\$\s*\d|\d+\s*€|(?:from|dès)\s+\d/iu', $value, $url.' '.$field);
                $this->assertDoesNotMatchRegularExpression('/\b(?:290|590|990|49|39)\b/', $value, $url.' '.$field);
            }
            $this->assertDoesNotMatchRegularExpression('/Sites web pour petites entreprises|Prix fixes dès/u', $html, $url);

            preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks);
            foreach ($blocks[1] as $json) {
                $this->assertDoesNotMatchRegularExpression('/€|\$\s*\d|\d+\s*€|"offers"\s*:|"priceRange"\s*:|"minPrice"\s*:|"priceCurrency"\s*:/', $json, $url.' json-ld');
            }
        }

        $home = $this->withHeaders(['Accept-Language' => 'fr-FR,fr;q=0.9'])->get('/')->assertOk();
        $homeHtml = $home->getContent();
        $this->assertStringContainsString('<title>Haythem Aljane | Web Developer &amp; UI/UX Designer</title>', $homeHtml);
        $this->assertStringContainsString('Haythem Aljane is a remote web developer and UI/UX designer', $homeHtml);
        $this->assertStringContainsString('web development', strtolower($homeHtml));
        $this->assertStringContainsString('UI/UX designer', $homeHtml);
        $this->assertStringContainsString('online shops', $homeHtml);
        $this->assertStringContainsString('<link rel="alternate" hreflang="x-default" href="'.$siteUrl.'/">', $homeHtml);
        $this->assertStringContainsString('€290', $homeHtml);
        $this->assertStringContainsString('id="lswBtn"', $homeHtml);
        $this->assertStringContainsString('data-lsw-auto="fr"', $homeHtml);
        $this->assertStringContainsString('data-lsw-auto="ar"', $homeHtml);
    }

    /** @return array{title:string,description:string,og_title:string,og_description:string,twitter_title:string,twitter_description:string} */
    private function snippetFields(string $html): array
    {
        $grab = function (string $pattern) use ($html): string {
            return preg_match($pattern, $html, $m) ? html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5) : '';
        };

        return [
            'title' => $grab('/<title>(.*?)<\/title>/s'),
            'description' => $grab('/<meta name="description" content="(.*?)">/'),
            'og_title' => $grab('/<meta property="og:title" content="(.*?)">/'),
            'og_description' => $grab('/<meta property="og:description" content="(.*?)">/'),
            'twitter_title' => $grab('/<meta name="twitter:title" content="(.*?)">/'),
            'twitter_description' => $grab('/<meta name="twitter:description" content="(.*?)">/'),
        ];
    }
}
