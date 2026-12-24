<?php

use App\Support\LocalPageContent;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // The privacy page of the live site had words the first word list did not cover.
        LocalPageContent::localizeAllTerms();
    }

    public function down(): void
    {
        // Nothing to restore: only English words inside Dari and Pashto sentences change.
    }
};
