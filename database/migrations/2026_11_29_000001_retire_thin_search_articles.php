<?php

use App\Support\PageRedirects;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Retires the second and third search-authority article waves (October 2026).
 *
 * Each of these articles was a heading and a short list of nouns (about 55 English words)
 * with a keyword title, and the Dari and Pashto versions were mostly English terms. They
 * duplicated the intent of a fuller solution or industry page, which is the doorway-page
 * pattern AGENTS.md rules out. Each article is moved back to draft and its English, Dari
 * and Pashto URLs are redirected (301) to the matching published page.
 *
 * An article is only retired when its target page exists and is published, so no URL
 * is ever left without a destination.
 */
return new class extends Migration
{
    public const RETIRED = [
        // Wave two
        'multi-currency-accounting-software-afghanistan' => 'accounting-software-afghanistan',
        'cash-bank-management-software-afghanistan' => 'financial-management-software-afghanistan',
        'payroll-software-afghanistan-guide' => 'hrmis-payroll-software-afghanistan',
        'restaurant-pos-software-afghanistan' => 'pos-software-afghanistan',
        'wholesale-distribution-software-afghanistan' => 'wholesale-retail-software-afghanistan',
        'fmcg-distribution-software-afghanistan' => 'wholesale-retail-software-afghanistan',
        'cargo-logistics-software-afghanistan-guide' => 'transport-logistics-software-afghanistan',
        'mining-erp-afghanistan-guide' => 'mining-extractives-software-afghanistan',
        // Wave three
        'receivables-payables-software-afghanistan' => 'accounting-software-afghanistan',
        'auto-parts-shop-software-afghanistan' => 'pos-software-afghanistan',
        'agriculture-software-afghanistan-guide' => 'agriculture-agribusiness-software-afghanistan',
        'document-approval-workflow-afghanistan-guide' => 'document-management-workflow-system-afghanistan',
        'ngo-project-management-software-afghanistan' => 'ngo-ingo-software-afghanistan',
        'asset-management-software-afghanistan-guide' => 'asset-maintenance-management-software-afghanistan',
        'clinic-management-software-afghanistan' => 'hospital-management-system-afghanistan',
        'school-fee-accounting-software-afghanistan' => 'school-management-erp-afghanistan',
        'construction-finance-software-afghanistan' => 'construction-erp-software-afghanistan',
        'property-rental-management-software-afghanistan' => 'real-estate-erp-software-afghanistan',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('content_pages') || ! Schema::hasTable('page_redirects')) {
            return;
        }

        $redirects = app(PageRedirects::class);

        foreach (self::RETIRED as $slug => $target) {
            $article = DB::table('content_pages')->where('slug', $slug)->where('type', 'article')->first();
            $targetIsLive = DB::table('content_pages')->where('slug', $target)->where('status', 'published')->exists();

            if (! $article || ! $targetIsLive) {
                continue;
            }

            DB::table('content_pages')->where('id', $article->id)->update([
                'status' => 'draft',
                'sitemap_included' => false,
                'updated_at' => now(),
            ]);

            foreach ($this->prefixes() as $prefix) {
                $redirects->upsert($prefix.'/'.$slug, $prefix.'/'.$target);
            }
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('content_pages') || ! Schema::hasTable('page_redirects')) {
            return;
        }

        foreach (self::RETIRED as $slug => $target) {
            $sources = array_map(fn (string $prefix) => PageRedirects::normalize($prefix.'/'.$slug), $this->prefixes());

            if (! DB::table('page_redirects')->whereIn('source_path', $sources)->exists()) {
                continue;
            }

            DB::table('page_redirects')->whereIn('source_path', $sources)->delete();
            DB::table('content_pages')->where('slug', $slug)->where('type', 'article')->update([
                'status' => 'published',
                'sitemap_included' => true,
                'updated_at' => now(),
            ]);
        }
    }

    private function prefixes(): array
    {
        $default = config('website.default_locale');

        return collect(array_keys(config('website.locales')))
            ->map(fn (string $locale) => $locale === $default ? '' : '/'.$locale)
            ->all();
    }
};
