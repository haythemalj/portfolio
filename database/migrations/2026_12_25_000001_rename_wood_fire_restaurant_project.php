<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Rename the wood-fire restaurant concept row already stored in production.
 * The seeder does not rerun on deploy, so this updates the existing card.
 * Other project cards, descriptions and prices stay as they are.
 */
class RenameWoodFireRestaurantProject extends Migration
{
    public function up()
    {
        $fields = [
            'title' => 'Smoke & Meat Restaurant Website',
            'description' => 'Smoke & Meat restaurant concept: menus, events, a table-booking section and contact details. Smoke & Meat is a concept brand of my own, not a client project.',
            'image' => '/images/projects/smoke-and-meat.webp',
            'url' => '/demos/smoke-and-meat/',
            'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/smoke-and-meat',
        ];

        DB::table('projects')->where('title', 'Smoke House Restaurant Website')->update($fields);
        DB::table('projects')->where('url', '/demos/smoke-house/')->update($fields);
        DB::table('projects')->where('image', '/images/projects/smoke-house.webp')->update($fields);
    }

    public function down()
    {
        DB::table('projects')->where('title', 'Smoke & Meat Restaurant Website')->update([
            'title' => 'Smoke House Restaurant Website',
            'description' => 'Smoke House restaurant concept: menus, events, a table-booking section and contact details. Smoke House is a concept brand of my own, not a client project.',
            'image' => '/images/projects/smoke-house.webp',
            'url' => '/demos/smoke-house/',
            'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/smoke-house',
        ]);
    }
}
