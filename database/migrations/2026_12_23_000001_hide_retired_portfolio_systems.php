<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Hides eight systems the company no longer shows (owner's request, December 2026): their list
 * items are removed from every published page body, in every language. down() cannot bring the
 * removed text back; restore it from the 2026_10_07_000017 migration if it is ever needed.
 */
return new class extends Migration
{
    private const NAMES = [
        'Petromin ERP', 'Tameer ERP', 'WeSarafi', 'YuanRemit', 'CargoFlow',
        'Fida Business Suite', 'Chilgoza Market System', 'Fida Mining ERP',
    ];

    public function up(): void
    {
        $pattern = '/<li[^>]*><strong>(?:'.implode('|', array_map(fn ($n) => preg_quote($n, '/'), self::NAMES)).')<\/strong>.*?<\/li>/su';

        DB::table('content_pages')->select(['id', 'body'])->orderBy('id')->each(function (object $page) use ($pattern): void {
            $body = json_decode((string) $page->body, true);
            if (! is_array($body)) {
                return;
            }

            $changed = false;
            foreach ($body as $locale => $html) {
                if (is_string($html) && preg_match($pattern, $html)) {
                    $body[$locale] = preg_replace($pattern, '', $html);
                    $changed = true;
                }
            }

            if ($changed) {
                DB::table('content_pages')->where('id', $page->id)->update([
                    'body' => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        //
    }
};
