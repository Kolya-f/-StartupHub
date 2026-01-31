<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PodcastController extends Controller
{
    public function index()
    {
        $categories = [
            ['name' => 'All', 'active' => true, 'count' => 42],
            ['name' => 'Startup Stories', 'active' => false, 'count' => 15],
            ['name' => 'Funding', 'active' => false, 'count' => 8],
            ['name' => 'Marketing', 'active' => false, 'count' => 6],
            ['name' => 'Tech', 'active' => false, 'count' => 7],
            ['name' => 'Leadership', 'active' => false, 'count' => 6],
        ];

        // Featured podcast (тільки один)
        $featuredPodcasts = [
            $this->createSamplePodcast(1, 'From Garage to $100M: The Unicorn Journey', 'Startup Stories', true)
        ];

        // Trending podcasts (3 шт)
        $trendingPodcasts = [
            $this->createSamplePodcast(2, 'VC Secrets: How to Pitch Like a Pro', 'Funding', false, true),
            $this->createSamplePodcast(3, 'The Future of Web3 in Startups', 'Tech', false, true),
            $this->createSamplePodcast(4, 'Growth Hacking on Zero Budget', 'Marketing', false, true)
        ];

        // All episodes (3 шт для головної сторінки)
        $podcasts = [
            $this->createSamplePodcast(5, 'Bootstrapping to $10M ARR', 'Startup Stories'),
            $this->createSamplePodcast(6, 'Building Remote-First Culture', 'Leadership'),
            $this->createSamplePodcast(7, 'AI Tools for Startup Efficiency', 'Tech')
        ];

        return view('podcasts.index', compact('categories', 'featuredPodcasts', 'trendingPodcasts', 'podcasts'));
    }

    public function show($slug)
    {
        $podcast = $this->getPodcastBySlug($slug);
        
        if (!$podcast) {
            abort(404);
        }

        $relatedPodcasts = [
            $this->createSamplePodcast(8, 'Investor Relations 101', 'Funding'),
            $this->createSamplePodcast(9, 'The Art of Negotiation', 'Leadership'),
            $this->createSamplePodcast(10, 'SaaS Metrics That Matter', 'Tech')
        ];

        return view('podcasts.show', compact('podcast', 'relatedPodcasts'));
    }

    // Нова сторінка для Featured Episodes
    public function featured()
    {
        $featuredPodcasts = [
            $this->createSamplePodcast(1, 'From Garage to $100M: The Unicorn Journey', 'Startup Stories', true),
            $this->createSamplePodcast(11, 'Scaling SaaS: The $50M ARR Playbook', 'Startup Stories', true),
            $this->createSamplePodcast(12, 'The Exit Strategy: Selling Your Startup', 'Funding', true),
            $this->createSamplePodcast(13, 'Building a World-Class Team', 'Leadership', true),
            $this->createSamplePodcast(14, 'The AI Revolution in Business', 'Tech', true),
            $this->createSamplePodcast(15, 'Content Marketing Mastery', 'Marketing', true)
        ];

        return view('podcasts.featured', [
            'featuredPodcasts' => $featuredPodcasts,
            'title' => 'Featured Episodes',
            'subtitle' => 'Editor\'s picks • Must-listen conversations'
        ]);
    }

    // Нова сторінка для Trending Now
    public function trending()
    {
        $trendingPodcasts = [
            $this->createSamplePodcast(2, 'VC Secrets: How to Pitch Like a Pro', 'Funding', false, true),
            $this->createSamplePodcast(3, 'The Future of Web3 in Startups', 'Tech', false, true),
            $this->createSamplePodcast(4, 'Growth Hacking on Zero Budget', 'Marketing', false, true),
            $this->createSamplePodcast(16, 'Building Your Personal Brand', 'Marketing', false, true),
            $this->createSamplePodcast(17, 'Remote Work Productivity Hacks', 'Leadership', false, true),
            $this->createSamplePodcast(18, 'The Future of E-commerce', 'Tech', false, true),
            $this->createSamplePodcast(19, 'Angel Investing 101', 'Funding', false, true),
            $this->createSamplePodcast(20, 'Sustainable Business Models', 'Startup Stories', false, true)
        ];

        return view('podcasts.trending', [
            'trendingPodcasts' => $trendingPodcasts,
            'title' => 'Trending Now',
            'subtitle' => 'Most listened episodes this week'
        ]);
    }

    // Нова сторінка для All Episodes
    public function all()
    {
        $allPodcasts = [];
        
        // Генеруємо 20+ епізодів
        for ($i = 1; $i <= 24; $i++) {
            $categories = ['Startup Stories', 'Funding', 'Marketing', 'Tech', 'Leadership'];
            $category = $categories[$i % 5];
            
            $titles = [
                'The $100M Blueprint',
                'Mastering Customer Acquisition',
                'Fundraising During Recession',
                'Building Distributed Teams',
                'AI-Powered Marketing',
                'The Bootstrapper\'s Guide',
                'Exit Strategies That Work',
                'Product-Market Fit Secrets',
                'Scaling Engineering Teams',
                'The Future of FinTech',
                'Building Community',
                'Data-Driven Decisions',
                'The Platform Play',
                'Global Expansion Tactics',
                'Crypto for Startups',
                'The SaaS Playbook',
                'Mental Health for Founders',
                'The Metaverse Opportunity',
                'Sustainable Growth',
                'The Hardware Renaissance',
                'No-Code Revolution',
                'Climate Tech Investing',
                'Web3 Marketing',
                'The Creator Economy'
            ];
            
            $allPodcasts[] = $this->createSamplePodcast(
                $i, 
                $titles[$i - 1] ?? "Startup Success Episode #{$i}", 
                $category,
                $i <= 6, // Перші 6 - featured
                $i >= 2 && $i <= 9 // Деякі - trending
            );
        }

        return view('podcasts.all', [
            'allPodcasts' => $allPodcasts,
            'title' => 'All Episodes',
            'subtitle' => 'Browse our complete podcast library'
        ]);
    }

    private function createSamplePodcast($id, $title, $category, $featured = false, $trending = false)
    {
        $firstNames = ['Alex', 'Taylor', 'Jamie', 'Lisa', 'David', 'Emma', 'Ryan', 'Sarah', 'Mike', 'Chris'];
        $lastNames = ['Rivera', 'Wong', 'Smith', 'Chen', 'Kim', 'Wilson', 'Park', 'Johnson', 'Brown', 'Davis'];
        $guestName = $firstNames[($id - 1) % count($firstNames)] . ' ' . $lastNames[($id) % count($lastNames)];
        
        $descriptions = [
            "Join us as we explore the journey from idea to execution. Learn the key strategies that successful entrepreneurs use to navigate challenges and achieve remarkable growth.",
            "Discover insider secrets and practical advice from industry leaders. This episode will transform your approach to business and leadership.",
            "A deep dive into the most effective strategies for modern entrepreneurship. Perfect for founders at any stage of their journey.",
            "Learn how to build sustainable businesses in today's competitive landscape. Essential listening for ambitious entrepreneurs.",
            "From ideation to scaling, this episode covers everything you need to know about building a successful startup in the digital age."
        ];
        
        return [
            'id' => $id,
            'title' => $title,
            'slug' => strtolower(str_replace([' ', ':', "'", '$', '#'], ['-', '', '', '', ''], $title)),
            'description' => $descriptions[$id % count($descriptions)],
            'excerpt' => substr($descriptions[$id % count($descriptions)], 0, 100) . '...',
            'category' => $category,
            'category_color' => $this->getCategoryColor($category),
            'audio_url' => $this->getSampleAudioUrl($id),
            'image_url' => $this->getSampleImageUrl($id),
            'duration' => sprintf('%d:%02d:00', rand(0, 1), rand(10, 55)),
            'duration_seconds' => rand(1200, 5400),
            'episode' => 'Episode #' . (100 + $id),
            'episode_number' => 100 + $id,
            'listens' => rand(5000, 50000),
            'likes' => rand(100, 5000),
            'host' => ['avatar' => 'R', 'name' => 'Ryan Park'],
            'guest' => [
                'avatar' => substr($guestName, 0, 1),
                'name' => $guestName,
                'title' => $this->getGuestTitle($id)
            ],
            'published_at' => now()->subDays($id * 3)->format('M d, Y'),
            'is_featured' => $featured,
            'is_trending' => $trending,
            'tags' => ['startup', 'business', 'entrepreneurship', strtolower($category)]
        ];
    }

    private function getPodcastBySlug($slug)
    {
        // Створюємо всі можливі подкасти
        $allPodcasts = [];
        for ($i = 1; $i <= 24; $i++) {
            $categories = ['Startup Stories', 'Funding', 'Marketing', 'Tech', 'Leadership'];
            $category = $categories[$i % 5];
            
            $titles = [
                'From Garage to $100M: The Unicorn Journey',
                'VC Secrets: How to Pitch Like a Pro',
                'The Future of Web3 in Startups',
                'Growth Hacking on Zero Budget',
                'Bootstrapping to $10M ARR',
                'Building Remote-First Culture',
                'AI Tools for Startup Efficiency'
            ];
            
            $title = $titles[$i - 1] ?? "Startup Success Episode #{$i}";
            
            $podcast = $this->createSamplePodcast(
                $i, 
                $title, 
                $category,
                $i <= 6,
                $i >= 2 && $i <= 9
            );
            
            $allPodcasts[$podcast['slug']] = $podcast;
        }

        return $allPodcasts[$slug] ?? null;
    }

    private function getCategoryColor($category)
    {
        $colors = [
            'Startup Stories' => 'bg-gradient-to-r from-purple-600 to-pink-500',
            'Funding' => 'bg-gradient-to-r from-green-500 to-emerald-500',
            'Marketing' => 'bg-gradient-to-r from-pink-500 to-rose-500',
            'Tech' => 'bg-gradient-to-r from-blue-500 to-cyan-500',
            'Leadership' => 'bg-gradient-to-r from-orange-500 to-amber-500'
        ];

        return $colors[$category] ?? 'bg-gradient-to-r from-gray-600 to-gray-800';
    }

    private function getGuestTitle($id)
    {
        $titles = [
            'CEO & Founder',
            'Venture Capitalist',
            'CTO',
            'Marketing Director',
            'Product Lead',
            'Growth Hacker',
            'Angel Investor',
            'Serial Entrepreneur',
            'Industry Expert',
            'Business Coach'
        ];
        
        return $titles[$id % count($titles)];
    }

    private function getSampleAudioUrl($id)
    {
        $audioFiles = [
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-5.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-6.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-7.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-8.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-9.mp3',
            'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-10.mp3'
        ];

        return $audioFiles[$id % count($audioFiles)];
    }

    private function getSampleImageUrl($id)
    {
        $images = [
            'https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1551836026-d5c2c0b4d3e5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1551836027-8a075b51447e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1556761175-4ac5e51e9e39?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80',
            'https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'
        ];

        return $images[$id % count($images)];
    }
}
