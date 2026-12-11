<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@portfolio.local'],
            [
                'name' => 'Haythem Aljane',
                'password' => bcrypt('password'),
            ]
        );

        $projects = [
            [
                'title' => 'Smart Glasses & Vision AI Platform',
                'description' => 'Final study project: landing page, app download, accounts and a live AI camera screen for assistive smart glasses. Not a client commission.',
                'details' => 'Haythem\'s final study project, not a paid client project. Full-stack web application built with Laravel, Inertia.js, and React with Tailwind CSS: product landing page, buy and download pages, contact form with an admin inbox, user accounts, and a camera-stream screen fed by a Python YOLO V8 / OpenCV vision server. The live link is an online preview of the interface; accounts, forms, and the live camera stream require the full backend and the device.',
                'image' => '/images/projects/visinova-home.webp',
                'url' => '/demos/visinova-smart-glasses/',
                'github_url' => null,
                'technologies' => ['Laravel', 'Inertia.js', 'React JS', 'Tailwind', 'YOLO V8', 'OpenCV'],
                'category' => 'ai',
                'featured' => true,
                'order' => 1,
            ],
            [
                'title' => 'Smart Water Management Robot',
                'description' => 'Interactive dashboard simulation for the Smart Water Management Robot concept, with reservoir, pump, automatic-mode, and threshold controls.',
                'details' => 'This browser demo simulates sensor readings and pump behavior to explain the Arduino/IoT concept. It is not connected to the physical robot, does not transmit sensor data, and cannot control real equipment. The project was presented at a 2023 hackathon.',
                'image' => '/images/projects/smart-water-robot.webp',
                'url' => '/demos/smart-water-robot/',
                'github_url' => null,
                'technologies' => ['Arduino', 'React JS', 'Node JS', 'Robot'],
                'category' => 'ai',
                'featured' => true,
                'order' => 2,
            ],
            [
                'title' => 'Chinchin Restaurant Website',
                'description' => 'Chin Chin dessert-shop concept: a site that presents the brand, menu, and customer experience. Chin Chin is a concept brand of my own, not a client project.',
                'details' => 'A self-initiated portfolio concept for a dessert bar: a filterable treats menu, an interactive frozen-yogurt cup builder with a live total, the story and a visit card. The brand is my own idea. Not a paid client project.',
                'image' => '/images/projects/chinchin-home.webp',
                'url' => '/demos/chinchin/',
                'github_url' => null,
                'technologies' => ['HTML', 'CSS', 'JavaScript'],
                'category' => 'web',
                'featured' => true,
                'order' => 3,
            ],
            [
                'title' => 'Makhlouf Rent Car Website Maintenance',
                'description' => 'Car-rental website concept for Makhlouf Rent Car, a concept brand of my own. Not a client project.',
                'details' => 'A self-initiated portfolio piece about a car-rental agency in Monastir. The brand is my own idea. Not a paid client project.',
                'image' => '/images/projects/makhlouf-home.webp',
                'url' => null,
                'github_url' => null,
                'technologies' => ['WordPress', 'PHP', 'WPBakery', 'JavaScript', 'CSS'],
                'category' => 'wordpress',
                'featured' => true,
                'active' => false,
                'order' => 4,
            ],
            [
                'title' => 'Graphic Design Portfolio',
                'description' => '24 pieces: event posters for the GNR robotics club and Tunivisions, social media posts for We Are Monastir, a product ad, and Photoshop photo manipulations.',
                'details' => 'Posters, tickets and reminders for student clubs at ISIMM (Tunivisions, the GNR ISIMM robotics club and StudoZone), square social posts for the We Are Monastir page, a promo visual for a coconut hair oil, and photo manipulations including the Shoe House composite, a typography portrait and a double exposure. Also two early web layouts designed in Adobe XD. The gallery can be filtered by type and every image opens full size.',
                'image' => '/images/projects/graphic-design-cover.jpg',
                'url' => '/demos/graphic-design/',
                'github_url' => null,
                'technologies' => ['Photoshop', 'Illustrator', 'Adobe XD', 'Social Media Design', 'Compositing'],
                'category' => 'design',
                'featured' => false,
                'order' => 5,
            ],
            [
                'title' => 'Logo & Brand Identity',
                'description' => 'My AH personal brand mark, a two-sided business card for Tumania Recruiting, and concept logos for Corail (bio clothing), Libro (book café) and the Vision smart-glasses project.',
                'details' => 'The AH monogram joins the A and H into one red mark and signs my visuals. The Tumania Recruiting business card pairs a brand front (gold logo over a dotted world map) with a contact back built for quick reading. Corail and Libro are concept brands from design briefs: a brush wordmark and a line-art direction for Corail, stacked and horizontal lockups for Libro.',
                'image' => '/images/projects/brand-identity-cover.jpg',
                'url' => '/demos/brand-identity/',
                'github_url' => null,
                'technologies' => ['Illustrator', 'Logo Design', 'Brand Identity', 'Print Design'],
                'category' => 'design',
                'featured' => false,
                'order' => 6,
            ],
            [
                'title' => 'Corvane Talent Recruitment & HR Website',
                'description' => 'Corvane Talent recruitment and HR concept: services, an open roles board and a contact form for employers and job seekers. Corvane Talent is a concept brand of my own, not a client project.',
                'details' => 'A self-initiated concept for a fictional recruitment and HR firm: talent acquisition, executive search, visa and relocation, workspace, HR outsourcing and payroll, with a filterable roles board and a two-way contact form. Built with HTML, CSS and vanilla JavaScript. Not a paid client project.',
                'image' => '/images/projects/corvane-talent.webp',
                'url' => '/demos/corvane-talent/',
                'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/corvane-talent',
                'technologies' => ['HTML5', 'CSS3', 'JavaScript', 'Responsive Design'],
                'category' => 'web',
                'featured' => true,
                'order' => 7,
            ],
            [
                'title' => 'YOLO Vision Detection API',
                'description' => 'Computer-vision API that exposes YOLOv8 image detection through a practical developer endpoint.',
                'details' => 'Built a Python service with FastAPI and YOLOv8 for receiving images, running object detection, and returning structured prediction results. The project includes setup documentation and a ready-to-test API workflow.',
                'image' => '/images/projects/yolo-api.webp',
                'url' => '/demos/yolo-vision-api/',
                'github_url' => null,
                'technologies' => ['Python', 'FastAPI', 'YOLOv8', 'OpenCV', 'REST API'],
                'category' => 'ai',
                'featured' => true,
                'order' => 11,
            ],
            [
                'title' => 'Nova Café Online Shop (Demo)',
                'description' => 'Demo online shop for a fictional coffee roaster: real product photos, search, filters, sorting and a cart, with prices in euros.',
                'details' => 'A front-end shop demo in plain JavaScript, with the cart saved in the browser using localStorage. Nova Café is a fictional shop: there are no real customers, orders or payments. Product photos come from Unsplash.',
                'image' => '/images/projects/react-store.webp',
                'url' => '/demos/react-store/',
                'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/react-store',
                'technologies' => ['JavaScript', 'HTML', 'CSS', 'localStorage'],
                'category' => 'web',
                'featured' => true,
                'order' => 12,
            ],
            [
                'title' => 'Animated Developer Portfolio',
                'description' => 'Interactive personal portfolio focused on motion, responsive presentation, and clear professional storytelling.',
                'details' => 'Created a polished front-end portfolio experience with animated sections, responsive layouts, modern typography, and reusable presentation patterns for highlighting skills and creative work.',
                'image' => '/images/projects/animated-portfolio.webp',
                'url' => '/demos/animated-portfolio/',
                'github_url' => null,
                'technologies' => ['HTML', 'CSS', 'JavaScript', 'Swiper', 'Responsive Design'],
                'category' => 'web',
                'featured' => false,
                'order' => 13,
            ],
            [
                'title' => 'Northline Studio Landing Page (Demo)',
                'description' => 'Responsive concept landing page for a small digital studio: services, three sample projects, a four-step approach and a project enquiry form.',
                'details' => 'A self-contained portfolio demo built to showcase responsive layout, visual hierarchy, accessible navigation, and conversion-focused content, with a mobile menu and a contact form that checks its fields. This is a concept project, not client work; the form sends nothing.',
                'image' => '/images/projects/northline-studio.webp',
                'url' => '/demos/northline-studio/',
                'github_url' => null,
                'technologies' => ['HTML', 'CSS', 'JavaScript', 'Responsive Design'],
                'category' => 'web',
                'featured' => true,
                'order' => 14,
            ],
            [
                'title' => 'Marketday Storefront (Demo)',
                'description' => 'Storefront concept for small-batch goods: eight products, category filters, sorting, and a bag drawer with quantities and free-delivery progress.',
                'details' => 'A front-end commerce demo in plain JavaScript: drawn product illustrations, filters and sorting, a bag saved in the browser with localStorage, and About, delivery and newsletter sections. No payments or real orders are processed; this is a concept project.',
                'image' => '/images/projects/marketday-storefront.webp',
                'url' => '/demos/marketday/',
                'github_url' => null,
                'technologies' => ['HTML', 'CSS', 'JavaScript', 'E-commerce UI'],
                'category' => 'web',
                'featured' => true,
                'order' => 15,
            ],
            [
                'title' => 'Daylight Task Board (Demo)',
                'description' => 'Responsive task dashboard with task creation, status filters, completion controls, and browser-local saving.',
                'details' => 'An interactive productivity UI demo. Tasks are stored only in the current browser using localStorage; this project has no account system or server-side data.',
                'image' => '/images/projects/daylight-board.webp',
                'url' => '/demos/daylight-board/',
                'github_url' => null,
                'technologies' => ['HTML', 'CSS', 'JavaScript', 'localStorage'],
                'category' => 'web',
                'featured' => true,
                'order' => 16,
            ],
            [
                'title' => 'Portfolio Website (This Site)',
                'description' => 'The Laravel application powering this portfolio: project showcase, contact inbox, and a secure admin panel for managing content.',
                'details' => 'Built with Laravel 8, Blade, and vanilla JavaScript. Includes an authenticated admin dashboard for projects and contact messages, a mail-backed contact form, Docker deployment on Render with a managed Postgres database, and a custom-domain-ready HTTPS setup.',
                'image' => '/images/projects/portfolio-site.svg',
                'url' => '/',
                'github_url' => 'https://github.com/haythemalj/portfolio',
                'technologies' => ['Laravel', 'PHP', 'Blade', 'JavaScript', 'PostgreSQL', 'Docker', 'Render'],
                'category' => 'web',
                'featured' => true,
                'order' => 17,
            ],
            [
                'title' => 'Smoke House Restaurant Website',
                'description' => 'Smoke House restaurant concept: menus, events, a table-booking section and contact details. Smoke House is a concept brand of my own, not a client project.',
                'details' => 'A self-initiated portfolio concept for a wood-fire restaurant: a signature dish, a tabbed menu, weekly moments and a booking form, using photos from the open-source Grilli template (MIT, by codewithsadee). Built with semantic HTML, modern CSS, and vanilla JavaScript. Not a paid client project.',
                'image' => '/images/projects/smoke-house.webp',
                'url' => '/demos/smoke-house/',
                'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/smoke-house',
                'technologies' => ['HTML5', 'CSS3', 'JavaScript', 'Responsive Design'],
                'category' => 'web',
                'featured' => false,
                'order' => 18,
            ],
            [
                'title' => 'Sushi by Skhiri',
                'description' => 'Sushi by Skhiri restaurant concept: one page with popular dishes, a gallery, a newsletter section and scroll animations. Sushi by Skhiri is a concept brand of my own, not a client project.',
                'details' => 'A self-initiated portfolio concept with its own name, logo and photos: signature plates, a tabbed full menu, a chef\'s selection, a gallery and a reservation form. Built with HTML, CSS, and vanilla JavaScript. Not a paid client project.',
                'image' => '/images/projects/sushi-skhiri.webp',
                'url' => '/demos/sushi-by-skhiri/',
                'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/sushi-by-skhiri',
                'technologies' => ['HTML5', 'CSS3', 'JavaScript', 'Responsive Design'],
                'category' => 'web',
                'featured' => false,
                'order' => 19,
            ],
            [
                'title' => 'Darna Guest House Website',
                'description' => 'Darna Guest House concept: rooms, a gallery, a booking bar and a contact page. Darna is a fictional guest house of my own, not a client project.',
                'details' => 'A self-initiated portfolio concept for a fictional guest house: a booking bar, room cards, the house and its breakfast, a photo gallery with a lightbox and a booking form that estimates the price. Built with HTML, CSS, and vanilla JavaScript. Not a paid client project.',
                'image' => '/images/projects/darna-guest-house.webp',
                'url' => '/demos/darna-guest-house/',
                'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/darna-guest-house',
                'technologies' => ['HTML5', 'CSS3', 'JavaScript', 'Responsive Design'],
                'category' => 'web',
                'featured' => false,
                'order' => 20,
            ],
            [
                'title' => 'AI Operations Desk: 24-Agent Team',
                'description' => 'A one-person company run by a team of 24 AI agents, with a live control desk to assign work, follow results, and talk with each agent.',
                'details' => 'Designed and built a control desk where requests go to specialised agents (email triage, finance summaries, website builds, QA review, content drafts), results come back in one place, and every action that leaves the business waits for the owner\'s approval. Includes a shared live database, a chat with each agent, meeting summaries, and a laptop app that shows the same data.',
                'image' => '/images/projects/agent-desk.webp',
                'url' => '/demos/ai-operations-desk/',
                'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/.claude/agents',
                'technologies' => ['Claude Code', 'AI Agents', 'Laravel', 'JavaScript', 'Gmail API', 'QuickBooks API'],
                'category' => 'ai',
                'featured' => true,
                'order' => 20,
            ],
            [
                'title' => 'UI/UX Practice in Figma',
                'description' => 'Practice screens from Figma, including three Visinova explorations. Each one started from a Figma Community file and is labelled that way.',
                'details' => 'Screens I worked on in Figma to train layout, typography and components: a Visinova contact page, App Store listing and smart-glasses hero adapted from Community templates, plus practice on hero sections, a dashboard and login screens. Every piece is labelled as started from a Figma Community file; my own end-to-end projects are the Visinova and Tidekeep case studies.',
                'image' => '/images/projects/uiux-practice-cover.jpg',
                'url' => '/demos/uiux-practice/',
                'github_url' => null,
                'technologies' => ['Figma', 'UI Design', 'Prototyping', 'Practice'],
                'category' => 'design',
                'featured' => false,
                'order' => 22,
            ],
            [
                'title' => 'Tidekeep: Mobile Game UI Kit',
                'description' => 'Original mobile game UI kit: lobby with HUD, level map, shop and victory screens, plus a tactile button system with pressed and disabled states.',
                'details' => 'Concept, UI art and front-end build for an original island puzzle game. Four core screens designed for clarity at a glance: one call to action in the lobby, readable level states on the map, a featured offer and per-item price buttons in the shop, and a staged star reveal on victory. All art is inline SVG and every screen is interactive HTML and CSS.',
                'image' => '/images/projects/tidekeep-game-ui.webp',
                'url' => '/demos/tidekeep-game-ui/',
                'github_url' => null,
                'technologies' => ['Game UI', 'UI/UX', 'SVG Illustration', 'HTML', 'CSS', 'JavaScript'],
                'category' => 'design',
                'featured' => true,
                'order' => 21,
            ],
            [
                'title' => 'Strikeline: Mobile Shooter Game UI',
                'description' => 'Original mobile shooter concept: store, limited-time offer popup and battle pass screens, designed in Figma.',
                'details' => 'Concept and UI design for Strikeline, a fictional mobile shooter of my own. Three monetisation screens for a landscape phone: a store with a featured bundle and rarity-coded item cards, a limited-time offer popup with a countdown, and a battle pass with free and premium tiers in claimed, current and locked states. Every name, item and price is made up for the concept.',
                'image' => '/images/projects/strikeline-game-ui.webp',
                'url' => '/demos/strikeline-game-ui/',
                'github_url' => null,
                'technologies' => ['Figma', 'Game UI', 'UI Design', 'Mobile'],
                'category' => 'design',
                'featured' => true,
                'order' => 24,
            ],
            [
                'title' => 'Lumen: Website Kit for Local Businesses',
                'description' => 'Website template of my own for cafés, bakeries, salons and small shops: 4 pages in Figma and HTML, desktop and mobile.',
                'details' => 'Lumen is a website kit I designed and built to sell as a template under AH Web Design. Home, Menu, About and Contact pages, each with a desktop and a mobile layout in Figma, reusable header and footer components, 11 colour styles and 14 text styles, plus a ready HTML and CSS version. The demo café, Ember & Oak, is made up, and the photos are AI-generated placeholders.',
                'image' => '/images/projects/lumen-website-kit.webp',
                'url' => '/demos/lumen-website-kit/',
                'github_url' => null,
                'technologies' => ['Figma', 'HTML', 'CSS', 'Template'],
                'category' => 'design',
                'featured' => true,
                'order' => 25,
            ],
            [
                'title' => 'Hearth: Canva Instagram Pack for Cafés',
                'description' => 'Template pack of my own: 20 Canva Instagram posts for cafés and bakeries, matching the Lumen website kit.',
                'details' => 'Hearth is a social media template pack I designed to sell under AH Web Design. Twenty Instagram posts (1080x1350) for cafés, bakeries and small food brands: menu, specials, opening hours, reviews, offers, events, a carousel set, hiring and gift card posts. Built in Canva with one colour system and two free fonts, so buyers can rebrand it quickly. The demo café, Ember & Oak, is made up, and the photo is an AI-generated placeholder.',
                'image' => '/images/projects/hearth-social-pack.webp',
                'url' => '/demos/hearth-social-pack/',
                'github_url' => null,
                'technologies' => ['Canva', 'Social Media', 'Instagram', 'Template'],
                'category' => 'design',
                'featured' => true,
                'order' => 26,
            ],
            [
                'title' => 'Atelier: Framer Template for Design Studios',
                'description' => 'Website template of my own: a dark, bold one-page site for studios and freelancers, designed for Framer.',
                'details' => 'Atelier is a one-page website template I designed to sell on the Framer Marketplace under AH Web Design. Twelve sections (hero with stats, showreel, client names, selected work, services, process, testimonial, pricing, FAQ, call to action and footer), each with a desktop and a phone layout, one accent colour and Inter type. Every name, project, price and the testimonial are placeholders.',
                'image' => '/images/projects/atelier-framer-template.webp',
                'url' => '/demos/atelier-framer-template/',
                'github_url' => null,
                'technologies' => ['Figma', 'Framer', 'Web Design', 'Template'],
                'category' => 'design',
                'featured' => true,
                'order' => 27,
            ],
            [
                // Hidden on purpose: created with active = false. Show it later with the
                // eye switch in /admin/projects; the seeder keeps that choice on deploys.
                'title' => 'Les Terrasses de Sax Guest House (Prototype)',
                // The card was in French; the old title is kept so the show/hide choice survives.
                'renamed_from' => 'Les Terrasses de Sax — maison d\'hôte (prototype)',
                'description' => 'Fictional guest house. Concept business website in French and Dutch, with rooms, prices, a map and a booking request.',
                'details' => 'Concept site for a fictional guest house in Dinant (Belgium), a brand of my own, not a client project. French and Dutch, rooms, prices table, a schematic map and a booking request form. Photos, room names and prices are examples; the form and WhatsApp button send nothing.',
                'image' => '/images/projects/terrasses-de-sax.webp',
                'url' => '/demo/terrasses-de-sax-qwfee8wh/',
                'github_url' => null,
                'technologies' => ['HTML', 'CSS', 'JavaScript', 'FR / NL'],
                'category' => 'web',
                'featured' => false,
                'active' => false,
                'order' => 23,
            ],
        ];

        $titles = array_column($projects, 'title');

        foreach ($projects as $project) {
            $renamedFrom = $project['renamed_from'] ?? null;
            unset($project['renamed_from']);
            $project['user_id'] = $user->id;
            $project['seeded'] = true;

            $existing = Project::where('title', $project['title'])->first()
                ?? ($renamedFrom ? Project::where('title', $renamedFrom)->first() : null);
            if ($existing) {
                // Keep what the owner chose in the dashboard: order, featured and show/hide.
                unset($project['order'], $project['featured'], $project['active']);
                $existing->update($project);
            } else {
                Project::create($project);
            }
        }

        // Only remove projects this seeder created; projects added in the dashboard stay.
        Project::where('seeded', true)->whereNotIn('title', $titles)->delete();
    }
}
