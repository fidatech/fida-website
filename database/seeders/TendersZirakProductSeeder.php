<?php

namespace Database\Seeders;

use App\Models\ContentPage;
use Illuminate\Database\Seeder;

/** The pages of Tenders.af and Zirak. Facts and prices are those shown on the two sites in December 2026. */
class TendersZirakProductSeeder extends Seeder
{
    public const RELEASE = 'tenders-zirak-2026-12-23';

    public const SLUGS = ['tenders-af-afghanistan-tenders', 'zirak-ai-courses-dari-pashto'];

    public function run(): void
    {
        foreach ([$this->tenders(), $this->zirak()] as $page) {
            ContentPage::query()->firstOrCreate(['slug' => $page['slug']], $page + [
                'type' => 'product',
                'search_intent' => 'commercial',
                'status' => 'published',
                'featured' => true,
                'sitemap_last_modified_at' => now(),
                'published_at' => now(),
            ]);
        }
    }

    /** @return array{en: string, fa: string, ps: string} */
    private function t(string $en, string $fa, string $ps): array
    {
        return compact('en', 'fa', 'ps');
    }

    private function faq(array $question, array $answer): array
    {
        return ['question' => $this->t(...$question), 'answer' => $this->t(...$answer)];
    }

    private function tenders(): array
    {
        return [
            'slug' => self::SLUGS[0],
            'title' => $this->t('Tenders.af — Tenders in Afghanistan', 'Tenders.af — داوطلبی‌های افغانستان', 'Tenders.af — د افغانستان داوطلبۍ'),
            'eyebrow' => $this->t('For suppliers and buyers', 'برای عرضه‌کنندگان و خریداران', 'د عرضه کوونکو او پېرودونکو لپاره'),
            'summary' => $this->t(
                'Tenders.af lists tenders in Afghanistan from NGOs, UN agencies, government offices and private buyers, and sends companies the ones that match by email and WhatsApp.',
                'Tenders.af داوطلبی‌های NGO، ملل متحد، ادارات دولتی و خریداران خصوصی افغانستان را در یک جا نشر می‌کند و داوطلبی‌های مناسب را با ایمیل و واتساپ به شرکت‌ها می‌فرستد.',
                'Tenders.af د افغانستان د NGO، ملګرو ملتونو، دولتي ادارو او خصوصي پېرودونکو داوطلبۍ په یوه ځای کې خپروي او مناسبې یې شرکتونو ته په برېښنالیک او واټساپ لېږي.',
            ),
            'body' => $this->t(
                '<h2>What is Tenders.af?</h2><p>Tenders.af is a website for tenders in Afghanistan, made by Fida Technologies in Kabul. It has two parts: a list of tenders you can search by sector, province, kind of tender and buyer, and a free directory of companies that supply goods, works and services.</p><h2>How does a company find tenders on it?</h2><ol><li>Register the company, free of charge, and add its profile and licence.</li><li>Choose the sectors, categories and kinds of tender it works in.</li><li>Read the summary and deadline of each matching tender. On a paid plan, open the full details, download the documents and work out the bid price on the same page.</li></ol><p>Bids go to the buyer in the way the tender says. Tenders.af shows where and how, and does not submit bids for you.</p><h2>How does a buyer post a tender?</h2><p>A ministry, NGO, UN agency or company registers, chooses “Post tenders”, writes the tender and sends it. The team checks it before it is published. Posting is free at the moment.</p><h2>What does it cost?</h2><table><thead><tr><th>Plan</th><th>Afghan companies, a month</th><th>NGOs and international, a month</th><th>Users</th></tr></thead><tbody><tr><td>Free</td><td>0 AFN</td><td>0 USD</td><td>1</td></tr><tr><td>Basic</td><td>600 AFN</td><td>9 USD</td><td>1</td></tr><tr><td>Pro</td><td>1,000 AFN</td><td>15 USD</td><td>Up to 3</td></tr><tr><td>Business</td><td>2,000 AFN</td><td>29 USD</td><td>Up to 10</td></tr></tbody></table><p>Prices as shown on tenders.af in December 2026. A yearly plan costs less than twelve single months.</p>',
                '<h2>Tenders.af چیست؟</h2><p>Tenders.af وب‌سایت داوطلبی‌های افغانستان است که Fida Technologies در کابل ساخته است. دو بخش دارد: فهرست داوطلبی‌ها با جستجو به سکتور، ولایت، نوع داوطلبی و خریدار، و فهرست رایگان شرکت‌هایی که اجناس، کارهای ساختمانی و خدمات عرضه می‌کنند.</p><h2>شرکت چگونه داوطلبی پیدا می‌کند؟</h2><ol><li>شرکت را رایگان ثبت کنید و معرفی و جواز آن را اضافه کنید.</li><li>سکتورها، بخش‌ها و نوع داوطلبی‌هایی را که کار می‌کنید انتخاب کنید.</li><li>خلاصه و ضرب‌الاجل هر داوطلبی مناسب را بخوانید. با پلان پولی جزئیات کامل را باز کنید، اسناد را دانلود کنید و قیمت پیشنهاد را در همان صفحه حساب کنید.</li></ol><p>پیشنهاد را به همان شکلی که در داوطلبی نوشته شده به خریدار می‌فرستید. Tenders.af نشان می‌دهد کجا و چگونه، ولی به جای شما پیشنهاد نمی‌فرستد.</p><h2>خریدار چگونه داوطلبی نشر می‌کند؟</h2><p>وزارت، NGO، اداره ملل متحد یا شرکت ثبت‌نام می‌کند، گزینه نشر داوطلبی را انتخاب می‌کند، داوطلبی را می‌نویسد و می‌فرستد. تیم ما پیش از نشر آن را بررسی می‌کند. نشر داوطلبی فعلاً رایگان است.</p><h2>قیمت آن چقدر است؟</h2><table><thead><tr><th>پلان</th><th>شرکت‌های افغان، ماهانه</th><th>NGO و بین‌المللی، ماهانه</th><th>کاربر</th></tr></thead><tbody><tr><td>رایگان</td><td>۰ افغانی</td><td>۰ دالر</td><td>۱</td></tr><tr><td>Basic</td><td>۶۰۰ افغانی</td><td>۹ دالر</td><td>۱</td></tr><tr><td>Pro</td><td>۱۰۰۰ افغانی</td><td>۱۵ دالر</td><td>تا ۳</td></tr><tr><td>Business</td><td>۲۰۰۰ افغانی</td><td>۲۹ دالر</td><td>تا ۱۰</td></tr></tbody></table><p>قیمت‌ها مطابق tenders.af در دسمبر ۲۰۲۶ است. پلان سالانه از دوازده ماه جداگانه ارزان‌تر است.</p>',
                '<h2>Tenders.af څه شی دی؟</h2><p>Tenders.af د افغانستان د داوطلبیو وېب‌سایټ دی چې Fida Technologies په کابل کې جوړ کړی. دوه برخې لري: د داوطلبیو لېست چې د سکتور، ولایت، ډول او پېرودونکي له مخې پکې لټون کېږي، او د هغو شرکتونو وړیا لارښود چې توکي، ساختماني کارونه او خدمتونه وړاندې کوي.</p><h2>شرکت پکې څنګه داوطلبي پیدا کوي؟</h2><ol><li>شرکت وړیا ثبت کړئ او پېژندنه او جواز یې ورزیات کړئ.</li><li>هغه سکتورونه، برخې او د داوطلبۍ ډولونه وټاکئ چې کار پکې کوئ.</li><li>د هرې مناسبې داوطلبۍ لنډیز او وروستۍ نېټه ولولئ. په پیسو پلان کې بشپړ معلومات پرانیزئ، اسناد ډاونلوډ کړئ او د وړاندیز بیه په هماغه پاڼه کې حساب کړئ.</li></ol><p>وړاندیز پېرودونکي ته په هغه ډول لېږئ چې په داوطلبۍ کې لیکل شوي. Tenders.af ښيي چې چېرته او څنګه، خو ستاسو پر ځای وړاندیز نه لېږي.</p><h2>پېرودونکی څنګه داوطلبي خپروي؟</h2><p>وزارت، NGO، د ملګرو ملتونو اداره یا شرکت نوم لیکنه کوي، د داوطلبۍ خپرول ټاکي، داوطلبي لیکي او لېږي یې. زموږ ټیم یې له خپرولو مخکې ګوري. خپرول اوس وړیا دي.</p><h2>بیه یې څومره ده؟</h2><table><thead><tr><th>پلان</th><th>افغان شرکتونه، په میاشت کې</th><th>NGO او نړیوال، په میاشت کې</th><th>کاروونکي</th></tr></thead><tbody><tr><td>وړیا</td><td>۰ افغانۍ</td><td>۰ ډالر</td><td>۱</td></tr><tr><td>Basic</td><td>۶۰۰ افغانۍ</td><td>۹ ډالر</td><td>۱</td></tr><tr><td>Pro</td><td>۱۰۰۰ افغانۍ</td><td>۱۵ ډالر</td><td>تر ۳</td></tr><tr><td>Business</td><td>۲۰۰۰ افغانۍ</td><td>۲۹ ډالر</td><td>تر ۱۰</td></tr></tbody></table><p>بیې د ۲۰۲۶ د ډسمبر د tenders.af له مخې دي. کلنی پلان له دولسو جلا میاشتو ارزانه دی.</p>',
            ),
            'meta_title' => $this->t('Tenders in Afghanistan: NGO, UN & Government | Tenders.af', 'داوطلبی‌های افغانستان: NGO، ملل متحد و دولت | Tenders.af', 'د افغانستان داوطلبۍ: NGO، ملګري ملتونه او دولت | Tenders.af'),
            'meta_description' => $this->t(
                'Find NGO, UN, government and private tenders in Afghanistan on Tenders.af. Free company registration, alerts by email and WhatsApp, plans from 600 AFN a month.',
                'داوطلبی‌های NGO، ملل متحد، دولت و شرکت‌های افغانستان را در Tenders.af پیدا کنید. ثبت شرکت رایگان، خبر دادن با ایمیل و واتساپ، پلان از ۶۰۰ افغانی در ماه.',
                'د افغانستان د NGO، ملګرو ملتونو، دولت او شرکتونو داوطلبۍ په Tenders.af کې ومومئ. د شرکت وړیا ثبت، په برېښنالیک او واټساپ خبرتیا، پلان په میاشت کې له ۶۰۰ افغانیو.',
            ),
            'primary_query' => $this->t('tenders in Afghanistan', 'داوطلبی‌های افغانستان', 'د افغانستان داوطلبۍ'),
            'metadata' => [
                'release' => self::RELEASE,
                'product' => [
                    'code' => 'TENDERS.AF',
                    'accent' => '#15803d',
                    'category' => $this->t('Tender website and company directory', 'وب‌سایت داوطلبی و فهرست شرکت‌ها', 'د داوطلبیو وېب‌سایټ او د شرکتونو لارښود'),
                    'platform' => $this->t('Website, on phone and computer', 'وب‌سایت، در موبایل و کمپیوتر', 'وېب‌سایټ، په موبایل او کمپیوټر کې'),
                    'deployment' => $this->t('Register at tenders.af', 'ثبت‌نام در tenders.af', 'په tenders.af کې نوم لیکنه'),
                    'status' => $this->t('New and open for registration', 'جدید و باز برای ثبت‌نام', 'نوی او د نوم لیکنې لپاره پرانیستی'),
                    'features' => [
                        $this->t('Search by sector and province', 'جستجو به سکتور و ولایت', 'د سکتور او ولایت لټون'),
                        $this->t('Alerts by email and WhatsApp', 'خبر دادن با ایمیل و واتساپ', 'په برېښنالیک او واټساپ خبرتیا'),
                        $this->t('Company directory', 'فهرست شرکت‌ها', 'د شرکتونو لارښود'),
                        $this->t('Bid price calculator', 'محاسبه قیمت پیشنهاد', 'د وړاندیز د بیې حساب'),
                        $this->t('Posting tenders for buyers', 'نشر داوطلبی برای خریداران', 'د پېرودونکو لپاره د داوطلبۍ خپرول'),
                    ],
                ],
                'cta' => [
                    'heading' => $this->t('Post your tenders or list your company', 'داوطلبی خود را نشر یا شرکت خود را ثبت کنید', 'خپله داوطلبي خپره یا خپل شرکت ثبت کړئ'),
                    'description' => $this->t('Register at tenders.af, or write to us if your organization publishes tenders regularly and wants help starting.', 'در tenders.af ثبت‌نام کنید، یا اگر اداره شما مرتب داوطلبی نشر می‌کند و در شروع کمک می‌خواهد به ما بنویسید.', 'په tenders.af کې نوم لیکنه وکړئ، یا که اداره مو په منظم ډول داوطلبۍ خپروي او د پیل مرسته غواړي، موږ ته ولیکئ.'),
                    'primary_label' => $this->t('Talk to us about tenders', 'درباره داوطلبی با ما صحبت کنید', 'د داوطلبیو په اړه راسره خبرې وکړئ'),
                    'primary_intent' => 'proposal',
                ],
                'faqs' => [
                    $this->faq(['Is it free to register a company on Tenders.af?', 'آیا ثبت شرکت در Tenders.af رایگان است؟', 'ایا په Tenders.af کې د شرکت ثبت وړیا دی؟'],
                        ['Yes. A registered company gets a public profile, reads the summary and deadline of every tender, and gets a weekly email of matching tenders without paying.', 'بلی. شرکت ثبت‌شده معرفی عمومی دارد، خلاصه و ضرب‌الاجل هر داوطلبی را می‌خواند و هر هفته یک ایمیل از داوطلبی‌های مناسب می‌گیرد، بدون پرداخت.', 'هو. ثبت شوی شرکت عمومي پېژندنه لري، د هرې داوطلبۍ لنډیز او وروستۍ نېټه لوستلای شي او هره اوونۍ د مناسبو داوطلبیو برېښنالیک ترلاسه کوي، پرته له پیسو.']),
                    $this->faq(['Who can post a tender on Tenders.af?', 'چه کسی می‌تواند در Tenders.af داوطلبی نشر کند؟', 'په Tenders.af کې څوک داوطلبي خپرولای شي؟'],
                        ['Any organization that buys: a ministry or government office, an NGO, a UN agency or a private company. Each tender is checked before it is published.', 'هر اداره‌ای که خرید می‌کند: وزارت یا اداره دولتی، NGO، اداره ملل متحد یا شرکت خصوصی. هر داوطلبی پیش از نشر بررسی می‌شود.', 'هره اداره چې پېرود کوي: وزارت یا دولتي اداره، NGO، د ملګرو ملتونو اداره یا خصوصي شرکت. هره داوطلبي له خپرولو مخکې کتل کېږي.']),
                    $this->faq(['Can I submit my bid through Tenders.af?', 'آیا می‌توانم پیشنهاد خود را از طریق Tenders.af بفرستم؟', 'ایا خپل وړاندیز د Tenders.af له لارې لېږلای شم؟'],
                        ['No. You send the bid to the buyer in the way the tender says, for example by email or in a sealed envelope. Tenders.af shows you where and how.', 'نه. پیشنهاد را به شکلی که در داوطلبی نوشته شده به خریدار می‌فرستید، مثلاً با ایمیل یا پاکت مهرشده. Tenders.af نشان می‌دهد کجا و چگونه.', 'نه. وړاندیز پېرودونکي ته په هغه ډول لېږئ چې په داوطلبۍ کې لیکل شوي، لکه په برېښنالیک یا تړلي پاکټ کې. Tenders.af ښيي چې چېرته او څنګه.']),
                    $this->faq(['Which languages does Tenders.af use?', 'Tenders.af به کدام زبان است؟', 'Tenders.af په کومه ژبه دی؟'],
                        ['The site is in English today. Dari and Pashto are planned.', 'سایت فعلاً به انگلیسی است. دری و پشتو در پلان است.', 'سایټ اوس په انګلیسي دی. دري او پښتو په پلان کې دي.']),
                ],
                'related_slugs' => ['request-for-quotation', 'products', self::SLUGS[1]],
            ],
            'sort_order' => 12,
        ];
    }

