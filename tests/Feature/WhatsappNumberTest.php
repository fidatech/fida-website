<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsappNumberTest extends TestCase
{
    use RefreshDatabase;

    public function test_migration_moves_saved_whatsapp_to_the_new_number_and_pages_show_it(): void
    {
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);

        SiteSetting::query()->updateOrCreate(
            ['key' => 'website.general'],
            ['group' => 'general', 'value' => ['whatsapp' => '93784006200', 'phone' => '+93784006200'], 'type' => 'json', 'is_public' => true],
        );

        $migration = require database_path('migrations/2026_12_16_000001_update_whatsapp_number.php');
        $migration->up();

        $value = SiteSetting::query()->where('key', 'website.general')->value('value');
        $this->assertSame('12312934215', $value['whatsapp']);
        $this->assertSame('+93784006200', $value['phone']);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('https://wa.me/12312934215', false)
            ->assertSee('+12312934215')
            ->assertDontSee('wa.me/93784006200', false);
    }
}
