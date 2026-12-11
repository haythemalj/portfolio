<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * MBS Recruitment is the only paid client project. The other business sites
 * are concept projects he made up (the brands are his own ideas). This updates rows that were seeded with the
 * old "built for the business" wording. Dashboard-only projects are untouched.
 */
class LabelConceptProjects extends Migration
{
    public function up()
    {
        $rows = [
            'Smart Glasses & Vision AI Platform' => [
                'description' => 'Final study project: landing page, app download, accounts and a live AI camera screen for assistive smart glasses. Not a client commission.',
                'details' => 'Haythem\'s final study project, not a paid client project. Full-stack web application built with Laravel, Inertia.js, and React with Tailwind CSS: product landing page, buy and download pages, contact form with an admin inbox, user accounts, and a camera-stream screen fed by a Python YOLO V8 / OpenCV vision server. The live link is an online preview of the interface; accounts, forms, and the live camera stream require the full backend and the device.',
            ],
            'Chinchin Restaurant Website' => [
                'description' => 'Chin Chin dessert-shop concept: a site that presents the brand, menu, and customer experience. Chin Chin is a concept brand of my own, not a client project.',
                'details' => 'A self-initiated portfolio concept with animated sections, a menu gallery, and a reservation path. The brand is my own idea. Not a paid client project.',
            ],
            'Makhlouf Rent Car Website Maintenance' => [
                'description' => 'Car-rental website concept for Makhlouf Rent Car, a concept brand of my own. Not a client project.',
                'details' => 'A self-initiated portfolio piece about a car-rental agency in Monastir. The brand is my own idea. Not a paid client project.',
                'url' => null,
            ],
            'Smoke House Restaurant Website' => [
                'description' => 'Smoke House restaurant concept: menus, events, a table-booking section and contact details. Smoke House is a concept brand of my own, not a client project.',
                'details' => 'A self-initiated portfolio concept adapted from the open-source Grilli restaurant template (MIT, by codewithsadee), with its own branding, logo and photos. Built with semantic HTML, modern CSS, and vanilla JavaScript. Not a paid client project.',
            ],
            'Sushi by Skhiri' => [
                'description' => 'Sushi by Skhiri restaurant concept: one page with popular dishes, a gallery, a newsletter section and scroll animations. Sushi by Skhiri is a concept brand of my own, not a client project.',
                'details' => 'A self-initiated portfolio concept with its own name, logo and photos: dish content, gallery images and ScrollReveal animations. Built with HTML, CSS, and vanilla JavaScript. Not a paid client project.',
            ],
            'Darna Guest House Website' => [
                'description' => 'Darna Guest House concept: rooms, a gallery, a booking bar and a contact page. Darna is a fictional guest house of my own, not a client project.',
                'details' => 'A self-initiated portfolio concept adapted from a Colorlib Bootstrap template (CC BY 3.0) for a fictional guest house, with its own logo, photography and room content across five pages (home, about, accommodation, gallery, contact). Built with Bootstrap 4, HTML, CSS, and jQuery. Not a paid client project.',
            ],
        ];

        foreach ($rows as $title => $fields) {
            DB::table('projects')->where('title', $title)->update($fields);
        }
    }

    public function down()
    {
        // The previous wording presented these concepts as client work. Leave
        // the honest descriptions in place if this migration is rolled back.
    }
}
