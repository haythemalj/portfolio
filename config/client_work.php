<?php

/*
| Paid client websites, shown first in the projects section of every language
| (resources/views/partials/client-work.blade.php). On the English homepage
| the matching project cards ('project' = title in the projects table) are
| left out of the rows below so they don't show twice.
|
| MBS Recruitment is the only paid client project. Other business sites live
| in config/concept_work.php.
|
| Real results only. 'result' and 'before_after' stay null until the client
| confirms them.
*/

return [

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
