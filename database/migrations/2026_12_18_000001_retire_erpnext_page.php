<?php

use App\Support\PageRedirects;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fida no longer offers ERPNext (December 2026); it is building its own Fida ERP.
 * The ERPNext landing page is taken offline and its English, Dari and Pashto URLs
 * redirect (301) to Fida's own ERP and enterprise software page.
 */
return new class extends Migration
{
    private const SLUG = 'erpnext-afghanistan';

    private const TARGET = 'enterprise-software-afghanistan';

    public function up(): void
    {
        if (! Schema::hasTable('content_pages') || ! Schema::hasTable('page_redirects')) {
            return;
        }

        $page = DB::table('content_pages')->where('slug', self::SLUG)->first();
        $targetIsLive = DB::table('content_pages')->where('slug', self::TARGET)->where('status', 'published')->exists();

        // Only retire the page when it exists and the redirect has a live destination.
        if (! $page || ! $targetIsLive) {
            return;
        }

        DB::table('content_pages')->where('slug', self::SLUG)->update([
            'status' => 'draft',
            'sitemap_included' => false,
            'updated_at' => now(),
        ]);

        $redirects = app(PageRedirects::class);

        foreach ($this->prefixes() as $prefix) {
            $redirects->upsert($prefix.'/'.self::SLUG, $prefix.'/'.self::TARGET);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('page_redirects')) {
            return;
        }

        $sources = array_map(fn (string $prefix) => PageRedirects::normalize($prefix.'/'.self::SLUG), $this->prefixes());
        DB::table('page_redirects')->whereIn('source_path', $sources)->delete();
    }

    private function prefixes(): array
    {
        $default = config('website.default_locale');

        return collect(array_keys(config('website.locales')))
            ->map(fn (string $locale) => $locale === $default ? '' : '/'.$locale)
            ->all();
    }
};
