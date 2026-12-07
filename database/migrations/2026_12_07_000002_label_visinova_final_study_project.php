<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Visinova is a final study project, not a redesign concept. Databases that
 * already ran the concept-label migration need this wording too.
 */
class LabelVisinovaFinalStudyProject extends Migration
{
    public function up()
    {
        DB::table('projects')->where('title', 'Smart Glasses & Vision AI Platform')->update([
            'description' => 'Final study project: landing page, app download, accounts and a live AI camera screen for assistive smart glasses. Not a client commission.',
            'details' => 'Haythem\'s final study project, not a paid client project. Full-stack web application built with Laravel, Inertia.js, and React with Tailwind CSS: product landing page, buy and download pages, contact form with an admin inbox, user accounts, and a camera-stream screen fed by a Python YOLO V8 / OpenCV vision server. The live link is an online preview of the interface; accounts, forms, and the live camera stream require the full backend and the device.',
        ]);
    }

    public function down()
    {
        // Keep the study-project wording. The previous line called it a concept.
    }
}
