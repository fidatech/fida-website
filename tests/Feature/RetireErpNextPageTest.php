<?php

namespace Tests\Feature;

use App\Models\ContentPage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RetireErpNextPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_erpnext_page_is_retired_and_redirected_to_fida_erp_page(): void
    {
        $this->withoutVite();

        foreach (['erpnext-afghanistan', 'enterprise-software-afghanistan'] as $slug) {
            ContentPage::query()->create([
                'slug' => $slug,
                'type' => 'solution',
                'status' => 'published',
                'title' => ['en' => $slug],
                'summary' => ['en' => $slug],
                'body' => ['en' => '<p>'.$slug.'</p>'],
            ]);
        }

        (require database_path('migrations/2026_12_18_000001_retire_erpnext_page.php'))->up();

        $this->assertDatabaseHas('content_pages', ['slug' => 'erpnext-afghanistan', 'status' => 'draft']);
        $this->get('/erpnext-afghanistan')->assertStatus(301)->assertRedirectContains('/enterprise-software-afghanistan');
        $this->get('/fa/erpnext-afghanistan')->assertStatus(301)->assertRedirectContains('/fa/enterprise-software-afghanistan');
        $this->get('/ps/erpnext-afghanistan')->assertStatus(301)->assertRedirectContains('/ps/enterprise-software-afghanistan');
        $this->get('/')->assertOk()->assertDontSee('ERPNext');
    }
}
