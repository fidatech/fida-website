<?php

use App\Models\ContentPage;
use App\Support\LocalPageContent;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Existing sites already have a catalogue. Fresh installs load the same texts through LocalContentSeeder.
        if (ContentPage::query()->where('slug', 'products')->exists()) {
            LocalPageContent::publish();
        }
    }

    public function down(): void
    {
        // The earlier texts are kept in storage/app/private/content-backups.
    }
};
