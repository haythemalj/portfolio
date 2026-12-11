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

    private function whatsappText(string $query): string
    {
        $location = $this->get('/whatsapp?'.$query)->assertStatus(302)->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/'.config('portfolio.whatsapp').'?text=', $location);
        return rawurldecode(substr($location, strpos($location, '?text=') + 6));
    }

    public function test_whatsapp_greets_haythem_in_each_language()
    {
        $this->assertStringStartsWith('Bonjour Haythem, j\'ai vu votre site', $this->whatsappText('lang=fr'));
        $this->assertStringStartsWith('Hi Haythem, I saw your website', $this->whatsappText('lang=en'));
        $this->assertStringStartsWith('Merhaba Haythem', $this->whatsappText('lang=tr'));
        $this->assertStringStartsWith('مرحبًا هيثم', $this->whatsappText('lang=ar'));
        foreach (['en', 'fr', 'ar', 'tr'] as $lang) {
            $this->assertStringNotContainsString('AH Web Design', $this->whatsappText('lang='.$lang));
        }
    }

    public function test_whatsapp_names_a_client_project_only_from_the_known_list()
    {
        $this->assertStringContainsString('Je voudrais un site comme « Sushi by Skhiri ».', $this->whatsappText('lang=fr&project=sushi-by-skhiri'));
        $this->assertSame($this->whatsappText('lang=fr'), $this->whatsappText('lang=fr&project=anything%20else'));
    }

    public function test_no_project_is_shown_as_client_work()
    {
        foreach (['/fr' => 'Je veux un site comme celui-ci', '/' => 'I want a site like this'] as $url => $cta) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringNotContainsString('id="clientWork"', $html, $url);
            $this->assertStringNotContainsString('mbs.com.eg', $html, $url);
            $conceptAt = strpos($html, 'id="conceptWork"');
            $this->assertNotFalse($conceptAt, $url);
            $concept = substr($html, $conceptAt);
            foreach (['Sushi by Skhiri', 'Darna Guest House', 'Smoke House', 'Chin Chin', 'Visinova'] as $name) {
                $this->assertStringContainsString($name, $concept, $url.' '.$name);
            }
            $this->assertStringContainsString('The brands are my own ideas, not real clients.', $url === '/' ? $html : $this->get('/')->getContent());
            $this->assertStringContainsString($cta, $html, $url);
            $this->assertStringContainsString('/whatsapp?lang='.($url === '/' ? 'en' : 'fr').'&amp;project=darna-guest-house', $concept, $url);
            $this->assertStringNotContainsString('tutorial layout', $html, $url);
        }
        $fr = $this->get('/fr')->getContent();
        $this->assertStringContainsString('Maison d&#039;hôte', $fr);
        $this->assertStringContainsString('Les marques sont mes propres idées, pas de vrais clients.', $fr);
        $this->assertStringNotContainsString('Travail client', $fr);
        $this->assertLessThan(strpos($fr, 'Autres travaux'), strpos($fr, 'id="conceptWork"'));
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
        $this->assertStringContainsString('not a client project', \App\Models\Project::where('title', 'Smoke House Restaurant Website')->firstOrFail()->description);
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
        $fr = $this->get('/fr')->getContent();
        $this->assertStringContainsString('Site vitrine dès 590', $fr);
        $this->assertStringContainsString('Landing page dès 290', $fr);
        $this->assertStringContainsString('En ligne en 5 à 15 jours', $fr);
        $this->assertStringContainsString('src="/images/profile.webp"', $fr);
        $this->assertStringContainsString('je réponds moi-même sous 24 h', $fr);
        $this->assertStringContainsString('du monde entier, en français et en anglais', $fr);
        $this->assertStringContainsString('Écrire sur WhatsApp', $fr);
        $this->assertStringNotContainsString('CV (EN)', $fr);
        $this->assertStringNotContainsString('Création de sites pour petites entreprises</span>', $fr);
        $en = $this->get('/')->getContent();
        $this->assertStringContainsString('Business website from €590', $en);
        $this->assertStringContainsString('Live in 5–15 days', $en);
        $this->assertStringContainsString('Message me on WhatsApp', $en);
    }

    public function test_pricing_has_one_button_per_plan_and_no_popular_badge()
    {
        foreach (['/', '/fr', '/ar', '/tr'] as $url) {
            $html = $this->get($url)->getContent();
            $this->assertSame(3, substr_count($html, 'class="pr-btn"'), $url);
            $this->assertStringNotContainsString('pr-badge', $html, $url);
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
        $fr = $this->get('/fr')->getContent();
        $this->assertStringContainsString('Réponse sous 24 h, devis gratuit, sans engagement.', $fr);
        $this->assertStringContainsString('<span>Téléphone ou WhatsApp (facultatif)</span>', $fr);
        $this->assertDoesNotMatchRegularExpression('/name="subject"[^>]*required/', $fr);
        $this->assertDoesNotMatchRegularExpression('/name="subject"[^>]*required/', $this->get('/')->getContent());
    }

    public function test_freelance_platforms_sit_in_the_footer()
    {
        foreach (['/', '/fr'] as $url) {
            $html = $this->get($url)->getContent();
            $upwork = strpos($html, 'upwork.com');
            $this->assertNotFalse($upwork, $url);
            $this->assertGreaterThan(strpos($html, '<footer'), $upwork, $url);
        }
    }

    public function test_muted_text_is_readable()
    {
        // #a3a3a3 on the #080808 background is about 7.9:1 (WCAG AA needs 4.5:1).
        $this->assertStringContainsString('--muted:#a3a3a3', $this->get('/')->getContent());
        $this->assertStringContainsString('--muted:#a3a3a3', $this->get('/fr')->getContent());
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
        $this->assertStringContainsString('Démo · AH Web Design', $html);
        $this->assertStringContainsString('aria-label="Trier les produits"', $html);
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
        if ($locale === 'fr') {
            // The French page is for business owners: no CV link.
            $this->assertStringNotContainsString('href="/cv"', $html);
        } else {
            $this->assertStringContainsString('href="/cv"', $html);
        }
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
        // The figures are plain text, not headings. 5 and 15 are the package delivery bounds.
        $this->assertStringContainsString('<p class="hero-stat-value">5–15</p><p>Days to launch</p>', $html);
        $this->assertStringNotContainsString('<h3>5–15</h3>', $html);
    }

    /** @dataProvider locales */
    public function test_translated_pages_describe_the_same_service($locale)
    {
        $html = $this->get('/'.$locale)->getContent();
        $this->assertStringContainsString('"name":"AH Web Design"', $html);
        $this->assertStringContainsString('"alternateName":"Haythem Aljane, Web Design"', $html);
        $this->assertStringNotContainsString('Game UI design', $html);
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

        foreach (['fr', 'ar', 'tr'] as $locale) {
            $page = $this->get('/'.$locale)->assertOk()->getContent();
            $this->assertStringNotContainsString('id="faq"', $page, $locale);
            $this->assertStringNotContainsString('FAQPage', $page, $locale);
            $this->assertStringNotContainsString('class="faq-item"', $page, $locale);
            $this->assertStringNotContainsString('contact-pair', $page, $locale);
        }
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
        $this->get('/restaurant-websites')->assertSee('€290')->assertSee('hreflang="fr"', false);
        $this->get('/fr/refonte-maintenance-site-internet')->assertSee('49')->assertSee('39');
    }

    public function test_old_render_address_redirects_to_the_real_domain()
    {
        config(['app.url' => 'https://haythemdev.site']);
        $this->get('http://portfolio-h13d.onrender.com/fr?x=1')
            ->assertStatus(301)
            ->assertRedirect('https://haythemdev.site/fr?x=1');
        $this->get('https://haythemdev.site/fr')->assertOk();
    }
}
