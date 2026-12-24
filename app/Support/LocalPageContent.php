<?php

namespace App\Support;

use App\Models\ContentPage;
use Illuminate\Support\Facades\Storage;

/**
 * Dari and Pashto text of pages, written in database/content/local/*.txt and loaded by migrations.
 *
 * "# slug" starts a page and "@fa" or "@ps" a language. The lines after that are
 *   t: title   e: line above the title   s: summary   mt: search title   m: search description (the summary when absent)
 *   h: heading   p: paragraph   l: list, split by |
 *   x: the three profile texts, split by ||   c: the profile's short labels, split by |
 *   q0: question ~ answer, for the page's English question with that number
 */
final class LocalPageContent
{
    /** @return array<string, array<string, array<string, mixed>>> */
    public static function parse(string $text): array
    {
        $pages = [];
        $slug = $locale = '';

        foreach (preg_split('/\R/u', $text) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            if (str_starts_with($line, '# ')) {
                $slug = substr($line, 2);

                continue;
            }
            if (str_starts_with($line, '@')) {
                $locale = substr($line, 1);

                continue;
            }

            [$key, $value] = explode(': ', $line, 2);
            $page = &$pages[$slug][$locale];
            if (in_array($key, ['h', 'p', 'l'], true)) {
                $page['body'] = ($page['body'] ?? '').match ($key) {
                    'h' => '<h2>'.e($value).'</h2>',
                    'p' => '<p>'.e($value).'</p>',
                    'l' => '<ul>'.implode('', array_map(fn (string $item): string => '<li>'.e(trim($item)).'</li>', explode('|', $value))).'</ul>',
                };
            } elseif (preg_match('/^q(\d+)$/', $key, $number)) {
                $page['faqs'][(int) $number[1]] = array_map('trim', explode(' ~ ', $value, 2));
            } else {
                $page[$key] = $value;
            }
            unset($page);
        }

        return $pages;
    }

    public static function publish(): void
    {
        self::createProducts();
        self::load('pages');
        self::load('sales-pages');
        self::localizeAllTerms();
    }

    /** Writes the texts of one file into the pages and keeps the earlier texts in storage. Returns the changed slugs. */
    public static function load(string $file): array
    {
        $changed = $before = [];

        foreach (self::parse((string) file_get_contents(database_path("content/local/{$file}.txt"))) as $slug => $locales) {
            $page = ContentPage::query()->where('slug', $slug)->first();
            if (! $page) {
                continue;
            }

            $before[$slug] = $page->only(['title', 'eyebrow', 'summary', 'body', 'meta_title', 'meta_description', 'metadata']);
            foreach ($locales as $locale => $text) {
                self::apply($page, $locale, $text);
            }
            $page->sitemap_last_modified_at = now();
            $page->save();
            $changed[] = $slug;
        }

        if ($before !== []) {
            Storage::disk('local')->put("content-backups/{$file}-".now()->format('Ymd-His').'.json', json_encode($before, JSON_UNESCAPED_UNICODE));
        }

        return $changed;
    }

    /** Creates the product pages written in products.txt that do not exist yet. Returns the created slugs. */
    public static function createProducts(): array
    {
        $created = [];
        $pages = self::parse((string) file_get_contents(database_path('content/local/products.txt')));

        foreach (config('website.showcase', []) as $key => $item) {
            $slug = $item['page'] ?? null;
            if (! isset($pages[$slug]) || ContentPage::query()->where('slug', $slug)->exists()) {
                continue;
            }

            $all = fn (string $field): array => array_map(fn (array $text): mixed => $text[$field] ?? null, $pages[$slug]);
            $words = fn (string $line): array => collect($pages[$slug])->map(fn (array $text, string $locale): mixed => trans($line, [], $locale))->all();
            $faqs = [];
            foreach ($pages[$slug] as $locale => $text) {
                foreach ($text['faqs'] as $index => [$question, $answer]) {
                    $faqs[$index]['question'][$locale] = $question;
                    $faqs[$index]['answer'][$locale] = $answer;
                }
            }

            ContentPage::query()->create([
                'slug' => $slug,
                'type' => 'product',
                'title' => $all('t'),
                'eyebrow' => $words("showcase.items.{$key}.category"),
                'summary' => $all('s'),
                'body' => $all('body'),
                'meta_title' => $all('mt'),
                'meta_description' => array_map(fn (array $text): string => $text['m'] ?? $text['s'], $pages[$slug]),
                'primary_query' => $words("showcase.items.{$key}.category"),
                'search_intent' => 'commercial',
                'metadata' => [
                    'product' => [
                        'code' => mb_strtoupper(__("showcase.items.{$key}.name", locale: 'en')),
                        'accent' => $item['accent'],
                        'category' => $words("showcase.items.{$key}.category"),
                        'platform' => $words(($item['app'] ?? false) ? 'showcase.page.ios' : 'showcase.page.web'),
                        'deployment' => $words($item['site'] ? 'showcase.page.self' : 'showcase.page.demo'),
                        'status' => $words('showcase.page.available'),
                        'features' => collect(trans("showcase.items.{$key}.points", [], 'en'))->keys()
                            ->map(fn (int $index): array => $words("showcase.items.{$key}.points.{$index}"))->all(),
                    ],
                    'faqs' => array_values($faqs),
                ],
                'status' => 'published',
                'featured' => true,
                'sort_order' => 20,
                'sitemap_last_modified_at' => now(),
                'published_at' => now(),
            ]);
            $created[] = $slug;
        }

        return $created;
    }

