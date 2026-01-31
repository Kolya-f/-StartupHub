<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StartupDirectoryController extends Controller
{
    public function index()
    {
        $startups = [
            [
                'id' => 1,
                'slug' => 'stripe-payments-infrastructure',
                'name' => 'Stripe',
                'tagline' => 'Payments infrastructure for the internet',
                'short_description' => 'Online payment processing for internet businesses',
                'description' => 'Stripe provides businesses of all sizes with the tools they need to accept payments online and in person.',
                'logo' => 'https://logo.clearbit.com/stripe.com',
                'cover_image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                'year_founded' => 2010,
                'location' => 'San Francisco, CA',
                'headquarters' => 'San Francisco, California, United States',
                'industry' => 'Fintech',
                'sub_industry' => 'Payments',
                'stage' => 'Series I',
                'total_funding' => '$2.2B',
                'valuation' => '$95B',
                'employees' => '7,000+',
                'website' => 'https://stripe.com',
                'founders' => [
                    ['name' => 'Patrick Collison', 'linkedin' => 'https://linkedin.com/in/patrickcollison'],
                    ['name' => 'John Collison', 'linkedin' => 'https://linkedin.com/in/johncollison']
                ],
                'tags' => ['Payments', 'API', 'SaaS', 'Global'],
                'status' => 'Active',
                'is_featured' => true,
                'is_unicorn' => true,
                'growth_metrics' => [
                    'revenue' => '$12B+',
                    'customers' => '3M+',
                    'countries' => '46'
                ],
                'funding_rounds' => [
                    ['date' => '2023-03-15', 'round' => 'Series I', 'amount' => '$6.5B', 'valuation' => '$50B'],
                    ['date' => '2021-03-19', 'round' => 'Series H', 'amount' => '$600M', 'valuation' => '$95B'],
                    ['date' => '2016-11-25', 'round' => 'Series D', 'amount' => '$150M', 'valuation' => '$9B']
                ],
                'investors' => ['Sequoia Capital', 'Andreessen Horowitz', 'General Catalyst', 'Thrive Capital'],
                'acquisitions' => 8,
                'team_size' => '1000+',
                'business_model' => 'B2B, SaaS',
                'traction' => 'Processes hundreds of billions annually',
                'key_milestones' => [
                    '2010' => 'Company founded',
                    '2011' => 'First payments API launched',
                    '2014' => 'Expanded to Europe',
                    '2016' => 'Launched Stripe Atlas',
                    '2021' => 'Reached $95B valuation'
                ]
            ],
            [
                'id' => 2,
                'slug' => 'openai-artificial-intelligence',
                'name' => 'OpenAI',
                'tagline' => 'Ensuring artificial general intelligence benefits all of humanity',
                'short_description' => 'AI research and deployment company',
                'description' => 'OpenAI is an AI research and deployment company whose mission is to ensure that artificial general intelligence benefits all of humanity.',
                'logo' => 'https://logo.clearbit.com/openai.com',
                'cover_image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                'year_founded' => 2015,
                'location' => 'San Francisco, CA',
                'headquarters' => 'San Francisco, California, United States',
                'industry' => 'Artificial Intelligence',
                'sub_industry' => 'Machine Learning',
                'stage' => 'Series Unknown',
                'total_funding' => '$11.3B',
                'valuation' => '$86B',
                'employees' => '770+',
                'website' => 'https://openai.com',
                'founders' => [
                    ['name' => 'Sam Altman', 'linkedin' => 'https://linkedin.com/in/samaltman'],
                    ['name' => 'Elon Musk', 'linkedin' => 'https://linkedin.com/in/elonmusk'],
                    ['name' => 'Ilya Sutskever', 'linkedin' => 'https://linkedin.com/in/ilyasutskever']
                ],
                'tags' => ['AI', 'Machine Learning', 'Research', 'GPT'],
                'status' => 'Active',
                'is_featured' => true,
                'is_unicorn' => true,
                'growth_metrics' => [
                    'revenue' => '$1.6B+',
                    'users' => '100M+',
                    'developers' => '2M+'
                ],
                'funding_rounds' => [
                    ['date' => '2023-04-28', 'round' => 'Series Unknown', 'amount' => '$10B', 'valuation' => '$27B'],
                    ['date' => '2021-01-01', 'round' => 'Secondary Market', 'amount' => '$1.3B', 'valuation' => '$29B']
                ],
                'investors' => ['Microsoft', 'Khosla Ventures', 'Reid Hoffman'],
                'acquisitions' => 3,
                'team_size' => '500+',
                'business_model' => 'B2B, B2C, API',
                'traction' => '100M+ weekly ChatGPT users',
                'key_milestones' => [
                    '2015' => 'Company founded',
                    '2018' => 'Released GPT-1',
                    '2020' => 'Released GPT-3',
                    '2022' => 'Released ChatGPT',
                    '2023' => 'Launched GPT-4'
                ]
            ],
            // ... інші стартапи з попереднього коду ...
        ];

        // Prepare filters data
        $industries = [
            ['name' => 'All', 'count' => count($startups), 'value' => 'all'],
            ['name' => 'Fintech', 'count' => 4, 'value' => 'fintech'],
            ['name' => 'Artificial Intelligence', 'count' => 2, 'value' => 'artificial-intelligence'],
            ['name' => 'SaaS', 'count' => 3, 'value' => 'saas'],
            ['name' => 'Marketplace', 'count' => 1, 'value' => 'marketplace'],
            ['name' => 'E-commerce', 'count' => 0, 'value' => 'e-commerce'],
            ['name' => 'Healthtech', 'count' => 0, 'value' => 'healthtech'],
            ['name' => 'Edtech', 'count' => 0, 'value' => 'edtech'],
            ['name' => 'Biotech', 'count' => 0, 'value' => 'biotech'],
            ['name' => 'Blockchain', 'count' => 0, 'value' => 'blockchain'],
            ['name' => 'Gaming', 'count' => 0, 'value' => 'gaming'],
            ['name' => 'Hardware', 'count' => 0, 'value' => 'hardware']
        ];

        $stages = [
            ['name' => 'All', 'count' => count($startups), 'value' => 'all'],
            ['name' => 'Seed', 'count' => 0, 'value' => 'seed'],
            ['name' => 'Series A', 'count' => 1, 'value' => 'series-a'],
            ['name' => 'Series B', 'count' => 0, 'value' => 'series-b'],
            ['name' => 'Series C', 'count' => 2, 'value' => 'series-c'],
            ['name' => 'Series D', 'count' => 3, 'value' => 'series-d'],
            ['name' => 'Series E+', 'count' => 2, 'value' => 'series-e-plus'],
            ['name' => 'Public', 'count' => 2, 'value' => 'public'],
            ['name' => 'Acquired', 'count' => 1, 'value' => 'acquired']
        ];

        $locations = [
            ['name' => 'All Locations', 'count' => count($startups), 'value' => 'all'],
            ['name' => 'San Francisco', 'count' => 8, 'value' => 'san-francisco'],
            ['name' => 'New York', 'count' => 0, 'value' => 'new-york'],
            ['name' => 'London', 'count' => 0, 'value' => 'london'],
            ['name' => 'Berlin', 'count' => 0, 'value' => 'berlin'],
            ['name' => 'Singapore', 'count' => 0, 'value' => 'singapore'],
            ['name' => 'Sydney', 'count' => 1, 'value' => 'sydney'],
            ['name' => 'Remote', 'count' => 0, 'value' => 'remote']
        ];

        $featuredStartups = array_filter($startups, fn($startup) => $startup['is_featured']);
        $unicorns = array_filter($startups, fn($startup) => $startup['is_unicorn']);
        $recentlyAdded = array_slice($startups, 0, 4);

        return view('startup-directory.index', compact(
            'startups', 
            'industries', 
            'stages', 
            'locations',
            'featuredStartups',
            'unicorns',
            'recentlyAdded'
        ));
    }

    public function show($slug)
    {
        // Всі стартапи з методу index
        $startups = [
            [
                'id' => 1,
                'slug' => 'stripe-payments-infrastructure',
                'name' => 'Stripe',
                'tagline' => 'Payments infrastructure for the internet',
                'short_description' => 'Online payment processing for internet businesses',
                'description' => 'Stripe provides businesses of all sizes with the tools they need to accept payments online and in person.',
                'full_description' => '
                    <h2>Company Overview</h2>
                    <p>Stripe is a technology company that builds economic infrastructure for the internet. Businesses of every size—from new startups to public companies—use Stripe\'s software and APIs to accept payments, send payouts, and manage their businesses online.</p>
                    
                    <h2>Key Products & Services</h2>
                    <ul>
                        <li><strong>Payments Processing:</strong> Accept payments online and in-person</li>
                        <li><strong>Billing:</strong> Recurring billing and invoicing</li>
                        <li><strong>Connect:</strong> Platform payments for marketplaces</li>
                        <li><strong>Radar:</strong> Fraud prevention and detection</li>
                        <li><strong>Sigma:</strong> Custom reporting and analytics</li>
                        <li><strong>Atlas:</strong> Company incorporation for startups</li>
                    </ul>
                    
                    <h2>Company History</h2>
                    <p>Founded in 2010 by brothers Patrick and John Collison, Stripe started as a simple way for developers to accept payments online. The company has since expanded to offer a comprehensive suite of financial products.</p>
                    
                    <h2>Growth Metrics</h2>
                    <ul>
                        <li>Processes hundreds of billions of dollars annually</li>
                        <li>Serves millions of businesses worldwide</li>
                        <li>Available in 46 countries and counting</li>
                        <li>Supports 135+ currencies</li>
                    </ul>
                ',
                'logo' => 'https://logo.clearbit.com/stripe.com',
                'cover_image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                'year_founded' => 2010,
                'location' => 'San Francisco, CA',
                'headquarters' => 'San Francisco, California, United States',
                'industry' => 'Fintech',
                'sub_industry' => 'Payments',
                'stage' => 'Series I',
                'total_funding' => '$2.2B',
                'valuation' => '$95B',
                'employees' => '7,000+',
                'website' => 'https://stripe.com',
                'founders' => [
                    ['name' => 'Patrick Collison', 'role' => 'CEO', 'linkedin' => 'https://linkedin.com/in/patrickcollison', 'bio' => 'Patrick co-founded Stripe in 2010. He previously founded Auctomatic, which was acquired by Live Current Media in 2008.'],
                    ['name' => 'John Collison', 'role' => 'President', 'linkedin' => 'https://linkedin.com/in/johncollison', 'bio' => 'John co-founded Stripe with his brother Patrick. He was the youngest self-made billionaire at age 26.']
                ],
                'tags' => ['Payments', 'API', 'SaaS', 'Global', 'Infrastructure'],
                'status' => 'Active',
                'is_featured' => true,
                'is_unicorn' => true,
                'growth_metrics' => [
                    'revenue' => '$12B+',
                    'customers' => '3M+',
                    'countries' => '46',
                    'currencies' => '135+',
                    'annual_volume' => '$817B+'
                ],
                'investors' => [
                    ['name' => 'Sequoia Capital', 'type' => 'VC'],
                    ['name' => 'Andreessen Horowitz', 'type' => 'VC'],
                    ['name' => 'General Catalyst', 'type' => 'VC'],
                    ['name' => 'Thrive Capital', 'type' => 'VC']
                ],
                'funding_rounds' => [
                    ['date' => '2023-03-15', 'round' => 'Series I', 'amount' => '$6.5B', 'valuation' => '$50B', 'lead_investor' => 'Andreessen Horowitz'],
                    ['date' => '2021-03-19', 'round' => 'Series H', 'amount' => '$600M', 'valuation' => '$95B', 'lead_investor' => 'Allianz X'],
                    ['date' => '2016-11-25', 'round' => 'Series D', 'amount' => '$150M', 'valuation' => '$9B', 'lead_investor' => 'General Catalyst']
                ],
                'acquisitions' => 8,
                'team_size' => '1000+',
                'business_model' => 'B2B, SaaS',
                'traction' => 'Processes hundreds of billions annually',
                'key_milestones' => [
                    ['year' => 2010, 'event' => 'Company founded by Patrick and John Collison'],
                    ['year' => 2011, 'event' => 'Launch of first payments API'],
                    ['year' => 2014, 'event' => 'Expansion to Europe'],
                    ['year' => 2016, 'event' => 'Launch of Atlas for company incorporation'],
                    ['year' => 2019, 'event' => 'Expansion to 40+ countries'],
                    ['year' => 2021, 'event' => 'Raised $600M at $95B valuation'],
                    ['year' => 2023, 'event' => 'Processed over $817B in volume']
                ]
            ],
            [
                'id' => 2,
                'slug' => 'openai-artificial-intelligence',
                'name' => 'OpenAI',
                'tagline' => 'Ensuring artificial general intelligence benefits all of humanity',
                'short_description' => 'AI research and deployment company',
                'description' => 'OpenAI is an AI research and deployment company whose mission is to ensure that artificial general intelligence benefits all of humanity.',
                'full_description' => '
                    <h2>Company Overview</h2>
                    <p>OpenAI is an artificial intelligence research laboratory consisting of the for-profit corporation OpenAI LP and its parent company, the non-profit OpenAI Inc.</p>
                    
                    <h2>Key Products & Services</h2>
                    <ul>
                        <li><strong>GPT Models:</strong> Advanced language models for text generation</li>
                        <li><strong>ChatGPT:</strong> Conversational AI assistant</li>
                        <li><strong>DALL-E:</strong> AI image generation</li>
                        <li><strong>API Platform:</strong> Developer access to AI models</li>
                        <li><strong>Research:</strong> Cutting-edge AI safety and capabilities research</li>
                    </ul>
                    
                    <h2>Company History</h2>
                    <p>Founded in 2015 by Sam Altman, Elon Musk, and others, OpenAI was created to ensure that artificial general intelligence benefits all of humanity.</p>
                    
                    <h2>Growth Metrics</h2>
                    <ul>
                        <li>100M+ weekly active ChatGPT users</li>
                        <li>2M+ developers using the API</li>
                        <li>Over 92% of Fortune 500 companies using ChatGPT</li>
                        <li>Available in 161+ countries</li>
                    </ul>
                ',
                'logo' => 'https://logo.clearbit.com/openai.com',
                'cover_image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                'year_founded' => 2015,
                'location' => 'San Francisco, CA',
                'headquarters' => 'San Francisco, California, United States',
                'industry' => 'Artificial Intelligence',
                'sub_industry' => 'Machine Learning',
                'stage' => 'Series Unknown',
                'total_funding' => '$11.3B',
                'valuation' => '$86B',
                'employees' => '770+',
                'website' => 'https://openai.com',
                'founders' => [
                    ['name' => 'Sam Altman', 'role' => 'CEO', 'linkedin' => 'https://linkedin.com/in/samaltman', 'bio' => 'Former president of Y Combinator, co-founder of OpenAI.'],
                    ['name' => 'Ilya Sutskever', 'role' => 'Chief Scientist', 'linkedin' => 'https://linkedin.com/in/ilyasutskever', 'bio' => 'AI researcher, co-inventor of AlexNet, co-founder of OpenAI.']
                ],
                'tags' => ['AI', 'Machine Learning', 'Research', 'GPT'],
                'status' => 'Active',
                'is_featured' => true,
                'is_unicorn' => true,
                'growth_metrics' => [
                    'revenue' => '$1.6B+',
                    'users' => '100M+',
                    'developers' => '2M+',
                    'fortune_500' => '92%'
                ],
                'investors' => [
                    ['name' => 'Microsoft', 'type' => 'Corporate'],
                    ['name' => 'Khosla Ventures', 'type' => 'VC'],
                    ['name' => 'Reid Hoffman', 'type' => 'Angel']
                ],
                'funding_rounds' => [
                    ['date' => '2023-04-28', 'round' => 'Series Unknown', 'amount' => '$10B', 'valuation' => '$27B', 'lead_investor' => 'Microsoft'],
                    ['date' => '2021-01-01', 'round' => 'Secondary Market', 'amount' => '$1.3B', 'valuation' => '$29B', 'lead_investor' => 'Various']
                ],
                'acquisitions' => 3,
                'team_size' => '500+',
                'business_model' => 'B2B, B2C, API',
                'traction' => '100M+ weekly ChatGPT users',
                'key_milestones' => [
                    ['year' => 2015, 'event' => 'Company founded by Sam Altman and Elon Musk'],
                    ['year' => 2018, 'event' => 'Released GPT-1'],
                    ['year' => 2020, 'event' => 'Released GPT-3'],
                    ['year' => 2022, 'event' => 'Released ChatGPT to the public'],
                    ['year' => 2023, 'event' => 'Launched GPT-4 and reached 100M users']
                ]
            ],
            [
                'id' => 3,
                'slug' => 'brex-financial-services',
                'name' => 'Brex',
                'tagline' => 'The all-in-one finance stack for growing businesses',
                'short_description' => 'Corporate cards and financial services for startups',
                'description' => 'Brex provides corporate cards, business accounts, spend management, and bill pay software in a single dashboard.',
                'full_description' => '
                    <h2>Company Overview</h2>
                    <p>Brex is reimagining financial systems so every growing company can realize their full potential.</p>
                    
                    <h2>Key Products & Services</h2>
                    <ul>
                        <li><strong>Corporate Cards:</strong> Smart corporate credit cards</li>
                        <li><strong>Business Accounts:</strong> FDIC-insured bank accounts</li>
                        <li><strong>Spend Management:</strong> Expense tracking and approval workflows</li>
                        <li><strong>Bill Pay:</strong> Automated accounts payable</li>
                        <li><strong>Rewards:</strong> Travel, software, and business rewards</li>
                    </ul>
                    
                    <h2>Company History</h2>
                    <p>Founded in 2017 by Henrique Dubugras and Pedro Franceschi, Brex started as a corporate card for startups and has expanded to a full financial platform.</p>
                ',
                'logo' => 'https://logo.clearbit.com/brex.com',
                'cover_image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
                'year_founded' => 2017,
                'location' => 'San Francisco, CA',
                'headquarters' => 'San Francisco, California, United States',
                'industry' => 'Fintech',
                'sub_industry' => 'Corporate Cards',
                'stage' => 'Series D',
                'total_funding' => '$1.5B',
                'valuation' => '$12.3B',
                'employees' => '1,400+',
                'website' => 'https://brex.com',
                'founders' => [
                    ['name' => 'Henrique Dubugras', 'role' => 'Co-CEO', 'linkedin' => 'https://linkedin.com/in/hdubugras', 'bio' => 'Previously founded Pagar.me, Brazil\'s largest payments processor.'],
                    ['name' => 'Pedro Franceschi', 'role' => 'Co-CEO', 'linkedin' => 'https://linkedin.com/in/pedrofranceschi', 'bio' => 'Co-founded Brex after founding his first company at age 14.']
                ],
                'tags' => ['Corporate Cards', 'Spend Management', 'SMB', 'Banking'],
                'status' => 'Active',
                'is_featured' => false,
                'is_unicorn' => true,
                'growth_metrics' => [
                    'revenue' => '$500M+',
                    'customers' => '15,000+',
                    'transaction_volume' => '$20B+'
                ],
                'funding_rounds' => [
                    ['date' => '2022-01-11', 'round' => 'Series D', 'amount' => '$300M', 'valuation' => '$12.3B', 'lead_investor' => 'Greenoaks'],
                    ['date' => '2021-04-13', 'round' => 'Series C-2', 'amount' => '$425M', 'valuation' => '$7.4B', 'lead_investor' => 'Tiger Global']
                ],
                'investors' => [
                    ['name' => 'Y Combinator', 'type' => 'Accelerator'],
                    ['name' => 'Ribbit Capital', 'type' => 'VC'],
                    ['name' => 'DST Global', 'type' => 'VC']
                ],
                'acquisitions' => 4,
                'team_size' => '1000+',
                'business_model' => 'B2B, SaaS',
                'traction' => '$20B+ in transaction volume',
                'key_milestones' => [
                    ['year' => 2017, 'event' => 'Company founded in Y Combinator'],
                    ['year' => 2018, 'event' => 'Launched corporate cards'],
                    ['year' => 2020, 'event' => 'Expanded to software spend management'],
                    ['year' => 2022, 'event' => 'Reached $12.3B valuation']
                ]
            ]
        ];

        $startup = collect($startups)->firstWhere('slug', $slug);

        if (!$startup) {
            abort(404);
        }

        // Get similar startups (same industry)
        $similarStartups = collect($startups)
            ->where('industry', $startup['industry'])
            ->where('slug', '!=', $slug)
            ->take(3)
            ->toArray();

        return view('startup-directory.show', compact('startup', 'similarStartups'));
    }

    public function industry($industry)
    {
        $startups = $this->index()->getData()['startups'];
        
        $filteredStartups = collect($startups)
            ->filter(function($startup) use ($industry) {
                return strtolower(str_replace(' ', '-', $startup['industry'])) === $industry;
            })
            ->values()
            ->toArray();

        $industries = $this->index()->getData()['industries'];
        $stages = $this->index()->getData()['stages'];
        $locations = $this->index()->getData()['locations'];

        return view('startup-directory.industry', [
            'startups' => $filteredStartups,
            'industries' => $industries,
            'stages' => $stages,
            'locations' => $locations,
            'currentIndustry' => $industry
        ]);
    }

    public function stage($stage)
    {
        $startups = $this->index()->getData()['startups'];
        
        $stageMapping = [
            'seed' => 'Seed',
            'series-a' => 'Series A',
            'series-b' => 'Series B',
            'series-c' => 'Series C',
            'series-d' => 'Series D',
            'series-e-plus' => ['Series E', 'Series F', 'Series G', 'Series H', 'Series I', 'Series Unknown'],
            'public' => 'Public',
            'acquired' => 'Acquired'
        ];
        
        $targetStage = $stageMapping[$stage] ?? ucfirst(str_replace('-', ' ', $stage));
        
        $filteredStartups = collect($startups)
            ->filter(function($startup) use ($targetStage) {
                if (is_array($targetStage)) {
                    return in_array($startup['stage'], $targetStage);
                }
                return $startup['stage'] === $targetStage;
            })
            ->values()
            ->toArray();

        $industries = $this->index()->getData()['industries'];
        $stages = $this->index()->getData()['stages'];
        $locations = $this->index()->getData()['locations'];

        return view('startup-directory.stage', [
            'startups' => $filteredStartups,
            'industries' => $industries,
            'stages' => $stages,
            'locations' => $locations,
            'currentStage' => $stage
        ]);
    }
}
