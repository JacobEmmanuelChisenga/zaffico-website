<?php

/*
 * Company details shown across the public website.
 * Values marked "PLACEHOLDER" must be confirmed by ZAFFICO before launch.
 */

return [

    'name' => 'ZAFFICO',

    'legal_name' => 'Zambia Forestry and Forest Industries Corporation PLC',

    'tagline' => 'Timber is Our Business',

    'vision' => 'A leading supplier of quality Forest and Agroforestry products in the region.',

    'mission' => 'To establish and manage industrial exotic forest plantations and agroforestry products '
        .'in order to meet demand and maximise return on investment.',

    // Items in the "About" dropdown of the main menu. Each links to a section (anchor) of a page.
    'about_menu' => [
        ['title' => 'About Us', 'text' => 'A subsidiary of the Industrial Development Corporation Zambia.', 'icon' => 'info', 'route' => 'about', 'anchor' => 'overview'],
        ['title' => 'Our Background', 'text' => 'Incorporated in September 1982 under the Companies Act of Zambia.', 'icon' => 'clock', 'route' => 'about.background', 'anchor' => null],
        ['title' => 'Corporate Philosophy', 'text' => 'The values and ethos that guide our Board, Management and Staff.', 'icon' => 'star', 'route' => 'about', 'anchor' => 'philosophy'],
        ['title' => 'Director\'s Message', 'text' => 'Listed on the Lusaka Securities Exchange since February 2020.', 'icon' => 'chat', 'route' => 'about', 'anchor' => 'directors-message'],
        ['title' => 'Board Members', 'text' => 'Meet our Board of Directors.', 'icon' => 'users', 'route' => 'team', 'anchor' => 'board'],
        ['title' => 'Management Team', 'text' => 'Meet the team leading our operations.', 'icon' => 'briefcase', 'route' => 'team', 'anchor' => 'management'],
    ],

    'plantations' => [
        'Dola Hill', 'Ichimpe', 'Chati', 'Lamba', 'Kawambwa', 'Shiwangandu',
        'Kasama', 'Nakonde', 'Lupososhi', 'Kalumbila', 'Mushindamo',
    ],

    // PLACEHOLDER: confirm wording with the communications team.
    'summary' => 'ZAFFICO manages industrial forest plantations in Zambia and produces treated poles, sawn timber and quality seedlings, '
        .'supporting the country\'s construction, energy and agricultural sectors while caring for the environment.',

    // PLACEHOLDER: short introduction shown in the home page hero.
    'intro' => 'Sustainably managing industrial forest plantations and supplying quality poles, timber and seedlings across Zambia.',

    // PLACEHOLDER: home page "About us" text.
    'about' => 'We grow, harvest and process trees responsibly, replanting what we harvest so that Zambia\'s forests '
        .'continue to provide jobs, materials and a healthy environment for generations to come.',

    'contact' => [
        'address' => ['P.O Box 71566', 'Dola Hill, Ndola', 'Zambia'],
        'phone' => '+260 212 628300',
        'email' => 'info@zaffico.co.zm',
        // PLACEHOLDER: confirm office hours.
        'hours' => 'Monday to Friday, 08:00 to 17:00',
        // PLACEHOLDER: replace with the Google Maps embed URL for the head office.
        'map_embed_url' => 'https://www.google.com/maps?q=Dola+Hill,Ndola,Zambia&output=embed',
    ],

    // PLACEHOLDER: add the official social media page URLs; empty entries are hidden.
    'social' => [
        'facebook' => '',
        'x' => '',
        'linkedin' => '',
        'instagram' => '',
        'youtube' => '',
    ],

    // Main activities shown in the "What we do" section. PLACEHOLDER: confirm wording.
    'activities' => [
        [
            'icon' => 'tree',
            'title' => 'Plantation forestry',
            'text' => 'Establishing and managing pine and eucalyptus plantations on a sustainable rotation.',
        ],
        [
            'icon' => 'pole',
            'title' => 'Treated poles',
            'text' => 'Transmission, telecommunication, building and fencing poles treated for long service life.',
        ],
        [
            'icon' => 'timber',
            'title' => 'Sawn timber',
            'text' => 'Quality sawn timber for construction, joinery and furniture manufacturing.',
        ],
        [
            'icon' => 'seedling',
            'title' => 'Seedlings and nurseries',
            'text' => 'Raising tree seedlings for our plantations, communities and partners.',
        ],
    ],

];