    private static function apply(ContentPage $page, string $locale, array $text): void
    {
        $fields = ['title' => 't', 'eyebrow' => 'e', 'summary' => 's', 'body' => 'body', 'meta_title' => 'mt', 'meta_description' => 'm'];
        $text['m'] ??= $text['s'] ?? null;

        foreach ($fields as $field => $key) {
            if (filled($text[$key] ?? null)) {
                $page->setAttribute($field, [$locale => $text[$key]] + (array) $page->getAttribute($field));
            }
        }

        $metadata = (array) $page->metadata;
        if (isset($text['x'])) {
            $group = $page->type === 'industry' ? 'industry' : 'solution';
            $names = [$page->type === 'industry' ? 'operations' : 'outcomes', 'control', 'decisions'];
            foreach (array_map('trim', explode('||', $text['x'])) as $index => $value) {
                data_set($metadata, "{$group}.{$names[$index]}.{$locale}", $value);
            }
            foreach (explode('|', $text['c'] ?? '') as $index => $value) {
                if (data_get($metadata, "{$group}.capabilities.{$index}") !== null) {
                    data_set($metadata, "{$group}.capabilities.{$index}.{$locale}", trim($value));
                }
            }
        }

        // Questions without a written translation are shown in English only (see ContentPage::faqs).
        if (isset($text['faqs'])) {
            foreach ((array) data_get($metadata, 'faqs', []) as $index => $faq) {
                [$question, $answer] = $text['faqs'][$index] ?? [null, null];
                foreach (['question' => $question, 'answer' => $answer] as $part => $value) {
                    if ($value === null) {
                        unset($metadata['faqs'][$index][$part][$locale]);
                    } else {
                        data_set($metadata, "faqs.{$index}.{$part}.{$locale}", $value);
                    }
                }
                if ($question === null) {
                    $metadata['faqs'][$index]['hidden_in'] = array_values(array_unique([...($faq['hidden_in'] ?? []), $locale]));
                }
            }
        }

        $page->metadata = $metadata;
    }

    /** Replaces the English words of database/content/local/glossary.txt in a Dari or Pashto text; tags and addresses stay. */
    public static function localizeTerms(string $text, string $locale): string
    {
        static $terms = [];
        if (! isset($terms[$locale])) {
            foreach (file(database_path('content/local/glossary.txt'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                [$term, $fa, $ps] = explode('|', $line);
                $terms[$locale][$term] = $locale === 'fa' ? $fa : $ps;
            }
            uksort($terms[$locale], fn (string $a, string $b): int => strlen($b) <=> strlen($a));
        }

        if (! preg_match('/\p{Arabic}/u', $text) && ! isset($terms[$locale][mb_strtolower(trim($text))])) {
            return $text;
        }

        $words = implode('|', array_map(fn (string $term): string => preg_quote($term, '~'), array_keys($terms[$locale])));

        $text = (string) preg_replace_callback(
            '~<[^>]*>|https?://\S+|[\w.\-]+@[\w.\-]+|(?<![A-Za-z0-9_\-./:])('.$words.')(?![A-Za-z0-9_\-/]|\.[a-z])~iu',
            fn (array $match): string => isset($match[1]) && $match[1] !== mb_strtoupper($match[1])
                ? $terms[$locale][mb_strtolower($match[1])]
                : $match[0],
            $text,
        );

        // A Pashto term that starts with "د" can follow a "د" already in the sentence.
        return $locale === 'ps' ? (string) preg_replace('/(?<!\p{Arabic})د د (?=\p{Arabic})/u', 'د ', $text) : $text;
    }

    /** Applies the glossary to every page. Returns the changed slugs. */
    public static function localizeAllTerms(): array
    {
        $changed = [];
        foreach (ContentPage::query()->get() as $page) {
            foreach (['title', 'eyebrow', 'summary', 'body', 'meta_title', 'meta_description', 'primary_query'] as $field) {
                $value = $page->getAttribute($field);
                if (is_array($value)) {
                    $page->setAttribute($field, self::localizeTree($value));
                }
            }
            $page->metadata = self::localizeTree((array) $page->metadata);

            if ($page->isDirty()) {
                $page->sitemap_last_modified_at = now();
                $page->save();
                $changed[] = $page->slug;
            }
        }

        return $changed;
    }

    private static function localizeTree(array $values): array
    {
        foreach ($values as $key => $value) {
            if (is_array($value)) {
                $values[$key] = self::localizeTree($value);
            } elseif (is_string($value) && in_array($key, ['fa', 'ps'], true)) {
                $values[$key] = self::localizeTerms($value, $key);
            }
        }

        return $values;
    }
}
