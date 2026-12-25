<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Rename the wood-fire restaurant concept row already stored in production.
 * The seeder does not rerun on deploy, so this updates the existing card.
 * Match the old demo URL and title together. Do not match on the image:
 * another project may reuse that file. Only the words "Smoke House" change
 * inside the existing description, so the rest of that sentence stays.
 */
class RenameWoodFireRestaurantProject extends Migration
{
    public function up()
    {
        $row = DB::table('projects')
            ->where('url', '/demos/smoke-house/')
            ->where('title', 'Smoke House Restaurant Website')
            ->first();

        if (! $row) {
            return;
        }

        DB::table('projects')->where('id', $row->id)->update([
            'title' => 'Smoke & Meat Restaurant Website',
            'description' => str_replace('Smoke House', 'Smoke & Meat', (string) $row->description),
            'image' => '/images/projects/smoke-and-meat.webp',
            'url' => '/demos/smoke-and-meat/',
            'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/smoke-and-meat',
        ]);
    }

    public function down()
    {
        // The rename deletes smoke-house.webp, so the image path stays as it is.
        $row = DB::table('projects')
            ->where('url', '/demos/smoke-and-meat/')
            ->where('title', 'Smoke & Meat Restaurant Website')
            ->first();

        if (! $row) {
            return;
        }

        DB::table('projects')->where('id', $row->id)->update([
            'title' => 'Smoke House Restaurant Website',
            'description' => str_replace('Smoke & Meat', 'Smoke House', (string) $row->description),
            'url' => '/demos/smoke-house/',
            'github_url' => 'https://github.com/haythemalj/portfolio/tree/master/public/demos/smoke-house',
        ]);
    }
}
