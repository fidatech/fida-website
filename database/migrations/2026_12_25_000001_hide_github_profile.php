<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // The company's GitHub account is private for now: remove its line from the profile lists in the page texts.
        foreach (DB::table('content_pages')->get(['id', 'body']) as $page) {
            $body = json_decode((string) $page->body, true);

            if (! is_array($body)) {
                continue;
            }

            $clean = array_map(
                static fn (mixed $text): mixed => is_string($text)
                    ? preg_replace('~<li>\s*<a [^>]*href="https?://(?:www\.)?github\.com/fidatech[^"]*"[^>]*>[^<]*</a>\s*</li>~iu', '', $text)
                    : $text,
                $body,
            );

            if ($clean === $body) {
                continue;
            }

            DB::table('content_pages')->where('id', $page->id)->update([
                'body' => json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                'sitemap_last_modified_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // The profile is not put back automatically; it was hidden at the owner's request.
    }
};
