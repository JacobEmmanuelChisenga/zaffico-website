<?php

/*
 * Company details shown across the public website.
 * Values marked "PLACEHOLDER" must be confirmed by ZAFFICO before launch.
 */

return [

    /*
    | Admin CMS auth rate limits (per IP, via Filament Livewire pages).
    | After max_attempts failures, the client must wait decay_seconds before trying again.
    */
    'auth' => [
        'login_max_attempts' => (int) env('ZAFFICO_ADMIN_LOGIN_MAX_ATTEMPTS', 3),
        'login_decay_seconds' => (int) env('ZAFFICO_ADMIN_LOGIN_DECAY_SECONDS', 600),
        'password_reset_request_max_attempts' => (int) env('ZAFFICO_ADMIN_PASSWORD_RESET_REQUEST_MAX_ATTEMPTS', 3),
        'password_reset_request_decay_seconds' => (int) env('ZAFFICO_ADMIN_PASSWORD_RESET_REQUEST_DECAY_SECONDS', 600),
        'password_reset_max_attempts' => (int) env('ZAFFICO_ADMIN_PASSWORD_RESET_MAX_ATTEMPTS', 3),
        'password_reset_decay_seconds' => (int) env('ZAFFICO_ADMIN_PASSWORD_RESET_DECAY_SECONDS', 600),
    ],

    /*
    | Google Search Console (optional — set in production .env after verification is created).
    | Meta tag: content value only (not the full meta tag).
    | HTML file: exact filename Google gives you, e.g. google1234567890abcdef.html
    */
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),
    'google_site_verification_html_file' => env('GOOGLE_SITE_VERIFICATION_HTML_FILE'),

    'corporate_announcements_title' => 'Corporate announcements',

    // Document categories shown on /corporate-announcements (not investor filings).
    'corporate_announcement_categories' => [
        'policy',
        'brochure',
        'other',
    ],

    'name' => 'Zaffico Plc',

    'legal_name' => 'Zaffico Plc',

    'tagline' => 'Timber is Our Business',

    'buy_online_url' => 'https://online.zaffico.co.zm/',

    'vision' => 'A leading supplier of quality Forest and Agroforestry products in the region.',

    'mission' => 'To establish and manage industrial exotic forest plantations and agroforestry products '
        .'in order to meet demand and maximise return on investment.',

    // Home page hero slideshow (public/images/headimages/) — nursery → plantation → treated poles → mill.
    'hero_images' => [
        [
            'src' => 'images/headimages/plantingseedlings.webp',
            'alt' => 'ZAFFICO workers planting seedlings in the nursery',
            'caption_title' => 'Growing Tomorrow\'s Forests.',
            'caption' => 'We raise quality seedlings to support sustainable forestry and future plantations.',
            'object_position' => '50% 72%',
        ],
        [
            'src' => 'images/headimages/intheplantation.webp',
            'alt' => 'ZAFFICO staff working in the pine plantation',
            'caption_title' => 'Nurturing Forests for Generations.',
            'caption' => 'We establish and manage forest plantations to ensure a sustainable supply of timber.',
            'object_position' => '50% 78%',
        ],
        [
            'src' => 'images/headimages/treatedpoles1.webp',
            'alt' => 'Treated utility poles at the ZAFFICO pole treatment plant',
            'caption_title' => 'Treated for Lasting Performance.',
            'caption' => 'We treat Poles for durable solutions in transmission, construction and fencing.',
            'object_position' => '42% 52%',
        ],
        [
            'src' => 'images/headimages/producingpluncks1.webp',
            'alt' => 'Processing timber planks at ZAFFICO',
            'caption_title' => 'Turning Timber into Possibilities.',
            'caption' => 'Our sawmill operations transform logs into timber products for construction, manufacturing and other industries.',
            'object_position' => '38% 58%',
        ],
    ],

    // Quick links shown in the band below the home hero (matches the current website).
    'hero_highlights' => [
        ['label' => 'Corporate Governance', 'icon' => 'briefcase', 'route' => 'governance.index', 'anchor' => null],
        ['label' => 'Corporate Social Responsibility (CSR)', 'icon' => 'users', 'route' => 'csr.index', 'anchor' => null],
        ['label' => 'Corporate Values', 'icon' => 'star', 'route' => 'about', 'anchor' => 'philosophy'],
        ['label' => 'Environmental Friendliness', 'icon' => 'seedling', 'route' => 'about', 'anchor' => 'environment'],
        ['label' => 'Health and Safety', 'icon' => 'info', 'route' => 'about', 'anchor' => 'health-and-safety'],
    ],

    // Items in the "About" dropdown of the main menu. Each links to a section (anchor) of a page.
    'about_menu' => [
        ['title' => 'About Us', 'text' => 'A subsidiary of the Industrial Development Corporation Zambia.', 'icon' => 'info', 'route' => 'about', 'anchor' => 'overview'],
        ['title' => 'Our Background', 'text' => 'Incorporated in September 1982 under the Companies Act of Zambia.', 'icon' => 'clock', 'route' => 'about.background', 'anchor' => null],
        ['title' => 'Shareholding structure', 'text' => 'How Zaffico Plc share capital is held following our LuSE listing.', 'icon' => 'chart', 'route' => 'about.shareholding', 'anchor' => null],
        ['title' => 'Corporate Philosophy', 'text' => 'The values and ethos that guide our Board, Management and Staff.', 'icon' => 'star', 'route' => 'about', 'anchor' => 'philosophy'],
        ['title' => 'Director\'s Message', 'text' => 'Listed on the Lusaka Securities Exchange since February 2020.', 'icon' => 'chat', 'route' => 'about', 'anchor' => 'directors-message'],
        ['title' => 'Corporate Governance', 'text' => 'How we are governed as a listed company.', 'icon' => 'briefcase', 'route' => 'governance.index', 'anchor' => 'overview'],
        ['title' => 'Board Members', 'text' => 'Meet our Board of Directors.', 'icon' => 'users', 'route' => 'governance.index', 'anchor' => 'board'],
        ['title' => 'Management Team', 'text' => 'Meet the team leading our operations.', 'icon' => 'briefcase', 'route' => 'governance.index', 'anchor' => 'management'],
    ],

    // Items in the "Resources" dropdown (Careers, news, gallery, corporate announcements).
    'resource_menu' => [
        ['label' => 'Careers', 'icon' => 'briefcase', 'route' => 'careers.index', 'active' => 'careers.*'],
        ['label' => 'News', 'icon' => 'chat', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Gallery', 'icon' => 'photo', 'route' => 'gallery.index', 'active' => 'gallery.*'],
        ['label' => 'Corporate announcements', 'icon' => 'document', 'route' => 'corporate-announcements', 'active' => 'corporate-announcements'],
    ],

    'investor' => [
        'title' => 'Investor relations',
        'lead' => 'Downloads and reports for Zaffico Plc shareholders, listed on the Lusaka Securities Exchange (LuSE) since February 2020.',
        'listed_since' => 'February 2020',
        'exchange' => 'Lusaka Securities Exchange (LuSE)',
        // PLACEHOLDER: confirm the official LuSE issuer page URL with Corporate Services.
        'luse_url' => 'https://www.luse.co.zm/',
        'investor_contact_email' => 'info@zaffico.co.zm',
    ],

    // Main nav "Investors" dropdown. Use route+anchor, route only, or external url.
    'investor_menu' => [
        ['label' => 'Investor overview', 'icon' => 'info', 'route' => 'investors.index', 'anchor' => null, 'active' => 'investors.*'],
        ['label' => 'Downloads and reports', 'icon' => 'document', 'route' => 'investors.index', 'anchor' => 'downloads-and-reports', 'active' => 'investors.*'],
    ],

    'shareholding_structure' => [
        'lead' => 'Zaffico Plc is a listed public company. Share capital is held by institutional shareholders and the investing public.',
        'intro' => [
            'Following the listing on the Lusaka Securities Exchange in February 2020, the ownership of Zaffico Plc reflects a balance between strategic state-linked institutions, pension funds, workers’ compensation arrangements and public shareholders.',
            'The chart below shows the published shareholding structure as a percentage of total issued share capital.',
        ],
        'holdings' => [
            [
                'short_name' => 'IDC',
                'name' => 'Industrial Development Corporation (IDC)',
                'percent' => 65,
                'detail' => 'Majority shareholder through the Government’s industrial development holding company.',
                'color' => '#4a8f3c',
            ],
            [
                'short_name' => 'NAPSA',
                'name' => 'National Pension Scheme Authority (NAPSA)',
                'percent' => 25,
                'detail' => 'Pension fund investment in the listed entity.',
                'color' => '#1a74b8',
            ],
            [
                'short_name' => 'WCFCB',
                'name' => 'Workers’ Compensation Fund Control Board',
                'percent' => 7,
                'detail' => 'Shareholding held through the workers’ compensation fund.',
                'color' => '#d9a526',
            ],
            [
                'short_name' => 'Public',
                'name' => 'Public',
                'percent' => 5,
                'detail' => 'Employees, retail and institutional investors.',
                'color' => '#c45d4e',
            ],
        ],
    ],

    'investor_sections' => [
        [
            'id' => 'downloads-and-reports',
            'title' => 'Downloads and reports',
            'lead' => 'Annual reports and published financial statements for shareholders.',
            'subsections' => [
                [
                    'id' => 'annual-reports',
                    'title' => 'Annual reports',
                    'lead' => 'Annual reports, abridged financial statements and related year-end disclosures.',
                    'categories' => ['annual_report'],
                ],
                [
                    'id' => 'financial-statements',
                    'title' => 'Financial statements',
                    'lead' => 'Interim results, trading statements and other published financial updates.',
                    'categories' => ['financial_statement'],
                ],
            ],
        ],
    ],

    // Footer and public list come from the Plantation CMS records.
    // This list is only used by the content seeder for the initial roster.
    'plantations' => [
        'Ndola Plantations', 'Ichimpe', 'Chati', 'Lamba', 'Kawambwa', 'Shiwangandu',
        'Kasama', 'Nakonde', 'Lupososhi', 'Kalumbila', 'Mushindamo',
    ],

    'summary' => 'Zaffico Plc manages industrial forest plantations in Zambia and produces treated poles, sawn timber and quality seedlings, '
        .'supporting the country\'s construction, energy and agricultural sectors while caring for the environment.',

    // PLACEHOLDER: short introduction shown in the home page hero.
    'intro' => 'Sustainably managing industrial forest plantations and supplying quality poles, timber and seedlings across Zambia.',

    // Home page "About us" paragraph (also used where a short company intro is needed).
    'about' => 'We grow, harvest and process trees responsibly, replanting what we harvest so that Zambia\'s forests '
        .'continue to provide jobs, materials and a healthy environment for generations to come.',

    // Home page About strip (three columns). Swap `image` when the forest photo is ready.
    'home_about' => [
        'image' => 'images/background/acreage.jpg',
        'image_alt' => 'Forest plantations managed by Zaffico Plc',
        'paragraph' => 'Zaffico Plc is a leading forestry and timber company, '
            .'committed to sustainable forest management, industrial development and contributing to Zambia\'s economic growth.',
        'profile_label' => 'Our Company Profile',
        'profile_route' => 'about',
        'stats_heading' => 'Our stats',
        'stats_lead' => 'Scale, people and partnerships behind Zambia\'s industrial forestry.',
        'stats' => [
            [
                'icon' => 'tree',
                'value' => '62,000+',
                'title' => 'Hectares under management',
                'description' => 'Expanding plantations into more provinces.',
            ],
            [
                'icon' => 'trending-up',
                'value' => '99%',
                'title' => 'Project delivery',
                'description' => 'Disciplined execution across sites and programmes.',
            ],
            [
                'icon' => 'users',
                'value' => '2,000+',
                'title' => 'Employees',
                'description' => 'Workforce across forestry, processing and services.',
            ],
            [
                'icon' => 'briefcase',
                'value' => '200+',
                'title' => 'Clients and partners',
                'description' => 'Construction, energy and institutional customers.',
            ],
        ],
    ],

    'value_addition_menu' => [
        [
            'slug' => 'pole-treatment-plant',
            'title' => 'Pole treatment plant',
            'nav_label' => 'Pole treatment plant',
            'icon' => 'pole',
            'status' => 'Operating',
            'status_tone' => 'operating',
            'excerpt' => 'Tanalith and creosote treatment for transmission, telecom, construction and fencing poles — 4,000–6,000 poles per month.',
            'text' => 'Tanalith and creosote treatment for transmission, telecom, construction and fencing poles — 4,000–6,000 poles per month.',
            'image' => 'images/projects/poletreatement.png',
            'image_alt' => 'ZAFFICO pole treatment plant',
            'hero_image' => 'images/projects/poletreatementpoles.png',
            'location' => 'Kalulushi–Sabina Road',
            'location_detail' => 'Copperbelt · Commissioned 9 February 2018',
            'stats' => [
                ['value' => '4,000–6,000', 'label' => 'Poles treated per month', 'icon' => 'pole'],
                ['value' => 'Tanalith & Creosote', 'label' => 'Preservative systems', 'icon' => 'info'],
                ['value' => 'ZABS', 'label' => 'Certified pole standards', 'icon' => 'star'],
                ['value' => '1.5m–20m', 'label' => 'Pole length range', 'icon' => 'trending-up'],
            ],
            'section_slugs' => [
                'pole-treatment',
                'wood-preservation',
                'fencing-poles',
                'construction-poles',
                'transmission-utility-poles',
            ],
        ],
        [
            'slug' => 'sawmill',
            'title' => 'Industrial wet mill (Sawmill)',
            'nav_label' => 'Sawmill',
            'icon' => 'timber',
            'status' => 'Operating',
            'status_tone' => 'operating',
            'excerpt' => 'Sawn timber from plantation roundwood, including the Kalulushi wet mill commissioned to move beyond raw log sales.',
            'text' => 'Sawn timber from plantation roundwood, including the Kalulushi wet mill commissioned to move beyond raw log sales.',
            'image' => 'images/projects/sawmill.jpeg',
            'image_alt' => 'ZAFFICO industrial wet mill',
            'section_slugs' => ['sawn-timber'],
        ],
        [
            'slug' => 'particleboard-factory',
            'title' => 'Particleboard factory',
            'nav_label' => 'Particleboard factory',
            'icon' => 'briefcase',
            'status' => 'Under Construction',
            'status_tone' => 'construction',
            'excerpt' => 'US$30 million board plant under construction at Kalulushi, with commissioning targeted for 2028.',
            'text' => 'US$30 million board plant under construction at Kalulushi, with commissioning targeted for 2028.',
            'image' => 'images/projects/construction.png',
            'image_alt' => 'Particleboard factory construction at Kalulushi',
            'section_slugs' => ['strategic-investments'],
        ],
    ],

    'home_value_addition' => [
        'title' => 'Value Addition',
        'subtitle' => 'Kalulushi industrial hub',
        'lead' => 'Pole treatment, milling and board manufacturing on Kalulushi–Sabina Road — explore each facility on the value addition pages.',
    ],

    'home_activities' => [
        'eyebrow' => 'What we do',
        'title' => 'From seedling to finished product',
        'lead' => 'Plantation forestry, nurseries and timber routes — with industrial processing at our Kalulushi hub.',
    ],

    'contact' => [
        'address' => ['P.O Box 71566', 'Dola Hill, Ndola', 'Zambia'],
        'phone' => '+260 212 628300',
        'email' => 'info@zaffico.co.zm',
        'hours' => 'Monday to Friday, 08:00 to 17:00',
        'map_lat' => -12.959342176862302,
        'map_lng' => 28.594387393293776,
        'map_embed_url' => 'https://www.google.com/maps?q=-12.959342176862302,28.594387393293776&z=16&output=embed',
        'map_link' => 'https://www.google.com/maps/search/?api=1&query=-12.959342176862302%2C28.594387393293776',
    ],

    // Empty entries are hidden by <x-site.social-links /> (footer and top bar).
    'social' => [
        'facebook' => 'https://www.facebook.com/Zaffico/',
        'x' => '',
        'linkedin' => 'https://zm.linkedin.com/company/zambia-forestry-and-forest-industries-corporation-zaffico',
        'instagram' => 'https://www.instagram.com/zaffico_plc/',
        'youtube' => '',
    ],

    'value_addition' => [
        'hero_image' => 'images/whatwedo/treatedpoles.png',
        'glance_image' => 'images/projects/poletreatementpoles.png',
        'glance_image_alt' => 'Stacked poles at the Kalulushi pole treatment plant',
        'closing_image' => 'images/background/acreage.jpg',
        'closing_line' => 'Value addition today for a greener, more prosperous Zambia',
        'lead' => 'From pole treatment and preserved timber to industrial milling and the next generation of wood-processing investments.',
        'summary' => 'ZAFFICO pole treatment, sawn timber and value-addition investments including the Kalulushi treatment plant and industrial wet mill.',
        'intro_title' => 'Embedding value addition into our operations',
        'intro' => 'Value addition is central to ZAFFICO’s strategy: turning plantation-grown timber into treated poles, sawn timber and the next generation of wood products—pole treatment, milling and board manufacturing along Kalulushi–Sabina Road.',
        'advancing_title' => 'From poles and timber to industrial wood products',
        'advancing' => 'The Corporation is moving further from raw roundwood sales through the Kalulushi treatment plant, industrial wet mill and the particleboard factory now under construction—supporting Zambia’s construction, energy and agricultural sectors.',
        'facts' => [
            ['value' => '4,000–6,000', 'label' => 'Poles treated per month', 'icon' => 'pole'],
            ['value' => 'Tanalith & Creosote', 'label' => 'Preservative systems', 'icon' => 'info'],
            ['value' => 'ZABS', 'label' => 'Certified pole standards', 'icon' => 'star'],
            ['value' => '1.5m–20m', 'label' => 'Pole length range', 'icon' => 'trending-up'],
        ],
        'strategic_card_image' => 'images/projects/sawmill.jpeg',
        'growth_plans' => [
            'title' => 'Our Growth Plans',
            'items' => [
                'Long-term plans include plywood and briquettes.',
                'Plantation expansion toward 100,000 hectares by 2028.',
                'Capital raising including a K1 billion rights issue to fund industrial growth.',
            ],
            'image' => 'images/whatwedo/seedlings.png',
        ],
    ],

    'activities' => [
        [
            'icon' => 'tree',
            'image' => 'images/whatwedo/DSC04029(1).JPG.jpeg',
            'title' => 'Plantation forestry',
            'text' => 'Establishing and managing pine and eucalyptus plantations on a sustainable rotation.',
            'route' => 'plantations.index',
        ],
        [
            'icon' => 'pole',
            'image' => 'images/whatwedo/treatedpoles.png',
            'title' => 'Treated poles',
            'text' => 'Transmission, telecommunication, building and fencing poles treated for long service life.',
            'route' => 'value-addition.show',
            'slug' => 'pole-treatment-plant',
        ],
        [
            'icon' => 'timber',
            'image' => 'images/whatwedo/sawntimber.png',
            'title' => 'Sawn timber',
            'text' => 'Quality sawn timber for construction, joinery and furniture manufacturing.',
            'route' => 'value-addition.show',
            'slug' => 'sawmill',
        ],
        [
            'icon' => 'seedling',
            'image' => 'images/whatwedo/seedlings.png',
            'title' => 'Seedlings and nurseries',
            'text' => 'Raising tree seedlings for our plantations, communities and partners.',
            'route' => 'plantations.index',
        ],
    ],

];
