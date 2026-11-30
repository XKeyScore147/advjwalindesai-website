<?php
/**
 * Sector expertise — single source of truth for /sector-expertise and
 * /sector-expertise/{slug}. Focus areas are taken from the previous website.
 */

defined('APP_ROOT') || exit('No direct access.');

return [
    [
        'slug'     => 'sports-law',
        'title'    => 'Sports Law & Sports Innovation',
        'short'    => 'Sports Law',
        'icon'     => 'trophy',
        'tagline'  => 'Protecting athletes, clubs and the business of sport.',
        'summary'  => 'Contracts, rights, governance and disputes across professional sport and the businesses built around it.',
        'image_alt'=> 'Abstract render of curving running-track lanes under raking light',
        'overview' => [
            'Sport in India has grown into a substantial commercial ecosystem spanning leagues, clubs, athletes, broadcasters, sponsors and technology platforms. Each of these relationships rests on contracts and on the rules of sports governing bodies, which operate alongside national law.',
            'The practice advises athletes, clubs, organisers and businesses on contractual arrangements, media and broadcasting rights, anti-doping and disciplinary proceedings, sports arbitration and the regulatory position of online gaming and fantasy sports.',
        ],
        'focus' => [
            'Athlete & Club Contracts',
            'Sports Broadcasting Rights',
            'Anti-Doping & Disciplinary Matters',
            'Sports Arbitration (including before the Court of Arbitration for Sport)',
            'Fantasy Sports & Online Gaming Compliance',
        ],
        'considerations' => [
            ['title' => 'Governance and eligibility', 'text' => 'National sports governance legislation and the statutes and bye-laws of national and international federations govern recognition, selection and eligibility.'],
            ['title' => 'Anti-doping', 'text' => 'The National Anti-Doping Act, 2022 and the World Anti-Doping Code establish testing, hearing and appeal procedures with strict timelines.'],
            ['title' => 'Media and broadcasting', 'text' => 'Broadcast reproduction rights under the Copyright Act, 1957, and the Sports Broadcasting Signals (Mandatory Sharing with Prasar Bharati) Act, 2007, shape media-rights arrangements.'],
            ['title' => 'Online gaming', 'text' => 'The Promotion and Regulation of Online Gaming Act, 2025 and related rules significantly affect fantasy sports and online gaming businesses.'],
            ['title' => 'Dispute resolution', 'text' => 'Many sporting disputes are resolved through federation tribunals and arbitration, including before the Court of Arbitration for Sport in Lausanne.'],
        ],
        'practice_areas' => ['corporate-commercial-advisory', 'intellectual-property-rights', 'litigation-dispute-resolution', 'regulatory-compliance-advisory'],
    ],
    [
        'slug'     => 'renewable-energy',
        'title'    => 'Renewable Energy & Energy Sector',
        'short'    => 'Renewable Energy',
        'icon'     => 'sun',
        'tagline'  => 'Legal infrastructure for India\'s energy transition.',
        'summary'  => 'Project development, power purchase arrangements, regulatory approvals and financing for energy projects.',
        'image_alt'=> 'Abstract render of solar panel rows stretching towards a dawn horizon',
        'overview' => [
            'India\'s energy transition involves large-scale solar and wind capacity, storage, green hydrogen and new market mechanisms. Projects depend on land, approvals, long-term offtake contracts and financing, each governed by its own legal framework.',
            'The practice advises developers, investors, consumers and other participants on project documentation, power purchase agreements, regulatory approvals before electricity regulatory commissions, emerging areas such as green hydrogen and storage, and project finance.',
        ],
        'focus' => [
            'Solar & Wind Project Advisory',
            'Power Purchase Agreements',
            'Regulatory Approvals (CERC / SERC)',
            'Green Hydrogen & Storage Law',
            'Energy Finance & Project Finance',
        ],
        'considerations' => [
            ['title' => 'Electricity regulation', 'text' => 'The Electricity Act, 2003 and regulations of the Central and State Electricity Regulatory Commissions govern tariffs, licensing, open access and dispute resolution.'],
            ['title' => 'Offtake arrangements', 'text' => 'Power purchase agreements allocate risks relating to tariff, payment security, change in law and termination across long project lives.'],
            ['title' => 'Land and approvals', 'text' => 'Project sites require clear title, conversion of land use where applicable and a range of state and central approvals.'],
            ['title' => 'Green energy policy', 'text' => 'Green energy open access rules, the National Green Hydrogen Mission and carbon credit trading under the Energy Conservation Act, 2001 shape new business models.'],
            ['title' => 'Project finance', 'text' => 'Lenders typically require security packages, direct agreements and compliance with conditions linked to regulatory approvals.'],
        ],
        'practice_areas' => ['land-revenue-real-estate', 'regulatory-compliance-advisory', 'banking-finance', 'corporate-commercial-advisory'],
    ],
    [
        'slug'     => 'fintech',
        'title'    => 'FinTech & Digital Finance',
        'short'    => 'FinTech',
        'icon'     => 'wallet',
        'tagline'  => 'Enabling compliant innovation in financial services.',
        'summary'  => 'Licensing, regulatory compliance and structuring for payments, lending, digital assets and RegTech businesses.',
        'image_alt'=> 'Abstract render of a network of connected nodes above a perspective grid',
        'overview' => [
            'Digital financial services are subject to close regulatory oversight. Payment businesses, digital lending platforms and investment products must align with directions issued by the Reserve Bank of India and the Securities and Exchange Board of India, as well as data protection and anti-money-laundering requirements.',
            'The practice advises fintech businesses, regulated entities and their partners on licensing and authorisation, regulatory compliance, the structuring of lending arrangements, digital asset matters and the legal aspects of compliance automation.',
        ],
        'focus' => [
            'Payment Gateway & Wallet Licensing',
            'RBI & SEBI Regulatory Compliance',
            'Crypto & Digital Asset Advisory',
            'Lending Platform Structuring',
            'RegTech & Compliance Automation',
        ],
        'considerations' => [
            ['title' => 'Payments regulation', 'text' => 'The Payment and Settlement Systems Act, 2007 and RBI directions govern payment aggregators, prepaid payment instruments and related activities.'],
            ['title' => 'Digital lending', 'text' => 'RBI\'s digital lending framework sets requirements for regulated entities and their lending service providers, including disclosures and fund flows.'],
            ['title' => 'Securities and investment', 'text' => 'SEBI regulations apply to investment advice, platforms dealing in securities and related intermediaries.'],
            ['title' => 'Virtual digital assets', 'text' => 'Virtual digital asset service providers are reporting entities under the Prevention of Money Laundering Act, 2002, and are subject to specific tax provisions.'],
            ['title' => 'Data and outsourcing', 'text' => 'The Digital Personal Data Protection Act, 2023 and RBI requirements on outsourcing and data storage influence technology arrangements.'],
        ],
        'practice_areas' => ['banking-finance', 'technology-ai-data-protection', 'regulatory-compliance-advisory', 'corporate-commercial-advisory'],
    ],
];
