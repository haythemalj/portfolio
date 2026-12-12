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

    ],

];