    private function zirak(): array
    {
        return [
            'slug' => self::SLUGS[1],
            'title' => $this->t('Zirak — AI Classes in Dari and Pashto', 'زیرک — صنف‌های هوش مصنوعی به دری و پشتو', 'ځیرک — په پښتو او دري د مصنوعي ځیرکتیا ټولګي'),
            'eyebrow' => $this->t('Online institute for Afghanistan', 'انستیتوت آنلاین برای افغانستان', 'د افغانستان لپاره آنلاین انسټیټیوټ'),
            'summary' => $this->t(
                'Zirak is an online institute that teaches people in Afghanistan to use AI, in Dari and Pashto, through five levels with practice, tests and certificates.',
                'زیرک یک انستیتوت آنلاین است که استفاده از هوش مصنوعی را به دری و پشتو در پنج سطح با تمرین، امتحان و سرتفیکت به مردم افغانستان یاد می‌دهد.',
                'ځیرک آنلاین انسټیټیوټ دی چې د افغانستان خلکو ته په پښتو او دري د مصنوعي ځیرکتیا کارول په پنځو کچو کې له تمرین، ازموینې او سرټیفیکېټ سره ور زده کوي.',
            ),
            'body' => $this->t(
                '<h2>What is Zirak?</h2><p>Zirak is an online institute for Afghanistan, made by Fida Technologies. Its main path teaches practical use of AI in Dari and Pashto, for people who have never used it and for those who already work with it. The site opens at zirak.af on a phone or a computer.</p><h2>What are the five levels?</h2><ol><li><strong>AI Basics.</strong> What AI is, first conversations with a chatbot, and using it safely. Free.</li><li><strong>Prompting and everyday AI.</strong> Clear prompts, study, letters, translation and pictures.</li><li><strong>AI for work.</strong> Documents, spreadsheets, slides, social media posts, design and short videos.</li><li><strong>Build with AI.</strong> Automation without code, coding with an AI helper and a simple chatbot.</li><li><strong>AI professional.</strong> A portfolio project, freelancing, finding clients and a final project.</li></ol><h2>How does a level work?</h2><p>Each level has short classes, practice after each class, a test and a certificate. An AI tutor answers questions about the class. Classes are made for phones and slow internet, and lessons can be saved to study offline. Anyone can check a certificate on the site.</p><h2>What does it cost?</h2><p>Level 1 is free. Zirak Plus opens every level and course for 999 AFN for 30 days, and levels and courses can also be bought one by one. Payment is with HesabPay. Prices as shown on zirak.af in December 2026.</p><h2>Does it teach other subjects?</h2><p>Cyber security, web development, digital marketing, graphic design, freelancing and other subjects are being added beside the AI path.</p>',
                '<h2>زیرک چیست؟</h2><p>زیرک یک انستیتوت آنلاین برای افغانستان است که Fida Technologies ساخته است. مسیر اصلی آن استفاده عملی از هوش مصنوعی را به دری و پشتو یاد می‌دهد، هم برای کسی که هرگز استفاده نکرده و هم برای کسی که با آن کار می‌کند. سایت در zirak.af در موبایل و کمپیوتر باز می‌شود.</p><h2>پنج سطح کدام‌اند؟</h2><ol><li><strong>مبانی هوش مصنوعی.</strong> هوش مصنوعی چیست، اولین گفتگو با چت‌بات و استفاده مصون. رایگان.</li><li><strong>پرامپت‌نویسی و هوش مصنوعی روزمره.</strong> پرامپت واضح، درس، مکتوب، ترجمه و تصویر.</li><li><strong>هوش مصنوعی برای کار.</strong> سند، اکسل، سلاید، پست شبکه‌های اجتماعی، دیزاین و ویدیوی کوتاه.</li><li><strong>ساختن با هوش مصنوعی.</strong> خودکارسازی بدون کد، کدنویسی با کمک هوش مصنوعی و یک چت‌بات ساده.</li><li><strong>مسلکی هوش مصنوعی.</strong> پروژه برای پورتفولیو، فریلانسنگ، پیدا کردن مشتری و پروژه نهایی.</li></ol><h2>هر سطح چگونه است؟</h2><p>هر سطح درس‌های کوتاه، تمرین بعد از هر درس، امتحان و سرتفیکت دارد. استاد هوش مصنوعی به سوال‌های درس جواب می‌دهد. درس‌ها برای موبایل و انترنت ضعیف ساخته شده و برای خواندن آفلاین ذخیره می‌شود. هر کس می‌تواند سرتفیکت را در سایت بررسی کند.</p><h2>قیمت آن چقدر است؟</h2><p>سطح اول رایگان است. Zirak Plus همه سطح‌ها و کورس‌ها را برای ۳۰ روز به ۹۹۹ افغانی باز می‌کند و هر سطح یا کورس جداگانه هم خریده می‌شود. پرداخت با حساب‌پی است. قیمت‌ها مطابق zirak.af در دسمبر ۲۰۲۶ است.</p><h2>مضمون‌های دیگر هم دارد؟</h2><p>امنیت سایبری، انکشاف وب، بازاریابی دیجیتال، گرافیک دیزاین، فریلانسنگ و مضمون‌های دیگر در کنار مسیر هوش مصنوعی اضافه می‌شود.</p>',
                '<h2>ځیرک څه شی دی؟</h2><p>ځیرک د افغانستان لپاره آنلاین انسټیټیوټ دی چې Fida Technologies جوړ کړی. اصلي لاره یې په پښتو او دري د مصنوعي ځیرکتیا عملي کارول ور زده کوي، هم هغه چا ته چې هېڅکله یې نه ده کارولې او هم هغه چا ته چې کار ورسره کوي. سایټ په zirak.af کې په موبایل او کمپیوټر پرانیستل کېږي.</p><h2>پنځه کچې کومې دي؟</h2><ol><li><strong>د مصنوعي ځیرکتیا اساسات.</strong> مصنوعي ځیرکتیا څه ده، له چټ‌باټ سره لومړنۍ خبرې او خوندي کارول. وړیا.</li><li><strong>پرامپټ لیکل او ورځنۍ مصنوعي ځیرکتیا.</strong> روښانه پرامپټ، زده کړه، لیکونه، ژباړه او انځورونه.</li><li><strong>د کار لپاره مصنوعي ځیرکتیا.</strong> سندونه، اېکسل، سلایډونه، د ټولنیزو رسنیو پوسټونه، ډیزاین او لنډې ویډیوګانې.</li><li><strong>له مصنوعي ځیرکتیا سره جوړول.</strong> بې کوډه اتومات کول، د مصنوعي ځیرکتیا په مرسته کوډ لیکل او ساده چټ‌باټ.</li><li><strong>د مصنوعي ځیرکتیا مسلکي.</strong> د پورټفولیو پروژه، فریلانسنګ، د پېرودونکو موندل او وروستۍ پروژه.</li></ol><h2>هره کچه څنګه ده؟</h2><p>هره کچه لنډ درسونه، له هر درس وروسته تمرین، ازموینه او سرټیفیکېټ لري. د مصنوعي ځیرکتیا ښوونکی د درس پوښتنو ته ځواب وايي. درسونه د موبایل او ورو انټرنېټ لپاره جوړ دي او د آفلاین لوستلو لپاره خوندي کېږي. هر څوک په سایټ کې سرټیفیکېټ کتلای شي.</p><h2>بیه یې څومره ده؟</h2><p>لومړۍ کچه وړیا ده. Zirak Plus ټولې کچې او کورسونه د ۳۰ ورځو لپاره په ۹۹۹ افغانیو پرانیزي، او هره کچه یا کورس جلا هم اخیستل کېږي. ورکړه په حساب‌پې ده. بیې د ۲۰۲۶ د ډسمبر د zirak.af له مخې دي.</p><h2>نور مضمونونه هم لري؟</h2><p>سایبري امنیت، د وېب جوړول، ډیجیټل بازار موندنه، ګرافیک ډیزاین، فریلانسنګ او نور مضمونونه د مصنوعي ځیرکتیا د لارې ترڅنګ ورزیاتېږي.</p>',
            ),
            'meta_title' => $this->t('Learn AI in Dari and Pashto: Online Classes | Zirak', 'آموزش هوش مصنوعی به دری: صنف‌های آنلاین | زیرک', 'په پښتو د مصنوعي ځیرکتیا زده کړه: آنلاین ټولګي | ځیرک'),
            'meta_description' => $this->t(
                'Learn to use AI in Dari and Pashto on Zirak, an online institute for Afghanistan. Five levels with practice, tests and certificates. Level 1 is free.',
                'استفاده از هوش مصنوعی را به دری و پشتو در زیرک یاد بگیرید. پنج سطح با تمرین، امتحان و سرتفیکت برای افغانستان. سطح اول رایگان است.',
                'په ځیرک کې په پښتو او دري د مصنوعي ځیرکتیا کارول زده کړئ. پنځه کچې له تمرین، ازموینې او سرټیفیکېټ سره. لومړۍ کچه وړیا ده.',
            ),
            'primary_query' => $this->t('learn AI in Dari and Pashto', 'آموزش هوش مصنوعی به دری', 'په پښتو د مصنوعي ځیرکتیا زده کړه'),
            'metadata' => [
                'release' => self::RELEASE,
                'product' => [
                    'code' => 'ZIRAK',
                    'accent' => '#5b2fb0',
                    'category' => $this->t('Online learning', 'آموزش آنلاین', 'آنلاین زده کړه'),
                    'platform' => $this->t('Website, on phone and computer', 'وب‌سایت، در موبایل و کمپیوتر', 'وېب‌سایټ، په موبایل او کمپیوټر کې'),
                    'deployment' => $this->t('Sign up at zirak.af', 'ثبت‌نام در zirak.af', 'په zirak.af کې نوم لیکنه'),
                    'status' => $this->t('Open for students', 'باز برای شاگردان', 'د زده کوونکو لپاره پرانیستی'),
                    'features' => [
                        $this->t('Five AI levels', 'پنج سطح هوش مصنوعی', 'د مصنوعي ځیرکتیا پنځه کچې'),
                        $this->t('Practice and tests', 'تمرین و امتحان', 'تمرین او ازموینې'),
                        $this->t('AI tutor', 'استاد هوش مصنوعی', 'د مصنوعي ځیرکتیا ښوونکی'),
                        $this->t('Certificates with an online check', 'سرتفیکت با بررسی آنلاین', 'سرټیفیکېټ له آنلاین کتنې سره'),
                        $this->t('Payment with HesabPay', 'پرداخت با حساب‌پی', 'په حساب‌پې ورکړه'),
                    ],
                ],
                'cta' => [
                    'heading' => $this->t('Train a group with Zirak', 'یک گروه را با زیرک آموزش دهید', 'له ځیرک سره یوه ډله وروزئ'),
                    'description' => $this->t('Students can sign up at zirak.af. If your organization wants classes for its staff or for a project, tell us how many people and which level.', 'شاگردان در zirak.af ثبت‌نام می‌کنند. اگر اداره شما برای کارمندان یا یک پروژه صنف می‌خواهد، بگویید چند نفر و کدام سطح.', 'زده کوونکي په zirak.af کې نوم لیکنه کوي. که اداره مو د کارکوونکو یا پروژې لپاره ټولګي غواړي، راته ووایئ چې څو کسه او کومه کچه.'),
                    'primary_label' => $this->t('Ask about group classes', 'درباره صنف گروهی بپرسید', 'د ډله‌ییزو ټولګیو پوښتنه وکړئ'),
                    'primary_intent' => 'proposal',
                ],
                'faqs' => [
                    $this->faq(['Can I learn AI in Dari or Pashto?', 'آیا می‌توانم هوش مصنوعی را به دری یا پشتو یاد بگیرم؟', 'ایا په پښتو یا دري مصنوعي ځیرکتیا زده کولای شم؟'],
                        ['Yes. Zirak teaches AI in Dari and Pashto at zirak.af. It starts with AI Basics for people who have never used AI, and that level is free.', 'بلی. زیرک در zirak.af هوش مصنوعی را به دری و پشتو درس می‌دهد. با مبانی هوش مصنوعی برای کسانی که هرگز استفاده نکرده‌اند شروع می‌شود و آن سطح رایگان است.', 'هو. ځیرک په zirak.af کې مصنوعي ځیرکتیا په پښتو او دري ور زده کوي. د مصنوعي ځیرکتیا له اساساتو پیلېږي، د هغو لپاره چې هېڅکله یې نه ده کارولې، او دا کچه وړیا ده.']),
                    $this->faq(['How much does Zirak cost?', 'قیمت زیرک چقدر است؟', 'د ځیرک بیه څومره ده؟'],
                        ['Level 1 is free. Zirak Plus opens every level and course for 999 AFN for 30 days, paid with HesabPay.', 'سطح اول رایگان است. Zirak Plus همه سطح‌ها و کورس‌ها را برای ۳۰ روز به ۹۹۹ افغانی باز می‌کند و پرداخت با حساب‌پی است.', 'لومړۍ کچه وړیا ده. Zirak Plus ټولې کچې او کورسونه د ۳۰ ورځو لپاره په ۹۹۹ افغانیو پرانیزي، او ورکړه په حساب‌پې ده.']),
                    $this->faq(['Do I need a computer?', 'آیا کمپیوتر لازم است؟', 'ایا کمپیوټر ته اړتیا لرم؟'],
                        ['No. The classes are made for phones and slow internet. A computer helps in the later levels, when you build your own tools.', 'نه. درس‌ها برای موبایل و انترنت ضعیف ساخته شده است. در سطح‌های بالاتر که ابزار خود را می‌سازید، کمپیوتر کمک می‌کند.', 'نه. درسونه د موبایل او ورو انټرنېټ لپاره جوړ دي. په لوړو کچو کې چې خپلې وسیلې جوړوئ، کمپیوټر مرسته کوي.']),
                    $this->faq(['Do I get a certificate?', 'آیا سرتفیکت می‌گیرم؟', 'ایا سرټیفیکېټ ترلاسه کوم؟'],
                        ['Yes. Each level ends with a test and a certificate, and anyone can check the certificate on zirak.af.', 'بلی. هر سطح با امتحان و سرتفیکت ختم می‌شود و هر کس می‌تواند سرتفیکت را در zirak.af بررسی کند.', 'هو. هره کچه په ازموینې او سرټیفیکېټ پای ته رسېږي، او هر څوک یې په zirak.af کې کتلای شي.']),
                ],
                'related_slugs' => ['ai-automation-solutions-afghanistan', 'products', self::SLUGS[0]],
            ],
            'sort_order' => 13,
        ];
    }
}
