<?php

use App\Models\ContentPage;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SLUG = 'kasib-accounting-software';

    public function up(): void
    {
        $summary = [
            'en' => 'Kasib brings sales, purchases, stock and day-to-day accounts together for shops and trading businesses in Afghanistan.',
            'fa' => 'کاسب برای دکان‌ها و شرکت‌های تجارتی افغانستان ساخته شده تا فروش، خرید، موجودی کالا و حساب‌های روزمره را یکجا ثبت کنند.',
            'ps' => 'کاسب د افغانستان دوکانونو او سوداګریزو شرکتونو ته د پلور، پېرود، د توکو موجودۍ او ورځنیو حسابونو د ثبت یوه ګډه وسیله ده.',
        ];

        ContentPage::query()->firstOrCreate(['slug' => self::SLUG], [
            'type' => 'product',
            'title' => [
                'en' => 'Kasib — Accounting & Inventory Software',
                'fa' => 'کاسب — نرم‌افزار حسابداری و مدیریت موجودی',
                'ps' => 'کاسب — د حسابدارۍ او موجودۍ سافټویر',
            ],
            'eyebrow' => [
                'en' => 'For shops and trading businesses',
                'fa' => 'برای دکان‌ها و شرکت‌های تجارتی',
                'ps' => 'د دوکانونو او سوداګریزو شرکتونو لپاره',
            ],
            'summary' => $summary,
            'body' => [
                'en' => '<h2>From receiving stock to recording a sale</h2><p>Record purchases as goods come in, track quantities on hand, and issue invoices as you sell. Keep customer and supplier accounts alongside those transactions, so you can see what is owed without searching through separate notebooks or spreadsheets.</p><h2>Know where the day’s money went</h2><p>Record payments and expenses as they happen. Review reports for sales, purchases, stock and outstanding balances before deciding what to reorder or whom to follow up with.</p><h2>See Kasib with a workflow like yours</h2><p>Tell us what you sell and how you handle credit sales. In a demo we can walk through a sample purchase, a sale and a payment, then show where to find the stock and account balances.</p>',
                'fa' => '<h2>از دریافت کالا تا ثبت فروش</h2><p>هنگام ورود کالا، خرید را ثبت کنید؛ موجودی را ببینید و هنگام فروش فاکتور صادر کنید. حساب مشتریان و عرضه‌کنندگان را در کنار همین معاملات نگه دارید تا برای دانستن طلب و بدهی به چند دفتر یا فایل اکسل مراجعه نکنید.</p><h2>مصارف و پرداخت‌های روز را بررسی کنید</h2><p>پرداخت‌ها و مصارف را به‌موقع ثبت کنید. گزارش‌های فروش، خرید، موجودی و حساب‌های باقی‌مانده کمک می‌کند بدانید کدام کالا را دوباره سفارش بدهید و کدام حساب را پیگیری کنید.</p><h2>کاسب را با نمونه‌ای نزدیک به کار خود ببینید</h2><p>بگویید چه می‌فروشید و فروش نسیه را چگونه ثبت می‌کنید. در دیمو می‌توانیم یک خرید، یک فروش و یک پرداخت نمونه را ثبت کنیم و بعد موجودی و مانده حساب‌ها را نشان بدهیم.</p>',
                'ps' => '<h2>د توکو له ترلاسه کولو تر پلور پورې</h2><p>کله چې توکي درورسیږي، پېرود ثبت کړئ. د پاتې توکو شمېر وګورئ او د پلور پر مهال بل جوړ کړئ. د پېرودونکو او عرضه کوونکو حسابونه له همدې معاملو سره وساتئ، څو د پور او طلب معلومولو لپاره بېلابېل کتابونه یا اېکسل فایلونه ونه لټوئ.</p><h2>د ورځې ورکړې او لګښتونه وګورئ</h2><p>ورکړې او لګښتونه پر وخت ثبت کړئ. د پلور، پېرود، موجودۍ او پاتې حسابونو راپورونه درښيي چې کوم توکي بیا راوغواړئ او کوم حسابونه تعقیب کړئ.</p><h2>کاسب د خپلې سوداګرۍ په څېر بېلګه کې وګورئ</h2><p>راته ووایئ چې څه پلورئ او نسیه پلور څنګه ثبتوئ. په ډیمو کې یو بېلګه‌ییز پېرود، پلور او ورکړه ثبتوو، بیا د توکو موجودي او د حسابونو پاتې پیسې درښیو.</p>',
            ],
            'meta_title' => [
                'en' => 'Accounting & Inventory Software for Afghan Shops | Kasib',
                'fa' => 'نرم‌افزار حسابداری و موجودی دکان در افغانستان | کاسب',
                'ps' => 'د افغان دوکانونو د حسابدارۍ او موجودۍ سافټویر | کاسب',
            ],
            'meta_description' => $summary,
            'primary_query' => [
                'en' => 'shop accounting and inventory software Afghanistan',
                'fa' => 'نرم‌افزار حسابداری و موجودی دکان در افغانستان',
                'ps' => 'د افغانستان د دوکانونو حسابداري او موجودي',
            ],
            'search_intent' => 'commercial',
            'metadata' => [
                'release' => 'kasib-2026-12-10',
                'product' => [
                    'code' => 'KASIB',
                    'accent' => '#047857',
                    'category' => ['en' => 'Shop accounting and inventory', 'fa' => 'حسابداری و موجودی دکان', 'ps' => 'د دوکان حسابداري او موجودي'],
                    'platform' => ['en' => 'Web application', 'fa' => 'نرم‌افزار تحت وب', 'ps' => 'وېب اپلېکېشن'],
                    'deployment' => ['en' => 'Ask about setup for your business', 'fa' => 'درباره راه‌اندازی برای تجارت خود بپرسید', 'ps' => 'د خپلې سوداګرۍ د تنظیم په اړه پوښتنه وکړئ'],
                    'status' => ['en' => 'Available for demonstration', 'fa' => 'آماده نمایش', 'ps' => 'ډیمو ته چمتو دی'],
                    'features' => [
                        ['en' => 'Sales and invoices', 'fa' => 'فروش و فاکتور', 'ps' => 'پلور او بلونه'],
                        ['en' => 'Purchases and stock', 'fa' => 'خرید و موجودی', 'ps' => 'پېرود او موجودي'],
                        ['en' => 'Customer and supplier accounts', 'fa' => 'حساب مشتریان و عرضه‌کنندگان', 'ps' => 'د پېرودونکو او عرضه کوونکو حسابونه'],
                        ['en' => 'Payments and expenses', 'fa' => 'پرداخت‌ها و مصارف', 'ps' => 'ورکړې او لګښتونه'],
                    ],
                ],
                'cta' => [
                    'heading' => ['en' => 'Request a Kasib demo', 'fa' => 'درخواست دیموی کاسب', 'ps' => 'د کاسب ډیمو وغواړئ'],
                    'description' => ['en' => 'Tell us what you sell and which accounts or stock records you want to manage.', 'fa' => 'بگویید چه می‌فروشید و می‌خواهید کدام حساب‌ها یا موجودی کالا را مدیریت کنید.', 'ps' => 'راته ووایئ چې څه پلورئ او کوم حسابونه یا د توکو ریکارډونه سمبالول غواړئ.'],
                    'primary_label' => ['en' => 'Request a Kasib demo', 'fa' => 'درخواست دیموی کاسب', 'ps' => 'د کاسب ډیمو وغواړئ'],
                    'primary_intent' => 'proposal',
                ],
                'faqs' => [
                    [
                        'question' => ['en' => 'Who is Kasib for?', 'fa' => 'کاسب برای چه کسانی مناسب است؟', 'ps' => 'کاسب د چا لپاره مناسب دی؟'],
                        'answer' => ['en' => 'Kasib is for shop owners and trading businesses that want to track sales, purchases, inventory and balances in one place.', 'fa' => 'کاسب برای دکان‌داران و شرکت‌های تجارتی است که می‌خواهند فروش، خرید، موجودی و مانده حساب‌ها را یکجا ثبت کنند.', 'ps' => 'کاسب د دوکاندارانو او سوداګریزو شرکتونو لپاره دی چې غواړي پلور، پېرود، موجودي او پاتې حسابونه یو ځای ثبت کړي.'],
                    ],
                    [
                        'question' => ['en' => 'Can I see how Kasib handles a credit sale?', 'fa' => 'آیا می‌توانم روند فروش نسیه را در کاسب ببینم؟', 'ps' => 'په کاسب کې د نسیه پلور بهیر لیدلای شم؟'],
                        'answer' => ['en' => 'Yes. Ask for a Kasib demo and we can show how a sample sale and subsequent payment appear in the customer account.', 'fa' => 'بلی. دیموی کاسب را درخواست کنید تا ثبت فروش نمونه و پرداخت بعدی را در حساب مشتری نشان بدهیم.', 'ps' => 'هو. د کاسب ډیمو وغواړئ، څو دروښیو چې بېلګه‌ییز پلور او وروسته ورکړه د پېرودونکي په حساب کې څنګه ښکاري.'],
                    ],
                ],
            ],
            'status' => 'published',
            'featured' => true,
            'sort_order' => 11,
            'sitemap_last_modified_at' => now(),
            'published_at' => now(),
        ]);
    }

    public function down(): void
    {
        ContentPage::query()
            ->where('slug', self::SLUG)
            ->where('metadata->release', 'kasib-2026-12-10')
            ->delete();
    }
};
