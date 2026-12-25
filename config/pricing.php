<?php

/*
| Services & Prices section (homepage and service pages). English only.
| Change a price or delivery time here, it updates every language at once.
| Prices are "starting from" prices in euros.
*/

return [

    'currency' => '€',

    'packages' => [
        'landing'  => ['price' => 290, 'days' => 5,  'icon' => 'rocket'],
        'business' => ['price' => 590, 'days' => 10, 'icon' => 'briefcase', 'featured' => true],
        'shop'     => ['price' => 990, 'days' => 15, 'icon' => 'cart'],
    ],

    'extras' => [
        'fix'  => ['price' => 49],
        'care' => ['price' => 39, 'monthly' => true],
    ],

    'text' => [

        'en' => [
            'kicker' => 'Pricing',
            'title' => ['Services &', 'Prices'],
            'intro' => 'Clear packages with a fixed price and a delivery date. Every website is mobile-friendly, fast and ready for Google.',
            'from' => 'from',
            'days' => ':n days delivery',
            'month' => '/month',
            'popular' => 'Most popular',
            'cta' => 'Start this project',
            'whatsapp' => 'Ask on WhatsApp',
            'extras_title' => 'Smaller jobs',
            'note' => 'Prices are starting prices. You get an exact quote before any work starts: 50% to begin, 50% when you are happy. Custom project? Send me a message.',
            'subject' => 'Project inquiry: :name',
            'wa_interest' => 'I am interested in the ":name" package.',
            'packages' => [
                'landing' => [
                    'name' => 'Landing page',
                    'desc' => 'One page that sells your product, event or service.',
                    'features' => ['1 custom-designed page', 'Mobile-friendly and fast', 'Contact form + WhatsApp button', 'Basic SEO setup', '2 rounds of changes'],
                ],
                'business' => [
                    'name' => 'Business website',
                    'desc' => 'A complete website for a company, shop, clinic or freelancer.',
                    'features' => ['Up to 5 pages (WordPress or Laravel)', 'Easy to edit yourself', 'SEO setup + Google Search Console', 'Contact form, WhatsApp and map', 'English only', '2 rounds of changes'],
                ],
                'shop' => [
                    'name' => 'Online shop',
                    'desc' => 'Sell online with a store your customers trust.',
                    'features' => ['WooCommerce or Laravel store', 'Up to 30 products added', 'Online payments and shipping setup', 'Order emails and stock tracking', 'Mobile-first checkout', '30 days of support'],
                ],
            ],
            'extras' => [
                'fix' => ['name' => 'Website audit & speed/SEO check', 'desc' => 'A review of speed, mobile layout, SEO basics, broken links and forms, with a written priority fix list. Small fixes are possible.'],
                'care' => ['name' => 'Monthly care', 'desc' => 'Updates, backups, small edits and uptime checks.'],
            ],
        ],

    ],

];
