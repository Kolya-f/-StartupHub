<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticlesController extends Controller
{
    public function index()
    {
        $articles = $this->getAllArticles();
        
        // Slider Articles - Special featured ones for the carousel
        $sliderArticles = $this->getSliderArticles();
        
        // "In Case You Missed It" articles
        $missedArticles = $this->getMissedArticles();

        // Calculate category counts
        $categoryCounts = [];
        foreach ($articles as $article) {
            $category = $article['category'];
            $categoryCounts[$category] = ($categoryCounts[$category] ?? 0) + 1;
        }

        $categories = [
            ['name' => 'All', 'count' => count($articles), 'active' => true, 'route' => 'articles.index'],
            ['name' => 'Funding', 'count' => $categoryCounts['Funding'] ?? 0, 'active' => false, 'route' => 'articles.category', 'param' => 'funding'],
            ['name' => 'Startup', 'count' => $categoryCounts['Startup'] ?? 0, 'active' => false, 'route' => 'articles.category', 'param' => 'startup'],
            ['name' => 'Growth', 'count' => $categoryCounts['Growth'] ?? 0, 'active' => false, 'route' => 'articles.category', 'param' => 'growth'],
            ['name' => 'Product', 'count' => $categoryCounts['Product'] ?? 0, 'active' => false, 'route' => 'articles.category', 'param' => 'product'],
            ['name' => 'Marketing', 'count' => $categoryCounts['Marketing'] ?? 0, 'active' => false, 'route' => 'articles.category', 'param' => 'marketing'],
            ['name' => 'Mindset', 'count' => $categoryCounts['Mindset'] ?? 0, 'active' => false, 'route' => 'articles.category', 'param' => 'mindset'],
        ];

        // Get featured articles (first 4)
        $featuredArticles = array_slice(array_filter($articles, fn($a) => $a['featured']), 0, 4);
        
        // Get trending articles (most views)
        $trendingArticles = array_slice($articles, 0, 3);

        return view('articles.index', compact('articles', 'categories', 'trendingArticles', 'featuredArticles', 'sliderArticles', 'missedArticles'));
    }

    public function show($slug)
    {
        // Combine regular and slider articles
        $allArticles = array_merge($this->getAllArticles(), $this->getSliderArticles());
        
        // Find the article
        $article = null;
        foreach ($allArticles as $art) {
            if ($art['slug'] === $slug) {
                $article = $art;
                break;
            }
        }

        if (!$article) {
            abort(404);
        }

        $relatedArticles = $this->getRelatedArticles($article['category']);

        // Get slider articles for the sidebar
        $sliderArticles = $this->getSliderArticles();

        return view('articles.show', compact('article', 'relatedArticles', 'sliderArticles'));
    }

    public function category($category)
    {
        $allArticles = $this->getAllArticles();
        $filteredArticles = array_filter($allArticles, fn($article) => 
            strtolower($article['category']) === strtolower($category)
        );

        $categories = $this->index()->getData()['categories'];
        
        return view('articles.category', [
            'articles' => $filteredArticles,
            'categories' => $categories,
            'currentCategory' => ucfirst($category)
        ]);
    }

    private function getAllArticles()
    {
        return [
            // Featured Articles
            [
                'id' => 1,
                'slug' => 'how-startups-actually-get-bought',
                'title' => 'How Startups Actually Get Bought',
                'excerpt' => 'The real process behind acquisitions and what founders need to know about M&A deals.',
                'content' => $this->getFullArticleContent('how-startups-actually-get-bought'),
                'author' => ['name' => 'Wil Schroter', 'avatar' => 'WS', 'role' => 'Founder & CEO', 'bio' => 'Built 7 startups, sold 3. Helped 100+ founders through acquisitions.'],
                'category' => 'Startup',
                'category_color' => 'bg-purple-500',
                'read_time' => '12 min read',
                'published_date' => '2024-01-20',
                'views' => '5.2k',
                'likes' => 312,
                'comments' => 45,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 2,
                'slug' => 'building-wrong-product',
                'title' => "What if I'm Building the Wrong Product?",
                'excerpt' => 'Signs you might be on the wrong path and how to course correct before it\'s too late.',
                'content' => $this->getFullArticleContent('building-wrong-product'),
                'author' => ['name' => 'Ryan Rutan', 'avatar' => 'RR', 'role' => 'Growth Strategist', 'bio' => 'Growth expert with 15 years in SaaS. Built 3 companies to 8-figures.'],
                'category' => 'Product',
                'category_color' => 'bg-blue-500',
                'read_time' => '8 min read',
                'published_date' => '2024-01-18',
                'views' => '4.7k',
                'likes' => 289,
                'comments' => 38,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 3,
                'slug' => 'founders-fear-or-greed',
                'title' => "Are Founders Driven by Fear or Greed?",
                'excerpt' => 'Exploring the psychological drivers behind entrepreneurship and what really motivates founders.',
                'content' => $this->getFullArticleContent('founders-fear-or-greed'),
                'author' => ['name' => 'Wil Schroter', 'avatar' => 'WS', 'role' => 'Founder & CEO', 'bio' => 'Built 7 startups, sold 3. Helped 100+ founders through acquisitions.'],
                'category' => 'Mindset',
                'category_color' => 'bg-yellow-500',
                'read_time' => '10 min read',
                'published_date' => '2024-01-15',
                'views' => '6.1k',
                'likes' => 421,
                'comments' => 67,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],

            // Funding Articles
            [
                'id' => 4,
                'slug' => 'stop-listening-to-investors',
                'title' => 'Stop Listening to Investors (Sometimes)',
                'excerpt' => 'When to trust your instincts over investor advice and when to actually listen.',
                'content' => $this->getFullArticleContent('stop-listening-to-investors'),
                'author' => ['name' => 'Wil Schroter', 'avatar' => 'WS', 'role' => 'Founder & CEO', 'bio' => 'Built 7 startups, sold 3. Helped 100+ founders through acquisitions.'],
                'category' => 'Funding',
                'category_color' => 'bg-green-500',
                'read_time' => '9 min read',
                'published_date' => '2024-01-10',
                'views' => '4.2k',
                'likes' => 278,
                'comments' => 51,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 5,
                'slug' => 'saas-pricing-models',
                'title' => 'SaaS Pricing Models That Actually Work',
                'excerpt' => 'From freemium to enterprise - find the perfect pricing strategy for your SaaS.',
                'content' => $this->getFullArticleContent('saas-pricing-models'),
                'author' => ['name' => 'Ryan Rutan', 'avatar' => 'RR', 'role' => 'Growth Strategist', 'bio' => 'Growth expert with 15 years in SaaS. Built 3 companies to 8-figures.'],
                'category' => 'Product',
                'read_time' => '11 min read',
                'published_date' => '2024-01-08',
                'views' => '3.8k',
                'likes' => 245,
                'comments' => 32,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],

            // Growth Articles
            [
                'id' => 6,
                'slug' => 'growth-hacking-2024',
                'title' => 'Growth Hacking Strategies for 2024',
                'excerpt' => 'New tactics and channels for explosive growth in the coming year.',
                'content' => $this->getFullArticleContent('growth-hacking-2024'),
                'author' => ['name' => 'The Startups Team', 'avatar' => 'ST', 'role' => 'Editorial Team', 'bio' => 'Our expert editorial team brings you the latest startup insights.'],
                'category' => 'Growth',
                'category_color' => 'bg-red-500',
                'read_time' => '14 min read',
                'published_date' => '2024-01-05',
                'views' => '5.4k',
                'likes' => 367,
                'comments' => 58,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 7,
                'slug' => 'content-marketing-framework',
                'title' => 'The Complete Content Marketing Framework',
                'excerpt' => 'Build a content machine that drives consistent leads and growth.',
                'content' => $this->getFullArticleContent('content-marketing-framework'),
                'author' => ['name' => 'The Startups Team', 'avatar' => 'ST', 'role' => 'Editorial Team', 'bio' => 'Our expert editorial team brings you the latest startup insights.'],
                'category' => 'Marketing',
                'category_color' => 'bg-pink-500',
                'read_time' => '16 min read',
                'published_date' => '2024-01-03',
                'views' => '4.9k',
                'likes' => 312,
                'comments' => 42,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],

            // More articles
            [
                'id' => 8,
                'slug' => 'remote-team-success',
                'title' => 'Building Remote Teams That Actually Work',
                'excerpt' => 'How to create high-performing remote teams that outperform office-based ones.',
                'content' => $this->getFullArticleContent('remote-team-success'),
                'author' => ['name' => 'Wil Schroter', 'avatar' => 'WS', 'role' => 'Founder & CEO', 'bio' => 'Built 7 startups, sold 3. Helped 100+ founders through acquisitions.'],
                'category' => 'Startup',
                'category_color' => 'bg-indigo-500',
                'read_time' => '13 min read',
                'published_date' => '2023-12-28',
                'views' => '3.7k',
                'likes' => 256,
                'comments' => 38,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 9,
                'slug' => 'vc-fundraising-checklist',
                'title' => 'The Ultimate VC Fundraising Checklist',
                'excerpt' => 'Everything you need to prepare before approaching investors.',
                'content' => $this->getFullArticleContent('vc-fundraising-checklist'),
                'author' => ['name' => 'Ryan Rutan', 'avatar' => 'RR', 'role' => 'Growth Strategist', 'bio' => 'Growth expert with 15 years in SaaS. Built 3 companies to 8-figures.'],
                'category' => 'Funding',
                'category_color' => 'bg-green-500',
                'read_time' => '15 min read',
                'published_date' => '2023-12-25',
                'views' => '6.2k',
                'likes' => 423,
                'comments' => 67,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 10,
                'slug' => 'product-market-fit-metrics',
                'title' => '7 Metrics That Actually Measure Product-Market Fit',
                'excerpt' => 'Stop guessing if you have PMF. Use these proven metrics to know exactly where you stand.',
                'content' => $this->getFullArticleContent('product-market-fit-metrics'),
                'author' => ['name' => 'The Startups Team', 'avatar' => 'ST', 'role' => 'Editorial Team', 'bio' => 'Our expert editorial team brings you the latest startup insights.'],
                'category' => 'Product',
                'category_color' => 'bg-blue-500',
                'read_time' => '12 min read',
                'published_date' => '2023-12-22',
                'views' => '5.8k',
                'likes' => 389,
                'comments' => 54,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 11,
                'slug' => 'social-media-growth',
                'title' => 'Social Media Growth in 2024: What Actually Works',
                'excerpt' => 'New algorithms, new platforms, new strategies for social media success.',
                'content' => $this->getFullArticleContent('social-media-growth'),
                'author' => ['name' => 'The Startups Team', 'avatar' => 'ST', 'role' => 'Editorial Team', 'bio' => 'Our expert editorial team brings you the latest startup insights.'],
                'category' => 'Marketing',
                'category_color' => 'bg-pink-500',
                'read_time' => '11 min read',
                'published_date' => '2023-12-20',
                'views' => '4.3k',
                'likes' => 278,
                'comments' => 41,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'id' => 12,
                'slug' => 'founder-burnout-prevention',
                'title' => 'Founder Burnout: Prevention and Recovery',
                'excerpt' => 'How to recognize burnout early and strategies to prevent it from destroying your startup.',
                'content' => $this->getFullArticleContent('founder-burnout-prevention'),
                'author' => ['name' => 'Wil Schroter', 'avatar' => 'WS', 'role' => 'Founder & CEO', 'bio' => 'Built 7 startups, sold 3. Helped 100+ founders through acquisitions.'],
                'category' => 'Mindset',
                'category_color' => 'bg-yellow-500',
                'read_time' => '14 min read',
                'published_date' => '2023-12-18',
                'views' => '5.1k',
                'likes' => 345,
                'comments' => 62,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
        ];
    }

    private function getSliderArticles()
    {
        return [
            [
                'id' => 100,
                'slug' => 'startups-are-future-of-employment',
                'title' => 'Startups are the Future of Employment',
                'excerpt' => 'How startups are reshaping the job market and creating new opportunities worldwide.',
                'content' => $this->getFullArticleContent('startups-are-future-of-employment'),
                'author' => ['name' => 'Wil Schroter', 'avatar' => 'WS', 'role' => 'Founder & CEO'],
                'category' => 'Startup',
                'category_color' => 'bg-indigo-500',
                'read_time' => '15 min read',
                'published_date' => '2024-01-25',
                'views' => '8.2k',
                'likes' => 512,
                'comments' => 89,
                'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ],
            [
                'id' => 101,
                'slug' => 'founder-hard-reset',
                'title' => 'The Founder "Hard Reset"',
                'excerpt' => 'When and how to completely reboot your approach to building a startup for maximum success.',
                'content' => $this->getFullArticleContent('founder-hard-reset'),
                'author' => ['name' => 'Ryan Rutan', 'avatar' => 'RR', 'role' => 'Growth Strategist'],
                'category' => 'Mindset',
                'category_color' => 'bg-red-500',
                'read_time' => '12 min read',
                'published_date' => '2024-01-22',
                'views' => '6.7k',
                'likes' => 421,
                'comments' => 67,
                'image' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ],
            [
                'id' => 102,
                'slug' => 'where-optimism-comes-from',
                'title' => 'Where Does Our Optimism Come From?',
                'excerpt' => 'The psychological foundations of entrepreneurial optimism and how to maintain it through tough times.',
                'content' => $this->getFullArticleContent('where-optimism-comes-from'),
                'author' => ['name' => 'Wil Schroter', 'avatar' => 'WS', 'role' => 'Founder & CEO'],
                'category' => 'Mindset',
                'category_color' => 'bg-yellow-500',
                'read_time' => '10 min read',
                'published_date' => '2024-01-19',
                'views' => '5.9k',
                'likes' => 378,
                'comments' => 54,
                'image' => 'https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ],
            [
                'id' => 103,
                'slug' => 'popularity-destroys-productivity',
                'title' => 'When Popularity Destroys Productivity',
                'excerpt' => 'How going viral can actually hurt your startup progress and what to do about it.',
                'content' => $this->getFullArticleContent('popularity-destroys-productivity'),
                'author' => ['name' => 'The Startups Team', 'avatar' => 'ST', 'role' => 'Editorial Team'],
                'category' => 'Growth',
                'category_color' => 'bg-green-500',
                'read_time' => '11 min read',
                'published_date' => '2024-01-16',
                'views' => '4.8k',
                'likes' => 312,
                'comments' => 45,
                'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ],
            [
                'id' => 104,
                'slug' => 'getting-bigger-make-us-better',
                'title' => 'Will Getting Bigger Make Us Better?',
                'excerpt' => 'The truth about scaling and quality in startups - when growth helps and when it hurts.',
                'content' => $this->getFullArticleContent('getting-bigger-make-us-better'),
                'author' => ['name' => 'Ryan Rutan', 'avatar' => 'RR', 'role' => 'Growth Strategist'],
                'category' => 'Growth',
                'category_color' => 'bg-purple-500',
                'read_time' => '14 min read',
                'published_date' => '2024-01-13',
                'views' => '7.1k',
                'likes' => 456,
                'comments' => 72,
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ],
        ];
    }

    private function getMissedArticles()
    {
        return [
            [
                'slug' => 'treat-departing-employees-like-future',
                'title' => 'Treat Departing Employees like Future Employees',
                'excerpt' => 'While saying goodbye to departing employees isn\'t easy, how we handle it is totally in our control and can impact our future professional relationships.',
                'author' => ['name' => 'Wil Schroter', 'avatar' => 'WS', 'role' => 'Founder & CEO'],
                'category' => 'Startup',
                'category_color' => 'bg-blue-500',
                'read_time' => '8 min read',
                'published_date' => '2024-01-05',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'slug' => 'founder-reputation-podcast',
                'title' => 'Founder Reputation: Your Most Valuable Asset',
                'excerpt' => 'Reputation: we all have an understanding of the long-term & lasting impacts it has on your standing as a Founder, but how do we cultivate our reputation?',
                'author' => ['name' => 'Ryan Rutan', 'avatar' => 'RR', 'role' => 'Growth Strategist'],
                'category' => 'Mindset',
                'category_color' => 'bg-purple-500',
                'read_time' => '7 min read',
                'published_date' => '2024-01-03',
                'image' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'slug' => 'why-selling-startup-brings-no-validation',
                'title' => 'Why Selling a Startup Brings No Validation',
                'excerpt' => 'There\'s a huge difference between getting some validation from a job well done and seeking validation through an exit.',
                'author' => ['name' => 'Wil Schroter', 'avatar' => 'WS', 'role' => 'Founder & CEO'],
                'category' => 'Mindset',
                'category_color' => 'bg-yellow-500',
                'read_time' => '10 min read',
                'published_date' => '2024-01-01',
                'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
        ];
    }

    private function getRelatedArticles($category)
    {
        $articlesByCategory = [
            'Startup' => [
                [
                    'title' => 'Building a Company Culture That Scales',
                    'excerpt' => 'How to create a culture that grows with your company.',
                    'category' => 'Startup',
                    'read_time' => '9 min',
                    'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'slug' => 'company-culture-scales'
                ],
                [
                    'title' => 'The Art of Startup Hiring',
                    'excerpt' => 'Finding and keeping the best talent for your early-stage company.',
                    'category' => 'Startup',
                    'read_time' => '11 min',
                    'image' => 'https://images.unsplash.com/photo-1551836026-d5c2c0b4d4b9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'slug' => 'startup-hiring-art'
                ],
                [
                    'title' => 'When to Pivot vs When to Persevere',
                    'excerpt' => 'Making the right strategic decisions at critical moments.',
                    'category' => 'Startup',
                    'read_time' => '8 min',
                    'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'slug' => 'pivot-vs-persevere'
                ],
            ],
            'Product' => [
                [
                    'title' => 'User Feedback That Actually Matters',
                    'excerpt' => 'How to collect and act on meaningful user feedback.',
                    'category' => 'Product',
                    'read_time' => '7 min',
                    'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'slug' => 'user-feedback-matters'
                ],
                [
                    'title' => 'Building Your First MVP',
                    'excerpt' => 'A step-by-step guide to creating your minimum viable product.',
                    'category' => 'Product',
                    'read_time' => '12 min',
                    'image' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'slug' => 'first-mvp-guide'
                ],
            ],
            // Add more categories as needed
        ];

        return $articlesByCategory[$category] ?? $articlesByCategory['Startup'];
    }

    private function getFullArticleContent($slug)
    {
        $articles = [
            'how-startups-actually-get-bought' => '
                <h2>How Startups Actually Get Bought</h2>
                
                <div class="article-meta">
                    <span class="author">By Wil Schroter</span>
                    <span class="date">January 20, 2024</span>
                    <span class="read-time">12 min read</span>
                </div>
                
                <p class="lead">The acquisition process is shrouded in mystery for most founders. Here\'s what really happens behind the scenes when startups get acquired.</p>
                
                <div class="key-takeaway">
                    <h3>Key Takeaway</h3>
                    <p>Most acquisitions take 6-12 months and involve multiple stages of negotiation, due diligence, and integration planning.</p>
                </div>
                
                <h3>The Real Acquisition Timeline</h3>
                <p>Contrary to popular belief, startup acquisitions don\'t happen overnight. Here\'s the typical 6-12 month process:</p>
                
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker">1</div>
                        <div class="timeline-content">
                            <h4>Initial Contact (Month 1-2)</h4>
                            <p>Usually starts with an email or LinkedIn message from a corporate development team or through investor introductions.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker">2</div>
                        <div class="timeline-content">
                            <h4>NDA & Initial Discussions (Month 2-3)</h4>
                            <p>Both parties sign NDAs and have preliminary talks about strategic fit, valuation expectations, and overall interest.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker">3</div>
                        <div class="timeline-content">
                            <h4>Due Diligence (Month 3-6)</h4>
                            <p>The acquiring company examines everything - financials, code, contracts, team, legal matters, and intellectual property.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker">4</div>
                        <div class="timeline-content">
                            <h4>Term Sheet (Month 6-7)</h4>
                            <p>The official offer with key terms including valuation, structure, payment terms, and any earnouts or retention packages.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker">5</div>
                        <div class="timeline-content">
                            <h4>Final Negotiations (Month 7-9)</h4>
                            <p>Lawyers get involved to iron out details, negotiate representations and warranties, and finalize all legal documents.</p>
                        </div>
                    </div>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker">6</div>
                        <div class="timeline-content">
                            <h4>Closing (Month 9-12)</h4>
                            <p>Money transfers, equity converts, deal closes, and integration planning begins.</p>
                        </div>
                    </div>
                </div>
                
                <h3>What Acquirers Really Look For</h3>
                <p>Contrary to popular belief, it\'s not just about revenue. Acquirers evaluate multiple factors:</p>
                
                <div class="feature-grid">
                    <div class="feature-item">
                        <div class="feature-icon">🎯</div>
                        <h4>Strategic Fit</h4>
                        <p>How well your technology/product complements theirs and fills gaps in their offering.</p>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">👥</div>
                        <h4>Team Talent</h4>
                        <p>Are you and your team worth acquiring? This is often more valuable than the product itself.</p>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">💡</div>
                        <h4>Intellectual Property</h4>
                        <p>Patents, proprietary technology, trade secrets, and unique algorithms.</p>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">📈</div>
                        <h4>Growth Trajectory</h4>
                        <p>Future potential, not just current performance. Are you on an upward trend?</p>
                    </div>
                </div>
                
                <div class="pro-tip">
                    <h4>Pro Tip: Prepare Early</h4>
                    <p>Start preparing your company for acquisition from day one. Keep impeccable records, document everything, and build strategic value beyond just revenue.</p>
                </div>
                
                <h3>Common Pitfalls to Avoid</h3>
                <ul>
                    <li><strong>Poor Documentation:</strong> Incomplete or messy records can kill deals during due diligence</li>
                    <li><strong>Overvaluation:</strong> Unrealistic valuation expectations can scare away serious buyers</li>
                    <li><strong>Team Issues:</strong> Key team members threatening to leave can derail negotiations</li>
                    <li><strong>Legal Problems:</strong> Undisclosed lawsuits or IP issues are deal-breakers</li>
                    <li><strong>Bad Timing:</strong> Trying to sell when your metrics are declining rarely works</li>
                </ul>
                
                <div class="action-card">
                    <h3>Ready to Explore Acquisition?</h3>
                    <p>If you\'re considering an acquisition, start with these steps:</p>
                    <ol>
                        <li>Get your financials in order</li>
                        <li>Document all processes and IP</li>
                        <li>Talk to experienced M&A advisors</li>
                        <li>Consider your post-acquisition goals</li>
                    </ol>
                    <a href="/contact" class="btn-primary">Get Acquisition Readiness Assessment</a>
                </div>
            ',
            
            'startups-are-future-of-employment' => '
                <h2>Startups are the Future of Employment</h2>
                
                <div class="article-meta">
                    <span class="author">By Wil Schroter</span>
                    <span class="date">January 25, 2024</span>
                    <span class="read-time">15 min read</span>
                </div>
                
                <p class="lead">In a rapidly changing job market, startups are emerging as the primary drivers of employment growth, innovation, and career transformation worldwide.</p>
                
                <div class="stat-card">
                    <h3>By the Numbers</h3>
                    <div class="stats-grid">
                        <div class="stat">
                            <div class="stat-number">3M+</div>
                            <div class="stat-label">New jobs created annually by startups in the US</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">90%</div>
                            <div class="stat-label">Of net new job creation comes from startups</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">47%</div>
                            <div class="stat-label">Increase in remote startup jobs since 2020</div>
                        </div>
                    </div>
                </div>
                
                <h3>The Startup Employment Revolution</h3>
                <p>Startups are fundamentally changing how we work, where we work, and what work means. Here\'s how:</p>
                
                <div class="comparison">
                    <div class="comparison-old">
                        <h4>Traditional Employment</h4>
                        <ul>
                            <li>Fixed 9-5 schedules</li>
                            <li>Location-dependent</li>
                            <li>Limited skill development</li>
                            <li>Slow career progression</li>
                            <li>Salary-focused compensation</li>
                        </ul>
                    </div>
                    
                    <div class="comparison-new">
                        <h4>Startup Employment</h4>
                        <ul>
                            <li>Flexible, results-oriented</li>
                            <li>Location-independent</li>
                            <li>Rapid skill acquisition</li>
                            <li>Fast-track advancement</li>
                            <li>Equity + salary packages</li>
                        </ul>
                    </div>
                </div>
                
                <h3>New Roles Created by Startups</h3>
                <p>Startups don\'t just fill existing roles - they create entirely new ones:</p>
                
                <div class="roles-grid">
                    <div class="role-card">
                        <h4>Growth Hacker</h4>
                        <p>Combines marketing, data analysis, and product development to drive user growth.</p>
                        <span class="role-tag">Avg Salary: $120K+</span>
                    </div>
                    
                    <div class="role-card">
                        <h4>Developer Advocate</h4>
                        <p>Bridge between engineering and community, promoting tech adoption and gathering feedback.</p>
                        <span class="role-tag">Avg Salary: $140K+</span>
                    </div>
                    
                    <div class="role-card">
                        <h4>Chief Remote Officer</h4>
                        <p>Oversees remote work policies, tools, and culture for distributed teams.</p>
                        <span class="role-tag">Avg Salary: $160K+</span>
                    </div>
                    
                    <div class="role-card">
                        <h4>AI Ethics Specialist</h4>
                        <p>Ensures responsible AI development and addresses ethical considerations.</p>
                        <span class="role-tag">Avg Salary: $130K+</span>
                    </div>
                </div>
                
                <div class="case-study">
                    <h3>Case Study: Remote-First Success</h3>
                    <p>Buffer, the social media management tool, went fully remote in 2015. Since then:</p>
                    <ul>
                        <li>Employee satisfaction increased by 42%</li>
                        <li>Hiring pool expanded from local to global</li>
                        <li>Operational costs decreased by 30%</li>
                        <li>Team retention improved by 55%</li>
                    </ul>
                    <p class="case-study-conclusion"><strong>Key Insight:</strong> Remote work isn\'t just a perk - it\'s a competitive advantage for talent acquisition and retention.</p>
                </div>
                
                <h3>The Equity Advantage</h3>
                <p>One of the biggest differentiators in startup employment is equity participation:</p>
                
                <div class="equity-example">
                    <h4>Example: Early Employee at a Successful Startup</h4>
                    <div class="equity-breakdown">
                        <div class="equity-item">
                            <span class="equity-title">Base Salary</span>
                            <span class="equity-value">$95,000</span>
                        </div>
                        <div class="equity-item">
                            <span class="equity-title">Stock Options</span>
                            <span class="equity-value">0.5% equity</span>
                        </div>
                        <div class="equity-item highlight">
                            <span class="equity-title">Potential Exit Value</span>
                            <span class="equity-value">$2.5M (at $500M valuation)</span>
                        </div>
                    </div>
                    <p class="equity-note">*Based on typical Series B startup with successful exit 5-7 years later</p>
                </div>
                
                <div class="pro-tip success">
                    <h4>Career Pro Tip</h4>
                    <p>When evaluating startup job offers, don\'t just look at salary. Consider the learning opportunity, growth potential, and equity package. A lower salary with meaningful equity in a high-growth startup often yields better long-term returns.</p>
                </div>
                
                <h3>The Future of Startup Employment</h3>
                <p>Looking ahead to 2025 and beyond:</p>
                
                <div class="future-predictions">
                    <div class="prediction">
                        <div class="prediction-year">2025</div>
                        <div class="prediction-content">
                            <h4>AI-Augmented Roles</h4>
                            <p>Most startup roles will involve AI collaboration tools and require AI literacy</p>
                        </div>
                    </div>
                    
                    <div class="prediction">
                        <div class="prediction-year">2026</div>
                        <div class="prediction-content">
                            <h4>Global Talent Networks</h4>
                            <p>Truly borderless employment with compensation adjusted for location, not nationality</p>
                        </div>
                    </div>
                    
                    <div class="prediction">
                        <div class="prediction-year">2027</div>
                        <div class="prediction-content">
                            <h4>Skills-Based Economy</h4>
                            <p>Degrees become less relevant, demonstrable skills and portfolio become primary</p>
                        </div>
                    </div>
                </div>
                
                <div class="action-card success">
                    <h3>Ready to Join the Startup Revolution?</h3>
                    <p>Whether you\'re looking for your first startup job or considering a career transition:</p>
                    <div class="action-steps">
                        <a href="/jobs" class="btn-primary">Browse Startup Jobs</a>
                        <a href="/courses/startup-careers" class="btn-secondary">Take Career Transition Course</a>
                        <a href="/mentorship" class="btn-outline">Find a Startup Mentor</a>
                    </div>
                </div>
                
                <div class="article-footer">
                    <p><strong>Remember:</strong> The future of work isn\'t about finding a safe job at a large corporation. It\'s about building valuable skills, creating impact, and potentially achieving financial independence through the startup ecosystem.</p>
                </div>
            ',
            
            'founders-fear-or-greed' => '
                <h2>Are Founders Driven by Fear or Greed?</h2>
                
                <div class="article-meta">
                    <span class="author">By Wil Schroter</span>
                    <span class="date">January 15, 2024</span>
                    <span class="read-time">10 min read</span>
                </div>
                
                <p class="lead">Most Founders are driven by pure fear — greed is something we can only "hope" to achieve. Understanding this dynamic is key to understanding entrepreneurial psychology.</p>
                
                <div class="quote-card">
                    <p>"The general population fails to realize that greed is a luxury we can only hope to achieve."</p>
                    <span class="quote-author">— Wil Schroter</span>
                </div>
                
                <h3>The Fear Foundation</h3>
                <p>Let\'s be honest about where most founders start:</p>
                
                <div class="reality-check">
                    <h4>The Founder Reality Check</h4>
                    <ul>
                        <li>Maxed out credit cards with 24.99% interest rates</li>
                        <li>Working from parents\' basements or tiny apartments</li>
                        <li>Constant pressure to make payroll</li>
                        <li>Uncertain if the product will ever find market fit</li>
                        <li>Personal relationships strained by the startup grind</li>
                    </ul>
                    <p class="reality-note">This isn\'t greed - this is survival.</p>
                </div>
                
                <p>The reason being "greedy" is a luxury for most Founders is that greed implies abundance. Abundance is the polar opposite of what most of us are dealing with in our formative years.</p>
                
                <p>We don\'t wake up at 3 a.m. in a cold sweat staring at the ceiling and thinking, "Oh man, I can\'t sleep because I\'m just so greedy!" No, it\'s more like:</p>
                
                <div class="thought-bubble">
                    <p>"WTF did I get myself into?"</p>
                    <p>"How am I going to make it through this month?"</p>
                    <p>"What if this whole thing fails and I lose everything?"</p>
                </div>
                
                <p>That\'s pure unadulterated fear, which drives 99% of Founders who haven\'t advanced to what I call the "Greed Stage."</p>
                
                <h3>The Greed Stage: A Luxury Few Achieve</h3>
                <p>Let\'s reframe what "greed" means in the startup context:</p>
                
                <div class="definition">
                    <h4>Startup Greed ≠ Bad Person</h4>
                    <p>In startup terms, greed implies:
                    <br>1. There\'s enough abundance to take from
                    <br>2. You\'ve created value worth being "greedy" about
                    <br>3. You have the luxury of choice in compensation</p>
                </div>
                
                <p>Here\'s the brutal truth: The vast majority of startup Founders will never achieve the milestone whereby they\'re making consistent payroll, let alone creating enough profit to be "greedy" about.</p>
                
                <div class="stat-breakdown">
                    <h4>Startup Success Statistics</h4>
                    <div class="stat-row">
                        <span class="stat-label">Startups that reach profitability</span>
                        <span class="stat-value">10%</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">That achieve "greed-worthy" success</span>
                        <span class="stat-value">1%</span>
                    </div>
                    <div class="stat-row">
                        <span class="stat-label">That fail completely</span>
                        <span class="stat-value">90%</span>
                    </div>
                </div>
                
                <h3>The Elon Musk Fallacy</h3>
                <p>Our pop culture loves to opine on the "greedy nature" of famous Founders like Elon Musk. But this overlooks critical context:</p>
                
                <div class="comparison-timeline">
                    <div class="timeline-phase">
                        <div class="phase-year">1995</div>
                        <div class="phase-content">
                            <h5>Zip2 Days</h5>
                            <p>Elon slept in his office, showered at the YMCA, and lived off $1 hot dogs</p>
                        </div>
                    </div>
                    
                    <div class="timeline-phase">
                        <div class="phase-year">2002</div>
                        <div class="phase-content">
                            <h5>PayPal Exit</h5>
                            <p>$165M payout - first taste of "greed-worthy" success after 7 years of struggle</p>
                        </div>
                    </div>
                    
                    <div class="timeline-phase">
                        <div class="phase-year">2024</div>
                        <div class="phase-content">
                            <h5>Current Perception</h5>
                            <p>"Greedy billionaire" - completely ignoring the 20+ years of fear-driven work</p>
                        </div>
                    </div>
                </div>
                
                <p>The media shows us the 1% of founders in the "Greed Stage" but ignores the 99% still in the "Fear Stage." This creates a massive perception gap.</p>
                
                <h3>When Greed Becomes Possible</h3>
                <p>Assuming you do unlock the "Greed Boss Level," new questions emerge:</p>
                
                <div class="question-card">
                    <h4>The Fair Price Question</h4>
                    <p>"What\'s the difference between being greedy and being fairly paid for my risk?"</p>
                    <p class="question-note">This is where things get really gnarly. How do we quantify what we\'ve earned?</p>
                </div>
                
                <div class="compensation-framework">
                    <h4>Founder Compensation Framework</h4>
                    <div class="compensation-level">
                        <h5>Level 1: Survival Mode</h5>
                        <p>Below market salary, no benefits, constant financial stress</p>
                        <span class="compensation-tag">Fear-Driven</span>
                    </div>
                    
                    <div class="compensation-level">
                        <h5>Level 2: Sustainability</h5>
                        <p>Market-rate salary, basic benefits, financial stability</p>
                        <span class="compensation-tag">Transition Phase</span>
                    </div>
                    
                    <div class="compensation-level highlight">
                        <h5>Level 3: Abundance</h5>
                        <p>Above market compensation, equity upside, financial freedom</p>
                        <span class="compensation-tag">Greed-Possible</span>
                    </div>
                </div>
                
                <div class="pro-tip">
                    <h4>Founder Mindset Shift</h4>
                    <p>Stop feeling guilty about desiring fair compensation. If you\'ve created massive value, you deserve to participate in that value creation. This isn\'t greed - it\'s fairness.</p>
                </div>
                
                <h3>The Healthy Balance</h3>
                <p>The ideal founder mindset balances both fear and greed:</p>
                
                <div class="balance-wheel">
                    <div class="wheel-section fear">
                        <h5>Healthy Fear</h5>
                        <ul>
                            <li>Drives urgency</li>
                            <li>Promotes frugality</li>
                            <li>Encourages innovation</li>
                            <li>Maintains humility</li>
                        </ul>
                    </div>
                    
                    <div class="wheel-section greed">
                        <h5>Healthy Greed</h5>
                        <ul>
                            <li>Drives ambition</li>
                            <li>Rewards risk-taking</li>
                            <li>Values creation</li>
                            <li>Enables generosity</li>
                        </ul>
                    </div>
                </div>
                
                <div class="conclusion-card success">
                    <h3>The Final Word</h3>
                    <p>As Founders, we are driven by both fear and greed, with the fear part being our constant companion in the early days.</p>
                    <p>It\'s perfectly fine to be driven by "greed" if we ever unlock that luxury, provided that greed translates to our fair price being paid for the immense risk, sacrifice, and value creation we\'ve undertaken.</p>
                    <p class="conclusion-quote">"Here\'s to hoping we all have the luxury of that choice someday."</p>
                </div>
                
                <div class="next-steps">
                    <h4>Ready to Shift Your Mindset?</h4>
                    <div class="step-links">
                        <a href="/courses/founder-mindset" class="btn-primary">Take Founder Mindset Course</a>
                        <a href="/coaching" class="btn-secondary">Book 1:1 Coaching Session</a>
                        <a href="/community" class="btn-outline">Join Founder Community</a>
                    </div>
                </div>
            ',
            
            // Additional articles with similar rich formatting
            'building-wrong-product' => $this->generateArticleContent('Building the Wrong Product', 'Product'),
            'stop-listening-to-investors' => $this->generateArticleContent('Stop Listening to Investors', 'Funding'),
            'saas-pricing-models' => $this->generateArticleContent('SaaS Pricing Models', 'Product'),
            'growth-hacking-2024' => $this->generateArticleContent('Growth Hacking 2024', 'Growth'),
            // ... add more as needed
        ];

        return $articles[$slug] ?? $this->generateArticleContent(
            str_replace('-', ' ', ucwords($slug)),
            'Startup'
        );
    }

    private function generateArticleContent($title, $category)
    {
        return '
            <h2>' . $title . '</h2>
            
            <div class="article-meta">
                <span class="author">By Startup Expert</span>
                <span class="date">' . date('F j, Y') . '</span>
                <span class="read-time">10 min read</span>
            </div>
            
            <p class="lead">This is a comprehensive article about ' . strtolower($title) . ' in the context of startup development and entrepreneurship.</p>
            
            <h3>Key Insights</h3>
            <p>Understanding ' . strtolower($title) . ' is crucial for startup success. Here are the main points:</p>
            
            <div class="insight-grid">
                <div class="insight">
                    <h4>Critical Factor 1</h4>
                    <p>Detailed explanation of why this matters for your startup journey.</p>
                </div>
                
                <div class="insight">
                    <h4>Critical Factor 2</h4>
                    <p>How this impacts your decision-making and strategic planning.</p>
                </div>
                
                <div class="insight">
                    <h4>Critical Factor 3</h4>
                    <p>Practical steps to implement this in your startup immediately.</p>
                </div>
            </div>
            
            <div class="pro-tip">
                <h4>Pro Tip</h4>
                <p>Always validate your assumptions with real customer feedback before committing significant resources.</p>
            </div>
            
            <h3>Action Steps</h3>
            <ol>
                <li>Assess your current situation</li>
                <li>Identify areas for improvement</li>
                <li>Create an implementation plan</li>
                <li>Measure results and iterate</li>
            </ol>
            
            <div class="action-card">
                <h3>Ready to Take Action?</h3>
                <p>Implement these strategies in your startup today:</p>
                <a href="/dashboard" class="btn-primary">Go to Your Dashboard</a>
                <a href="/resources/' . strtolower($category) . '" class="btn-secondary">Explore ' . $category . ' Resources</a>
            </div>
        ';
    }

    private function getArticleTitle($slug)
    {
        $titles = [
            'how-startups-actually-get-bought' => 'How Startups Actually Get Bought',
            'founders-fear-or-greed' => 'Are Founders Driven by Fear or Greed?',
            'startups-are-future-of-employment' => 'Startups are the Future of Employment',
            'building-wrong-product' => 'What if I\'m Building the Wrong Product?',
            'stop-listening-to-investors' => 'Stop Listening to Investors (Sometimes)',
            'saas-pricing-models' => 'SaaS Pricing Models That Actually Work',
            'growth-hacking-2024' => 'Growth Hacking Strategies for 2024',
            'content-marketing-framework' => 'The Complete Content Marketing Framework',
            'remote-team-success' => 'Building Remote Teams That Actually Work',
            'vc-fundraising-checklist' => 'The Ultimate VC Fundraising Checklist',
            'product-market-fit-metrics' => '7 Metrics That Actually Measure Product-Market Fit',
            'social-media-growth' => 'Social Media Growth in 2024: What Actually Works',
            'founder-burnout-prevention' => 'Founder Burnout: Prevention and Recovery',
            'treat-departing-employees-like-future' => 'Treat Departing Employees like Future Employees',
            'founder-reputation-podcast' => 'Founder Reputation: Your Most Valuable Asset',
            'why-selling-startup-brings-no-validation' => 'Why Selling a Startup Brings No Validation',
        ];

        return $titles[$slug] ?? str_replace('-', ' ', ucwords($slug));
    }
}
