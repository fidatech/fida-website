<?php

use App\Models\ContentPage;
use Database\Seeders\KasibProductSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Existing sites already have a catalogue. Fresh installs seed content separately.
        if (ContentPage::query()->where('slug', 'products')->exists()) {
            app(KasibProductSeeder::class)->run();
        }
    }

    public function down(): void
    {
        ContentPage::query()
            ->where('slug', 'kasib-accounting-software')
            ->where('metadata->release', 'kasib-2026-12-10')
            ->delete();
    }
};
