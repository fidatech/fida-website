<?php

return [
    'name' => 'Fida Technologies',
    'legal_name' => 'Fida Technologies & Marketing Services',
    'url' => env('APP_URL', 'https://fida.af'),
    'production_host' => env('WEBSITE_PRODUCTION_HOST', 'fida.af'),
    'indexable' => env(
        'WEBSITE_INDEXABLE',
        ! str_starts_with((string) parse_url(env('APP_URL', 'https://fida.af'), PHP_URL_HOST), 'stage.'),
    ),
    'email' => env('WEBSITE_EMAIL', 'info@fida.af'),
    'procurement_email' => env('WEBSITE_PROCUREMENT_EMAIL', env('WEBSITE_EMAIL', 'info@fida.af')),
    'phone' => env('WEBSITE_PHONE', '+93784006200'),
    'whatsapp' => env('WEBSITE_WHATSAPP', '12312934215'),
    'whatsapp_display' => '+12312934215',
    'official_profiles' => [
        'linkedin' => 'https://www.linkedin.com/company/fida-technologies-afghanistan',
        'facebook' => 'https://www.facebook.com/FidaTechnologiesAfghanistan',
    ],
    'same_as' => array_values(array_unique(array_filter(array_merge(
        [
            'https://www.linkedin.com/company/fida-technologies-afghanistan',
            'https://www.facebook.com/FidaTechnologiesAfghanistan',
        ],
        array_map(
            // The company's GitHub account is private for now, so it is dropped even if the server's setting lists it.
            static fn (string $url): string => str_contains(strtolower($url), 'github.com') ? '' : trim($url),
            explode(',', (string) env('WEBSITE_SAME_AS', '')),
        ),
    )))),
    'social_image' => env('WEBSITE_SOCIAL_IMAGE')
        ?: rtrim((string) env('APP_URL', 'https://fida.af'), '/').'/images/fida-technologies-share.png',
    'search_verification' => [
        'google' => env('GOOGLE_SITE_VERIFICATION') ?: 'F0cT_VdKUh1-o_nsWRSipQk1U5vbYY2-BTF5vBBeRTk',
        'bing' => env('BING_SITE_VERIFICATION') ?: '2A05B340FC940798859EA867B14DACD9',
    ],
    'indexnow' => [
        'key' => env('INDEXNOW_KEY') ?: '4c4d28e795ad44d1bf9c11ea59c9b7c4',
        'endpoint' => env('INDEXNOW_ENDPOINT', 'https://api.indexnow.org/indexnow'),
    ],
    'analytics' => [
        'ga4_measurement_id' => env('GOOGLE_ANALYTICS_ID'),
        'gtm_container_id' => env('GOOGLE_TAG_MANAGER_ID'),
        'require_consent' => env('ANALYTICS_REQUIRE_CONSENT', true),
    ],
    'lead_intents' => [
        'proposal' => ['label' => 'Project proposal', 'project_type' => null],
        'tender' => ['label' => 'Tender or RFP invitation', 'project_type' => 'tender'],
        'rfq' => ['label' => 'Formal RFQ submission', 'project_type' => 'tender'],
        'company-profile' => ['label' => 'Company profile request', 'project_type' => 'company-profile'],
    ],
    'discovery' => [
        'ai_referrers' => [
            'ChatGPT' => ['chatgpt.com'],
            'Claude' => ['claude.ai'],
            'Perplexity' => ['perplexity.ai'],
            'Microsoft Copilot' => ['copilot.microsoft.com'],
            'Google Gemini' => ['gemini.google.com'],
        ],
        'ai_crawlers' => [
            'OpenAI Search',
            'ChatGPT',
            'Claude Search',
            'Claude User',
            'ClaudeBot',
            'Perplexity',
        ],
        'default_robots' => 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1',
        'robots' => [
            'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1' => 'Index and follow',
            'noindex,follow,noarchive' => 'Do not index; follow links',
            'noindex,nofollow,noarchive' => 'Private from search',
        ],
        'search_intents' => [
            'commercial' => 'Commercial investigation',
            'transactional' => 'Request or purchase',
            'informational' => 'Informational answer',
            'navigational' => 'Company or product navigation',
            'local' => 'Local service discovery',
        ],
        'home' => [
            'primary_query' => [
                'en' => 'enterprise technology company Afghanistan',
                'fa' => 'شرکت تکنالوژی سازمانی افغانستان',
                'ps' => 'د سازماني ټکنالوژۍ شرکت افغانستان',
            ],
            'search_intent' => 'commercial',
        ],
    ],
    'sitemap' => [
        'change_frequencies' => [
            'daily' => 'Daily',
            'weekly' => 'Weekly',
            'monthly' => 'Monthly',
            'yearly' => 'Yearly',
        ],
        'groups' => [
            'pages' => ['types' => ['page'], 'change_frequency' => 'monthly', 'priority' => 0.8],
            'services' => ['types' => ['service'], 'change_frequency' => 'monthly', 'priority' => 0.8],
            'solutions' => ['types' => ['solution'], 'change_frequency' => 'monthly', 'priority' => 0.8],
            'products' => ['types' => ['product'], 'change_frequency' => 'monthly', 'priority' => 0.8],
            'industries' => ['types' => ['industry'], 'change_frequency' => 'monthly', 'priority' => 0.8],
            'case-studies' => ['types' => ['case-study'], 'change_frequency' => 'monthly', 'priority' => 0.7],
            'insights' => ['types' => ['article'], 'change_frequency' => 'monthly', 'priority' => 0.7, 'taxonomies' => true],
        ],
    ],
    'address' => [
        'line' => '4th Floor, Al Munawara Plaza, Jada-e-Maiwand',
        'city' => 'Kabul',
        'postal_code' => '1001',
        'country' => 'Afghanistan',
        'country_code' => 'AF',
        'latitude' => 34.5143264,
        'longitude' => 69.1840542,
    ],
    'google_place_id' => env('WEBSITE_GOOGLE_PLACE_ID', 'ChIJXbIoYrBp0TgRht8HEX79Cto'),
    'google_maps_url' => env('WEBSITE_GOOGLE_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=34.5143264%2C69.1840542'),
    'map_embed_url' => env('WEBSITE_MAP_EMBED_URL', 'https://www.google.com/maps?q=34.5143264,69.1840542&z=17&output=embed'),
    'branding' => [
        'name' => 'Fida',
        'tagline' => 'Technologies',
        'logo_path' => null,
        'logo_url' => null,
    ],
    'appearance' => [
        // Used until a template is saved in Website settings. Set WEBSITE_TEMPLATE=modern on staging to review Lapis 2026.
        'default_template' => env('WEBSITE_TEMPLATE', 'technology'),
        // The 2026-11-04 launch migration switches the saved template to 'modern'. Tests turn this off.
        'activate_modern_on_migrate' => (bool) env('WEBSITE_ACTIVATE_MODERN_ON_MIGRATE', true),
        'templates' => [
            'technology' => ['label' => 'Technology Dark', 'description' => 'Original Fida dark interface.'],
            'corporate' => ['label' => 'Corporate Clean', 'description' => 'Clean corporate layout with Fida logo-inspired navy and orange.'],
            'modern' => ['label' => 'Fida 2026', 'description' => 'New 2026 design in the exact logo colors: floating navigation, product showcase, bento grid, catalog and Academy.'],
        ],
        'default_font_preset' => 'editorial',
        'font_presets' => [
            'editorial' => ['label' => 'Editorial', 'description' => 'Plus Jakarta Sans headings with DM Sans body text.'],
            'modern' => ['label' => 'Modern', 'description' => 'Manrope headlines with readable Inter text.'],
            'classic' => ['label' => 'Classic', 'description' => 'Consistent Inter typography throughout the site.'],
        ],
        'default_type_scale' => 'balanced',
        'type_scales' => [
            'compact' => ['label' => 'Compact', 'description' => 'Tighter type for information-dense pages.'],
            'balanced' => ['label' => 'Balanced', 'description' => 'Comfortable and professional typography.'],
            'expressive' => ['label' => 'Expressive', 'description' => 'Larger, more editorial headlines.'],
        ],
        'default_theme' => 'midnight',
        'default_palette' => 'fida',
        'themes' => [
            'midnight' => [
                'label' => 'Midnight',
                'description' => 'The balanced original Fida surface.',
                'background' => '#07080b',
                'background_soft' => '#0d0f14',
                'surface' => '#111319',
            ],
            'obsidian' => [
                'label' => 'Obsidian',
                'description' => 'Deeper neutral black with crisp contrast.',
                'background' => '#050506',
                'background_soft' => '#0b0b0d',
                'surface' => '#141416',
            ],
            'deep_navy' => [
                'label' => 'Deep navy',
                'description' => 'A technical blue-black atmosphere.',
                'background' => '#050914',
                'background_soft' => '#09111f',
                'surface' => '#0d1728',
            ],
            'light' => [
                'label' => 'Light',
                'description' => 'A clean professional light workspace.',
                'background' => '#f5f7fb',
                'background_soft' => '#eef2f7',
                'surface' => '#ffffff',
            ],
        ],
        'palettes' => [
            'fida' => [
                'label' => 'Fida lime',
                'description' => 'Signature lime, violet and cyan.',
                'primary' => '#c9ff4a',
                'primary_soft' => '#e7ffab',
                'secondary' => '#846cff',
                'highlight' => '#4ee8ff',
            ],
            'electric' => [
                'label' => 'Electric blue',
                'description' => 'Clear blue with cyan and violet depth.',
                'primary' => '#55a7ff',
                'primary_soft' => '#b8dcff',
                'secondary' => '#725cff',
                'highlight' => '#54f4dc',
            ],
            'royal' => [
                'label' => 'Royal violet',
                'description' => 'Premium violet with magenta and sky accents.',
                'primary' => '#a78bfa',
                'primary_soft' => '#ddd1ff',
                'secondary' => '#f05bd8',
                'highlight' => '#62d9ff',
            ],
            'ember' => [
                'label' => 'Ember',
                'description' => 'Warm orange balanced by gold and violet.',
                'primary' => '#ff9b52',
                'primary_soft' => '#ffd0ad',
                'secondary' => '#ff5f7a',
                'highlight' => '#ffd65a',
            ],
        ],
    ],
    'content_types' => [
        'solution' => [
            'label' => 'Solutions',
            'singular' => 'Solution',
            'description' => 'Outcome-focused capabilities and technology solutions.',
            'archive' => '/solutions',
        ],
        'service' => [
            'label' => 'Services',
            'singular' => 'Service',
            'description' => 'Delivery, implementation and professional service pages.',
            'archive' => '/services',
        ],
        'product' => [
            'label' => 'Products',
            'singular' => 'Product',
            'description' => 'Fida-owned software product profiles and capabilities.',
            'archive' => '/products',
        ],
        'industry' => [
            'label' => 'Industries',
            'singular' => 'Industry',
            'description' => 'Industry-specific workflows, requirements and expertise.',
            'archive' => '/industries',
        ],
        'case-study' => [
            'label' => 'Case studies',
            'singular' => 'Case study',
            'description' => 'Verified implementation evidence and approved outcomes.',
            'archive' => '/case-studies',
        ],
        'article' => [
            'label' => 'Articles',
            'singular' => 'Article',
            'description' => 'Useful guidance, analysis and company insights.',
            'archive' => '/articles',
        ],
        'page' => [
            'label' => 'Pages',
            'singular' => 'Page',
            'description' => 'Core company, pricing, contact and legal pages.',
            'archive' => null,
        ],
    ],
    'content_hubs' => [
        'services' => ['types' => ['service', 'solution']],
        'projects' => ['types' => ['product', 'case-study']],
        'solutions' => ['types' => ['solution']],
        'products' => ['types' => ['product']],
        'industries' => ['types' => ['industry']],
        'case-studies' => ['types' => ['case-study']],
        'articles' => ['types' => ['article']],
    ],
    'locales' => [
        'en' => ['label' => 'English', 'native' => 'English', 'direction' => 'ltr', 'hreflang' => 'en', 'og_locale' => 'en_US'],
        'fa' => ['label' => 'Dari', 'native' => 'دری', 'direction' => 'rtl', 'hreflang' => 'fa-AF', 'og_locale' => 'fa_AF'],
        'ps' => ['label' => 'Pashto', 'native' => 'پښتو', 'direction' => 'rtl', 'hreflang' => 'ps-AF', 'og_locale' => 'ps_AF'],
    ],
    'default_locale' => 'en',
    'expertise' => [
        'ERP and enterprise software',
        'web development and digital platforms',
        'mobile application development',
        'AI and intelligent automation',
        'IoT and smart infrastructure',
        'data center and IT infrastructure',
        'network engineering and operations',
        'cloud, servers and virtualization',
        'cybersecurity and infrastructure security',
        'enterprise hardware and technology supply',
        'systems integration and deployment',
        'managed IT services',
    ],
    'stats' => [
        ['value' => '2014', 'key' => 'experience'],
        ['value' => '2022', 'key' => 'operations'],
        ['value' => '2024', 'key' => 'licensed'],
    ],
    'featured_solutions' => [
        ['key' => 'erp', 'icon' => 'layers', 'url' => '/enterprise-software-afghanistan'],
        ['key' => 'web', 'icon' => 'code', 'url' => '/web-digital-platforms-afghanistan'],
        ['key' => 'mobile', 'icon' => 'mobile', 'url' => '/mobile-app-development-afghanistan'],
        ['key' => 'ai', 'icon' => 'chart', 'url' => '/ai-automation-solutions-afghanistan'],
        ['key' => 'iot', 'icon' => 'layers', 'url' => '/iot-smart-infrastructure-afghanistan'],
        ['key' => 'datacenter', 'icon' => 'chart', 'url' => '/data-center-it-infrastructure-afghanistan'],
        ['key' => 'network', 'icon' => 'layers', 'url' => '/network-infrastructure-operations-afghanistan'],
        ['key' => 'cloud', 'icon' => 'chart', 'url' => '/cloud-server-infrastructure-afghanistan'],
        ['key' => 'cybersecurity', 'icon' => 'code', 'url' => '/cybersecurity-solutions-afghanistan'],
        ['key' => 'hardware', 'icon' => 'layers', 'url' => '/enterprise-hardware-technology-supply-afghanistan'],
        ['key' => 'integration', 'icon' => 'code', 'url' => '/systems-integration-deployment-afghanistan'],
        ['key' => 'managed', 'icon' => 'chart', 'url' => '/managed-it-services-afghanistan'],
    ],
    // Products in the menu and the footer, in this order: their page on this site, or their place on /products.
    'products' => [
        ['key' => 'kaarvia', 'url' => '/products#kaarvia', 'accent' => '#2563eb', 'status' => 'AI'],
        ['key' => 'prime', 'url' => '/prime-sarafi-software', 'accent' => '#16c7a3', 'status' => 'FinTech'],
        ['key' => 'sarafbook', 'url' => '/products#product-sarafbook', 'accent' => '#0e5266', 'status' => 'FinTech'],
        ['key' => 'realist', 'url' => '/realist-real-estate-erp', 'accent' => '#6f6bff', 'status' => 'ERP'],
        ['key' => 'tenders', 'url' => '/tenders-af-afghanistan-tenders', 'accent' => '#15803d', 'status' => 'Marketplace'],
        ['key' => 'zirak', 'url' => '/zirak-ai-courses-dari-pashto', 'accent' => '#5b2fb0', 'status' => 'EdTech'],
        ['key' => 'manufacturing', 'url' => '/products#product-manufacturing', 'accent' => '#2563eb', 'status' => 'ERP'],
        ['key' => 'transport', 'url' => '/products#product-transport', 'accent' => '#ea580c', 'status' => 'Logistics'],
        ['key' => 'kasib', 'url' => '/kasib-accounting-software', 'accent' => '#047857', 'status' => 'Accounting'],
        ['key' => 'duebook', 'url' => '/products#product-duebook', 'accent' => '#2563eb', 'status' => 'SaaS'],
        ['key' => 'mamilat', 'url' => '/products#product-mamilat', 'accent' => '#1e3a8a', 'status' => 'Mobile'],
        ['key' => 'solarx', 'url' => '/products#product-solarx', 'accent' => '#1d4ed8', 'status' => 'ERP'],
    ],
    // Screens of the real systems, captured from each running system with its demo data (public/images/products).
    // 'site' is the product's live address; 'page' is its page on this site, if it has one.
    'showcase' => [
        'kaarvia' => ['site' => 'https://kaarvia.com', 'page' => 'kaarvia-ai-agents-for-business', 'shots' => ['console', 'gallery', 'approvals', 'agents'], 'phone' => false, 'accent' => '#2563eb'],
        'prime' => ['site' => 'https://primesarafi.com', 'page' => 'prime-sarafi-software', 'shots' => ['dashboard', 'journal', 'rates', 'treasury'], 'phone' => true, 'folder' => 'primesarafi', 'accent' => '#1d4ed8'],
        'sarafbook' => ['site' => 'https://sarafbook.com', 'page' => 'sarafbook-sarafi-accounting-software', 'shots' => ['dashboard', 'exchange', 'hawala', 'statement'], 'phone' => true, 'accent' => '#0e5266'],
        'realist' => ['site' => 'https://realisterp.com', 'page' => 'realist-real-estate-erp', 'shots' => ['sales', 'units', 'owners', 'dashboard'], 'phone' => false, 'accent' => '#2563eb'],
        'tenders' => ['site' => 'https://tenders.af', 'page' => 'tenders-af-afghanistan-tenders', 'shots' => ['home', 'tender', 'how'], 'phone' => true, 'accent' => '#15803d', 'schema' => [
            '@type' => 'WebApplication', 'applicationCategory' => 'BusinessApplication',
            'offers' => [
                ['@type' => 'Offer', 'name' => 'Free company registration', 'price' => '0', 'priceCurrency' => 'AFN'],
                ['@type' => 'Offer', 'name' => 'Basic, one month', 'price' => '600', 'priceCurrency' => 'AFN'],
                ['@type' => 'Offer', 'name' => 'Basic for NGOs and international clients, one month', 'price' => '9', 'priceCurrency' => 'USD'],
            ],
        ]],
        'zirak' => ['site' => 'https://zirak.af', 'page' => 'zirak-ai-courses-dari-pashto', 'shots' => ['home', 'levels', 'level'], 'phone' => true, 'accent' => '#5b2fb0', 'schema' => [
            '@type' => 'WebApplication', 'applicationCategory' => 'EducationalApplication',
            'offers' => [
                ['@type' => 'Offer', 'name' => 'Level 1: AI Basics', 'price' => '0', 'priceCurrency' => 'AFN'],
                ['@type' => 'Offer', 'name' => 'Zirak Plus, 30 days', 'price' => '999', 'priceCurrency' => 'AFN'],
            ],
        ]],
        'manufacturing' => ['site' => 'https://karkhana.fida.af', 'page' => 'karkhana-manufacturing-erp', 'shots' => ['dashboard', 'production', 'recipes', 'sales'], 'phone' => false, 'accent' => '#2563eb'],
        'transport' => ['site' => 'https://transport.fida.af', 'page' => 'fida-transport-container-cargo-software', 'shots' => ['containers', 'dashboard', 'costs', 'reports'], 'phone' => true, 'accent' => '#ea580c'],
        'kasib' => ['site' => 'https://kasib.af', 'page' => 'kasib-accounting-software', 'shots' => ['dashboard', 'roznamcha', 'exchange', 'pos'], 'phone' => true, 'accent' => '#047857'],
        'duebook' => ['site' => 'https://getduebook.com', 'page' => 'duebook-renewals-payment-reminders', 'shots' => ['dashboard', 'dues', 'contracts'], 'phone' => true, 'accent' => '#2563eb', 'schema' => [
            '@type' => 'WebApplication', 'applicationCategory' => 'BusinessApplication',
            'offers' => [['@type' => 'Offer', 'name' => 'Free plan', 'price' => '0', 'priceCurrency' => 'USD']],
        ]],
        // A phone app: 'app' shows its screens as phones, and 'site' is its App Store page.
        'mamilat' => ['site' => 'https://apps.apple.com/ye/app/mamilat/id6827678113', 'page' => 'mamilat-business-cash-app', 'shots' => ['overview', 'accounts', 'transactions', 'expenses'], 'phone' => false, 'app' => true, 'accent' => '#1e3a8a', 'schema' => [
            '@type' => 'MobileApplication', 'applicationCategory' => 'FinanceApplication', 'operatingSystem' => 'iOS, iPadOS',
            'offers' => [['@type' => 'Offer', 'name' => 'Download on the App Store', 'price' => '0', 'priceCurrency' => 'USD']],
        ]],
        'solarx' => ['site' => null, 'page' => 'solarx-solar-company-software', 'shots' => ['dashboard'], 'phone' => true, 'accent' => '#1d4ed8'],
    ],
    // Announced and not on sale yet: shown in its own section, never in the product lists.
    'upcoming' => ['key' => 'kaarvia_security', 'image' => 'images/products/kaarvia-security/console'],
    // Planned work without a product or screens yet: the topics shown with it, and the icon of each (texts in lang showcase.php).
    'planned' => ['key' => 'ai_video', 'uses' => ['ads' => 'growth', 'training' => 'users', 'courses' => 'cap', 'films' => 'film']],
    // The footer names only these; the rest are one link away on /products.
    'footer_products' => ['kaarvia', 'prime', 'realist', 'kasib', 'tenders', 'zirak'],
    // The home page slideshow, in this order, with the two colors of each card. White text sits on the first one.
    'hero_slides' => [
        'kaarvia' => ['#12306b', '#3b82f6'],
        'tenders' => ['#0b3b24', '#1f9d5b'],
        'transport' => ['#b83a08', '#ff9a3d'],
        'zirak' => ['#3b1f83', '#8b5cf6'],
        'kasib' => ['#065f46', '#22b783'],
        'mamilat' => ['#8f1420', '#ef4a4a'],
        'sarafbook' => ['#0b4a5c', '#22a6b8'],
        'solarx' => ['#8a4b06', '#f2b01e'],
        'prime' => ['#1e3a9e', '#5b8cff'],
        'duebook' => ['#8a1550', '#e8579a'],
        'realist' => ['#0f2a3c', '#4f7f9c'],
        'manufacturing' => ['#7a3412', '#df8a4e'],
    ],
    // Smaller products with a page on this site but no screens yet.
    'more_products' => [
        ['key' => 'darmal', 'url' => '/darmal-pharmacy-erp', 'accent' => '#2c8cff', 'status' => 'HealthTech'],
        ['key' => 'ograyi', 'url' => '/ograyi-account-manager', 'accent' => '#ff8a5c', 'status' => 'Mobile'],
    ],
    'portfolio_systems' => [
        ['slug' => 'approval-based-expense-system', 'name' => 'Approval-Based Expense System', 'label' => 'Approval-Based Expense System (Payment Control)'],
        ['slug' => 'hesabpro', 'name' => 'HesabPro', 'label' => 'HesabPro (Accounting & Inventory)'],
        ['slug' => 'solar-electrical-erp', 'name' => 'Solar & Electrical ERP', 'label' => 'Solar & Electrical ERP (Solar Business)'],
        ['slug' => 'market-tenant-management-system', 'name' => 'Market Tenant Management System', 'label' => 'Market Tenant Management (Shops & Rent)'],
        ['slug' => 'building-management-system', 'name' => 'Building Management System (BMS)', 'label' => 'Building Management System (Properties)'],
        ['slug' => 'salt-mining-erp', 'name' => 'Salt Mining ERP', 'label' => 'Salt Mining ERP (Salt Operations)'],
        ['slug' => 'carton-factory-erp', 'name' => 'Carton Factory ERP', 'label' => 'Carton Factory ERP (Manufacturing)'],
        ['slug' => 'tailor-shop-management-system', 'name' => 'Tailor Shop Management System', 'label' => 'Tailor Shop System (Orders & Measurements)'],
        ['slug' => 'garment-business-erp', 'name' => 'Garment Business ERP', 'label' => 'Garment Business ERP (Clothing Operations)'],
        ['slug' => 'statementgrid', 'name' => 'StatementGrid', 'label' => 'StatementGrid (Bank Statement Converter)'],
        ['slug' => 'contentos', 'name' => 'ContentOS', 'label' => 'ContentOS (AI Content Publishing)'],
    ],
    'industries' => ['real_estate', 'finance', 'logistics', 'pharmacy', 'construction', 'retail'],

    // Lapis 2026 template. Figures are stated company facts; edit here as they grow.
    'modern' => [
        // The numbered row under the home page slideshow: path, then an optional query.
        'hero_four' => [
            'software' => ['/erp-systems-afghanistan'],
            'infrastructure' => ['/network-infrastructure-operations-afghanistan'],
            'training' => ['/contact', '?request=training#contact'],
            'support' => ['/managed-it-services-afghanistan'],
        ],
        // The two groups of "Everything your organization runs on" on the home page: four pages each.
        'home_areas' => [
            'software' => ['erp-systems-afghanistan', 'custom-software-development-afghanistan', 'accounting-software-afghanistan', 'mobile-app-development-afghanistan'],
            'infrastructure' => ['network-infrastructure-operations-afghanistan', 'data-center-it-infrastructure-afghanistan', 'cloud-server-infrastructure-afghanistan', 'cybersecurity-solutions-afghanistan'],
        ],
        'figures' => [
            // null: counted from the products listed on /products (Showcase::count()).
            ['value' => null, 'key' => 'products'],
            ['value' => '32', 'key' => 'solutions'],
            ['value' => '20+', 'key' => 'industries'],
            ['value' => '30+', 'key' => 'sarafi'],
            ['value' => '2014', 'key' => 'since'],
        ],
        // Solution pages grouped under the Infrastructure & security pillar; all other solutions sit under Software.
        'infrastructure_slugs' => [
            'data-center-it-infrastructure-afghanistan',
            'network-infrastructure-operations-afghanistan',
            'cloud-server-infrastructure-afghanistan',
            'cybersecurity-solutions-afghanistan',
            'enterprise-hardware-technology-supply-afghanistan',
            'systems-integration-deployment-afghanistan',
            'managed-it-services-afghanistan',
            'iot-smart-infrastructure-afghanistan',
        ],
        // Software solutions shown with a description at the top of the Software menu.
        'core_solution_slugs' => [
            'erp-systems-afghanistan',
            'accounting-software-afghanistan',
            'hrmis-payroll-software-afghanistan',
            'pos-software-afghanistan',
            'custom-software-development-afghanistan',
            'mobile-app-development-afghanistan',
        ],
        'academy_icons' => ['cybersecurity' => 'shield', 'linux' => 'terminal', 'programming' => 'code', 'networking' => 'network', 'capacity' => 'growth', 'industry' => 'briefcase'],
        'academy_tracks' => ['cybersecurity', 'linux', 'programming', 'networking', 'capacity', 'industry'],
        'process_steps' => 4,
    ],
];
