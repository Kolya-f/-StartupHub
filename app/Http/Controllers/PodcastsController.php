<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PodcastsController extends Controller
{
    private function getAllPodcastsData()
    {
        return [
            'from-garage-to-100m' => [
                'title' => 'From Garage to $100M: The Unicorn Journey',
                'slug' => 'from-garage-to-100m',
                'category' => 'Startup Stories',
                'category_color' => 'bg-gradient-to-r from-purple-600 to-pink-500',
                'description' => 'How Sarah built her AI startup from scratch and scaled it to over 500 employees in 3 years. Learn the key strategies that successful entrepreneurs use to navigate challenges.',
                'full_description' => '<p>In this exclusive interview, Sarah Johnson shares her incredible journey from building her first prototype in a garage to leading a $100M AI startup. She reveals:</p>
                <ul class="mt-4 space-y-2">
                    <li>• The mindset shift needed to scale from 10 to 500 employees</li>
                    <li>• How she secured her first $2M in funding during the pandemic</li>
                    <li>• The AI technology that gave her company a competitive edge</li>
                    <li>• Balancing rapid growth with company culture</li>
                    <li>• Her biggest failure and what she learned from it</li>
                </ul>
                <p class="mt-6">This episode is packed with actionable advice for any entrepreneur looking to build and scale a tech company.</p>',
                'duration' => '1:25:30',
                'duration_seconds' => 5130,
                'episode' => 'Episode #141',
                'episode_number' => 141,
                'listens' => 24540,
                'likes' => 2400,
                'published_at' => 'Jan 15, 2024',
                'host' => ['avatar' => 'S', 'name' => 'Sarah Johnson', 'title' => 'CEO & Founder'],
                'guest' => ['avatar' => 'M', 'name' => 'Mike Chen', 'title' => 'Venture Capital Partner'],
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'image_url' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80',
                'tags' => ['startup', 'AI', 'funding', 'scaling', 'entrepreneurship'],
                'key_points' => [
                    'From 0 to $10M ARR in 18 months',
                    'Building a world-class engineering team',
                    'The pivot that saved the company',
                    'Lessons from failed acquisitions'
                ],
                'transcript_excerpt' => "Sarah: 'The most important decision was hiring our first 10 engineers...'",
                'related_links' => [
                    ['title' => 'Sarah\'s Startup Playbook', 'url' => '#'],
                    ['title' => 'AI Tools Mentioned', 'url' => '#'],
                    ['title' => 'Full Interview Transcript', 'url' => '#']
                ]
            ],
            
            'vc-secrets' => [
                'title' => 'VC Secrets: How to Pitch Like a Pro',
                'slug' => 'vc-secrets',
                'category' => 'Funding',
                'category_color' => 'bg-gradient-to-r from-green-500 to-emerald-500',
                'description' => 'Learn the exact pitch deck structure that secured $5M in seed funding.',
                'full_description' => '<p>Alex Rivera, a seasoned venture capitalist with over $200M in investments, reveals what investors really look for in a pitch. This episode breaks down:</p>
                <ul class="mt-4 space-y-2">
                    <li>• The 10-slide pitch deck template that works</li>
                    <li>• How to position your startup in competitive markets</li>
                    <li>• The biggest mistakes founders make during pitches</li>
                    <li>• Valuation strategies for early-stage startups</li>
                    <li>• Negotiation tactics that protect founder equity</li>
                </ul>',
                'duration' => '45:20',
                'duration_seconds' => 2720,
                'episode' => 'Episode #142',
                'episode_number' => 142,
                'listens' => 15237,
                'likes' => 1245,
                'published_at' => 'Jan 22, 2024',
                'host' => ['avatar' => 'R', 'name' => 'Ryan Park', 'title' => 'Lead Podcast Producer'],
                'guest' => ['avatar' => 'A', 'name' => 'Alex Rivera', 'title' => 'Venture Capitalist'],
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
                'image_url' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80',
                'tags' => ['funding', 'pitching', 'venture capital', 'investors'],
                'key_points' => [
                    'The 5-minute rule for investor attention',
                    'Financial projections that convince',
                    'Team slide do\'s and don\'ts',
                    'Follow-up strategies that work'
                ]
            ],
            
            'future-web3' => [
                'title' => 'The Future of Web3 in Startups',
                'slug' => 'future-web3',
                'category' => 'Tech',
                'category_color' => 'bg-gradient-to-r from-blue-500 to-cyan-500',
                'description' => 'Blockchain applications beyond cryptocurrency for modern businesses.',
                'full_description' => '<p>Taylor Wong explores how Web3 technologies are transforming traditional business models. Discover practical applications of:</p>
                <ul class="mt-4 space-y-2">
                    <li>• Decentralized Autonomous Organizations (DAOs)</li>
                    <li>• Smart contracts for business operations</li>
                    <li>• NFT utility beyond digital art</li>
                    <li>• Tokenomics for community building</li>
                    <li>• Web3 marketing strategies</li>
                </ul>',
                'duration' => '52:15',
                'duration_seconds' => 3135,
                'episode' => 'Episode #143',
                'episode_number' => 143,
                'listens' => 12840,
                'likes' => 987,
                'published_at' => 'Jan 29, 2024',
                'host' => ['avatar' => 'R', 'name' => 'Ryan Park', 'title' => 'Lead Podcast Producer'],
                'guest' => ['avatar' => 'T', 'name' => 'Taylor Wong', 'title' => 'Web3 Expert'],
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
                'image_url' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80',
                'tags' => ['web3', 'blockchain', 'crypto', 'technology'],
                'key_points' => [
                    'Real-world DAO case studies',
                    'Regulatory considerations',
                    'Building Web3 communities',
                    'Monetization strategies'
                ]
            ],
            
            'bootstrapping-10m' => [
                'title' => 'Bootstrapping to $10M ARR',
                'slug' => 'bootstrapping-10m',
                'category' => 'Startup Stories',
                'category_color' => 'bg-gradient-to-r from-purple-600 to-pink-500',
                'description' => 'How we grew our SaaS without external funding and maintained 100% ownership.',
                'full_description' => '<p>Emma Wilson shares her journey of building a SaaS company to $10M ARR without taking venture capital. Learn about:</p>
                <ul class="mt-4 space-y-2">
                    <li>• Profit-first growth strategies</li>
                    <li>• Customer-funded development</li>
                    <li>• Hiring on a bootstrap budget</li>
                    <li>• When to consider (or avoid) funding</li>
                </ul>',
                'duration' => '1:15:20',
                'duration_seconds' => 4520,
                'episode' => 'Episode #145',
                'episode_number' => 145,
                'listens' => 8732,
                'likes' => 654,
                'published_at' => 'Feb 12, 2024',
                'host' => ['avatar' => 'R', 'name' => 'Ryan Park', 'title' => 'Lead Podcast Producer'],
                'guest' => ['avatar' => 'E', 'name' => 'Emma Wilson', 'title' => 'SaaS Founder'],
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
                'image_url' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80',
                'tags' => ['bootstrapping', 'SaaS', 'profitability', 'growth'],
                'key_points' => [
                    'Month 1-12: Survival tactics',
                    'Year 2-3: Scaling profitably',
                    'The $1M ARR milestone',
                    'Maintaining 100% ownership'
                ]
            ],
            
            'remote-culture' => [
                'title' => 'Building Remote-First Culture',
                'slug' => 'remote-culture',
                'category' => 'Leadership',
                'category_color' => 'bg-gradient-to-r from-orange-500 to-amber-500',
                'description' => 'Managing distributed teams across 12 time zones effectively.',
                'full_description' => '<p>David Kim discusses building and maintaining company culture with a fully remote team spanning 12 time zones.</p>
                <ul class="mt-4 space-y-2">
                    <li>• Async communication frameworks</li>
                    <li>• Virtual team building activities</li>
                    <li>• Productivity tracking without micromanagement</li>
                    <li>• Handling time zone challenges</li>
                </ul>',
                'duration' => '58:10',
                'duration_seconds' => 3490,
                'episode' => 'Episode #146',
                'episode_number' => 146,
                'listens' => 7315,
                'likes' => 543,
                'published_at' => 'Feb 19, 2024',
                'host' => ['avatar' => 'R', 'name' => 'Ryan Park', 'title' => 'Lead Podcast Producer'],
                'guest' => ['avatar' => 'D', 'name' => 'David Kim', 'title' => 'Remote Work Expert'],
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3',
                'image_url' => 'https://images.unsplash.com/photo-1551836026-d5c2c0b4d3e5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80',
                'tags' => ['remote work', 'leadership', 'culture', 'management'],
                'key_points' => [
                    'The 4-day remote work week',
                    'Tools for distributed teams',
                    'Measuring remote productivity',
                    'Preventing burnout'
                ]
            ],
            
            'ai-tools' => [
                'title' => 'AI Tools for Startup Efficiency',
                'slug' => 'ai-tools',
                'category' => 'Tech',
                'category_color' => 'bg-gradient-to-r from-blue-500 to-cyan-500',
                'description' => 'Practical AI applications that save 20+ hours per week.',
                'full_description' => '<p>Taylor Wong returns to share the AI tools that are revolutionizing startup operations. Learn about:</p>
                <ul class="mt-4 space-y-2">
                    <li>• AI for customer support automation</li>
                    <li>• Predictive analytics for marketing</li>
                    <li>• Code generation and testing</li>
                    <li>• AI-powered recruitment</li>
                </ul>',
                'duration' => '49:55',
                'duration_seconds' => 2995,
                'episode' => 'Episode #147',
                'episode_number' => 147,
                'listens' => 6818,
                'likes' => 432,
                'published_at' => 'Feb 26, 2024',
                'host' => ['avatar' => 'R', 'name' => 'Ryan Park', 'title' => 'Lead Podcast Producer'],
                'guest' => ['avatar' => 'T', 'name' => 'Taylor Wong', 'title' => 'AI Strategist'],
                'audio_url' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3',
                'image_url' => 'https://images.unsplash.com/photo-1551836027-8a075b51447e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80',
                'tags' => ['AI', 'productivity', 'automation', 'tools'],
                'key_points' => [
                    'Free vs paid AI tools',
                    'Integration with existing workflows',
                    'ROI calculation for AI adoption',
                    'Future AI trends'
                ]
            ]
        ];
    }

    public function index()
    {
        $podcastsData = $this->getAllPodcastsData();
        
        $featuredPodcasts = [$podcastsData['from-garage-to-100m']];
        
        $trendingPodcasts = [
            $podcastsData['vc-secrets'],
            $podcastsData['future-web3'],
            [
                'title' => 'Growth Hacking on Zero Budget',
                'category' => 'Marketing',
                'category_color' => 'bg-gradient-to-r from-pink-500 to-rose-500',
                'slug' => 'growth-hacking',
                'excerpt' => 'Organic growth strategies that work.',
                'duration' => '38:45',
                'listens' => 11352,
                'guest' => ['avatar' => 'L', 'name' => 'Lisa Chen']
            ]
        ];
        
        $podcasts = [
            $podcastsData['bootstrapping-10m'],
            $podcastsData['remote-culture'],
            $podcastsData['ai-tools']
        ];
        
        $categories = [
            ['name' => 'All', 'active' => true, 'count' => 42],
            ['name' => 'Startup Stories', 'active' => false, 'count' => 15],
            ['name' => 'Funding', 'active' => false, 'count' => 8],
            ['name' => 'Marketing', 'active' => false, 'count' => 6],
            ['name' => 'Tech', 'active' => false, 'count' => 7],
            ['name' => 'Leadership', 'active' => false, 'count' => 6],
        ];

        return view('podcasts.index', compact('categories', 'featuredPodcasts', 'trendingPodcasts', 'podcasts'));
    }

    public function featured()
    {
        $podcastsData = $this->getAllPodcastsData();
        $featuredPodcasts = [
            $podcastsData['from-garage-to-100m'],
            $podcastsData['vc-secrets'],
            $podcastsData['future-web3']
        ];

        return view('podcasts.featured', compact('featuredPodcasts'));
    }

    public function trending()
    {
        $podcastsData = $this->getAllPodcastsData();
        $trendingPodcasts = [
            $podcastsData['vc-secrets'],
            $podcastsData['future-web3'],
            [
                'title' => 'Growth Hacking on Zero Budget',
                'category' => 'Marketing',
                'category_color' => 'bg-gradient-to-r from-pink-500 to-rose-500',
                'slug' => 'growth-hacking',
                'excerpt' => 'Organic growth strategies that work.',
                'duration' => '38:45',
                'listens' => 11352,
                'guest' => ['avatar' => 'L', 'name' => 'Lisa Chen']
            ]
        ];

        return view('podcasts.trending', compact('trendingPodcasts'));
    }

    public function all()
    {
        $podcastsData = $this->getAllPodcastsData();
        $allPodcasts = array_values($podcastsData);

        return view('podcasts.all', compact('allPodcasts'));
    }

    public function category($category)
    {
        return view('podcasts.category', ['category' => $category]);
    }

    public function show($slug)
    {
        $podcastsData = $this->getAllPodcastsData();
        
        if (!isset($podcastsData[$slug])) {
            abort(404);
        }
        
        $podcast = $podcastsData[$slug];
        
        // Get related podcasts (same category)
        $relatedPodcasts = [];
        foreach ($podcastsData as $key => $data) {
            if ($key !== $slug && $data['category'] === $podcast['category']) {
                $relatedPodcasts[] = $data;
            }
            if (count($relatedPodcasts) >= 3) break;
        }

        return view('podcasts.show', compact('podcast', 'relatedPodcasts'));
    }
}
