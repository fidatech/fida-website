<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KaarviaWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load_the_kaarvia_widget_once(): void
    {
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);

        foreach (['/', '/fa', '/ps', '/contact'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, 'src="https://app.kaarvia.com/widget.js?v=20261223" data-key="IHcbVmsMGbONkCyDk1IbMaTMhYjGY9HH5Wrzmg01" data-color="#e34d06" data-position="right" data-offset="20" async'), $path);
        }
    }
}
