<?php

namespace App\Support;

/** Schema.org nodes shared by the homepage and the CV page. */
class SiteSchema
{
    /** Public profiles used on Person and ProfessionalService sameAs. */
    public static function sameAs(): array
    {
        return [
            'https://github.com/haythemalj',
            'https://www.linkedin.com/in/aljane-haythem-077713193/',
            'https://www.instagram.com/ah_web_design/',
            'https://www.facebook.com/ahwebdesign.studio',
        ];
    }

    public static function person(string $siteUrl): array
    {
        return [
            '@type' => 'Person',
            '@id' => $siteUrl.'/#person',
            'name' => 'Haythem Aljane',
            'alternateName' => 'Haythem',
            'url' => $siteUrl.'/cv',
            'image' => $siteUrl.'/images/profile.webp',
            'jobTitle' => 'Web Developer and UI/UX Designer',
            'description' => 'Haythem Aljane is a remote web developer and UI/UX designer offering digital services for small businesses in Europe, the USA and worldwide: web development, UI/UX design, e-commerce, SEO, branding and social media content.',
            'knowsLanguage' => ['English'],
            'hasOccupation' => [
                '@type' => 'Occupation',
                'name' => 'Web Developer and UI/UX Designer',
                'skills' => 'Web development, UI/UX design, web design, e-commerce development, WordPress, Laravel, game UI, digital marketing',
            ],
            'knowsAbout' => ['Web development', 'Web design', 'UI/UX design', 'E-commerce development', 'Shopify', 'WordPress', 'Laravel', 'Digital marketing', 'SEO', 'Branding', 'Social media content', 'AI agents'],
            'sameAs' => self::sameAs(),
        ];
    }
}
