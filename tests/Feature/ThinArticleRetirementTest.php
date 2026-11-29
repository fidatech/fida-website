<?php

namespace Tests\Feature;

use App\Models\ContentPage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThinArticleRetirementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_fresh_installs_do_not_create_the_retired_articles(): void
    {
        $migration = require database_path('migrations/2026_11_29_000001_retire_thin_search_articles.php');

        $this->assertSame(0, ContentPage::query()->whereIn('slug', array_keys($migration::RETIRED))->count());
    }

    public function test_retired_articles_redirect_to_their_published_page_in_every_language(): void
    {
        $migration = require database_path('migrations/2026_11_29_000001_retire_thin_search_articles.php');

        foreach ($migration::RETIRED as $target) {
            $this->assertTrue(
                ContentPage::query()->where('slug', $target)->where('status', 'published')->exists(),
                "Redirect target {$target} is not a published page."
            );
        }

        ContentPage::query()->create([
            'type' => 'article',
            'slug' => 'auto-parts-shop-software-afghanistan',
            'title' => ['en' => 'Auto Parts Shop Software in Afghanistan'],
            'summary' => ['en' => 'Short summary.'],
            'body' => ['en' => '<h2>Thin</h2><p>Short.</p>'],
            'meta_title' => ['en' => 'Auto Parts Shop Software Afghanistan'],
            'meta_description' => ['en' => 'Auto parts shop software.'],
            'status' => 'published',
            'sitemap_included' => true,
            'published_at' => now()->subMonth(),
        ]);

        $migration->up();

        $article = ContentPage::query()->where('slug', 'auto-parts-shop-software-afghanistan')->first();
        $this->assertSame('draft', $article->status);
        $this->assertFalse((bool) $article->sitemap_included);

        $this->get('/auto-parts-shop-software-afghanistan')->assertStatus(301)->assertRedirectContains('/pos-software-afghanistan');
        $this->get('/fa/auto-parts-shop-software-afghanistan')->assertStatus(301)->assertRedirectContains('/fa/pos-software-afghanistan');
        $this->get('/ps/auto-parts-shop-software-afghanistan')->assertStatus(301)->assertRedirectContains('/ps/pos-software-afghanistan');
        $this->get('/articles')->assertOk()->assertDontSee('Auto Parts Shop Software in Afghanistan');

        $migration->down();

        $this->assertSame('published', $article->fresh()->status);
        $this->get('/auto-parts-shop-software-afghanistan')->assertOk();
    }
}
