<?php

/*
| Questions beside the contact form (homepage and /fr, /ar, /tr).
| Answers are assembled in App\Support\Faq from text already on the site:
| config/pricing.php, config/landing.php, and the English sentences below,
| which are copied from resources/views/home.blade.php.
| Do not add a price, timeline, or policy that is not already stated there.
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
            'why_lang' => 'I work in English, French and Arabic, and can build your site in more than one.',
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

    'fr' => [
        'kicker' => 'FAQ',
        'title' => 'Questions fréquentes',
        'items' => [
            'cost' => 'Combien coûte un site ?',
            'time' => 'Combien de temps faut-il ?',
            'edit' => 'Puis-je modifier le site moi-même ?',
            'languages' => 'En quelles langues ?',
            'changes' => 'Combien de séries de modifications sont incluses ?',
            'after' => 'Que se passe-t-il après la mise en ligne ?',
            'start' => 'Comment démarrer ?',
        ],
    ],

    'ar' => [
        'kicker' => 'أسئلة',
        'title' => 'أسئلة شائعة',
        'items' => [
            'cost' => 'كم سعر الموقع؟',
            'time' => 'كم يستغرق التسليم؟',
            'edit' => 'هل يمكنني تعديل الموقع بنفسي؟',
            'languages' => 'بأي لغات؟',
            'changes' => 'كم جولة من التعديلات تشمل الخدمة؟',
            'after' => 'ماذا يحدث بعد الإطلاق؟',
            'start' => 'كيف نبدأ؟',
        ],
    ],

    'tr' => [
        'kicker' => 'SSS',
        'title' => 'Sık sorulan sorular',
        'items' => [
            'cost' => 'Bir sitenin fiyatı nedir?',
            'time' => 'Teslim ne kadar sürer?',
            'edit' => 'Siteyi kendim düzenleyebilir miyim?',
            'languages' => 'Hangi dillerde?',
            'changes' => 'Kaç tur düzenleme dahil?',
            'after' => 'Yayından sonra ne olur?',
            'start' => 'Nasıl başlarız?',
        ],
    ],

];
