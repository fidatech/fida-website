<?php

namespace Tests\Feature;

use App\Models\ContentPage;
use App\Support\LocalPageContent;
use App\Support\Showcase;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalLanguagePagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_dari_and_pashto_pages_are_written_in_dari_and_pashto(): void
    {
        $this->seed(DatabaseSeeder::class);
        $mixed = [];

        foreach (ContentPage::published()->get() as $page) {
            foreach (['fa', 'ps'] as $locale) {
                $texts = [];
                foreach (['title', 'eyebrow', 'summary', 'body', 'meta_title', 'meta_description'] as $field) {
                    $value = $page->getAttribute($field)[$locale] ?? '';
                    $this->assertNotSame('', trim((string) $value), "{$page->slug} has no {$locale} {$field}");
                    $texts[] = html_entity_decode(strip_tags((string) $value));
                }
                foreach ($page->faqs($locale) as $faq) {
                    $this->assertSame($locale, $faq['locale'], "{$page->slug}: a question is shown in English on the {$locale} page");
                    array_push($texts, $faq['question'], $faq['answer']);
                }

                // Lower-case English words; names, abbreviations and web addresses are fine.
                preg_match_all('/(?<![\w.\/])[a-z][a-z\-]{2,}(?![\w.\/])/', str_replace(['info@fida.af', 'fidatech'], '', implode(' ', $texts)), $words);
                if ($words[0] !== []) {
                    $mixed["{$page->slug} {$locale}"] = array_unique($words[0]);
                }
            }
        }

        $this->assertSame([], $mixed);
    }

    public function test_every_product_has_its_own_page_in_three_languages(): void
    {
        config(['website.appearance.default_template' => 'modern']);
        $this->seed(DatabaseSeeder::class);

        foreach (Showcase::all() as $key => $item) {
            $this->assertNotNull($item['page'], $key);
            foreach (['', '/fa', '/ps'] as $prefix) {
                $html = $this->get("{$prefix}/{$item['page']}")->assertOk()->assertSee('FAQPage', false)->assertSee('sc-product-screens', false)->getContent();
                $this->assertMatchesRegularExpression('/"@type":"(Software|Web|Mobile)Application"/', $html, $key);
            }
        }

        $this->get('/ps/sarafbook-sarafi-accounting-software')->assertSee('SarafBook یا PrimeSarafi؟');
        $this->get('/')->assertSee('"@type":"Brand"', false)->assertSee('fida-logo.png', false)->assertSee('GeoCoordinates', false);
    }

    public function test_the_sitemap_lists_each_language_with_screens_and_leaves_out_empty_pages(): void
    {
        $this->seed(DatabaseSeeder::class);

        $products = $this->get('/sitemaps/products.xml')->assertOk();
        foreach (['', '/fa', '/ps'] as $prefix) {
            $products->assertSee('<loc>'.url("{$prefix}/karkhana-manufacturing-erp").'</loc>', false);
        }
        $products->assertSee('<image:loc>'.asset('images/products/manufacturing/dashboard.webp').'</image:loc>', false);
        $this->assertNotFalse(simplexml_load_string($products->getContent()));

        $this->get('/sitemaps/pages.xml')->assertDontSee('/case-studies<', false);
        $this->get('/case-studies')->assertOk()->assertSee('noindex,follow', false);
    }

    public function test_the_glossary_leaves_tags_addresses_and_placeholders_alone(): void
    {
        $this->assertSame(
            'بررسی <a href="/stock-audit">تفتیش</a> و :count در audit.af و API',
            LocalPageContent::localizeTerms('بررسی <a href="/stock-audit">audit</a> و :count در audit.af و API', 'fa'),
        );
        $this->assertSame('د داوطلبي سند', LocalPageContent::localizeTerms('د tender سند', 'ps'));
        $this->assertSame('stock audit', LocalPageContent::localizeTerms('stock audit', 'fa'));
    }
}
