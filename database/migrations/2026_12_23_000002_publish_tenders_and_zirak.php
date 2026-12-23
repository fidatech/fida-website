<?php

use App\Models\ContentPage;
use Database\Seeders\TendersZirakProductSeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Existing sites already have a catalogue. Fresh installs seed content separately.
        if (ContentPage::query()->where('slug', 'products')->exists()) {
            app(TendersZirakProductSeeder::class)->run();
        }
    }

    public function down(): void
    {
        ContentPage::query()
            ->whereIn('slug', TendersZirakProductSeeder::SLUGS)
            ->where('metadata->release', TendersZirakProductSeeder::RELEASE)
            ->delete();
    }
};
