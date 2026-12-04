<?php

namespace App\Support;

/** Schema.org nodes shared by the homepage and the CV page. */
class SiteSchema
{
    public static function person(string $siteUrl): array
    {
        return [
            '@type' => 'Person',
            '@id' => $siteUrl.'/#person',
            'name' => 'Haythem Aljane',
            'url' => $siteUrl.'/cv',
            'image' => $siteUrl.'/images/profile.jpg',
            'jobTitle' => 'Web UI/UX Designer and E-commerce Developer',
            'description' => 'Remote Web UI/UX Designer and E-commerce Developer working with clients in Europe, the USA and worldwide.',
            'knowsLanguage' => ['English', 'French', 'Arabic'],
            'hasOccupation' => [
                '@type' => 'Occupation',
                'name' => 'Web UI/UX Designer and E-commerce Developer',
                'skills' => 'UI/UX design, web design, e-commerce development, WordPress, Laravel, game UI, digital marketing',
            ],
            'knowsAbout' => ['Web design', 'UI/UX design', 'E-commerce development', 'WordPress', 'Laravel', 'Digital marketing', 'SEO', 'AI agents'],
            'sameAs' => [
                'https://github.com/haythemalj',
                'https://www.linkedin.com/in/aljane-haythem-077713193/',
                'https://www.instagram.com/ah_web_design/',
                'https://www.facebook.com/ahwebdesign.studio',
            ],
        ];
    }
}
