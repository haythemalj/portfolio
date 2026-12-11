<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Hidden concept demos in public/demo/<name>-<random>/ are shared by direct link only:
 * noindex, blocked in robots.txt, and never linked from the site.
 */
class HiddenDemoTest extends TestCase
{
    use RefreshDatabase;

    private function demoDirs(): array
    {
        return glob(public_path('demo/*'), GLOB_ONLYDIR) ?: [];
    }

    public function test_hidden_demos_are_noindex_and_blocked_in_robots()
    {
        $this->assertNotEmpty($this->demoDirs());
        foreach ($this->demoDirs() as $dir) {
            $this->assertMatchesRegularExpression('/-[a-z0-9]{6,}$/', basename($dir), 'demo folder needs a random suffix');
            $this->assertStringContainsString('name="robots" content="noindex', file_get_contents($dir.'/index.html'));
        }
        $this->assertStringContainsString('Disallow: /demo/', file_get_contents(public_path('robots.txt')));
    }

    public function test_terrasses_project_is_seeded_hidden_and_stays_off_public_pages()
    {
        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $project = \App\Models\Project::where('title', 'like', 'Les Terrasses de Sax%')->first();
        $this->assertNotNull($project);
        $this->assertFalse($project->active);
        $this->assertNull($project->github_url);
        foreach (['/', '/restaurant-websites', '/case-studies'] as $url) {
            $this->assertStringNotContainsString('Terrasses', $this->get($url)->assertOk()->getContent(), $url);
        }
        $this->assertStringNotContainsString('Terrasses', file_get_contents(public_path('sitemap.xml')));

        // Un-hiding it in the dashboard survives the next deploy's seeder run.
        $project->update(['active' => true]);
        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $this->assertTrue($project->fresh()->active);
    }

    public function test_renamed_terrasses_card_keeps_the_owner_show_hide_choice()
    {
        $user = \App\Models\User::factory()->create();
        \App\Models\Project::create(['user_id' => $user->id, 'title' => 'Les Terrasses de Sax — maison d\'hôte (prototype)', 'description' => 'Maison d\'hôtes fictive.', 'active' => true, 'seeded' => true]);
        $this->seed(\Database\Seeders\ProjectSeeder::class);
        $this->assertSame(1, \App\Models\Project::where('title', 'like', 'Les Terrasses de Sax%')->count());
        $card = \App\Models\Project::where('title', 'Les Terrasses de Sax Guest House (Prototype)')->firstOrFail();
        $this->assertTrue($card->active);
        $this->assertStringStartsWith('Fictional guest house.', $card->description);
    }

    public function test_no_page_or_sitemap_links_to_a_hidden_demo()
    {
        $sources = [file_get_contents(public_path('sitemap.xml'))];
        foreach (['/', '/restaurant-websites', '/cv', '/case-studies'] as $url) {
            $sources[] = $this->get($url)->assertOk()->getContent();
        }
        foreach ($sources as $html) {
            $this->assertStringNotContainsString('/demo/', $html);
            foreach ($this->demoDirs() as $dir) {
                $this->assertStringNotContainsString(basename($dir), $html);
            }
        }
    }
}
