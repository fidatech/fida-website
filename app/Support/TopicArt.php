<?php

namespace App\Support;

/**
 * Which artwork (public/images/art, drawn by scripts/generate-topic-art.py) belongs to a page, section or product.
 */
final class TopicArt
{
    /** Raise it when the drawings change, so browsers do not keep the old ones. */
    private const VERSION = 2;

    /** The first keyword found in the slug decides, so the narrower words come first. */
    private const KEYWORDS = [
        'cybersecurity' => 'security', 'security' => 'security',
        'tenders' => 'tenders', 'quotation' => 'tenders', 'procurement' => 'tenders', 'government' => 'tenders', 'ngo' => 'tenders', 'grant' => 'tenders', 'beneficiary' => 'tenders', 'monitoring' => 'tenders',
        'zirak' => 'learning', 'school' => 'learning', 'university' => 'learning', 'articles' => 'learning',
        'sarafi' => 'finance', 'financial' => 'finance', 'accounting' => 'finance', 'payroll' => 'finance', 'pricing' => 'finance', 'expense' => 'finance',
        'kasib' => 'shop', 'pos-' => 'shop', 'retail' => 'shop', 'shop' => 'shop', 'trade' => 'shop', 'wholesale' => 'shop',
        'real-estate' => 'building', 'realist' => 'building', 'construction' => 'building',
        'manufacturing' => 'factory', 'mining' => 'factory', 'asset' => 'factory', 'laboratory' => 'health',
        'transport' => 'transport', 'import' => 'transport', 'logistics' => 'transport',
        'hospital' => 'health', 'pharmacy' => 'health', 'darmal' => 'health',
        'energy' => 'energy', 'solar' => 'energy', 'agriculture' => 'energy',
        'mobile' => 'mobile', 'ograyi' => 'mobile',
        'ai-automation' => 'ai', 'intelligence' => 'ai',
        'network' => 'infrastructure', 'data-center' => 'infrastructure', 'cloud' => 'infrastructure', 'hardware' => 'infrastructure', 'iot' => 'infrastructure', 'infrastructure' => 'infrastructure', 'integration-deployment' => 'infrastructure', 'managed-it' => 'infrastructure', 'telecom' => 'infrastructure', 'hosting' => 'infrastructure',
        'contact' => 'contact', 'about' => 'contact', 'crm' => 'contact', 'consulting' => 'contact',
        'industries' => 'factory',
    ];

    private const PRODUCTS = [
        'kaarvia' => 'ai', 'prime' => 'finance', 'sarafbook' => 'finance', 'realist' => 'building', 'manufacturing' => 'factory',
        'transport' => 'transport', 'kasib' => 'shop', 'duebook' => 'renewals', 'mamilat' => 'mobile', 'solarx' => 'energy',
        'tenders' => 'tenders', 'zirak' => 'learning', 'kaarvia_security' => 'security',
    ];

    public static function forSlug(?string $slug): string
    {
        foreach (self::KEYWORDS as $keyword => $topic) {
            if (str_contains((string) $slug, $keyword)) {
                return $topic;
            }
        }

        return 'software';
    }

    public static function forProduct(string $key): string
    {
        return self::PRODUCTS[$key] ?? 'software';
    }

    /** Style values for a page header. */
    public static function header(?string $slug): string
    {
        return '--art: url('.self::file('header-'.self::forSlug($slug)).')';
    }

    /** Style values for the two margins of a section; the sides may show different topics. */
    public static function margins(string $left, ?string $right = null): string
    {
        return '--art-left: url('.self::file("strip-{$left}-1").'); --art-right: url('.self::file('strip-'.($right ?? $left).'-2').')';
    }

    /** Style values for the backdrop of a product's screens. */
    public static function backdrop(string $product): string
    {
        return '--art: url('.self::file('tile-'.self::forProduct($product)).')';
    }

    private static function file(string $name): string
    {
        return "/images/art/{$name}.svg?v=".self::VERSION;
    }
}
