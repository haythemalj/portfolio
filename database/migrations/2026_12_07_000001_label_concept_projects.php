<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * MBS Recruitment is the only paid client project. The other business sites
 * are self-initiated concepts. This updates rows that were seeded with the
 * old "built for the business" wording. Dashboard-only projects are untouched.
 */
class LabelConceptProjects extends Migration
{
    public function up()
    {
        $rows = [
            'Smart Glasses & Vision AI Platform' => [
                'description' => 'Unofficial Visinova concept: assistive smart glasses for visually impaired users, with a web platform to present the product, download the companion app, and view the live vision stream. Not commissioned by the brand.',
                'details' => 'Self-initiated portfolio concept using Visinova\'s public branding and photos. Full-stack web application built with Laravel, Inertia.js, and React with Tailwind CSS: product landing page, buy and download pages, contact form with an admin inbox, user accounts, and a camera-stream screen fed by a Python YOLO V8 / OpenCV vision server. The live link is an online preview of the interface; accounts, forms, and the live camera stream require the full backend and the device. Not a paid client project.',
            ],
            'Chinchin Restaurant Website' => [
                'description' => 'Unofficial Chin Chin concept: a dessert-shop site that presents the brand, menu, and customer experience. Uses the shop\'s public photos. Not commissioned by the brand.',
                'details' => 'A self-initiated portfolio concept with animated sections, a menu gallery, and a reservation path. It uses Chin Chin\'s public name and photos. Not a paid client project.',
            ],
            'Makhlouf Rent Car Website Maintenance' => [
                'description' => 'Unofficial concept using Makhlouf Rent Car\'s public branding and photos. Not a commissioned maintenance job.',
                'details' => 'A self-initiated portfolio piece about a car-rental agency in Monastir. It uses the business\'s public name and photos. It was not commissioned, and it is not presented as the agency\'s live site.',
                'url' => null,
            ],
            'Smoke House Restaurant Website' => [
                'description' => 'Unofficial Smoke House concept: menus, events, a table-booking section and contact details, using the restaurant\'s public branding. Not commissioned by the brand.',
                'details' => 'A self-initiated portfolio concept adapted from the open-source Grilli restaurant template (MIT, by codewithsadee), using the restaurant\'s public branding, logo and photos. Built with semantic HTML, modern CSS, and vanilla JavaScript. Not a paid client project.',
            ],
            'Sushi by Skhiri' => [
                'description' => 'Unofficial Sushi by Skhiri concept: one page with popular dishes, a gallery, a newsletter section and scroll animations. Not commissioned by the brand.',
                'details' => 'A self-initiated portfolio concept using the restaurant\'s public name, logo and photos: dish content, gallery images and ScrollReveal animations. Built with HTML, CSS, and vanilla JavaScript. Not a paid client project.',
            ],
            'Darna Guest House Website' => [
                'description' => 'Unofficial Darna Guest House concept: rooms, a gallery, a booking bar and a contact page. Not commissioned by the brand.',
                'details' => 'A self-initiated portfolio concept adapted from a Colorlib Bootstrap template (CC BY 3.0), using the guest house\'s public logo, photography and room content across five pages (home, about, accommodation, gallery, contact). Built with Bootstrap 4, HTML, CSS, and jQuery. Not a paid client project.',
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
