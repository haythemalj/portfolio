<?php

/*
| Digital services shown on /services. English only.
| Website package prices come from config/pricing.php (one place to change them).
| Other prices are "from" prices in euros: set 'price' and, for monthly work, 'monthly' => true.
*/

return [

    'groups' => [

        'websites' => [
            'name' => 'Web design and development',
            'intro' => 'Fast, mobile-friendly websites with a fixed price and a delivery date.',
            'items' => [
                ['name' => 'Landing page', 'pricing' => 'landing', 'text' => 'One page that sells your product, event or service, with a contact form and WhatsApp button.'],
                ['name' => 'Business website', 'pricing' => 'business', 'featured' => true, 'text' => 'Up to 5 pages in WordPress or Laravel, easy to edit yourself, with SEO setup.'],
                ['name' => 'Website fix or speed check', 'pricing' => 'fix', 'text' => 'Repair a bug, a slow page or a broken form, and get a short report.'],
                ['name' => 'Website Audit & Speed/SEO Check', 'price' => 49, 'text' => 'A clear review of your website: speed, mobile layout, SEO basics, broken links and forms, with a priority fix list.'],
                ['name' => 'Monthly care', 'pricing' => 'care', 'text' => 'Updates, backups, small edits and uptime checks every month.'],
            ],
        ],

        'uiux' => [
            'name' => 'UI/UX design',
            'intro' => 'Clear screens in Figma that are easy to build and easy to use.',
            'items' => [
                ['name' => 'UX review', 'price' => 120, 'text' => 'I go through your site or app and send a short report with the ten fixes that matter most.'],
                ['name' => 'App or website screens', 'price' => 390, 'featured' => true, 'text' => 'Up to 5 screens in Figma with a clickable prototype and the files your developer needs.'],
            ],
        ],

        'ecommerce' => [
            'name' => 'E-commerce',
            'intro' => 'Online shops that customers trust, on WooCommerce, Shopify or Laravel.',
            'items' => [
                ['name' => 'Online shop', 'pricing' => 'shop', 'featured' => true, 'text' => 'Up to 30 products, online payments, shipping, order emails and a mobile-first checkout.'],
                ['name' => 'Store improvements', 'price' => 190, 'text' => 'Better product pages, faster checkout or new Shopify sections for a store you already have.'],
            ],
        ],

        'seo' => [
            'name' => 'SEO',
            'intro' => 'Help the right people find you on Google.',
            'items' => [
                ['name' => 'SEO setup', 'price' => 149, 'text' => 'Titles, descriptions, speed fixes, Google Search Console and your Google Business Profile, done once.'],
                ['name' => 'Local SEO', 'price' => 149, 'monthly' => true, 'text' => 'Monthly work on local search: profile posts, reviews, page updates and a short report.'],
            ],
        ],

        'branding' => [
            'name' => 'Branding',
            'intro' => 'A look that makes a small business feel established from day one.',
            'items' => [
                ['name' => 'Logo design', 'price' => 150, 'text' => 'Two logo ideas, two rounds of changes and every file format you need.'],
                ['name' => 'Brand identity kit', 'price' => 450, 'featured' => true, 'text' => 'Logo system, colours, fonts, business cards, social templates and a short brand guide.'],
            ],
        ],

        'social' => [
            'name' => 'Social media content',
            'intro' => 'Posts that look like one brand, every week.',
            'items' => [
                ['name' => 'Social media posts', 'price' => 190, 'monthly' => true, 'text' => '12 designed posts a month for Instagram or Facebook, with captions, in your brand style.'],
                ['name' => 'Template pack', 'price' => 120, 'text' => '10 Canva templates in your brand, so you can make new posts yourself.'],
            ],
        ],

    ],

];
