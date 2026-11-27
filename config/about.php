<?php

/*
 * Static copy for the About us page (/about). Confirm with ZAFFICO communications where marked.
 */

return [

    'nav' => [
        ['id' => 'overview', 'label' => 'About us'],
        ['id' => 'philosophy', 'label' => 'Corporate values'],
        ['id' => 'directors-message', 'label' => "Director's message"],
        ['id' => 'csr', 'label' => 'CSR', 'route' => 'csr.index'],
        ['id' => 'environment', 'label' => 'Environment'],
        ['id' => 'health-and-safety', 'label' => 'Health and safety'],
    ],

    'governance_page' => [
        'lead' => 'How Zaffico Plc is governed as a LuSE-listed company — Board oversight, management accountability and disclosure to shareholders.',
        'nav' => [
            ['id' => 'overview', 'label' => 'Governance overview'],
            ['id' => 'board', 'label' => 'Board of Directors'],
            ['id' => 'management', 'label' => 'Management team'],
        ],
        'overview' => [
            'title' => 'How we are governed',
            'paragraphs' => [
                'Zaffico Plc is governed by a Board of Directors appointed by shareholders. The Managing Director reports to the Board and leads day-to-day operations.',
                'The Corporation is administratively organised into Corporate Services, Business Development, Plantations, Finance, Human Resources and Internal Audit. The Director of Internal Audit also reports functionally to the Audit Committee of the Board.',
                'As a LuSE-listed company, Zaffico observes applicable corporate governance standards, board committee structures and disclosure requirements that support transparency and sound oversight of the business.',
                'Shareholders appoint the Board of Directors, which provides strategic direction and oversight. Board committees oversee operations, finance, audit and risk, and business development.',
            ],
        ],
        'policies' => [
            [
                'title' => 'Board structure and committees',
                'text' => 'The Board provides strategic direction and oversight. Board committees support focused review of audit, risk, finance and business development matters in line with LuSE listing requirements.',
            ],
            [
                'title' => 'Internal audit and risk',
                'text' => 'The Director of Internal Audit reports administratively to management and functionally to the Audit Committee. Risk management and control frameworks support sound governance across plantations and processing operations.',
            ],
            [
                'title' => 'Disclosure and shareholder communication',
                'text' => 'As a listed company, Zaffico Plc publishes shareholder notices, annual reports and other disclosures through approved channels. Formal policy documents are published on the Corporate announcements page when available.',
            ],
        ],
        'board' => [
            'title' => 'Board of Directors',
            'lead' => 'The Board provides strategic direction and oversight for Zaffico Plc.',
        ],
        'management' => [
            'title' => 'Management team',
            'lead' => 'The team leading day-to-day operations across our plantations and businesses.',
        ],
    ],

    'overview' => [
        'lead' => 'A subsidiary of the Industrial Development Corporation (IDC) and a forestry company listed on the Lusaka Securities Exchange.',
        'paragraphs' => [
            'Zaffico Plc is a subsidiary of the Industrial Development Corporation Zambia Limited (IDC). '
            .'The Corporation was incorporated in September 1982 under the Companies Act of the Laws of Zambia following the commercialisation of the Industrial Plantations Division (IPD) of the Forestry Department.',
            'On 12 February 2020, Zaffico Plc was listed on the Lusaka Securities Exchange (LuSE) and now operates as a Public Limited Company. '
            .'About 62.8% of shareholding is held by the IDC, with the remainder held by institutional investors, the general public and Zaffico Plc employees.',
            'Zaffico Plc manages pine and eucalyptus plantations across Zambia, produces treated poles, sawn timber and seedlings, and is expanding operations into Luapula, Muchinga, Northern and North-Western Provinces. '
            .'A pole treatment plant in Kalulushi adds value to Eucalyptus logs for power, telecom, construction and fencing applications.',
        ],
    ],

    'philosophy' => [
        'intro' => 'Zaffico Plc is implementing its Strategic Plan for the period 2020 to 2024, mapping aspirational goals to stakeholders in line with our vision. '
            .'The Board, Management and Staff commit to the values and ethos that govern how we discharge our mandate. Our value system is underpinned by the slogan <strong>TIMBER</strong>:',
        'values' => [
            ['letter' => 'T', 'title' => 'Team work', 'text' => 'We cooperate with each other and work to the best of our abilities, despite any personal conflict that may arise between individuals, to foster unity of purpose.'],
            ['letter' => 'I', 'title' => 'Integrity', 'text' => 'We put Zaffico Plc’s obligations above our personal interests and conduct ourselves in a manner that is beyond reproach.'],
            ['letter' => 'M', 'title' => 'Motivation', 'text' => 'We are a self-driven workforce determined to deliver quality goods and services to the satisfaction of all our stakeholders.'],
            ['letter' => 'B', 'title' => 'Business focus', 'text' => 'We recognise our obligation to create value for our shareholders and we operate as a business entity.'],
            ['letter' => 'E', 'title' => 'Environmental friendliness', 'text' => 'We are committed to implementing and demonstrating environmentally friendly practices in all aspects of our business.'],
            ['letter' => 'R', 'title' => 'Reliability', 'text' => 'We commit to meeting the expectations of our key stakeholders.'],
        ],
    ],

    'directors_message' => [
        'name' => 'Mundia Mundia',
        'title' => 'Managing Director',
        'photo' => 'images/managementteam/MD-Zaffico-51-scaled-1-400x400.jpg',
        'paragraphs' => [
            'Timber is our business — and sustainable forestry is the foundation on which Zaffico Plc builds value for Zambia. As a listed public company, we are accountable to our shareholders, employees, communities and the nation for growing, harvesting and adding value to forest resources responsibly.',
            'Our focus is on expanding and managing industrial plantations, strengthening pole treatment and timber operations, and building the skills of our people. We replant what we harvest, work with partners in the public and private sectors, and invest in diversification that supports construction, energy and agriculture across the country.',
            'I invite you to explore this website to learn more about our plantations, our team and our products. We welcome enquiries from customers, investors and communities who share our commitment to quality forest and agroforestry products.',
        ],
    ],

    'csr' => [
        'teaser' => 'We invest in communities near our plantations through sport, health, education and partnerships across Zambia.',
        'paragraphs' => [
            'Corporate Social Responsibility at Zaffico Plc includes supporting communities near our plantations, creating employment through forestry and wood-processing value chains, and contributing to national development through sustainable timber supply.',
            'Our nurseries and plantation operations provide seedlings and training opportunities. We engage with local stakeholders on land use, fire management and social investment programmes aligned with national development priorities.',
        ],
    ],

    'environment' => [
        'paragraphs' => [
            'Industrial plantations are established and managed on a rotation basis, with clear-felled areas replanted to maintain long-term productivity. Treated poles extend the service life of timber products, reducing pressure on natural forests from indiscriminate logging.',
            'Environmental friendliness is a core TIMBER value. Zaffico Plc integrates responsible silviculture, nursery management and processing practices aimed at conserving soil, water and biodiversity across its operations.',
        ],
    ],

    'health_and_safety' => [
        'paragraphs' => [
            'Zaffico Plc is committed to safe working conditions across plantation stations, nurseries, treatment plants and offices. Risk management, training and supervision support the wellbeing of employees, contractors and visitors.',
            'Health and safety requirements apply to harvesting, transport, chemical treatment of poles and field operations. Incidents are investigated and controls are reviewed to prevent recurrence.',
            'Formal health and safety policies are applied site by site and reviewed with occupational health partners. Summaries are published on Corporate announcements when approved for public release.',
        ],
    ],

];
