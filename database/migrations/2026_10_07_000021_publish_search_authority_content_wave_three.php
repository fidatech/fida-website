<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // These articles were retired as thin pages; see 2026_11_29_000001_retire_thin_search_articles.
        // New installs no longer create them.
    }

    public function down(): void
    {
        if (! Schema::hasTable('content_pages')) {
            return;
        }

        DB::table('content_pages')->whereIn('slug', [
            'receivables-payables-software-afghanistan',
            'auto-parts-shop-software-afghanistan',
            'agriculture-software-afghanistan-guide',
            'document-approval-workflow-afghanistan-guide',
            'ngo-project-management-software-afghanistan',
            'asset-management-software-afghanistan-guide',
            'clinic-management-software-afghanistan',
            'school-fee-accounting-software-afghanistan',
            'construction-finance-software-afghanistan',
            'property-rental-management-software-afghanistan',
        ])->delete();
    }
};
