<?php

namespace App\Support;

/**
 * The products with screens of the real systems (config website.showcase, texts in lang showcase.php).
 * Screens live in public/images/products/{folder}/{shot}.webp at 1440x900, with a {shot}-720.webp copy
 * for cards, and phone.webp (390x800) when the product has a phone view. A phone app ('app' => true)
 * has phone screens only: {shot}.webp at 365x778.
 */
class Showcase
{
    /** @return array<string, array<string, mixed>> */
    public static function all(): array
    {
        $items = [];
        foreach (config('website.showcase', []) as $key => $item) {
            $items[$key] = $item + ['key' => $key, 'folder' => $item['folder'] ?? $key, 'app' => false];
        }

        return $items;
    }

    /** How many systems /products lists; announced and planned ones are not counted. */
    public static function count(): int
    {
        return count(self::all()) + count(config('website.more_products', [])) + count(config('website.portfolio_systems', []));
    }

    /** @return array<string, mixed>|null */
    public static function find(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    /** The showcase entry whose page on this site is the given slug. */
    public static function forPage(string $slug): ?array
    {
        foreach (self::all() as $item) {
            if (($item['page'] ?? null) === $slug) {
                return $item;
            }
        }

        return null;
    }

    public static function image(array $item, string $shot, bool $small = false): string
    {
        return asset('images/products/'.$item['folder'].'/'.$shot.($small ? '-720' : '').'.webp');
    }

    /** Where a product link should go: its page here, otherwise its own site, otherwise its place on /products. */
    public static function link(array $item): string
    {
        if (! empty($item['page'])) {
            return LocalizedUrl::path('/'.$item['page']);
        }

        return $item['site'] ?? LocalizedUrl::path('/products').'#product-'.$item['key'];
    }

    /** The id of a product's place on /products. */
    public static function anchor(string $key): string
    {
        return $key === 'kaarvia' ? 'kaarvia' : 'product-'.$key;
    }

    /** A URL from config('website.products'): external addresses are kept as they are. */
    public static function url(string $url): string
    {
        return str_starts_with($url, 'http') ? $url : LocalizedUrl::path($url);
    }

    public static function isExternal(string $url): bool
    {
        return str_starts_with($url, 'http');
    }

    /** The bare host of a product's site, for the link text, e.g. kaarvia.com. */
    public static function host(?string $url): ?string
    {
        return $url ? preg_replace('/^www\./', '', (string) parse_url($url, PHP_URL_HOST)) : null;
    }

    /**
     * The hero slideshow, in the order of config website.hero_slides: each product with its two card colors
     * and its place around the first card (0 in the middle, negative on the left).
     *
     * @return list<array<string, mixed>>
     */
    public static function slides(): array
    {
        $slides = [];
        $config = array_intersect_key(config('website.hero_slides', []), self::all());
        foreach (array_keys($config) as $index => $key) {
            $item = self::find($key);
            $phone = $item['app'] ? $item['shots'][0] : ($item['phone'] ? 'phone' : null);
            $slides[] = $item + [
                'colors' => $config[$key],
                'offset' => $index > count($config) / 2 - 1 ? $index - count($config) : $index,
                'on_phone' => $phone !== null,
                'image' => self::image($item, $phone ?? $item['shots'][0], $phone === null),
            ];
        }

        return $slides;
    }
}
