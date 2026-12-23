<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Support\ModernNav;
use App\Support\Showcase;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ModernTemplateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        config()->set('website.appearance.default_template', 'modern');
    }

    public function test_the_homepage_renders_the_five_pillars_catalog_and_academy(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('marketing.templates.modern.home')
            ->assertSee('site-template-modern', false)
            ->assertSee('Software, infrastructure and training for organizations in Afghanistan.')
            ->assertSeeInOrder(['data-hero-slides', 'class="mx-four"', 'class="mx-figures"', 'id="academy"', 'id="what-we-do"', 'data-belt'], false)
            ->assertSee('Everything your organization runs on')
            ->assertSee('Infrastructure and security')
            ->assertSee('Fida Academy')
            ->assertSee('Linux administration')
            ->assertSee('Prime Sarafi')
            ->assertSee('id="kaarvia"', false)
            ->assertSee('href="https://kaarvia.com"', false)
            ->assertSee('images/products/kasib/dashboard-720.webp', false)
            ->assertDontSee('Petromin ERP')
            ->assertDontSee('Purchase request #219')
            ->assertDontSee('Product illustration with sample data')
            ->assertSee('data-hero-slides', false)
            ->assertSee('href="'.url('/products').'#product-solarx" draggable="false"', false)
            ->assertSee('action="'.route('leads.store').'"', false)
            ->assertDontSee('SECURE CHANNEL / 256-BIT')
            ->assertDontSee('FIDA SYSTEM STATUS');
    }

    public function test_the_homepage_headline_is_shown_in_each_language(): void
    {
        foreach (['en' => '/', 'fa' => '/fa', 'ps' => '/ps'] as $locale => $path) {
            $this->get($path)->assertOk()->assertSeeInOrder([trans('modern.hero.eyebrow', [], $locale), trans('modern.hero.title', [], $locale), trans('modern.hero.four.support', [], $locale)]);
        }

        $this->get('/ps')
            ->assertOk()
            ->assertSee(trans('modern.bento.title', [], 'ps'));
    }

    public function test_the_menu_shows_short_labels_without_repeating_the_country(): void
    {
        $this->assertSame('ERP Systems', ModernNav::label('ERP Systems in Afghanistan'));
        $this->assertSame('سیستم‌های ERP', ModernNav::label('سیستم‌های ERP در افغانستان'));
        $this->assertSame('Cloud & Server Infrastructure', ModernNav::label('Cloud & Server Infrastructure'));

        $this->get('/')
            ->assertOk()
            ->assertSee('<strong>ERP Systems</strong>', false);

        $this->assertSame('ERP سیسټمونه', ModernNav::label('په افغانستان کې ERP سیسټمونه'));
        $this->assertSame('روغتون', ModernNav::industryShortName('په افغانستان کې د روغتون مدیریت سیسټم'));
        $this->assertSame('معادن و صنایع استخراجی', ModernNav::industryShortName('نرم‌افزار معادن و صنایع استخراجی در افغانستان'));
    }

    public function test_infrastructure_solutions_are_separated_from_software_in_the_menu(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $infrastructureMenu = str($html)->after('<summary>'.__('modern.nav.infrastructure').'</summary>')->before('</details>');

        $this->assertStringContainsString('/cybersecurity-solutions-afghanistan', (string) $infrastructureMenu);
        $this->assertStringNotContainsString('/erp-systems-afghanistan', (string) $infrastructureMenu);
    }

    public function test_a_training_request_can_be_submitted_from_the_contact_form(): void
    {
        Mail::fake();

        $this->post('/contact/lead', [
            'name' => 'Training Coordinator',
            'email' => 'training@example.org',
            'project_type' => 'training',
            'message' => 'We need Linux administration training for six IT staff.',
            'locale' => 'en',
            'source_url' => url('/'),
            'interest_slug' => 'academy-linux',
        ])->assertRedirect();

        $lead = Lead::query()->firstOrFail();
        $this->assertSame('training', $lead->project_type);
        $this->assertSame('academy-linux', $lead->interest_slug);
    }

    public function test_inner_pages_use_the_new_design_and_keep_their_content(): void
    {
        $this->get('/prime-sarafi-software')
            ->assertOk()
            ->assertSee('class="mx-page-hero"', false)
            ->assertSee('class="mx-profile"', false)
            ->assertSee('id="frequently-asked-questions"', false)
            ->assertSee('Prime Sarafi')
            ->assertDontSee('product-profile-orbit', false);

        $this->get('/erp-systems-afghanistan')->assertOk()->assertSee('class="mx-prose"', false);
        $this->get('/solutions')->assertOk()->assertSee('class="mx-card"', false);
        $this->get('/how-to-choose-erp-system-afghanistan')->assertOk()->assertSee('class="mx-article-meta"', false);
        $this->get('/contact')->assertOk()->assertSee('action="'.route('leads.store').'"', false)->assertSee('mx-form', false);
        $this->get('/request-for-quotation')->assertOk()->assertSee('action="'.route('rfq.store').'"', false)->assertSee('name="capabilities[]"', false);
        $this->get('/search?q=erp')->assertOk()->assertSee('class="mx-search"', false);
        $this->get('/fa/prime-sarafi-software')->assertOk()->assertSee('dir="rtl"', false)->assertSee('class="mx-profile"', false);
    }

    public function test_tenders_and_zirak_have_search_pages_and_the_upcoming_product_is_marked(): void
    {
        foreach ([
            'tenders-af-afghanistan-tenders' => ['https://tenders.af', 'BusinessApplication', 'What is Tenders.af?'],
            'zirak-ai-courses-dari-pashto' => ['https://zirak.af', 'EducationalApplication', 'What is Zirak?'],
        ] as $slug => [$site, $category, $question]) {
            foreach (['', '/fa', '/ps'] as $prefix) {
                $this->get("{$prefix}/{$slug}")->assertOk()->assertSee('"sameAs":"'.$site.'"', false)->assertSee('FAQPage', false)->assertSee($category, false);
            }
            $this->get("/{$slug}")->assertSee($question)->assertSee('"@type":"Offer"', false)->assertSee('hreflang="ps-AF"', false);
            $this->get('/llms.txt')->assertSee($site.'.')->assertSee("/{$slug}");
            $this->get('/sitemaps/products.xml')->assertSee("/{$slug}");
            $this->get('/products')->assertSee("/{$slug}", false)->assertSee('"@type":"ItemList"', false);
        }

        $this->get('/')->assertSee('id="upcoming"', false)->assertSee('In development, not on sale yet');
        // the contact form accepts only lower-case words joined by hyphens
        preg_match_all('/interest=([^&#"]+)/', $this->get('/')->getContent(), $interests);
        $this->assertContains('kaarvia-security', $interests[1]);
        $this->assertContains('ai-video', $interests[1]);
        foreach ($interests[1] as $interest) {
            $this->assertMatchesRegularExpression('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $interest);
        }
        $this->get('/')->assertSee('id="planned"', false)->assertSee('Development has not started yet')->assertSee('<bdi dir="ltr">'.Showcase::count().'</bdi>', false)->assertDontSee('40+');
        $this->get('/llms.txt')->assertSee('Kaarvia Security Enterprise: In development, not on sale yet.');
    }

    public function test_kasib_is_listed_and_has_localized_product_pages(): void
    {
        foreach ([
            '' => 'Kasib — Accounting & Inventory Software',
            '/fa' => 'کاسب — نرم‌افزار حسابداری و مدیریت موجودی',
            '/ps' => 'کاسب — د حسابدارۍ او موجودۍ سافټویر',
        ] as $prefix => $title) {
            $path = $prefix.'/kasib-accounting-software';

            $this->get($prefix ?: '/')
                ->assertOk()
                ->assertSee($path, false);

            $this->get($prefix.'/products')
                ->assertOk()
                ->assertSee('id="product-kasib"', false)
                ->assertSee($path, false);

            $this->get($path)
                ->assertOk()
                ->assertSee($title)
                ->assertSee('SoftwareApplication')
                ->assertSee('frequently-asked-questions')
                ->assertSee('interest=kasib-accounting-software')
                ->assertSee('hreflang="fa-AF"', false)
                ->assertSee('hreflang="ps-AF"', false);
        }

        $this->get('/sitemaps/products.xml')
            ->assertOk()
            ->assertSee('/kasib-accounting-software')
            ->assertSee('/fa/kasib-accounting-software')
            ->assertSee('/ps/kasib-accounting-software');
    }

    public function test_the_live_template_keeps_its_original_inner_pages(): void
    {
        config()->set('website.appearance.default_template', 'technology');

        $this->get('/prime-sarafi-software')
            ->assertOk()
            ->assertSee('product-profile-section', false)
            ->assertDontSee('class="mx-page-hero"', false);
    }

    public function test_the_mega_menu_shows_descriptions_icons_and_marks_the_current_page(): void
    {
        $html = $this->get('/data-center-it-infrastructure-afghanistan')->assertOk()->getContent();

        $this->assertStringContainsString('class="mx-mega-intro"', $html);
        $this->assertStringContainsString('Connected finance, operations and decisions', $html);
        $this->assertStringContainsString('Server rooms, racks, power and cooling', $html);
        $this->assertStringNotContainsString('<span class="mx-item-desc">Enterprise capability for institutional delivery</span>', $html);
        $this->assertMatchesRegularExpression('/<a class="mx-item mx-item-rich" href="[^"]*data-center-it-infrastructure-afghanistan"\s+aria-current="page"/', $html);
        $this->assertStringContainsString('class="mx-ico"', $html);

        $this->get('/fa')
            ->assertOk()
            ->assertSee('اتاق سرور، رک، برق و سردسازی')
            ->assertSee(Showcase::count().' سیستم ساخت تیم ما')
            ->assertDontSee('Server rooms, racks, power and cooling');
    }
}
