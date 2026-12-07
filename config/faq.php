<?php

/*
| Questions beside the homepage contact form.
| Answers are assembled in App\Support\Faq from the English homepage and
| config/pricing.php. The French, Arabic, and Turkish pages do not include this FAQ.
*/

return [

    'en' => [
        'kicker' => 'FAQ',
        'title' => 'Common questions',
        'wa_label' => 'Chat with me on WhatsApp',
        // Same string as the hero proof line in home.blade.php.
        'proof_days' => 'Live in :min–:max days',
        'snippets' => [
            'why_fast' => 'Landing pages in about five days, full business sites in about two weeks.',
            'why_edit' => 'You can update text, photos and prices yourself, and I show you how.',
            'why_lang' => 'The site is in English, and visitors can translate it into any language with the Translate button.',
            'wp' => 'A site you can edit yourself: change text, photos and prices without calling a developer.',
            'care' => 'Updates, backups and quick fixes, as a one-off job or a small monthly plan.',
            'process_design' => 'You see the design before anything is built, so there are no surprises.',
            'process_review' => 'Two rounds of changes are included. I build the site and you try it on your own phone.',
            'process_launch' => 'Your site goes live on your domain, and I stay available for fixes and updates.',
            'process_start' => 'Send a message or a WhatsApp. I reply within a day with questions and a fixed price.',
            'contact_intro' => 'Tell me what your business does and what you need. I reply within a day with a fixed price and a timeline. No obligation.',
            'free_quote' => 'Reply within 24 h, free quote, no obligation.',
        ],
        'items' => [
            'cost' => 'How much does a website cost?',
            'time' => 'How long does it take?',
            'edit' => 'Can I edit the site myself?',
            'languages' => 'Which languages can the site be in?',
            'changes' => 'How many rounds of changes are included?',
            'after' => 'What happens after the site goes live?',
            'start' => 'How do we start?',
        ],
    ],

];
