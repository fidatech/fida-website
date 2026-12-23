<?php

namespace Tests\Feature;

use App\Http\Middleware\AddSecurityHeaders;
use App\Http\Middleware\EnforceCanonicalHost;
use App\Models\ArticleAuthor;
use App\Models\ArticleCategory;
use App\Models\ContentPage;
use App\Models\Lead;
use App\Support\DiscoveryPublisher;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\EnterpriseAuthoritySeeder;
use Database\Seeders\EnterpriseCoreSeeder;
use Database\Seeders\EnterpriseErpAuthoritySeeder;
use Database\Seeders\EnterpriseInsightsSeeder;
use Database\Seeders\EnterpriseSolutionLibrarySeeder;
use Database\Seeders\EnterpriseTrustSeeder;
use Database\Seeders\ConstructionRealEstateIndustrySeeder;
use Database\Seeders\EducationLaboratorySolutionSeeder;
use Database\Seeders\ManufacturingHealthcareIndustrySeeder;
use Database\Seeders\FinanceLogisticsIndustrySeeder;
use Database\Seeders\OperationsRelationshipSolutionSeeder;
use Database\Seeders\PriorityIndustrySeeder;
use Database\Seeders\ProgrammeAccountabilitySolutionSeeder;
use Database\Seeders\RegulatedCommerceIndustrySeeder;
use Database\Seeders\ResourceInfrastructureIndustrySeeder;
use Database\Seeders\TradeTelecommunicationsIndustrySeeder;
use Database\Seeders\WebsiteSeeder;
use App\Mail\NewLeadNotificationMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MarketingWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config()->set('website.indexable', true);
    }

    public function test_homepage_establishes_enterprise_positioning_and_truthful_history(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr"', false)
            ->assertSee('Software Company in Afghanistan | ERP Systems | Fida Technologies', false)
            ->assertSee('Enterprise technology, software &amp;', false)
            ->assertSee('Technology experience since 2014.')
            ->assertSee('Fida operations began in 2022')
            ->assertSee('formally licensed in 2024')
            ->assertDontSee('2027 READY')
            ->assertDontSee('70+')
            ->assertSee('<span class="legacy-anchor" id="services" aria-hidden="true"></span>', false)
            ->assertSee('<span class="legacy-anchor" id="projects" aria-hidden="true"></span>', false)
            ->assertSee('Custom ERP &amp; Enterprise Software', false)
            ->assertSee('Data Center &amp; IT Infrastructure', false)
            ->assertSee('Submit formal RFQ');
    }

    public function test_homepage_exposes_google_search_console_verification(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(
                '<meta name="google-site-verification" content="F0cT_VdKUh1-o_nsWRSipQk1U5vbYY2-BTF5vBBeRTk">',
                false,
            );
    }

    public function test_homepage_exposes_bing_webmaster_verification(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(
                '<meta name="msvalidate.01" content="2A05B340FC940798859EA867B14DACD9">',
                false,
            );
    }

    public function test_public_layout_has_floating_whatsapp_contact(): void
    {
        config()->set('website.whatsapp', '93784006200');

        $response = $this->get('/')
            ->assertOk()
            ->assertSee('class="floating-whatsapp"', false)
            ->assertSee('aria-label="Chat with Fida Technologies on WhatsApp"', false)
            ->assertSee('data-track-label="floating_whatsapp"', false);

        $response->assertSee('https://wa.me/93784006200?text=', false);
        $response->assertSee(rawurlencode('Hello, I came from the Fida Technologies website.'), false);
    }

    public function test_footer_shows_clickable_google_map_for_office_location(): void
    {
        config()->set('website.map_embed_url', 'https://www.google.com/maps?q=34.5143264,69.1840542&z=17&output=embed');

        $this->get('/')
            ->assertOk()
            ->assertSee('class="footer-map"', false)
            ->assertSee('src="https://www.google.com/maps?q=34.5143264,69.1840542&amp;z=17&amp;output=embed"', false)
            ->assertSee('href="https://www.google.com/maps/search/?api=1&amp;query=34.5143264%2C69.1840542"', false)
            ->assertSee('Open Fida Technologies in Google Maps')
            ->assertDontSee('LOCAL / GLOBAL')
            ->assertDontSee('34.5143° N', false)
            ->assertDontSee('69.1841° E', false);
    }

    public function test_footer_uses_clean_copyright_only(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertDontSee('LOCAL / GLOBAL')
            ->assertDontSee('LARAVEL · SECURE · MULTILINGUAL')
            ->assertSee('class="footer-copyright"', false)
            ->assertSee('© '.now()->year.' Fida Technologies. All rights reserved.');

        $stylesheet = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('.footer-copyright { color: var(--lime); }', $stylesheet);
    }

    public function test_public_layout_has_accessible_back_to_top_control(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('class="back-to-top"', false)
            ->assertSee('data-back-to-top', false)
            ->assertSee('aria-label="Back to top"', false);

        $this->get('/fa')
            ->assertOk()
            ->assertSee('aria-label="بازگشت به بالا"', false);

        $script = file_get_contents(resource_path('js/app.js'));
        $stylesheet = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString("window.scrollTo({", $script);
        $this->assertStringContainsString("window.scrollY > 520", $script);
        $this->assertStringContainsString(".back-to-top.is-visible", $stylesheet);
    }

    public function test_default_locale_prefix_redirects_directly_to_the_canonical_english_url(): void
    {
        config()->set('website.url', 'https://fida.af');

        $this->get('/en')
            ->assertStatus(301)
            ->assertRedirect('https://fida.af/');

        $this->get('/en/erp-systems-afghanistan?utm_source=legacy')
            ->assertStatus(301)
            ->assertRedirect('https://fida.af/erp-systems-afghanistan?utm_source=legacy');
    }

    public function test_public_responses_include_baseline_security_headers(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_secure_production_responses_include_strict_transport_security(): void
    {
        config()->set('app.env', 'production');
        $request = Request::create('https://fida.af/', 'GET');

        $response = app(AddSecurityHeaders::class)->handle(
            $request,
            fn () => response('ok'),
        );

        $this->assertSame('max-age=31536000', $response->headers->get('Strict-Transport-Security'));
    }

    public function test_localized_homepage_uses_rtl_markup(): void
    {
        $this->get('/fa')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('ERP، نرم‌افزار تجارتی و زیربنای IT')
            ->assertSee('تجربه تکنالوژی از ۲۰۱۴');
    }

    public function test_seeded_erp_landing_page_is_indexable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $canonical = url('/erp-systems-afghanistan');

        $this->get('/erp-systems-afghanistan')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.$canonical.'">', false)
            ->assertSee('<h1>ERP Systems in Afghanistan</h1>', false)
            ->assertSee('ERP connects the operation, not only the software')
            ->assertSee('A controlled ERP implementation methodology')
            ->assertSee('ERP quotations are scope-based')
            ->assertSee('What is an ERP system?')
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"name":"ERP systems in Afghanistan"', false)
            ->assertSee('BreadcrumbList');
    }

    public function test_localized_service_page_keeps_answer_content_available(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/fa/erp-systems-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('پرسش‌های متداول')
            ->assertSee('سیستم ERP چیست؟')
            ->assertSee('روش کنترول‌شده تطبیق ERP');
    }

    public function test_erp_authority_seeder_preserves_cms_edited_content(): void
    {
        $this->seed(WebsiteSeeder::class);

        $page = ContentPage::query()->where('slug', 'erp-systems-afghanistan')->firstOrFail();
        $editedBody = $page->body;
        $editedBody['en'] = '<h2>Approved editorial version</h2><p>Keep this CMS-managed content.</p>';
        $page->update(['body' => $editedBody]);

        $this->seed(EnterpriseErpAuthoritySeeder::class);

        $this->assertSame(
            '<h2>Approved editorial version</h2><p>Keep this CMS-managed content.</p>',
            $page->fresh()->translation('body', 'en'),
        );
    }

    public function test_priority_government_and_ngo_industries_are_distinct_localized_authority_pages(): void
    {
        $this->seed(WebsiteSeeder::class);
        $this->seed(EnterpriseCoreSeeder::class);

        $government = ContentPage::query()->where('slug', 'government-public-sector-software-afghanistan')->firstOrFail();
        $ngo = ContentPage::query()->where('slug', 'ngo-ingo-software-afghanistan')->firstOrFail();

        $this->assertSame('industry', $government->type);
        $this->assertSame('government software Afghanistan', $government->primaryQuery('en'));
        $this->assertSame('NGO software Afghanistan', $ngo->primaryQuery('en'));
        $this->assertTrue($government->sitemap_included);
        $this->assertTrue($ngo->sitemap_included);

        $this->get('/government-public-sector-software-afghanistan')
            ->assertOk()
            ->assertSee('Public-sector software begins with the institutional mandate')
            ->assertSee('Data governance and interoperability')
            ->assertSee('Requirements and procurement readiness')
            ->assertSee('Invite Fida to a government technology procurement')
            ->assertSee('Can Fida respond to an RFP or terms of reference?')
            ->assertSee('href="'.url('/mis-development-afghanistan').'"', false)
            ->assertSee('"name":"government software Afghanistan"', false);

        $this->get('/ngo-ingo-software-afghanistan')
            ->assertOk()
            ->assertSee('NGO systems must connect programme delivery and organizational control')
            ->assertSee('Fund accounting, budgets and financial control')
            ->assertSee('Monitoring, evaluation, accountability and learning')
            ->assertSee('Beneficiary and case information requires additional care')
            ->assertSee('Does Fida provide a standard NGO software price?')
            ->assertSee('href="'.url('/erp-systems-afghanistan').'"', false)
            ->assertSee('"name":"NGO software Afghanistan"', false);

        $this->get('/fa/government-public-sector-software-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('حاکمیت معلومات و یکپارچه‌سازی');

        $this->get('/ps/ngo-ingo-software-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="ps" dir="rtl"', false)
            ->assertSee('څار، ارزونه، حساب ورکونه او زده‌کړه');

        $this->get('/sitemaps/industries.xml')
            ->assertOk()
            ->assertSee('government-public-sector-software-afghanistan')
            ->assertSee('ngo-ingo-software-afghanistan');
    }

    public function test_priority_industry_seeder_preserves_existing_cms_content(): void
    {
        $page = ContentPage::query()->create([
            'type' => 'industry',
            'slug' => 'government-public-sector-software-afghanistan',
            'title' => ['en' => 'Approved Government Page'],
            'body' => ['en' => '<h2>Verified institutional content</h2>'],
            'status' => 'published',
        ]);

        $this->seed(PriorityIndustrySeeder::class);

        $page->refresh();

        $this->assertSame('Approved Government Page', $page->translation('title', 'en'));
        $this->assertSame('<h2>Verified institutional content</h2>', $page->translation('body', 'en'));
        $this->assertNull($page->primary_query);
    }

    public function test_construction_and_real_estate_are_distinct_localized_industry_authority_pages(): void
    {
        $this->seed(WebsiteSeeder::class);

        $construction = ContentPage::query()->where('slug', 'construction-erp-software-afghanistan')->firstOrFail();
        $realEstate = ContentPage::query()->where('slug', 'real-estate-erp-software-afghanistan')->firstOrFail();
        $combined = ContentPage::query()->where('slug', 'real-estate-construction-software-afghanistan')->firstOrFail();

        $this->assertSame('construction ERP Afghanistan', $construction->primaryQuery('en'));
        $this->assertSame('real estate ERP Afghanistan', $realEstate->primaryQuery('en'));
        $this->assertSame('Real Estate & Construction Software in Afghanistan', $combined->translation('title', 'en'));
        $this->assertCount(6, $construction->faqs('en'));
        $this->assertCount(6, $realEstate->faqs('en'));
        $this->assertSame('Project costing', $construction->industryProfile('en')['capabilities'][0]);
        $this->assertSame('Unit inventory', $realEstate->industryProfile('en')['capabilities'][0]);

        $this->get('/construction-erp-software-afghanistan')
            ->assertOk()
            ->assertSee('industry-profile-section', false)
            ->assertSee('Construction ERP connects the site to the financial record')
            ->assertSee('Procurement from material request to payment')
            ->assertSee('Subcontractors, progress and change control')
            ->assertSee('How is construction ERP priced?')
            ->assertSee('href="'.url('/erp-systems-afghanistan').'"', false)
            ->assertSee('"name":"construction ERP Afghanistan"', false);

        $this->get('/real-estate-erp-software-afghanistan')
            ->assertOk()
            ->assertSee('industry-profile-section', false)
            ->assertSee('Real estate ERP follows the property and customer lifecycle')
            ->assertSee('Payment schedules, collections and customer statements')
            ->assertSee('Handover and property management are distinct workflows')
            ->assertSee('How is a Realist ERP implementation priced?')
            ->assertSee('href="'.url('/realist-real-estate-erp').'"', false)
            ->assertSee('"name":"real estate ERP Afghanistan"', false);

        $this->get('/fa/construction-erp-software-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('ERP ساختمانی ساحه را به ثبت مالی وصل می‌کند')
            ->assertSee('پروژه، ساحه، تدارکات، مواد، قراردادیان فرعی، تجهیزات و اسناد.');

        $this->get('/ps/real-estate-erp-software-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="ps" dir="rtl"', false)
            ->assertSee('د املاکو ERP د ملکیت او مشتری بشپړ ژوندڅرخ تعقیبوي')
            ->assertSee('د واحدونو موجودي');

        $this->get('/sitemaps/industries.xml')
            ->assertOk()
            ->assertSee('construction-erp-software-afghanistan')
            ->assertSee('real-estate-erp-software-afghanistan')
            ->assertSee('real-estate-construction-software-afghanistan');
    }

    public function test_construction_and_real_estate_seeder_preserves_existing_cms_content(): void
    {
        $page = ContentPage::query()->create([
            'type' => 'industry',
            'slug' => 'construction-erp-software-afghanistan',
            'title' => ['en' => 'Approved Construction Page'],
            'body' => ['en' => '<h2>Verified construction content</h2>'],
            'status' => 'published',
        ]);

        $this->seed(ConstructionRealEstateIndustrySeeder::class);

        $page->refresh();

        $this->assertSame('Approved Construction Page', $page->translation('title', 'en'));
        $this->assertSame('<h2>Verified construction content</h2>', $page->translation('body', 'en'));
        $this->assertNull($page->primary_query);
        $this->assertDatabaseHas('content_pages', ['slug' => 'real-estate-erp-software-afghanistan']);
    }

    public function test_manufacturing_and_healthcare_are_distinct_localized_industry_authority_pages(): void
    {
        $this->seed(WebsiteSeeder::class);

        $manufacturing = ContentPage::query()->where('slug', 'manufacturing-erp-software-afghanistan')->firstOrFail();
        $healthcare = ContentPage::query()->where('slug', 'hospital-management-system-afghanistan')->firstOrFail();

        $this->assertSame('manufacturing ERP Afghanistan', $manufacturing->primaryQuery('en'));
        $this->assertSame('hospital management system Afghanistan', $healthcare->primaryQuery('en'));
        $this->assertCount(6, $manufacturing->faqs('en'));
        $this->assertCount(6, $healthcare->faqs('en'));
        $this->assertSame('Production planning', $manufacturing->industryProfile('en')['capabilities'][0]);
        $this->assertSame('Patient registry', $healthcare->industryProfile('en')['capabilities'][0]);

        $this->get('/manufacturing-erp-software-afghanistan')
            ->assertOk()
            ->assertSee('industry-profile-section', false)
            ->assertSee('Manufacturing ERP connects planning, the factory floor and finance')
            ->assertSee('Product engineering, BOM, formulas and routes')
            ->assertSee('Quality control and traceability')
            ->assertSee('How is manufacturing ERP priced?')
            ->assertSee('href="'.url('/erp-systems-afghanistan').'"', false)
            ->assertSee('"name":"manufacturing ERP Afghanistan"', false);

        $this->get('/hospital-management-system-afghanistan')
            ->assertOk()
            ->assertSee('industry-profile-section', false)
            ->assertSee('A hospital system must support care and institutional accountability')
            ->assertSee('Privacy, security and patient safety')
            ->assertSee('Interoperability and data governance')
            ->assertSee('How is a hospital system priced?')
            ->assertSee('href="'.url('/pharmacy-pharmaceutical-software-afghanistan').'"', false)
            ->assertSee('"name":"hospital management system Afghanistan"', false);

        $this->get('/fa/manufacturing-erp-software-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('ERP تولیدی پلان، خط تولید و امور مالی را وصل می‌کند')
            ->assertSee('پلان تولید');

        $this->get('/ps/hospital-management-system-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="ps" dir="rtl"', false)
            ->assertSee('د روغتون سیسټم باید د پاملرنې او اداري حساب ورکونې ملاتړ وکړي')
            ->assertSee('د ناروغ ثبت');

        $this->get('/sitemaps/industries.xml')
            ->assertOk()
            ->assertSee('manufacturing-erp-software-afghanistan')
            ->assertSee('hospital-management-system-afghanistan');
    }

    public function test_manufacturing_and_healthcare_seeder_preserves_existing_cms_content(): void
    {
        $page = ContentPage::query()->create([
            'type' => 'industry', 'slug' => 'manufacturing-erp-software-afghanistan',
            'title' => ['en' => 'Approved Manufacturing Page'],
            'body' => ['en' => '<h2>Verified manufacturing content</h2>'], 'status' => 'published',
        ]);

        $this->seed(ManufacturingHealthcareIndustrySeeder::class);

        $this->assertSame('Approved Manufacturing Page', $page->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Verified manufacturing content</h2>', $page->fresh()->translation('body', 'en'));
        $this->assertDatabaseHas('content_pages', ['slug' => 'hospital-management-system-afghanistan']);
    }

    public function test_finance_and_logistics_are_distinct_localized_industry_authority_pages(): void
    {
        $this->seed(WebsiteSeeder::class);

        $finance = ContentPage::query()->where('slug', 'financial-management-software-afghanistan')->firstOrFail();
        $logistics = ContentPage::query()->where('slug', 'transport-logistics-software-afghanistan')->firstOrFail();

        $this->assertSame('financial management software Afghanistan', $finance->primaryQuery('en'));
        $this->assertSame('logistics software Afghanistan', $logistics->primaryQuery('en'));
        $this->assertCount(6, $finance->faqs('en'));
        $this->assertCount(6, $logistics->faqs('en'));
        $this->assertSame('Financial accounting', $finance->industryProfile('en')['capabilities'][0]);
        $this->assertSame('Shipment tracking', $logistics->industryProfile('en')['capabilities'][0]);

        $this->get('/financial-management-software-afghanistan')
            ->assertOk()->assertSee('industry-profile-section', false)
            ->assertSee('Financial software must make responsibility visible')
            ->assertSee('Roles, maker-checker control and auditability')
            ->assertSee('Is financial management software the same as core banking?')
            ->assertSee('href="'.url('/accounting-software-afghanistan').'"', false)
            ->assertSee('"name":"financial management software Afghanistan"', false);

        $this->get('/transport-logistics-software-afghanistan')
            ->assertOk()->assertSee('industry-profile-section', false)
            ->assertSee('Logistics software connects every handover to cost and service')
            ->assertSee('Freight costing, billing and settlement')
            ->assertSee('Can customers track shipments?')
            ->assertSee('href="'.url('/erp-systems-afghanistan').'"', false)
            ->assertSee('"name":"logistics software Afghanistan"', false);

        $this->get('/fa/financial-management-software-afghanistan')
            ->assertOk()->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('نرم‌افزار مالی باید مسئولیت را روشن سازد')->assertSee('حسابداری مالی');

        $this->get('/ps/transport-logistics-software-afghanistan')
            ->assertOk()->assertSee('<html lang="ps" dir="rtl"', false)
            ->assertSee('لوژستیک سافټویر هر سپارل له لګښت او خدمت سره نښلوي')->assertSee('د بار تعقیب');

        $this->get('/sitemaps/industries.xml')->assertOk()
            ->assertSee('financial-management-software-afghanistan')
            ->assertSee('transport-logistics-software-afghanistan');
    }

    public function test_finance_logistics_release_seeder_preserves_cms_edits(): void
    {
        $logistics = ContentPage::query()->create([
            'type' => 'industry', 'slug' => 'transport-logistics-software-afghanistan',
            'title' => ['en' => 'Approved Logistics Page'],
            'body' => ['en' => '<h2>Verified logistics editorial content</h2>'], 'status' => 'published',
        ]);

        $this->seed(FinanceLogisticsIndustrySeeder::class);

        $this->assertSame('Approved Logistics Page', $logistics->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Verified logistics editorial content</h2>', $logistics->fresh()->translation('body', 'en'));
        $this->assertDatabaseHas('content_pages', ['slug' => 'financial-management-software-afghanistan']);
    }

    public function test_enterprise_procurement_and_security_pages_are_localized_actionable_and_discoverable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $procurement = ContentPage::query()->where('slug', 'software-procurement-tender-support-afghanistan')->firstOrFail();
        $security = ContentPage::query()->where('slug', 'software-security-hosting-afghanistan')->firstOrFail();

        $this->assertSame('service', $procurement->type);
        $this->assertSame('software tender company Afghanistan', $procurement->primaryQuery('en'));
        $this->assertCount(6, $procurement->faqs('en'));
        $this->assertSame('tender', $procurement->callToAction('en')['primary_intent']);
        $this->assertSame('company-profile', $procurement->callToAction('en')['secondary_intent']);
        $this->assertSame('software security hosting Afghanistan', $security->primaryQuery('en'));
        $this->assertCount(6, $security->faqs('en'));

        $this->get('/software-procurement-tender-support-afghanistan')
            ->assertOk()
            ->assertSee('Procurement readiness starts before the proposal is written')
            ->assertSee('A verified company and bid pack')
            ->assertSee('Requirements traceability and the technical offer')
            ->assertSee('Invite Fida to Tender')
            ->assertSee('Request Company Profile')
            ->assertSee('request=tender', false)
            ->assertSee('request=company-profile', false)
            ->assertSee('Can Fida respond to an RFP or software tender?')
            ->assertSee('"name":"software tender company Afghanistan"', false)
            ->assertSee('"@type":"Service"', false);

        $this->get('/contact?request=tender&interest=software-procurement-tender-support-afghanistan')
            ->assertOk()
            ->assertSee('<option value="tender" selected>Tender or RFP invitation</option>', false)
            ->assertSee('name="interest_slug" value="software-procurement-tender-support-afghanistan"', false);

        $this->get('/fa/software-procurement-tender-support-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('آمادگی تدارکاتی پیش از نوشتن پیشنهاد آغاز می‌شود')
            ->assertSee('دعوت فدا به داوطلبی');

        $this->get('/ps/software-security-hosting-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="ps" dir="rtl"', false)
            ->assertSee('امنیت د مسؤلیتونو سیسټم دی')
            ->assertSee('بیک‌اپ، رغونه او دوام');

        $this->get('/software-security-hosting-afghanistan')
            ->assertOk()
            ->assertSee('Security is a system of responsibilities, not a badge')
            ->assertSee('Cloud, private hosting and on-premise options')
            ->assertSee('Does Fida guarantee that software has no vulnerabilities?')
            ->assertSee('href="'.url('/software-training-support-afghanistan').'"', false);

        $this->get('/sitemaps/services.xml')
            ->assertOk()
            ->assertSee('software-procurement-tender-support-afghanistan')
            ->assertSee('software-security-hosting-afghanistan');
    }

    public function test_enterprise_trust_release_upgrades_known_starter_pages(): void
    {
        $this->seed(WebsiteSeeder::class);

        $implementation = ContentPage::query()->where('slug', 'erp-implementation-services-afghanistan')->firstOrFail();
        $support = ContentPage::query()->where('slug', 'software-training-support-afghanistan')->firstOrFail();

        $this->assertCount(6, $implementation->faqs('en'));
        $this->assertCount(6, $support->faqs('en'));
        $this->assertStringContainsString('Governance, scope and decision owners', $implementation->translation('body', 'en'));
        $this->assertStringContainsString('Response, restoration and resolution', $support->translation('body', 'en'));

        $this->get('/erp-implementation-services-afghanistan')
            ->assertOk()
            ->assertSee('Implementation turns approved requirements into daily operations')
            ->assertSee('Quality assurance and defect control')
            ->assertSee('Who performs UAT?');

        $this->get('/fa/software-training-support-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('پاسخ، بازیابی خدمت و حل');
    }

    public function test_enterprise_trust_release_preserves_admin_edited_pages(): void
    {
        $implementation = ContentPage::query()->create([
            'type' => 'service', 'slug' => 'erp-implementation-services-afghanistan',
            'title' => ['en' => 'Approved Implementation Page'],
            'body' => ['en' => '<h2>Verified implementation editorial content</h2>'], 'status' => 'published',
        ]);
        $support = ContentPage::query()->create([
            'type' => 'service', 'slug' => 'software-training-support-afghanistan',
            'title' => ['en' => 'Approved Support Page'],
            'body' => ['en' => '<h2>Verified support editorial content</h2>'], 'status' => 'published',
        ]);

        $this->seed(EnterpriseTrustSeeder::class);

        $this->assertSame('Approved Implementation Page', $implementation->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Verified implementation editorial content</h2>', $implementation->fresh()->translation('body', 'en'));
        $this->assertSame('Approved Support Page', $support->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Verified support editorial content</h2>', $support->fresh()->translation('body', 'en'));
        $this->assertDatabaseHas('content_pages', ['slug' => 'software-procurement-tender-support-afghanistan']);
        $this->assertDatabaseHas('content_pages', ['slug' => 'software-security-hosting-afghanistan']);
    }

    public function test_service_detail_uses_cms_profile_and_contextual_conversion_path(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/erp-implementation-services-afghanistan')
            ->assertOk()
            ->assertSee('service-profile-section', false)
            ->assertSee('Confirmed workflow and written scope')
            ->assertSee('Documented handover and agreed support boundaries')
            ->assertSee('?interest=erp-implementation-services-afghanistan#contact', false);

        $this->get('/fa/erp-implementation-services-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('روند تأییدشده و محدوده کتبی');
    }

    public function test_insight_categories_have_localized_archives_schema_and_sitemap_entries(): void
    {
        $this->seed(WebsiteSeeder::class);
        $category = ArticleCategory::query()->where('slug', 'business-software-planning')->firstOrFail();

        $this->get('/articles/category/'.$category->slug)
            ->assertOk()
            ->assertSee('Business Software Planning')
            ->assertSee('How to Choose an ERP System in Afghanistan')
            ->assertSee('"@type":"CollectionPage"', false)
            ->assertSee('"@type":"ItemList"', false);

        $this->get('/fa/articles/category/'.$category->slug)
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('پلان‌گذاری نرم‌افزار تجارتی');

        $this->get('/sitemaps/insights.xml')
            ->assertOk()
            ->assertSee('/articles/category/business-software-planning')
            ->assertSee('/fa/articles/category/business-software-planning');
    }

    public function test_managed_author_drives_the_byline_archive_and_article_schema(): void
    {
        $this->seed(WebsiteSeeder::class);
        $author = ArticleAuthor::query()->create([
            'slug' => 'verified-editor',
            'name' => 'Verified Editor',
            'role' => ['en' => 'Software editor', 'fa' => 'ویرایشگر نرم‌افزار'],
            'bio' => ['en' => 'A verified editorial profile used for this test.'],
            'active' => true,
        ]);
        $article = ContentPage::query()->where('slug', 'how-to-choose-erp-system-afghanistan')->firstOrFail();
        $article->update(['article_author_id' => $author->id]);

        $this->get('/'.$article->slug)
            ->assertOk()
            ->assertSee('Verified Editor')
            ->assertSee('/articles/author/verified-editor', false)
            ->assertSee('"name":"Verified Editor"', false)
            ->assertSee('"articleSection":"Business Software Planning"', false);

        $this->get('/articles/author/verified-editor')
            ->assertOk()
            ->assertSee('Articles by Verified Editor')
            ->assertSee($article->translation('title', 'en'));
    }

    public function test_preferred_internal_links_and_lead_interest_are_preserved(): void
    {
        $this->seed(WebsiteSeeder::class);

        $response = $this->get('/how-to-choose-erp-system-afghanistan');

        $response->assertOk();
        $this->assertSame([
            'erp-implementation-services-afghanistan',
            'erp-systems-afghanistan',
            'products',
        ], $response->viewData('relatedPages')->pluck('slug')->all());

        $this->post('/contact/lead', [
            'name' => 'Ahmad Example',
            'email' => 'ahmad@example.com',
            'project_type' => 'erp',
            'message' => 'We need to review the ERP implementation workflow in detail.',
            'locale' => 'en',
            'source_url' => url('/how-to-choose-erp-system-afghanistan'),
            'interest_slug' => 'erp-implementation-services-afghanistan',
        ])->assertRedirect();

        $this->assertSame('erp-implementation-services-afghanistan', Lead::query()->firstOrFail()->interest_slug);
    }

    public function test_products_hub_and_menus_show_the_broader_portfolio(): void
    {
        $this->seed(WebsiteSeeder::class);
        // The live site runs the modern template, which shows the product screens.
        config()->set('website.appearance.default_template', 'modern');

        $this->get('/products')
            ->assertOk()
            ->assertSee('Explore Fida software products and the wider portfolio')
            ->assertSee('id="kaarvia"', false)
            ->assertSee('images/products/kaarvia/console.webp', false)
            ->assertSee('id="product-sarafbook"', false)
            ->assertSee('href="https://getduebook.com"', false)
            ->assertSee('images/products/transport/containers.webp', false)
            ->assertSee('id="product-mamilat"', false)
            ->assertSee('href="https://apps.apple.com/ye/app/mamilat/id6827678113"', false)
            ->assertSee('images/products/mamilat/overview.webp', false)
            ->assertSee('id="product-solarx"', false)
            ->assertDontSee('Sadeq')
            ->assertSee('<li id="system-contentos">', false)
            ->assertSee('Darmal — Pharmacy &amp; Pharmaceutical ERP', false)
            ->assertSee('Ograyi — Account Manager (Mobile App)')
            ->assertDontSee('Petromin ERP')
            ->assertDontSee('YuanRemit')
            ->assertDontSee('Chilgoza')
            ->assertDontSee('<li id="system-real-estate-company-website-platform">', false)
            ->assertDontSee('<li id="system-technology-company-website-platform">', false);

        $this->get('/fa/products')
            ->assertOk()
            ->assertSee('سیستم‌های تخصصی صنایع')
            ->assertSee('<li id="system-salt-mining-erp">', false);

        $this->get('/ps/products')
            ->assertOk()
            ->assertSee('سکتوري سیسټمونه')
            ->assertSee('<li id="system-tailor-shop-management-system">', false);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('<li id="project-real-estate-company-website-platform">', false)
            ->assertSee('<li id="project-technology-company-website-platform">', false);
    }

    public function test_sitemap_contains_seeded_pages_and_localized_alternates(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/sitemaps/pages.xml')
            ->assertSee('/sitemaps/services.xml')
            ->assertSee('/sitemaps/solutions.xml')
            ->assertSee('/sitemaps/products.xml')
            ->assertSee('/sitemaps/industries.xml')
            ->assertSee('/sitemaps/insights.xml')
            ->assertDontSee('/sitemaps/case-studies.xml');

        $this->get('/sitemaps/solutions.xml')
            ->assertOk()
            ->assertSee('erp-systems-afghanistan')
            ->assertSee('technology-company-afghanistan')
            ->assertSee('hreflang="fa-AF"', false)
            ->assertSee('hreflang="ps-AF"', false)
            ->assertSee('hreflang="x-default"', false);

        $this->get('/sitemaps/products.xml')
            ->assertOk()
            ->assertSee('realist-real-estate-erp')
            ->assertSee('prime-sarafi-software');

        $this->get('/sitemaps/services.xml')
            ->assertOk()
            ->assertSee('erp-implementation-services-afghanistan')
            ->assertDontSee('erp-systems-afghanistan');

        $this->get('/sitemaps/industries.xml')
            ->assertOk()
            ->assertSee('real-estate-construction-software-afghanistan');

        $this->get('/sitemaps/insights.xml')
            ->assertOk()
            ->assertSee('how-to-choose-erp-system-afghanistan')
            ->assertSee('/articles/category/business-software-planning');

        $this->get('/sitemaps/pages.xml')
            ->assertOk()
            ->assertSee('/about')
            ->assertSee('/services')
            ->assertSee('/projects')
            ->assertSee('/solutions')
            ->assertSee('/products')
            ->assertSee('/industries')
            ->assertSee('/case-studies')
            ->assertSee('/articles')
            ->assertSee('/pricing')
            ->assertSee('/contact')
            ->assertSee('privacy-policy')
            ->assertDontSee('realist-erp-case-study');

        $this->get('/sitemaps/case-studies.xml')->assertNotFound();
    }

    public function test_sitemap_controls_exclude_private_urls_and_publish_verified_overrides(): void
    {
        $this->seed(WebsiteSeeder::class);

        ContentPage::query()->where('slug', 'erp-systems-afghanistan')->firstOrFail()->update([
            'sitemap_included' => false,
        ]);
        ContentPage::query()->where('slug', 'technology-company-afghanistan')->firstOrFail()->update([
            'robots_directive' => 'noindex,follow,noarchive',
        ]);
        ContentPage::query()->where('slug', 'accounting-software-afghanistan')->firstOrFail()->update([
            'sitemap_priority' => 0.9,
            'sitemap_change_frequency' => 'weekly',
            'sitemap_last_modified_at' => '2026-08-20 12:00:00',
        ]);

        $this->get('/sitemaps/solutions.xml')
            ->assertOk()
            ->assertDontSee('erp-systems-afghanistan')
            ->assertDontSee('technology-company-afghanistan')
            ->assertSee('accounting-software-afghanistan')
            ->assertSee('<priority>0.9</priority>', false)
            ->assertSee('<changefreq>weekly</changefreq>', false)
            ->assertSee('2026-08-20T12:00:00', false);
    }

    public function test_product_pages_expose_localized_profiles_and_software_schema(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/realist-real-estate-erp')
            ->assertOk()
            ->assertSee('<h1>Realist ERP — Real Estate Management System</h1>', false)
            ->assertSee('Property inventory')
            ->assertSee('Project-based implementation')
            ->assertSee('"@type":"SoftwareApplication"', false)
            ->assertSee('"featureList"', false);

        $this->get('/fa/prime-sarafi-software')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('Prime Sarafi — سیستم مدیریت صرافی')
            ->assertSee('پلتفرم صرافی و حواله');
    }

    public function test_primary_navigation_uses_real_multilingual_pages(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-nav-cluster', false)
            ->assertSee('class="nav-cluster-menu nav-mega-menu', false)
            ->assertSee('href="'.url('/about').'"', false)
            ->assertSee('href="'.url('/services').'"', false)
            ->assertSee('href="'.url('/solutions').'"', false)
            ->assertSee('href="'.url('/products').'"', false)
            ->assertSee('href="'.url('/industries').'"', false)
            ->assertSee('href="'.url('/case-studies').'"', false)
            ->assertSee('href="'.url('/articles').'"', false)
            ->assertSee('href="'.url('/projects').'"', false)
            ->assertSee('href="'.url('/pricing').'"', false)
            ->assertSee('href="'.url('/contact').'"', false);

        $this->get('/')
            ->assertSee('href="'.url('/erp-implementation-services-afghanistan').'"', false)
            ->assertSee('href="'.url('/real-estate-construction-software-afghanistan').'"', false)
            ->assertSee('href="'.url('/how-to-choose-erp-system-afghanistan').'"', false)
            ->assertDontSee('realist-erp-case-study');

        $this->get('/fa/about')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('درباره Fida Technologies')
            ->assertSee('href="'.url('/fa/erp-implementation-services-afghanistan').'"', false)
            ->assertSee('خدمات تطبیق ERP در افغانستان');
    }

    public function test_navigation_has_clean_labels_single_panel_state_and_compact_home_sections(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('data-nav-cluster-button aria-expanded="false">Solutions<svg', false)
            ->assertSee('data-nav-cluster-button aria-expanded="false">Products<svg', false)
            ->assertSee('class="nav-cluster-menu nav-mega-menu nav-mega-menu-columns nav-mega-menu-columns-2"', false)
            ->assertSee('class="nav-cluster-menu nav-mega-menu nav-mega-menu-columns nav-mega-menu-columns-2 nav-mega-menu-industries"', false)
            ->assertSee('class="nav-mega-link-grid"', false)
            ->assertSee('class="mobile-nav-priority"', false)
            ->assertSee('href="'.url('/pricing').'"', false)
            ->assertSee('href="'.url('/contact').'" data-track-event="cta_click"', false)
            ->assertSee('<summary>Solutions<i>+</i></summary>', false)
            ->assertDontSee('data-nav-cluster-button aria-expanded="false"><span>', false)
            ->assertDontSee('<span>05</span>Case Studies', false)
            ->assertSee('class="section home-section solutions-section"', false)
            ->assertSee('class="section home-section products-section"', false)
            ->assertSee('class="section home-section industry-section"', false)
            ->assertSee('class="section home-section process-section"', false)
            ->assertSee('class="section contact-section home-section"', false);

        $navigationScript = file_get_contents(resource_path('js/app.js'));
        $stylesheet = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('closeNavClusters(cluster);', $navigationScript);
        $this->assertStringContainsString("group.addEventListener('toggle'", $navigationScript);
        $this->assertStringContainsString('.nav-cluster.open .nav-cluster-menu', $stylesheet);
        $this->assertStringContainsString('.nav-mega-menu-industries', $stylesheet);
        $this->assertStringContainsString('white-space: normal;', $stylesheet);
        $this->assertStringContainsString('.mobile-nav-priority', $stylesheet);
        $this->assertStringContainsString('text-transform: uppercase', $stylesheet);
        $this->assertStringContainsString('@media (max-width: 1180px)', $stylesheet);
        $this->assertStringNotContainsString('.nav-cluster:hover .nav-cluster-menu', $stylesheet);
        $this->assertStringNotContainsString('.nav-cluster:focus-within .nav-cluster-menu', $stylesheet);
        $this->assertStringContainsString('.home-section { padding-block: 112px; }', $stylesheet);
    }

    public function test_about_page_presents_verified_company_history_and_enterprise_authority(): void
    {
        $this->seed(WebsiteSeeder::class);
        $this->seed(EnterpriseAuthoritySeeder::class);

        $about = ContentPage::query()->where('slug', 'about')->firstOrFail();

        $this->assertSame('Fida Technologies Afghanistan', $about->primaryQuery('en'));
        $this->assertSame('navigational', $about->search_intent);

        $this->get('/about')
            ->assertOk()
            ->assertSee('Enterprise technology. Afghan context.')
            ->assertSee('The technology experience behind Fida began in 2014')
            ->assertSee('Fida Technologies began operations in 2022')
            ->assertSee('formally licensed in 2024')
            ->assertSee('Mission and direction')
            ->assertSee('Security, accountability and reliability')
            ->assertSee('Deployment, training and support')
            ->assertSee('WeSoft Technologies')
            ->assertSee('"foundingDate":"2022"', false)
            ->assertSee('"name":"Fida Technologies Afghanistan"', false);

        $this->get('/fa/about')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('تجربه تکنالوژی پشت Fida در سال ۲۰۱۴')
            ->assertSee('فعالیت Fida Technologies در ۲۰۲۲ آغاز شد');

        $this->get('/ps/about')
            ->assertOk()
            ->assertSee('<html lang="ps" dir="rtl"', false)
            ->assertSee('د فدا تر شا د ټکنالوژۍ تجربه په ۲۰۱۴ کې')
            ->assertSee('د Fida Technologies فعالیت په ۲۰۲۲ کې پیل شو');
    }

    public function test_enterprise_authority_seeder_preserves_an_admin_edited_about_page(): void
    {
        $about = ContentPage::query()->create([
            'type' => 'page',
            'slug' => 'about',
            'title' => ['en' => 'Admin About Title'],
            'body' => ['en' => '<h2>Verified admin content</h2><p>This content must remain unchanged.</p>'],
            'status' => 'published',
        ]);

        $this->seed(WebsiteSeeder::class);
        $this->seed(EnterpriseAuthoritySeeder::class);

        $about->refresh();

        $this->assertSame('Admin About Title', $about->translation('title', 'en'));
        $this->assertStringContainsString('Verified admin content', $about->translation('body', 'en'));
        $this->assertNull($about->primary_query);
    }

    public function test_enterprise_core_pages_are_published_with_distinct_topics_and_buyer_content(): void
    {
        $this->seed(WebsiteSeeder::class);
        $this->seed(EnterpriseCoreSeeder::class);

        $expectedPages = [
            'enterprise-software-afghanistan' => ['solution', 'enterprise software company Afghanistan'],
            'mis-development-afghanistan' => ['service', 'MIS development Afghanistan'],
            'digital-transformation-afghanistan' => ['service', 'digital transformation Afghanistan'],
            'technology-consulting-afghanistan' => ['service', 'technology consulting Afghanistan'],
        ];

        foreach ($expectedPages as $slug => [$type, $primaryQuery]) {
            $page = ContentPage::query()->where('slug', $slug)->firstOrFail();

            $this->assertSame($type, $page->type);
            $this->assertSame('published', $page->status);
            $this->assertSame($primaryQuery, $page->primaryQuery('en'));
            $this->assertTrue($page->sitemap_included);
        }

        $this->get('/enterprise-software-afghanistan')
            ->assertOk()
            ->assertSee('<h1>Enterprise Software Company in Afghanistan</h1>', false)
            ->assertSee('Enterprise software connects responsibility, data and decisions')
            ->assertSee('From requirements to accountable delivery')
            ->assertSee('How is enterprise software priced?')
            ->assertSee('?interest=enterprise-software-afghanistan#contact', false)
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"name":"enterprise software company Afghanistan"', false);

        $this->get('/mis-development-afghanistan')
            ->assertOk()
            ->assertSee('service-profile-section', false)
            ->assertSee('Data governance comes before the dashboard')
            ->assertSee('MIS, ERP or both?')
            ->assertSee('Data, indicator and workflow discovery')
            ->assertSee('"@type":"Service"', false);

        $this->get('/digital-transformation-afghanistan')
            ->assertOk()
            ->assertSee('Digital transformation is an operating change, not a software purchase')
            ->assertSee('Measure only what has a baseline')
            ->assertSee('Phased delivery');

        $this->get('/technology-consulting-afghanistan')
            ->assertOk()
            ->assertSee('Technology decisions should be traceable to business requirements')
            ->assertSee('Because Fida also develops software')
            ->assertSee('RFP and vendor questions');
    }

    public function test_enterprise_core_pages_are_localized_grouped_in_sitemaps_and_preserve_admin_content(): void
    {
        $adminPage = ContentPage::query()->create([
            'type' => 'service',
            'slug' => 'technology-consulting-afghanistan',
            'title' => ['en' => 'Admin consulting title'],
            'body' => ['en' => '<h2>Verified admin consulting content</h2>'],
            'status' => 'published',
        ]);

        $this->seed(WebsiteSeeder::class);
        $this->seed(EnterpriseCoreSeeder::class);

        $adminPage->refresh();
        $this->assertSame('Admin consulting title', $adminPage->translation('title', 'en'));
        $this->assertStringContainsString('Verified admin consulting content', $adminPage->translation('body', 'en'));
        $this->assertSame(1, ContentPage::query()->where('slug', 'technology-consulting-afghanistan')->count());

        $this->get('/fa/digital-transformation-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('تحول دیجیتال در افغانستان')
            ->assertSee('تحول دیجیتال تغییر عملیات است، نه خرید نرم‌افزار');

        $this->get('/ps/mis-development-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="ps" dir="rtl"', false)
            ->assertSee('په افغانستان کې د مدیریت معلوماتي MIS سیسټم جوړول')
            ->assertSee('د ډشبورډ تر مخه د معلوماتو حاکمیت');

        $this->get('/sitemaps/solutions.xml')
            ->assertOk()
            ->assertSee('enterprise-software-afghanistan')
            ->assertDontSee('mis-development-afghanistan');

        $this->get('/sitemaps/services.xml')
            ->assertOk()
            ->assertSee('mis-development-afghanistan')
            ->assertSee('digital-transformation-afghanistan')
            ->assertDontSee('enterprise-software-afghanistan');
    }

    public function test_public_search_finds_published_content_and_is_not_indexable(): void
    {
        $this->seed(WebsiteSeeder::class);
        config()->set('website.indexable', true);

        $this->get('/search?q=ERP')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex,follow,noarchive">', false)
            ->assertSee('Results for “ERP”')
            ->assertSee('ERP Systems in Afghanistan')
            ->assertSee('ERP Implementation Services in Afghanistan')
            ->assertSee('href="'.url('/erp-systems-afghanistan').'"', false)
            ->assertDontSee('Realist ERP case study');

        $this->get('/fa/search?q=ERP')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('نتایج برای «ERP»')
            ->assertSee('سیستم‌های ERP در افغانستان')
            ->assertSee('href="'.url('/fa/erp-systems-afghanistan').'"', false);
    }

    public function test_public_search_requires_a_meaningful_query(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/search?q=E')
            ->assertOk()
            ->assertSee('Enter at least two characters to search the published website.')
            ->assertDontSee('search-result-card', false);
    }

    public function test_services_and_projects_hubs_link_to_detailed_pages(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/services')
            ->assertOk()
            ->assertSee('<h1>Software &amp; Technology Services</h1>', false)
            ->assertSee('ERP Systems in Afghanistan')
            ->assertSee('ERP Implementation Services in Afghanistan')
            ->assertSee('Accounting &amp; Financial Management Software in Afghanistan', false)
            ->assertSee('"@type":"CollectionPage"', false);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Realist ERP — Real Estate Management System', false)
            ->assertSee('Prime Sarafi — Sarafi Management System', false)
            ->assertSee('Darmal — Pharmacy &amp; Pharmaceutical ERP', false)
            ->assertSee('Ograyi — Account Manager (Mobile App)', false)
            ->assertDontSee('publication draft');
    }

    public function test_every_public_content_archive_is_available_and_only_lists_published_entries(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/solutions')
            ->assertOk()
            ->assertSee('Business Software Solutions')
            ->assertSee('ERP Systems in Afghanistan')
            ->assertSee('"@type":"CollectionPage"', false);

        $this->get('/products')
            ->assertOk()
            ->assertSee('Fida Software Products')
            ->assertSee('Realist ERP — Real Estate Management System', false);

        $this->get('/industries')
            ->assertOk()
            ->assertSee('Real Estate &amp; Construction Software in Afghanistan', false)
            ->assertSee('Sarafi &amp; Remittance Software in Afghanistan', false)
            ->assertDontSee('No public entries yet.');

        $this->get('/case-studies')
            ->assertOk()
            ->assertSee('No public entries yet.')
            ->assertDontSee('publication draft');

        $this->get('/articles')
            ->assertOk()
            ->assertSee('Software &amp; Business Insights', false)
            ->assertSee('How to Choose an ERP System in Afghanistan')
            ->assertSee('ERP Implementation Checklist for Afghan Businesses')
            ->assertDontSee('No public entries yet.');
    }

    public function test_seeded_article_has_localized_content_archive_context_and_article_schema(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/how-to-choose-erp-system-afghanistan')
            ->assertOk()
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('href="'.url('/articles').'"', false)
            ->assertSee('<time datetime="', false)
            ->assertSee('How to Choose an ERP System in Afghanistan')
            ->assertSee('Ask vendors to demonstrate your scenario')
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"mainEntityOfPage"', false)
            ->assertSee('"position":3', false);

        $this->get('/fa/how-to-choose-erp-system-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('چگونه یک سیستم ERP در افغانستان انتخاب کنیم')
            ->assertSee('سناریوی خود را از فروشنده بخواهید')
            ->assertSee('href="'.url('/fa/articles').'"', false);
    }

    public function test_enterprise_insight_guides_are_localized_evidence_based_and_discoverable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $procurement = ContentPage::query()->where('slug', 'erp-procurement-tender-guide-afghanistan')->firstOrFail();
        $migration = ContentPage::query()->where('slug', 'erp-data-migration-checklist-afghanistan')->firstOrFail();
        $security = ContentPage::query()->where('slug', 'software-security-requirements-checklist-afghanistan')->firstOrFail();

        $this->assertSame('business-software-planning', $procurement->articleCategory?->slug);
        $this->assertSame('business-software-planning', $migration->articleCategory?->slug);
        $this->assertSame('software-security-resilience', $security->articleCategory?->slug);
        $this->assertSame('ERP procurement tender guide Afghanistan', $procurement->primaryQuery('en'));
        $this->assertSame('informational', $procurement->search_intent);
        $this->assertCount(4, $procurement->faqs('en'));
        $this->assertCount(4, $migration->faqs('fa'));
        $this->assertCount(4, $security->faqs('ps'));

        $this->get('/erp-procurement-tender-guide-afghanistan')
            ->assertOk()
            ->assertSee('ERP procurement starts with an operating problem, not a product name')
            ->assertSee('Build a traceable requirements matrix')
            ->assertSee('World Bank Procurement Regulations for IPF Borrowers, sixth edition')
            ->assertSee('Can this guide replace procurement law or donor rules?')
            ->assertSee('href="'.url('/software-procurement-tender-support-afghanistan').'"', false)
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/fa/erp-data-migration-checklist-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('انتقال معلومات یک تصمیم کنترول‌شده تجارتی است')
            ->assertSee('ساختار، تعداد و ارزش را reconciliation کنید')
            ->assertSee('چک‌لیست مدیریت معلومات');

        $this->get('/ps/software-security-requirements-checklist-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="ps" dir="rtl"', false)
            ->assertSee('امنیتي اړتیا باید سیسټم او خطر تشریح کړي')
            ->assertSee('هغه شواهد چې پېرودونکی یې غوښتلی شي')
            ->assertSee('Secure by Demand لارښود');

        $this->get('/articles')
            ->assertOk()
            ->assertSee('ERP Procurement &amp; Tender Guide for Organizations in Afghanistan', false)
            ->assertSee('ERP Data Migration Checklist: From Legacy Records to Go-Live')
            ->assertSee('Software Security Requirements Checklist for Business Systems');

        $this->get('/sitemaps/insights.xml')
            ->assertOk()
            ->assertSee('erp-procurement-tender-guide-afghanistan')
            ->assertSee('erp-data-migration-checklist-afghanistan')
            ->assertSee('software-security-requirements-checklist-afghanistan')
            ->assertSee('/articles/category/software-security-resilience');
    }

    public function test_enterprise_insight_seeder_preserves_cms_edits(): void
    {
        $category = ArticleCategory::query()->create([
            'slug' => 'software-security-resilience',
            'name' => ['en' => 'Approved Security Editorial'],
            'description' => ['en' => 'CMS-approved category description.'],
            'active' => true,
        ]);

        $article = ContentPage::query()->create([
            'type' => 'article',
            'article_category_id' => $category->id,
            'slug' => 'software-security-requirements-checklist-afghanistan',
            'title' => ['en' => 'Approved Security Article'],
            'body' => ['en' => '<h2>Verified CMS editorial copy</h2>'],
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->seed(EnterpriseInsightsSeeder::class);

        $this->assertSame('Approved Security Editorial', $category->fresh()->translation('name', 'en'));
        $this->assertSame('Approved Security Article', $article->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Verified CMS editorial copy</h2>', $article->fresh()->translation('body', 'en'));
        $this->assertDatabaseHas('content_pages', ['slug' => 'erp-procurement-tender-guide-afghanistan']);
        $this->assertDatabaseHas('content_pages', ['slug' => 'erp-data-migration-checklist-afghanistan']);
    }

    public function test_marketing_seeder_does_not_overwrite_content_edited_in_admin(): void
    {
        $this->seed(WebsiteSeeder::class);

        $page = ContentPage::query()->where('slug', 'erp-implementation-services-afghanistan')->firstOrFail();
        $page->update(['title' => ['en' => 'Admin edited service title']]);

        $this->seed(WebsiteSeeder::class);

        $this->assertSame(
            'Admin edited service title',
            ContentPage::query()->where('slug', 'erp-implementation-services-afghanistan')->firstOrFail()->translation('title', 'en'),
        );
    }

    public function test_newly_published_typed_content_appears_in_its_archive(): void
    {
        $this->seed(WebsiteSeeder::class);

        ContentPage::query()->create([
            'type' => 'industry',
            'slug' => 'logistics-software-afghanistan',
            'title' => ['en' => 'Logistics Software in Afghanistan'],
            'summary' => ['en' => 'A verified overview of logistics software workflows.'],
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/industries')
            ->assertOk()
            ->assertSee('Logistics Software in Afghanistan')
            ->assertDontSee('No public entries yet.');
    }

    public function test_visitor_can_select_a_persistent_day_or_night_mode(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-color-mode-toggle', false)
            ->assertSee("const key = 'fida_color_mode'", false)
            ->assertSee(": 'dark';", false)
            ->assertDontSee('prefers-color-scheme: light', false)
            ->assertSee('Use day mode');
    }

    public function test_pricing_and_contact_pages_are_truthful_and_actionable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/pricing')
            ->assertOk()
            ->assertSee('Custom quotation')
            ->assertSee('Why one fixed price would be misleading')
            ->assertSee('Request an estimate');

        $this->get('/contact')
            ->assertOk()
            ->assertSee('<h1>Contact Fida Technologies</h1>', false)
            ->assertSee('action="'.route('leads.store').'"', false)
            ->assertSee('"@type":"ContactPage"', false);
    }

    public function test_unverified_case_studies_remain_private_drafts(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->assertSame(4, ContentPage::query()->where('type', 'case-study')->where('status', 'draft')->count());

        $caseStudy = ContentPage::query()->where('slug', 'realist-erp-case-study')->firstOrFail();
        $caseStudy->update([
            'status' => 'published',
            'published_at' => now()->subMinute(),
        ]);

        $this->assertFalse($caseStudy->fresh()->caseStudyPublicationApproved());
        $this->assertFalse(ContentPage::published()->whereKey($caseStudy)->exists());
        $this->get('/realist-erp-case-study')->assertNotFound();

        config()->set('website.indexable', true);
        $this->get('/sitemaps/case-studies.xml')->assertNotFound();

        $metadata = (array) $caseStudy->metadata;
        $metadata['case_study'] = collect(ContentPage::CASE_STUDY_EVIDENCE_CHECKS)
            ->mapWithKeys(fn (string $label, string $key): array => [$key => true])
            ->merge([
                'evidence_owner' => 'Fida Delivery Lead',
                'approval_reference' => 'CLIENT-APPROVAL-2026-001',
                'approved_at' => '2026-08-29',
                'publication_approved' => true,
            ])
            ->all();
        $caseStudy->update(['metadata' => $metadata]);

        $this->assertTrue($caseStudy->fresh()->caseStudyPublicationApproved());
        $this->assertTrue(ContentPage::published()->whereKey($caseStudy)->exists());
        $this->get('/realist-erp-case-study')
            ->assertOk()
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('"@type":"Article"', false)
            ->assertDontSee('CLIENT-APPROVAL-2026-001');
        $this->get('/sitemaps/case-studies.xml')
            ->assertOk()
            ->assertSee('realist-erp-case-study');
    }

    public function test_homepage_exposes_organization_and_website_entities(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"name":"enterprise technology company Afghanistan"', false)
            ->assertSee('"knowsAbout"', false);
    }

    public function test_page_discovery_controls_drive_public_metadata_and_schema(): void
    {
        $this->seed(WebsiteSeeder::class);
        config()->set('website.indexable', true);

        ContentPage::query()->where('slug', 'erp-systems-afghanistan')->firstOrFail()->update([
            'robots_directive' => 'noindex,follow,noarchive',
            'social_image_url' => 'https://fida.af/media/erp-afghanistan-social.jpg',
            'author_name' => 'Fida Technologies',
            'reviewer_name' => 'Fida Editorial Team',
            'reviewed_at' => now(),
        ]);

        $this->get('/erp-systems-afghanistan')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex,follow,noarchive">', false)
            ->assertSee('<meta property="og:image" content="https://fida.af/media/erp-afghanistan-social.jpg">', false)
            ->assertSee('<meta name="author" content="Fida Technologies">', false)
            ->assertSee('"primaryImageOfPage"', false)
            ->assertSee('"reviewedBy"', false)
            ->assertSee('"lastReviewed"', false);
    }

    public function test_automatic_discovery_builds_current_and_previous_localized_urls(): void
    {
        $page = new ContentPage(['slug' => 'erp-platform-afghanistan']);
        $urls = app(DiscoveryPublisher::class)->urlsFor($page, 'erp-systems-afghanistan');

        $this->assertSame([
            url('/erp-platform-afghanistan'),
            url('/erp-systems-afghanistan'),
            url('/fa/erp-platform-afghanistan'),
            url('/fa/erp-systems-afghanistan'),
            url('/ps/erp-platform-afghanistan'),
            url('/ps/erp-systems-afghanistan'),
        ], $urls);
    }

    public function test_search_verification_and_crawler_controls_are_configurable(): void
    {
        $this->assertFileDoesNotExist(public_path('robots.txt'));

        config()->set('website.indexable', true);
        config()->set('website.search_verification.google', 'google-token');
        config()->set('website.search_verification.bing', 'bing-token');

        $this->get('/')
            ->assertSee('name="google-site-verification" content="google-token"', false)
            ->assertSee('name="msvalidate.01" content="bing-token"', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('User-agent: OAI-SearchBot')
            ->assertSee('User-agent: GPTBot')
            ->assertSee(route('sitemap'));
    }

    public function test_production_analytics_is_configurable_and_requires_consent(): void
    {
        config()->set('website.indexable', true);
        config()->set('website.analytics.ga4_measurement_id', 'G-TEST123');
        config()->set('website.analytics.require_consent', true);

        $this->get('/')
            ->assertOk()
            ->assertSee('measurementId: "G-TEST123"', false)
            ->assertSee('data-analytics-consent', false)
            ->assertSee('Analytics stays off until you accept.')
            ->assertDontSee('https://www.googletagmanager.com/gtag/js?id=G-TEST123', false);
    }

    public function test_www_requests_redirect_permanently_to_the_canonical_production_host(): void
    {
        config()->set('website.indexable', true);
        config()->set('website.url', 'https://fida.af');

        $request = Request::create(
            'https://www.fida.af/realist-real-estate-erp?utm_source=google',
            'GET',
        );
        $response = (new EnforceCanonicalHost)->handle($request, fn () => response('next'));

        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame(
            'https://fida.af/realist-real-estate-erp?utm_source=google',
            $response->headers->get('Location'),
        );
    }

    public function test_non_indexable_environment_blocks_crawlers_and_url_submission(): void
    {
        config()->set('website.indexable', false);
        config()->set('website.indexnow.key', '0123456789abcdef0123456789abcdef');

        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertSee('name="robots" content="noindex,nofollow,noarchive"', false);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee("User-agent: *\nDisallow: /")
            ->assertDontSee('Sitemap:');

        $this->get('/sitemap.xml')
            ->assertNotFound()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');

        $this->get('/sitemaps/pages.xml')
            ->assertNotFound()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');

        $this->artisan('website:indexnow')
            ->expectsOutput('IndexNow submission is disabled while WEBSITE_INDEXABLE is false.')
            ->assertFailed();
    }

    public function test_indexnow_key_and_published_url_submission_are_available(): void
    {
        $this->seed(WebsiteSeeder::class);
        config()->set('website.indexable', true);
        config()->set('website.indexnow.key', '0123456789abcdef0123456789abcdef');
        config()->set('website.indexnow.endpoint', 'https://api.indexnow.org/indexnow');
        config()->set('website.url', url('/'));
        Http::fake(['https://api.indexnow.org/*' => Http::response('', 200)]);

        $this->get('/indexnow-key.txt')
            ->assertOk()
            ->assertSee('0123456789abcdef0123456789abcdef');

        $this->artisan('website:indexnow')->assertSuccessful();

        Http::assertSent(fn ($request): bool =>
            $request['host'] === parse_url(url('/'), PHP_URL_HOST)
            && $request['key'] === '0123456789abcdef0123456789abcdef'
            && in_array(url('/erp-systems-afghanistan'), $request['urlList'], true)
        );
    }

    public function test_public_projects_page_exposes_approved_fida_portfolio(): void
    {
        $this->seed(WebsiteSeeder::class);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Realist ERP')
            ->assertDontSee('Petromin ERP')
            ->assertDontSee('Tameer ERP')
            ->assertDontSee('YuanRemit')
            ->assertDontSee('CargoFlow')
            ->assertDontSee('Fida Business Suite')
            ->assertDontSee('Chilgoza Market System')
            ->assertDontSee('Fida Mining ERP')
            ->assertDontSee('WeSarafi')
            ->assertSee('Approval-Based Expense System')
            ->assertSee('Salt Mining ERP')
            ->assertSee('Carton Factory ERP')
            ->assertSee('Real Estate Company Website Platform')
            ->assertSee('Technology Company Website Platform')
            ->assertSee('StatementGrid')
            ->assertSee('ContentOS');

        $this->get('/fa/projects')
            ->assertOk()
            ->assertSee('محصولات و پروژه‌ها')
            ->assertDontSee('Petromin ERP');

        $this->get('/ps/projects')
            ->assertOk()
            ->assertSee('محصولات او پروژې')
            ->assertDontSee('CargoFlow');
    }

    public function test_software_company_keyword_cluster_has_distinct_topics_and_useful_content(): void
    {
        $this->seed(WebsiteSeeder::class);

        $customSoftware = ContentPage::query()
            ->where('slug', 'custom-software-development-afghanistan')
            ->firstOrFail();
        $technologyCompany = ContentPage::query()
            ->where('slug', 'technology-company-afghanistan')
            ->firstOrFail();

        $this->assertSame('custom software development in Afghanistan', $customSoftware->primaryQuery('en'));
        $this->assertSame('commercial', $customSoftware->search_intent);
        $this->assertSame('technology company in Afghanistan', $technologyCompany->primaryQuery('en'));
        $this->assertSame('local', $technologyCompany->search_intent);

        $this->get('/custom-software-development-afghanistan')
            ->assertOk()
            ->assertSee('Custom software should fit the business')
            ->assertSee('Designed for practical operations in Afghanistan')
            ->assertSee('From discovery to deployment')
            ->assertSee('How to request a useful estimate')
            ->assertSee('"name":"custom software development in Afghanistan"', false)
            ->assertSee('"@type":"Service"', false);

        $this->get('/technology-company-afghanistan')
            ->assertOk()
            ->assertSee('Technology built around real Afghan business workflows')
            ->assertSee('"name":"technology company in Afghanistan"', false);

        $this->get('/fa/custom-software-development-afghanistan')
            ->assertOk()
            ->assertSee('<html lang="fa" dir="rtl"', false)
            ->assertSee('نرم‌افزار اختصاصی باید با تجارت هماهنگ باشد')
            ->assertSee('از شناخت تا راه‌اندازی');
    }

    public function test_discovery_content_migration_backfills_defaults_without_overwriting_admin_topics(): void
    {
        $customSoftware = ContentPage::query()->create([
            'type' => 'solution',
            'slug' => 'custom-software-development-afghanistan',
            'title' => ['en' => 'Custom Software Development in Afghanistan'],
            'body' => [
                'en' => '<h2>Software should fit the business</h2><p>We analyze your operation, simplify the workflow and develop a maintainable system with clear permissions, auditability and reporting.</p>',
                'fa' => '<h2>نرم‌افزار باید با تجارت هماهنگ باشد</h2><p>عملیات شما را تحلیل، روند را ساده و یک سیستم قابل توسعه با صلاحیت‌ها، ثبت فعالیت و گزارش‌دهی روشن می‌سازیم.</p>',
                'ps' => '<h2>سافټویر باید له سوداګرۍ سره برابر وي</h2><p>ستاسو عملیات څېړو، کاري بهیر ساده کوو او د روښانه صلاحیتونو، ثبت او راپورونو لرونکی سیسټم جوړوو.</p>',
            ],
            'status' => 'published',
        ]);

        $technologyCompany = ContentPage::query()->create([
            'type' => 'solution',
            'slug' => 'technology-company-afghanistan',
            'title' => ['en' => 'Technology Company in Afghanistan'],
            'primary_query' => ['en' => 'Admin-selected technology topic'],
            'search_intent' => 'commercial',
            'status' => 'published',
        ]);

        $migration = require database_path('migrations/2026_08_23_000006_enrich_software_company_discovery_pages.php');
        $migration->up();

        $customSoftware->refresh();
        $technologyCompany->refresh();

        $this->assertSame('custom software development in Afghanistan', $customSoftware->primaryQuery('en'));
        $this->assertSame('commercial', $customSoftware->search_intent);
        $this->assertStringContainsString('From discovery to deployment', $customSoftware->translation('body', 'en'));
        $this->assertSame('Admin-selected technology topic', $technologyCompany->primaryQuery('en'));
        $this->assertSame('commercial', $technologyCompany->search_intent);
    }

    public function test_new_website_lead_sends_owner_email_notification(): void
    {
        Mail::fake();

        $this->post('/contact/lead', [
            'name' => 'Prospective Client',
            'email' => 'client@example.com',
            'phone' => '+93700000000',
            'company' => 'Example Co',
            'project_type' => 'erp',
            'budget' => '3000-10000',
            'message' => 'We need an ERP proposal.',
            'locale' => 'en',
            'source_url' => url('/erp-systems-afghanistan'),
        ])->assertRedirect();

        Mail::assertSent(NewLeadNotificationMail::class, function (NewLeadNotificationMail $mail): bool {
            return $mail->hasTo(config('website.email'))
                && $mail->lead->name === 'Prospective Client';
        });
    }

    public function test_valid_project_request_is_recorded_as_a_lead(): void
    {
        $response = $this->post('/contact/lead', [
            'name' => 'Ahmad Example',
            'email' => 'ahmad@example.com',
            'phone' => '+93700000000',
            'company' => 'Example Trading',
            'project_type' => 'erp',
            'budget' => '3000-10000',
            'message' => 'We need an ERP for our multi-branch trading company.',
            'locale' => 'en',
            'source_url' => 'https://fida.af/',
            'utm_source' => 'google',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('lead_success');
        $this->assertDatabaseCount('leads', 1);
        $this->assertSame('new', Lead::query()->firstOrFail()->status);
    }

    public function test_tender_and_company_profile_requests_are_recorded_as_distinct_leads(): void
    {
        foreach (['tender', 'company-profile'] as $projectType) {
            $this->post('/contact/lead', [
                'name' => 'Procurement Contact',
                'email' => $projectType.'@example.com',
                'company' => 'Example Institution',
                'project_type' => $projectType,
                'message' => 'Please review this authorized institutional procurement request.',
                'locale' => 'en',
                'interest_slug' => 'software-procurement-tender-support-afghanistan',
            ])->assertRedirect()->assertSessionHas('lead_success');
        }

        $this->assertDatabaseCount('leads', 2);
        $this->assertDatabaseHas('leads', ['project_type' => 'tender']);
        $this->assertDatabaseHas('leads', ['project_type' => 'company-profile']);
    }

    public function test_honeypot_field_rejects_bot_submissions(): void
    {
        $this->post('/contact/lead', [
            'name' => 'Spam Bot',
            'email' => 'spam@example.com',
            'project_type' => 'website',
            'message' => 'This message is deliberately long enough to pass validation.',
            'website' => 'https://spam.example.com',
        ])->assertSessionHasNoErrors()->assertSessionHas('lead_success');

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_priority_enterprise_solution_library_is_localized_profiled_and_discoverable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $slugs = [
            'hrmis-payroll-software-afghanistan',
            'procurement-inventory-management-software-afghanistan',
            'document-management-workflow-system-afghanistan',
            'business-intelligence-reporting-afghanistan',
        ];

        $pages = ContentPage::query()->whereIn('slug', $slugs)->get()->keyBy('slug');

        $this->assertCount(4, $pages);

        foreach ($slugs as $slug) {
            $page = $pages->get($slug);

            $this->assertNotNull($page);
            $this->assertSame('solution', $page->type);
            $this->assertSame('published', $page->status);
            $this->assertCount(6, $page->faqs('en'));
            $this->assertNotEmpty($page->translation('body', 'fa'));
            $this->assertNotEmpty($page->translation('body', 'ps'));
            $this->assertCount(6, $page->solutionProfile('en')['capabilities']);
        }

        $this->assertSame(
            'Approved employment-to-payroll changes',
            $pages->get('hrmis-payroll-software-afghanistan')->solutionProfile('en')['control'],
        );

        $this->get('/hrmis-payroll-software-afghanistan')
            ->assertOk()
            ->assertSee('solution-profile-section', false)
            ->assertSee('Controlled payroll preparation')
            ->assertSee('Attendance &amp; leave', false)
            ->assertSee('Can fingerprint attendance be integrated?')
            ->assertSee('/government-public-sector-software-afghanistan', false)
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/fa/hrmis-payroll-software-afghanistan')
            ->assertOk()
            ->assertSee('آماده‌سازی کنترول‌شده معاش');

        $this->get('/ps/procurement-inventory-management-software-afghanistan')
            ->assertOk()
            ->assertSee('د ګدام او موجودۍ کنټرول');

        $this->get('/fa/document-management-workflow-system-afghanistan')
            ->assertOk()
            ->assertSee('کنترول نسخه و دسترسی');

        $this->get('/ps/business-intelligence-reporting-afghanistan')
            ->assertOk()
            ->assertSee('سوداګریز هوښیارتیا له پرېکړې پیلېږي');

        $solutionArchive = $this->get('/solutions')->assertOk();
        $solutionSitemap = $this->get('/sitemaps/solutions.xml')->assertOk();

        foreach ($slugs as $slug) {
            $solutionArchive->assertSee('/'.$slug, false);
            $solutionSitemap->assertSee('/'.$slug, false);
        }
    }

    public function test_solution_library_seeder_preserves_existing_cms_content(): void
    {
        ContentPage::query()->create([
            'type' => 'solution',
            'slug' => 'hrmis-payroll-software-afghanistan',
            'title' => ['en' => 'Editor-owned HR platform'],
            'body' => ['en' => '<h2>Approved editor content</h2><p>This record must stay unchanged.</p>'],
            'status' => 'published',
        ]);

        $this->seed(EnterpriseSolutionLibrarySeeder::class);

        $hrmis = ContentPage::query()->where('slug', 'hrmis-payroll-software-afghanistan')->firstOrFail();

        $this->assertSame('Editor-owned HR platform', $hrmis->translation('title', 'en'));
        $this->assertStringContainsString('Approved editor content', $hrmis->translation('body', 'en'));
        $this->assertDatabaseCount('content_pages', 4);
        $this->assertDatabaseHas('content_pages', [
            'slug' => 'business-intelligence-reporting-afghanistan',
            'status' => 'published',
        ]);
    }

    public function test_programme_accountability_solution_cluster_is_localized_profiled_and_discoverable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $slugs = [
            'accounting-software-afghanistan',
            'grant-management-system-afghanistan',
            'monitoring-evaluation-meal-system-afghanistan',
            'beneficiary-case-management-system-afghanistan',
        ];

        $pages = ContentPage::query()->whereIn('slug', $slugs)->get()->keyBy('slug');

        $this->assertCount(4, $pages);

        foreach ($slugs as $slug) {
            $page = $pages->get($slug);

            $this->assertNotNull($page);
            $this->assertSame('solution', $page->type);
            $this->assertSame('published', $page->status);
            $this->assertCount(6, $page->faqs('en'));
            $this->assertNotEmpty($page->translation('body', 'fa'));
            $this->assertNotEmpty($page->translation('body', 'ps'));
            $this->assertCount(6, $page->solutionProfile('en')['capabilities']);
        }

        $accounting = $pages->get('accounting-software-afghanistan');
        $this->assertStringContainsString('Accounting software should explain every material balance', $accounting->translation('body', 'en'));
        $this->assertSame('Approved entries, reconciliation and close', $accounting->solutionProfile('en')['control']);

        $this->get('/accounting-software-afghanistan')
            ->assertOk()
            ->assertSee('solution-profile-section', false)
            ->assertSee('Reconciliation and period close')
            ->assertSee('Does the system determine accounting or tax policy?')
            ->assertSee('/procurement-inventory-management-software-afghanistan', false)
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/fa/grant-management-system-afghanistan')
            ->assertOk()
            ->assertSee('مدیریت grant باید دوره حساب‌ده award را حفظ کند');

        $this->get('/ps/monitoring-evaluation-meal-system-afghanistan')
            ->assertOk()
            ->assertSee('د M&E سیسټم باید راپور شوې پایله', false);

        $this->get('/fa/beneficiary-case-management-system-afghanistan')
            ->assertOk()
            ->assertSee('سیستم مستفیدشونده تنها معلومات لازم');

        $solutionArchive = $this->get('/solutions')->assertOk();
        $solutionSitemap = $this->get('/sitemaps/solutions.xml')->assertOk();

        foreach ($slugs as $slug) {
            $solutionArchive->assertSee('/'.$slug, false);
            $solutionSitemap->assertSee('/'.$slug, false);
        }
    }

    public function test_programme_accountability_seeder_preserves_cms_content(): void
    {
        $accounting = ContentPage::query()->create([
            'type' => 'solution',
            'slug' => 'accounting-software-afghanistan',
            'title' => ['en' => 'Editor-owned accounting page'],
            'body' => ['en' => '<h2>Approved accounting editorial</h2>'],
            'status' => 'published',
        ]);

        $grant = ContentPage::query()->create([
            'type' => 'solution',
            'slug' => 'grant-management-system-afghanistan',
            'title' => ['en' => 'Editor-owned grant page'],
            'body' => ['en' => '<h2>Approved grant editorial</h2>'],
            'status' => 'published',
        ]);

        $this->seed(ProgrammeAccountabilitySolutionSeeder::class);

        $this->assertSame('Editor-owned accounting page', $accounting->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Approved accounting editorial</h2>', $accounting->fresh()->translation('body', 'en'));
        $this->assertSame('Editor-owned grant page', $grant->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Approved grant editorial</h2>', $grant->fresh()->translation('body', 'en'));
        $this->assertDatabaseCount('content_pages', 4);
        $this->assertDatabaseHas('content_pages', ['slug' => 'monitoring-evaluation-meal-system-afghanistan']);
        $this->assertDatabaseHas('content_pages', ['slug' => 'beneficiary-case-management-system-afghanistan']);
    }

    public function test_operations_relationship_solution_cluster_is_localized_profiled_and_discoverable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $slugs = [
            'crm-customer-service-software-afghanistan',
            'asset-maintenance-management-software-afghanistan',
            'project-management-software-afghanistan',
        ];

        $pages = ContentPage::query()->whereIn('slug', $slugs)->get()->keyBy('slug');

        $this->assertCount(3, $pages);

        foreach ($slugs as $slug) {
            $page = $pages->get($slug);

            $this->assertNotNull($page);
            $this->assertSame('solution', $page->type);
            $this->assertSame('published', $page->status);
            $this->assertCount(6, $page->faqs('en'));
            $this->assertNotEmpty($page->translation('body', 'fa'));
            $this->assertNotEmpty($page->translation('body', 'ps'));
            $this->assertCount(6, $page->solutionProfile('en')['capabilities']);
        }

        $crm = $pages->get('crm-customer-service-software-afghanistan');
        $this->assertStringContainsString('CRM should preserve one accountable customer relationship', $crm->translation('body', 'en'));
        $this->assertSame('Qualification, pricing, handover, cases and commitments', $crm->solutionProfile('en')['control']);

        $this->get('/crm-customer-service-software-afghanistan')
            ->assertOk()
            ->assertSee('solution-profile-section', false)
            ->assertSee('Customer service cases and queues')
            ->assertSee('Can cases be measured against service commitments?')
            ->assertSee('/accounting-software-afghanistan', false)
            ->assertSee('Microsoft', false)
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/fa/crm-customer-service-software-afghanistan')
            ->assertOk()
            ->assertSee('CRM باید یک ارتباط حساب‌ده مشتری را حفظ کند');

        $this->get('/ps/asset-maintenance-management-software-afghanistan')
            ->assertOk()
            ->assertSee('د asset مدیریت مالکیت، condition، work او cost نښلوي');

        $this->get('/fa/project-management-software-afghanistan')
            ->assertOk()
            ->assertSee('نرم‌افزار پروژه باید plan مجاز را به delivery evidence وصل کند');

        $solutionArchive = $this->get('/solutions')->assertOk();
        $solutionSitemap = $this->get('/sitemaps/solutions.xml')->assertOk();

        foreach ($slugs as $slug) {
            $solutionArchive->assertSee('/'.$slug, false);
            $solutionSitemap->assertSee('/'.$slug, false);
        }
    }

    public function test_operations_relationship_solution_seeder_preserves_cms_content(): void
    {
        $crm = ContentPage::query()->create([
            'type' => 'solution',
            'slug' => 'crm-customer-service-software-afghanistan',
            'title' => ['en' => 'Editor-owned CRM page'],
            'body' => ['en' => '<h2>Approved customer editorial</h2>'],
            'status' => 'published',
        ]);

        $this->seed(OperationsRelationshipSolutionSeeder::class);

        $this->assertSame('Editor-owned CRM page', $crm->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Approved customer editorial</h2>', $crm->fresh()->translation('body', 'en'));
        $this->assertDatabaseCount('content_pages', 3);
        $this->assertDatabaseHas('content_pages', ['slug' => 'asset-maintenance-management-software-afghanistan']);
        $this->assertDatabaseHas('content_pages', ['slug' => 'project-management-software-afghanistan']);
    }

    public function test_education_laboratory_solution_cluster_is_localized_profiled_and_discoverable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $slugs = [
            'laboratory-information-system-afghanistan',
            'school-management-erp-afghanistan',
            'university-management-information-system-afghanistan',
        ];

        $pages = ContentPage::query()->whereIn('slug', $slugs)->get()->keyBy('slug');

        $this->assertCount(3, $pages);

        foreach ($slugs as $slug) {
            $page = $pages->get($slug);

            $this->assertNotNull($page);
            $this->assertSame('solution', $page->type);
            $this->assertSame('published', $page->status);
            $this->assertCount(6, $page->faqs('en'));
            $this->assertCount(6, $page->faqs('fa'));
            $this->assertCount(6, $page->faqs('ps'));
            $this->assertNotEmpty($page->translation('body', 'fa'));
            $this->assertNotEmpty($page->translation('body', 'ps'));
            $this->assertCount(6, $page->solutionProfile('en')['capabilities']);
        }

        $laboratory = $pages->get('laboratory-information-system-afghanistan');
        $school = $pages->get('school-management-erp-afghanistan');

        $this->assertStringContainsString('protect the chain from request to authorized result', $laboratory->translation('body', 'en'));
        $this->assertStringContainsString('A school ERP manages daily institutional operations', $school->translation('body', 'en'));
        $this->assertSame('Identity, accession, quality review, release and amendment', $laboratory->solutionProfile('en')['control']);

        $this->get('/laboratory-information-system-afghanistan')
            ->assertOk()
            ->assertSee('solution-profile-section', false)
            ->assertSee('Result review, critical notification and amendment')
            ->assertSee('Does the system automatically authorize clinical results?')
            ->assertSee('/hospital-management-system-afghanistan', false)
            ->assertSee('Laboratory Quality Management System handbook')
            ->assertSee('"@type":"Service"', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/fa/laboratory-information-system-afghanistan')
            ->assertOk()
            ->assertSee('LIS باید زنجیره درخواست تا نتیجه مجاز را محافظت کند');

        $this->get('/ps/school-management-erp-afghanistan')
            ->assertOk()
            ->assertSee('د ښوونځي سیسټم باید هر learner record له حساب‌ورکوونکو عملیاتو سره ونښلوي');

        $this->get('/fa/university-management-information-system-afghanistan')
            ->assertOk()
            ->assertSee('University MIS باید authority پشت هر academic record را حفظ کند');

        $solutionArchive = $this->get('/solutions')->assertOk();
        $solutionSitemap = $this->get('/sitemaps/solutions.xml')->assertOk();

        foreach ($slugs as $slug) {
            $solutionArchive->assertSee('/'.$slug, false);
            $solutionSitemap->assertSee('/'.$slug, false);
        }
    }

    public function test_education_laboratory_solution_seeder_preserves_cms_content(): void
    {
        $laboratory = ContentPage::query()->create([
            'type' => 'solution',
            'slug' => 'laboratory-information-system-afghanistan',
            'title' => ['en' => 'Editor-owned LIS page'],
            'body' => ['en' => '<h2>Approved laboratory editorial</h2>'],
            'status' => 'published',
        ]);

        $this->seed(EducationLaboratorySolutionSeeder::class);

        $this->assertSame('Editor-owned LIS page', $laboratory->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Approved laboratory editorial</h2>', $laboratory->fresh()->translation('body', 'en'));
        $this->assertDatabaseCount('content_pages', 3);
        $this->assertDatabaseHas('content_pages', ['slug' => 'school-management-erp-afghanistan']);
        $this->assertDatabaseHas('content_pages', ['slug' => 'university-management-information-system-afghanistan']);
    }

    public function test_regulated_commerce_industries_are_upgraded_localized_profiled_and_discoverable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $slugs = [
            'sarafi-remittance-software-afghanistan',
            'pharmacy-pharmaceutical-software-afghanistan',
            'wholesale-retail-software-afghanistan',
        ];

        $pages = ContentPage::query()->whereIn('slug', $slugs)->get()->keyBy('slug');

        $this->assertCount(3, $pages);

        foreach ($slugs as $slug) {
            $page = $pages->get($slug);

            $this->assertNotNull($page);
            $this->assertSame('industry', $page->type);
            $this->assertSame('published', $page->status);
            $this->assertCount(6, $page->faqs('en'));
            $this->assertCount(6, $page->faqs('fa'));
            $this->assertCount(6, $page->faqs('ps'));
            $this->assertNotEmpty($page->translation('body', 'fa'));
            $this->assertNotEmpty($page->translation('body', 'ps'));
            $this->assertCount(8, $page->industryProfile('en')['capabilities']);
        }

        $sarafi = $pages->get('sarafi-remittance-software-afghanistan');
        $pharmaceutical = $pages->get('pharmacy-pharmaceutical-software-afghanistan');
        $wholesale = $pages->get('wholesale-retail-software-afghanistan');

        $this->assertStringContainsString('make every movement of value explainable', $sarafi->translation('body', 'en'));
        $this->assertStringContainsString('preserve product quality and accountability', $pharmaceutical->translation('body', 'en'));
        $this->assertStringContainsString('keep product, stock, customer and money in agreement', $wholesale->translation('body', 'en'));
        $this->assertDatabaseHas('content_pages', ['slug' => 'prime-sarafi-software', 'type' => 'product']);
        $this->assertDatabaseHas('content_pages', ['slug' => 'darmal-pharmacy-erp', 'type' => 'product']);

        $this->get('/sarafi-remittance-software-afghanistan')
            ->assertOk()
            ->assertSee('industry-profile-section', false)
            ->assertSee('AML/CFT evidence and regulatory reporting')
            ->assertSee('Does the software make a Sarafi business compliant with DAB requirements?')
            ->assertSee('/prime-sarafi-software', false)
            ->assertSee('Da Afghanistan Bank', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/fa/pharmacy-pharmaceutical-software-afghanistan')
            ->assertOk()
            ->assertSee('نرم‌افزار pharmaceutical باید quality و accountability دوا را در supply chain حفظ کند')
            ->assertSee('Darmal ERP');

        $this->get('/ps/wholesale-retail-software-afghanistan')
            ->assertOk()
            ->assertSee('commerce سافټویر باید product، stock، customer او money په توافق کې وساتي')
            ->assertSee('retail POS');

        $industrySitemap = $this->get('/sitemaps/industries.xml')->assertOk();

        foreach ($slugs as $slug) {
            $industrySitemap->assertSee('/'.$slug, false);
        }
    }

    public function test_regulated_commerce_release_seeder_preserves_cms_content(): void
    {
        $pharmaceutical = ContentPage::query()->create([
            'type' => 'industry',
            'slug' => 'pharmacy-pharmaceutical-software-afghanistan',
            'title' => ['en' => 'Editor-owned pharmaceutical page'],
            'body' => ['en' => '<h2>Approved pharmaceutical editorial</h2>'],
            'status' => 'published',
        ]);

        $this->seed(RegulatedCommerceIndustrySeeder::class);

        $this->assertSame('Editor-owned pharmaceutical page', $pharmaceutical->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Approved pharmaceutical editorial</h2>', $pharmaceutical->fresh()->translation('body', 'en'));
        $this->assertDatabaseCount('content_pages', 3);
        $this->assertDatabaseHas('content_pages', ['slug' => 'sarafi-remittance-software-afghanistan']);
        $this->assertDatabaseHas('content_pages', ['slug' => 'wholesale-retail-software-afghanistan']);
    }

    public function test_resource_and_infrastructure_industries_are_localized_profiled_and_discoverable(): void
    {
        $this->seed(WebsiteSeeder::class);

        $slugs = [
            'mining-extractives-software-afghanistan',
            'energy-utilities-management-software-afghanistan',
            'agriculture-agribusiness-software-afghanistan',
        ];

        $pages = ContentPage::query()->whereIn('slug', $slugs)->get()->keyBy('slug');

        $this->assertCount(3, $pages);

        foreach ($slugs as $slug) {
            $page = $pages->get($slug);

            $this->assertNotNull($page);
            $this->assertSame('industry', $page->type);
            $this->assertSame('published', $page->status);
            $this->assertCount(6, $page->faqs('en'));
            $this->assertCount(6, $page->faqs('fa'));
            $this->assertCount(6, $page->faqs('ps'));
            $this->assertNotEmpty($page->translation('body', 'fa'));
            $this->assertNotEmpty($page->translation('body', 'ps'));
            $this->assertCount(8, $page->industryProfile('en')['capabilities']);
        }

        $this->assertStringContainsString('connect authorized rights to measured operations and accountable payments', $pages->get($slugs[0])->translation('body', 'en'));
        $this->assertStringContainsString('connect assets, service and meter-to-billing accountability', $pages->get($slugs[1])->translation('body', 'en'));
        $this->assertStringContainsString('preserve the chain from farm activity to sale', $pages->get($slugs[2])->translation('body', 'en'));

        $this->get('/mining-extractives-software-afghanistan')
            ->assertOk()
            ->assertSee('industry-profile-section', false)
            ->assertSee('Royalties, taxes, fees and other payments')
            ->assertSee('Can production, stockpiles and dispatch be reconciled?')
            ->assertSee('2023 EITI Requirements')
            ->assertSee('href="'.url('/erp-systems-afghanistan').'"', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/fa/energy-utilities-management-software-afghanistan')
            ->assertOk()
            ->assertSee('نرم‌افزار energy باید asset، service و accountability از meter تا billing را وصل کند')
            ->assertSee('SCADA');

        $this->get('/ps/agriculture-agribusiness-software-afghanistan')
            ->assertOk()
            ->assertSee('agriculture سافټویر باید له farm activity څخه تر sale پورې زنځیر وساتي')
            ->assertSee('harvest lot');

        $industrySitemap = $this->get('/sitemaps/industries.xml')->assertOk();

        foreach ($slugs as $slug) {
            $industrySitemap->assertSee('/'.$slug, false);
        }
    }

    public function test_resource_and_infrastructure_seeder_preserves_cms_content(): void
    {
        $mining = ContentPage::query()->create([
            'type' => 'industry',
            'slug' => 'mining-extractives-software-afghanistan',
            'title' => ['en' => 'Editor-owned mining page'],
            'body' => ['en' => '<h2>Approved mining editorial</h2>'],
            'status' => 'published',
        ]);

        $this->seed(ResourceInfrastructureIndustrySeeder::class);

        $this->assertSame('Editor-owned mining page', $mining->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Approved mining editorial</h2>', $mining->fresh()->translation('body', 'en'));
        $this->assertDatabaseCount('content_pages', 3);
        $this->assertDatabaseHas('content_pages', ['slug' => 'energy-utilities-management-software-afghanistan']);
        $this->assertDatabaseHas('content_pages', ['slug' => 'agriculture-agribusiness-software-afghanistan']);
    }

    public function test_trade_and_telecommunications_industries_are_localized_profiled_and_link_complete(): void
    {
        $this->seed(DatabaseSeeder::class);

        $slugs = [
            'import-export-trade-management-software-afghanistan',
            'telecommunications-oss-bss-software-afghanistan',
        ];

        $pages = ContentPage::query()->whereIn('slug', $slugs)->get()->keyBy('slug');

        $this->assertCount(2, $pages);

        foreach ($slugs as $slug) {
            $page = $pages->get($slug);

            $this->assertNotNull($page);
            $this->assertSame('industry', $page->type);
            $this->assertSame('published', $page->status);
            $this->assertCount(6, $page->faqs('en'));
            $this->assertCount(6, $page->faqs('fa'));
            $this->assertCount(6, $page->faqs('ps'));
            $this->assertNotEmpty($page->translation('body', 'fa'));
            $this->assertNotEmpty($page->translation('body', 'ps'));
            $this->assertCount(8, $page->industryProfile('en')['capabilities']);
        }

        $trade = $pages->get($slugs[0]);
        $telecommunications = $pages->get($slugs[1]);

        $this->assertStringContainsString('connect the commercial order to cross-border evidence and landed cost', $trade->translation('body', 'en'));
        $this->assertStringContainsString('connect service intent to activation, experience and revenue', $telecommunications->translation('body', 'en'));

        $this->get('/import-export-trade-management-software-afghanistan')
            ->assertOk()
            ->assertSee('industry-profile-section', false)
            ->assertSee('Customs declarations and ASYCUDA boundary')
            ->assertSee('Is this software a replacement for ASYCUDA or a customs broker?')
            ->assertSee('WCO Data Model')
            ->assertSee('href="'.url('/transport-logistics-software-afghanistan').'"', false)
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/fa/telecommunications-oss-bss-software-afghanistan')
            ->assertOk()
            ->assertSee('نرم‌افزار telecommunications باید service intent را به activation، experience و revenue وصل کند')
            ->assertSee('mobile core')
            ->assertSee('ATRA');

        $this->get('/ps/telecommunications-oss-bss-software-afghanistan')
            ->assertOk()
            ->assertSee('telecommunications سافټویر باید service intent له activation، experience او revenue سره ونښلوي');

        $industrySitemap = $this->get('/sitemaps/industries.xml')->assertOk();

        foreach ($slugs as $slug) {
            $industrySitemap->assertSee('/'.$slug, false);
        }

        $allSlugs = ContentPage::query()->pluck('slug')->all();

        ContentPage::query()->get()->each(function (ContentPage $page) use ($allSlugs): void {
            foreach ((array) data_get($page->metadata, 'related_slugs', []) as $relatedSlug) {
                $this->assertContains(
                    $relatedSlug,
                    $allSlugs,
                    "The related-content target [{$relatedSlug}] referenced by [{$page->slug}] must exist.",
                );
            }
        });

        $energyRelated = ContentPage::query()
            ->where('slug', 'energy-utilities-management-software-afghanistan')
            ->firstOrFail()
            ->metadata['related_slugs'];

        $this->assertContains('business-intelligence-reporting-afghanistan', $energyRelated);
        $this->assertContains('software-security-hosting-afghanistan', $energyRelated);
        $this->assertNotContains('business-intelligence-analytics-afghanistan', $energyRelated);
        $this->assertNotContains('security-hosting-data-protection-afghanistan', $energyRelated);
    }

    public function test_trade_release_preserves_cms_content_and_resource_release_repairs_obsolete_links(): void
    {
        $trade = ContentPage::query()->create([
            'type' => 'industry',
            'slug' => 'import-export-trade-management-software-afghanistan',
            'title' => ['en' => 'Editor-owned trade page'],
            'body' => ['en' => '<h2>Approved trade editorial</h2>'],
            'status' => 'published',
        ]);

        $this->seed(TradeTelecommunicationsIndustrySeeder::class);

        $this->assertSame('Editor-owned trade page', $trade->fresh()->translation('title', 'en'));
        $this->assertSame('<h2>Approved trade editorial</h2>', $trade->fresh()->translation('body', 'en'));
        $this->assertDatabaseCount('content_pages', 2);
        $this->assertDatabaseHas('content_pages', ['slug' => 'telecommunications-oss-bss-software-afghanistan']);

        $energy = ContentPage::query()->create([
            'type' => 'industry',
            'slug' => 'energy-utilities-management-software-afghanistan',
            'title' => ['en' => 'Editor-owned energy page'],
            'body' => ['en' => '<h2>Approved energy editorial</h2>'],
            'metadata' => ['related_slugs' => [
                'business-intelligence-analytics-afghanistan',
                'security-hosting-data-protection-afghanistan',
            ]],
            'status' => 'published',
        ]);

        $this->seed(ResourceInfrastructureIndustrySeeder::class);

        $energy->refresh();

        $this->assertSame('Editor-owned energy page', $energy->translation('title', 'en'));
        $this->assertSame('<h2>Approved energy editorial</h2>', $energy->translation('body', 'en'));
        $this->assertSame([
            'business-intelligence-reporting-afghanistan',
            'software-security-hosting-afghanistan',
        ], $energy->metadata['related_slugs']);
        $this->assertDatabaseCount('content_pages', 5);
    }
}
