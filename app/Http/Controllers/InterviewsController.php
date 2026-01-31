<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InterviewsController extends Controller
{
    public function index()
    {
        $interviews = [
            [
                'id' => 1,
                'slug' => 'mark-zuckerberg-building-facebook',
                'name' => 'Mark Zuckerberg',
                'title' => 'Building Facebook from Harvard Dorm',
                'description' => 'In this rare interview, Mark Zuckerberg shares insights about building Facebook from a college project to a global social network. He discusses key decisions, challenges, and lessons learned along the way.',
                'full_description' => 'An exclusive interview with Mark Zuckerberg about Facebook\'s early days and scaling to billions of users.',
                'category' => 'Tech Founders',
                'category_slug' => 'tech-founders',
                'duration' => '72:15',
                'views' => '1.2M',
                'likes' => '89,234',
                'comments' => '1,245',
                'initials' => 'MZ',
                'position' => 'CEO & Founder, Meta',
                'company' => 'Meta (formerly Facebook)',
                'interviewer_name' => 'Sarah Johnson',
                'interviewer_initials' => 'SJ',
                'interviewer_position' => 'Tech Journalist',
                'date' => '2024-01-25',
                'video_id' => 'zVZZc0YwLBg', // Updated YouTube ID
                'video_url' => 'https://youtu.be/zVZZc0YwLBg',
                'image' => 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'featured' => true,
                'trending_rank' => 1,
                'type' => 'video',
                'tags' => ['Social Media', 'Scaling', 'Startup Journey']
            ],
            [
                'id' => 2,
                'slug' => 'elon-musk-spacex-tesla-future',
                'name' => 'Elon Musk',
                'title' => 'SpaceX, Tesla & The Future of Technology',
                'description' => 'In this wide-ranging interview, Elon Musk shares his thoughts on Mars colonization, sustainable energy, neural interfaces, and the future of humanity. He reveals behind-the-scenes stories from building Tesla and SpaceX.',
                'full_description' => 'Elon Musk discusses his vision for space exploration, electric vehicles, and artificial intelligence.',
                'category' => 'Visionaries',
                'category_slug' => 'visionaries',
                'duration' => '68:42',
                'views' => '2.1M',
                'likes' => '156,789',
                'comments' => '2,345',
                'initials' => 'EM',
                'position' => 'CEO, SpaceX & Tesla',
                'company' => 'SpaceX, Tesla, Neuralink',
                'interviewer_name' => 'Michael Chen',
                'interviewer_initials' => 'MC',
                'interviewer_position' => 'Innovation Editor',
                'date' => '2024-01-22',
                'video_id' => '5QumDLD7XF0', // Updated YouTube ID
                'video_url' => 'https://youtu.be/5QumDLD7XF0',
                'image' => 'https://images.unsplash.com/photo-1446776653964-20c1d3a81b06?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'featured' => true,
                'trending_rank' => 2,
                'type' => 'video',
                'tags' => ['Space Exploration', 'Electric Vehicles', 'AI']
            ],
            [
                'id' => 3,
                'slug' => 'sara-blakely-spanx-success',
                'name' => 'Sara Blakely',
                'title' => 'From $5,000 to $1B with Spanx',
                'description' => 'How Sara Blakely built Spanx into a billion-dollar company with no fashion experience.',
                'full_description' => 'Sara Blakely shares her journey from selling fax machines door-to-door to becoming the youngest self-made female billionaire.',
                'category' => 'Female Founders',
                'category_slug' => 'female-founders',
                'duration' => '54:28',
                'views' => '890k',
                'likes' => '67,890',
                'comments' => '987',
                'initials' => 'SB',
                'position' => 'Founder, Spanx',
                'company' => 'Spanx',
                'interviewer_name' => 'Emma Wilson',
                'interviewer_initials' => 'EW',
                'interviewer_position' => 'Business Reporter',
                'date' => '2024-01-20',
                'video_id' => 'VUjBk9IUFjA', // Updated YouTube ID
                'video_url' => 'https://youtu.be/VUjBk9IUFjA',
                'image' => 'https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'featured' => false,
                'trending_rank' => 3,
                'type' => 'video',
                'tags' => ['Fashion', 'Bootstrap', 'Women in Business']
            ],
            [
                'id' => 4,
                'slug' => 'brian-chesky-airbnb-covid-comeback',
                'name' => 'Brian Chesky',
                'title' => 'How Airbnb Survived COVID & Pivoted to Success',
                'description' => 'Brian Chesky shares the emotional journey of laying off 25% of Airbnb\'s workforce, raising emergency funding, and completely reinventing the company\'s strategy during the pandemic.',
                'full_description' => 'The story of how Airbnb nearly collapsed during COVID and made one of the greatest comebacks in tech history.',
                'category' => 'Comeback Stories',
                'category_slug' => 'comeback-stories',
                'duration' => '61:15',
                'views' => '1.5M',
                'likes' => '112,345',
                'comments' => '1,876',
                'initials' => 'BC',
                'position' => 'CEO & Co-founder, Airbnb',
                'company' => 'Airbnb',
                'interviewer_name' => 'Alex Rodriguez',
                'interviewer_initials' => 'AR',
                'interviewer_position' => 'Startup Analyst',
                'date' => '2024-01-18',
                'video_id' => 'zVZZc0YwLBg', // Same as Mark Zuckerberg
                'video_url' => 'https://youtu.be/zVZZc0YwLBg',
                'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'featured' => true,
                'trending_rank' => 4,
                'type' => 'video',
                'tags' => ['Pivot', 'Crisis Management', 'Travel Tech']
            ],
            [
                'id' => 5,
                'slug' => 'whitney-wolfe-herd-bumble-empowerment',
                'name' => 'Whitney Wolfe Herd',
                'title' => 'Building Bumble & Empowering Women',
                'description' => 'From co-founding Tinder to creating Bumble, the dating app where women make the first move.',
                'full_description' => 'Whitney Wolfe Herd discusses building Bumble into a publicly traded company and championing women in tech.',
                'category' => 'Social Impact',
                'category_slug' => 'social-impact',
                'duration' => '49:33',
                'views' => '760k',
                'likes' => '55,678',
                'comments' => '876',
                'initials' => 'WW',
                'position' => 'Founder & CEO, Bumble',
                'company' => 'Bumble',
                'interviewer_name' => 'Lisa Thompson',
                'interviewer_initials' => 'LT',
                'interviewer_position' => 'Social Impact Editor',
                'date' => '2024-01-15',
                'video_id' => '5QumDLD7XF0', // Same as Elon Musk
                'video_url' => 'https://youtu.be/5QumDLD7XF0',
                'image' => 'https://images.unsplash.com/photo-1551836026-d5c2c0b4d4b9?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'featured' => false,
                'trending_rank' => null,
                'type' => 'video',
                'tags' => ['Dating Apps', 'Women Empowerment', 'Social Impact']
            ],
            [
                'id' => 6,
                'slug' => 'jack-ma-alibaba-journey',
                'name' => 'Jack Ma',
                'title' => 'From English Teacher to E-commerce King',
                'description' => 'The incredible story of how Jack Ma built Alibaba despite being rejected from 30 jobs.',
                'full_description' => 'Jack Ma shares how he built Alibaba into one of the world\'s largest e-commerce companies.',
                'category' => 'Global Entrepreneurs',
                'category_slug' => 'global-entrepreneurs',
                'duration' => '77:18',
                'views' => '3.2M',
                'likes' => '234,567',
                'comments' => '3,456',
                'initials' => 'JM',
                'position' => 'Co-founder, Alibaba',
                'company' => 'Alibaba Group',
                'interviewer_name' => 'David Park',
                'interviewer_initials' => 'DP',
                'interviewer_position' => 'Asia Tech Correspondent',
                'date' => '2024-01-12',
                'video_id' => 'VUjBk9IUFjA', // Same as Sara Blakely
                'video_url' => 'https://youtu.be/VUjBk9IUFjA',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'featured' => false,
                'trending_rank' => null,
                'type' => 'video',
                'tags' => ['E-commerce', 'China', 'Global Expansion']
            ]
        ];

        // Get featured interviews
        $featuredInterviews = array_filter($interviews, fn($interview) => $interview['featured']);
        
        // Get trending interviews (top 4 by trending_rank)
        $trendingInterviews = array_filter($interviews, fn($interview) => $interview['trending_rank'] !== null);
        usort($trendingInterviews, fn($a, $b) => $a['trending_rank'] <=> $b['trending_rank']);
        
        // Get all interviews for listing
        $allInterviews = $interviews;

        // Categories data
        $categories = [
            ['name' => 'All Interviews', 'count' => count($interviews), 'slug' => 'all'],
            ['name' => 'Tech Founders', 'count' => 1, 'slug' => 'tech-founders'],
            ['name' => 'Visionaries', 'count' => 1, 'slug' => 'visionaries'],
            ['name' => 'Female Founders', 'count' => 2, 'slug' => 'female-founders'],
            ['name' => 'Comeback Stories', 'count' => 1, 'slug' => 'comeback-stories'],
            ['name' => 'Social Impact', 'count' => 1, 'slug' => 'social-impact'],
            ['name' => 'Global Entrepreneurs', 'count' => 1, 'slug' => 'global-entrepreneurs'],
        ];

        // Interview formats
        $formats = [
            ['name' => 'Video Interviews', 'count' => '45+', 'icon' => 'fa-video', 'description' => 'Full-length video conversations with founders'],
            ['name' => 'Audio Only', 'count' => '30+', 'icon' => 'fa-headphones', 'description' => 'Listen to interviews on the go'],
            ['name' => 'Transcripts', 'count' => '60+', 'icon' => 'fa-file-alt', 'description' => 'Read full interview transcripts'],
        ];

        return view('founder-interviews.index', compact(
            'interviews',
            'featuredInterviews',
            'trendingInterviews',
            'allInterviews',
            'categories',
            'formats'
        ));
    }

    public function show($slug)
    {
        $allInterviews = $this->index()->getData()['interviews'];
        $interview = collect($allInterviews)->firstWhere('slug', $slug);

        if (!$interview) {
            abort(404);
        }

        // Related interviews (same category, excluding current)
        $relatedInterviews = collect($allInterviews)
            ->filter(fn($i) => $i['category'] === $interview['category'] && $i['id'] !== $interview['id'])
            ->take(3)
            ->values()
            ->toArray();

        return view('founder-interviews.show', compact('interview', 'relatedInterviews'));
    }

    public function category($category)
    {
        // Get all interviews from index method
        $allInterviews = $this->index()->getData()['interviews'];
        $categories = $this->index()->getData()['categories'];
        
        // Filter interviews by category slug
        $categoryInterviews = collect($allInterviews)
            ->filter(fn($interview) => $interview['category_slug'] === $category)
            ->values()
            ->toArray();

        // Find category info
        $currentCategory = collect($categories)->firstWhere('slug', $category);

        return view('founder-interviews.category', [
            'interviews' => $categoryInterviews,
            'currentCategory' => $currentCategory,
            'categories' => $categories
        ]);
    }
}
