<?php

/*
| Client websites, shown first in the projects section of every language
| (resources/views/partials/client-work.blade.php). On the English homepage
| the matching project cards ('project' = title in the projects table) are
| left out of the "Other work" row so they don't show twice.
|
| Real results only. 'result' (one sentence per language) and 'before_after'
| (['before' => '/images/...', 'after' => '/images/...']) stay null until the
| client confirms them; the card shows them as soon as they are filled in.
*/

return [

    'sushi-by-skhiri' => [
        'project' => 'Sushi by Skhiri',
        'title' => 'Sushi by Skhiri',
        'image' => '/images/projects/sushi-skhiri.webp',
        'url' => '/demos/sushi-by-skhiri/',
        'type' => ['en' => 'Restaurant', 'fr' => 'Restaurant', 'ar' => 'مطعم', 'tr' => 'Restoran'],
        'summary' => [
            'en' => 'One-page website for a sushi restaurant: popular dishes, photo gallery, newsletter sign-up and scroll animations.',
            'fr' => 'Site d\'une page pour un restaurant de sushis : plats phares, galerie photo, inscription à la newsletter et animations au défilement.',
            'ar' => 'موقع من صفحة واحدة لمطعم سوشي: الأطباق المميّزة، ومعرض صور، والاشتراك في النشرة البريدية، وحركات عند التمرير.',
            'tr' => 'Bir suşi restoranı için tek sayfalık site: popüler yemekler, fotoğraf galerisi, bülten kaydı ve kaydırma animasyonları.',
        ],
        'result' => null,
        'before_after' => null,
    ],

    'darna-guest-house' => [
        'project' => 'Darna Guest House Website',
        'title' => 'Darna Guest House',
        'image' => '/images/projects/darna-guest-house.webp',
        'url' => '/demos/darna-guest-house/',
        'type' => ['en' => 'Guest house', 'fr' => 'Maison d\'hôte', 'ar' => 'دار ضيافة', 'tr' => 'Pansiyon'],
        'summary' => [
            'en' => 'Five-page website for a guest house: rooms, photo gallery, booking bar and contact page.',
            'fr' => 'Site de cinq pages pour une maison d\'hôte : chambres, galerie photo, barre de réservation et page contact.',
            'ar' => 'موقع من خمس صفحات لدار ضيافة: الغرف، ومعرض الصور، وشريط الحجز، وصفحة التواصل.',
            'tr' => 'Bir pansiyon için beş sayfalık site: odalar, fotoğraf galerisi, rezervasyon çubuğu ve iletişim sayfası.',
        ],
        'result' => null,
        'before_after' => null,
    ],

    'mbs-recruitment' => [
        'project' => 'MBS Recruitment & HR Website',
        'title' => 'MBS Recruitment & HR',
        'image' => '/images/projects/mbs-recruitment.svg',
        'url' => 'https://mbs.com.eg/',
        'type' => ['en' => 'Recruitment & HR firm', 'fr' => 'Cabinet RH', 'ar' => 'شركة توظيف وموارد بشرية', 'tr' => 'İşe alım ve İK firması'],
        'summary' => [
            'en' => 'WordPress company website for a recruitment and HR firm serving Egypt and the Gulf, built on my own.',
            'fr' => 'Site d\'entreprise sous WordPress pour un cabinet de recrutement et RH en Égypte et dans le Golfe, réalisé seul.',
            'ar' => 'موقع شركة على ووردبريس لشركة توظيف وموارد بشرية تخدم مصر ودول الخليج، أنجزته بمفردي.',
            'tr' => 'Mısır ve Körfez bölgesine hizmet veren bir işe alım ve İK firması için WordPress kurumsal sitesi, tek başıma geliştirdim.',
        ],
        'result' => null,
        'before_after' => null,
    ],

];
