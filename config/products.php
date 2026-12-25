<?php

/*
| Digital products sold by AH Web Design, shown on /shop.
| Prices are the suggested prices in US dollars.
| buy_url: paste the payment link here (for example an nsave payment link).
| While it is empty, the shop shows "Coming soon" instead of a buy button.
| launch_price (optional): shown as the price, with the regular price struck through.
| order: true shows an "Order" button that opens an email to the contact address
| (config/portfolio.php). Haythem replies with a one-time nsave card payment link
| and emails the files once paid. An nsave link can be paid only once, so it never
| goes in buy_url. A reusable checkout (for example Gumroad) goes in buy_url and
| takes the place of the Order button.
*/

return [

    'currency' => '$',

    'items' => [

        'lumen-website-kit' => [
            'name' => 'Lumen',
            'type' => 'Website kit · Figma + HTML',
            'tagline' => 'A 4-page website kit for cafés, bakeries, salons and small shops, in Figma and ready HTML.',
            'price' => 39,
            'image' => '/images/projects/lumen-website-kit.webp',
            'page' => '/demos/lumen-website-kit/',
            'includes' => ['Home, Menu, About and Contact pages', 'Desktop and mobile layouts', 'HTML and CSS version included'],
            'buy_url' => null,
            'order' => true,
        ],

        'hearth-social-pack' => [
            'name' => 'Hearth',
            'type' => 'Instagram pack · Canva',
            'tagline' => '20 Canva Instagram templates for cafés and bakeries, matching the Lumen kit.',
            'price' => 19,
            'image' => '/images/projects/hearth-social-pack.webp',
            'page' => '/demos/hearth-social-pack/',
            'includes' => ['20 posts at 1080 × 1350', 'A 3-slide carousel set', 'Works on the free Canva plan'],
            'buy_url' => null,
            'order' => true,
        ],

        'atelier-framer-template' => [
            'name' => 'Atelier',
            'type' => 'Website template · Framer',
            'tagline' => 'A dark, bold one-page site for design studios and freelancers.',
            'price' => 49,
            'image' => '/images/projects/atelier-framer-template.webp',
            'page' => '/demos/atelier-framer-template/',
            'includes' => ['12 sections with phone layouts', 'Work, services, pricing and FAQ', 'One accent colour, Inter type'],
            'buy_url' => null,
        ],

        'strikeline-game-ui-kit' => [
            'name' => 'Strikeline',
            'type' => 'Game UI kit · Figma',
            'tagline' => 'Store, offer popup and battle pass screens for a mobile shooter, with 40+ components.',
            'price' => 29,
            'image' => '/images/projects/strikeline-game-ui-kit.webp',
            'page' => '/demos/strikeline-game-ui-kit/',
            'includes' => ['3 screens at 1920 × 1080', '40+ reusable components', 'Free Google fonts, vector art'],
            'buy_url' => null,
            'order' => true,
        ],

        'keystone-wordpress-theme' => [
            'name' => 'Keystone',
            'type' => 'WordPress block theme',
            'tagline' => 'A clean WordPress theme for plumbers, electricians, cleaners and other local services.',
            'price' => 35,
            'image' => '/images/projects/keystone-wordpress-theme.webp',
            'page' => '/demos/keystone-wordpress-theme/',
            'includes' => ['10 block patterns for a full homepage', '3 colour styles', 'Edit it all in the Site Editor'],
            'buy_url' => null,
            'order' => true,
        ],

        'mercato-shopify-sections' => [
            'name' => 'Mercato',
            'type' => 'Shopify sections · Online Store 2.0',
            'tagline' => 'Ten premium sections that drop into Dawn and any Online Store 2.0 theme.',
            'price' => 25,
            'image' => '/images/projects/mercato-shopify-sections.webp',
            'page' => '/demos/mercato-shopify-sections/',
            'includes' => ['Hero, reviews, comparison, FAQ and more', 'No app and no monthly fee', 'Step-by-step install guide'],
            'buy_url' => null,
            'order' => true,
        ],

        'juniper-brand-kit' => [
            'name' => 'Juniper',
            'type' => 'Brand kit · Canva',
            'tagline' => 'An 11-page brand kit for new small businesses: logo, colours, type, voice and print.',
            'price' => 19,
            'image' => '/images/projects/juniper-brand-kit.webp',
            'page' => '/demos/juniper-brand-kit/',
            'includes' => ['Logo system and colour palette', 'Business cards and social posts', 'Works on the free Canva plan'],
            'buy_url' => null,
            'order' => true,
        ],

        'ledger-freelancer-toolkit' => [
            'name' => 'Ledger',
            'type' => 'Freelancer toolkit · Word + Excel',
            'tagline' => 'Proposal, invoice and client onboarding templates that make a solo freelancer look like a studio.',
            'price' => 24,
            'image' => '/images/projects/ledger-freelancer-toolkit.webp',
            'page' => '/demos/ledger-freelancer-toolkit/',
            'includes' => ['Proposal, invoice and welcome guide', 'Self-calculating Excel invoice', 'Five client email templates'],
            'buy_url' => null,
            'order' => true,
        ],

        'found-website-guide' => [
            'name' => 'Found',
            'type' => 'E-book · PDF',
            'tagline' => 'How to get a website that brings you customers: a practical guide for small business owners.',
            'price' => 12,
            'image' => '/images/projects/found-website-guide.webp',
            'page' => '/demos/found-website-guide/',
            'includes' => ['12 short chapters', 'Checklists and a worksheet', 'A 30-day plan'],
            'buy_url' => null,
        ],

        'blueprint-figma-course' => [
            'name' => 'Blueprint',
            'type' => 'Video course · Figma',
            'tagline' => 'Design a small-business website in Figma, from blank file to client hand-off. 9 lessons for beginners.',
            'price' => 49,
            'launch_price' => 39,
            'image' => '/images/projects/blueprint-figma-course.webp',
            'page' => '/demos/blueprint-figma-course/',
            'includes' => ['9 video lessons with a real project', 'Slides and written notes for every lesson', 'A finished project for your portfolio'],
            'soon_note' => 'Recording now',
            'buy_url' => null,
        ],

        'smoke-and-meat-restaurant-template' => [
            'name' => 'Smoke & Meat',
            'type' => 'Restaurant template · HTML, CSS & JS',
            'tagline' => 'A warm, modern restaurant website template with menu, signature dishes, events and table booking.',
            'price' => 25,
            'image' => '/images/products/smoke-and-meat-restaurant-template/card.webp',
            'page' => '/demos/smoke-and-meat/',
            'includes' => ['Menu with category tabs and signature dish', 'Events gallery and table booking section', 'Setup guide (PDF) and licence note'],
            'buy_url' => null,
            'order' => true,
            'home' => false,
        ],

        'darna-guest-house-template' => [
            'name' => 'Darna',
            'type' => 'Guest house template · HTML, CSS & JS',
            'tagline' => 'A calm five-page website template for guest houses, B&Bs and small hotels, with rooms, gallery and booking bar.',
            'price' => 35,
            'image' => '/images/products/darna-guest-house-template/card.webp',
            'page' => '/demos/darna-guest-house/',
            'includes' => ['Home, Rooms, About, Gallery and Contact pages', 'Booking bar with dates and guests', 'Setup guide (PDF) and licence note'],
            'buy_url' => null,
            'order' => true,
            'home' => false,
        ],

        'tidekeep-game-ui-kit' => [
            'name' => 'Tidekeep',
            'type' => 'Game UI kit · PNG + SVG',
            'tagline' => 'Lobby, level map, shop and victory screens for an original mobile puzzle game, with a tactile button system.',
            'price' => 29,
            'image' => '/images/products/tidekeep-game-ui-kit/card.webp',
            'page' => '/demos/tidekeep-game-ui/',
            'includes' => ['4 screens as PNG at 1x, 2x and 3x', '13 icons as SVG and PNG, plus UI art', 'Button states, palette and working HTML demo'],
            'buy_url' => null,
            'order' => true,
            'home' => false,
        ],

        'nova-cafe-shop-template' => [
            'name' => 'Nova Café',
            'type' => 'Online shop template · HTML, CSS & JS',
            'tagline' => 'A front-end online shop template for coffee roasters, with product cards, search, filters, sorting and a cart.',
            'price' => 27,
            'image' => '/images/products/nova-cafe-shop-template/card.webp',
            'page' => '/demos/react-store/',
            'includes' => ['Product cards with search, filters and sorting', 'Cart that works in the browser', 'Setup guide (PDF) and licence note'],
            'buy_url' => null,
            'order' => true,
            'home' => false,
        ],

        'animated-portfolio-template' => [
            'name' => 'Animated Portfolio',
            'type' => 'Portfolio template · HTML, CSS & JS',
            'tagline' => 'A modern one-page portfolio template for developers and designers, with an animated hero, scroll reveals and featured work.',
            'price' => 35,
            'image' => '/images/products/animated-portfolio-template/card.webp',
            'page' => '/demos/animated-portfolio/',
            'includes' => ['Animated hero and typewriter effect', 'Skills, work and contact sections', 'Setup guide (PDF) and licence note'],
            'buy_url' => null,
            'order' => true,
            'home' => false,
        ],

        'restaurant-instagram-pack' => [
            'name' => 'Restaurant Instagram Pack',
            'type' => 'Instagram pack · Canva',
            'tagline' => 'Editable Canva Instagram post templates for restaurants, sushi bars and dessert shops.',
            'price' => 19,
            'image' => '/images/products/restaurant-instagram-pack/card.webp',
            'page' => '/shop',
            'includes' => ['Signature dish, menu and event posts', 'Dessert, opening hours and offer posts', 'Canva template links and PDF guide'],
            'buy_url' => null,
            'home' => false,
        ],

    ],

];
