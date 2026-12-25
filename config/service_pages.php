<?php

/*
| Service pages: one page per kind of client or job, each aimed at what that
| client types into Google ("restaurant website design"). English only.
| Rendered by resources/views/services/page.blade.php, routed in routes/web.php.
|
| Prices are never written here: the page reads them from config/pricing.php,
| so a price change updates these pages too. In text, :landing, :business,
| :shop, :fix and :care become the live "from" prices, and :landing_days,
| :business_days, :shop_days the delivery times.
|
| 'packages' picks which price cards to show. 'examples' lists demo or client
| sites (image, title, type, text, url).
*/

return [

    'restaurant-websites' => [
        'lang' => 'en',
        'path' => '/restaurant-websites',
        'title' => 'Restaurant Website Design | Haythem Aljane, Web Developer',
        'description' => 'Restaurant and café websites by Haythem Aljane, remote web developer and UI/UX designer: menu, photos, opening hours, map and a WhatsApp or booking button. Fast on phones.',
        'crumb' => 'Restaurant websites',
        'kicker' => 'Restaurant & café website design',
        'h1' => ['Websites for', 'restaurants & cafés'],
        'lead' => 'I am Haythem Aljane, a remote web developer and UI/UX designer. I build a clear website that shows your dishes, your prices and how to find you, and lets hungry people call, book or message you in one tap. Built for phones first, at a fixed price.',
        'includes_title' => ['What your', 'site includes'],
        'includes' => [
            ['Your menu, easy to update', 'Change dishes and prices yourself, without calling a developer.'],
            ['Photos that make people hungry', 'A gallery of your dishes and your room, compressed so the page stays fast.'],
            ['Opening hours, address and map', 'Everything a guest checks before they leave home, right at the top.'],
            ['Call, WhatsApp or book in one tap', 'Buttons that open a call, a WhatsApp chat or the booking service you already use.'],
            ['Fast on phones', 'Most guests look you up on their phone, so every page is designed for small screens first.'],
            ['Ready for Google', 'Page titles, descriptions, restaurant details for search engines and a Google Search Console setup.'],
            ['Logo, menu and social media visuals', 'On request, a logo, a printable menu design and visuals for your Instagram and Facebook posts, in the same style as your site.'],
        ],
        'packages' => ['landing', 'business', 'shop'],
        'package_notes' => [
            'landing' => 'A one-page site: menu, photos, hours, map and contact.',
            'business' => 'Up to five pages, for example home, menu, gallery, about and contact.',
            'shop' => 'For takeaway orders or selling products such as sauces, gift cards or boxes.',
        ],
        'examples_title' => ['Restaurant', 'demos'],
        'examples_intro' => 'Demo sites I designed and built for restaurants. Open them on your phone to see how they feel.',
        'examples' => [
            ['title' => 'Sushi by Skhiri', 'type' => 'Restaurant demo', 'image' => '/images/projects/sushi-skhiri.webp', 'url' => '/demos/sushi-by-skhiri/', 'text' => 'One-page website for a sushi restaurant: popular dishes, photo gallery, newsletter sign-up and scroll animations.'],
            ['title' => 'Chinchin', 'type' => 'Restaurant demo', 'image' => '/images/projects/chinchin-home.webp', 'url' => '/demos/chinchin/', 'text' => 'Restaurant website that presents the brand, the menu and the dining experience in a modern layout.'],
            ['title' => 'Smoke & Meat', 'type' => 'Restaurant demo', 'image' => '/images/projects/smoke-and-meat.webp', 'url' => '/demos/smoke-and-meat/', 'text' => 'Restaurant website with menus, events, a table booking section and contact details.'],
        ],
        'faq_title' => ['Common', 'questions'],
        'faq' => [
            ['Can I change the menu and prices myself?', 'Yes. The business website is built so you can edit text, photos and prices yourself.'],
            ['How long does it take?', 'About :landing_days days for a one-page site and about :business_days days for a site of up to five pages, once I have your menu and photos.'],
            ['Can guests book a table online?', 'The booking button can open a phone call, a WhatsApp chat or the booking service you already use, so bookings arrive where you already look.'],
            ['How do I pay?', 'You get an exact quote before any work starts. You pay 50% to begin and 50% when you are happy with the site.'],
            ['I already have a website. Can you improve it?', 'Yes. I can redesign an old or slow site, or review speed, mobile layout, SEO basics, broken links and forms, from :fix. Small fixes are possible.'],
        ],
        'cta_title' => ['Tell me about', 'your restaurant'],
        'cta_text' => 'Send me your restaurant\'s name and what you need. I reply myself, usually within 24 hours.',
        'btn_whatsapp' => 'Write on WhatsApp',
        'btn_quote' => 'Ask for a quote',
        'btn_pricing' => 'See all prices',
        'demo_label' => 'Open the demo',
        'home_label' => 'Home',
        'schema_service' => 'Restaurant website design',
    ],
];
