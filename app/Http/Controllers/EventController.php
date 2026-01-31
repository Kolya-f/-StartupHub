<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        // Categories data
        $categories = [
            ['name' => 'All', 'active' => true, 'count' => 24],
            ['name' => 'Workshops', 'active' => false, 'count' => 8],
            ['name' => 'Networking', 'active' => false, 'count' => 6],
            ['name' => 'Conferences', 'active' => false, 'count' => 5],
            ['name' => 'Masterclasses', 'active' => false, 'count' => 3],
            ['name' => 'Pitch Events', 'active' => false, 'count' => 2],
            ['name' => 'Free', 'active' => false, 'count' => 4]
        ];

        // Featured events
        $featuredEvents = [
            [
                'title' => 'Startup Funding Summit 2024',
                'slug' => 'startup-funding-summit',
                'category' => 'Conferences',
                'category_color' => 'bg-gradient-to-r from-purple-600 to-pink-500',
                'description' => 'Join 500+ founders and investors for the biggest funding event of the year.',
                'excerpt' => 'Learn from top VCs and successful founders about raising capital in 2024.',
                'date' => 'Mar 15, 2024',
                'time' => '9:00 AM - 6:00 PM PST',
                'location' => 'San Francisco, CA & Online',
                'price' => '$299',
                'is_free' => false,
                'registered' => 342,
                'capacity' => 500,
                'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80',
                'speakers' => [
                    ['name' => 'Sarah Chen', 'title' => 'Partner at Neo VC', 'avatar' => 'S'],
                    ['name' => 'Michael Torres', 'title' => 'Founder of TechScale', 'avatar' => 'M']
                ]
            ]
        ];

        // Upcoming events
        $upcomingEvents = [
            [
                'title' => 'AI for Startups Workshop',
                'slug' => 'ai-for-startups',
                'category' => 'Workshops',
                'category_color' => 'bg-gradient-to-r from-blue-500 to-cyan-500',
                'description' => 'Hands-on workshop on implementing AI in your startup.',
                'excerpt' => 'Learn practical AI applications for your business.',
                'date' => 'Feb 20, 2024',
                'time' => '2:00 PM - 5:00 PM PST',
                'location' => 'Online',
                'price' => 'Free',
                'is_free' => true,
                'registered' => 128,
                'capacity' => 200,
                'image' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ],
            [
                'title' => 'Founder Networking Mixer',
                'slug' => 'founder-networking',
                'category' => 'Networking',
                'category_color' => 'bg-gradient-to-r from-green-500 to-emerald-500',
                'description' => 'Connect with fellow founders and investors in a casual setting.',
                'excerpt' => 'Network with industry professionals.',
                'date' => 'Feb 25, 2024',
                'time' => '6:00 PM - 9:00 PM PST',
                'location' => 'New York, NY',
                'price' => '$49',
                'is_free' => false,
                'registered' => 67,
                'capacity' => 100,
                'image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ],
            [
                'title' => 'Growth Marketing Masterclass',
                'slug' => 'growth-marketing',
                'category' => 'Masterclasses',
                'category_color' => 'bg-gradient-to-r from-orange-500 to-amber-500',
                'description' => 'Advanced marketing strategies for scaling startups.',
                'excerpt' => 'Master growth hacking techniques.',
                'date' => 'Mar 5, 2024',
                'time' => '10:00 AM - 1:00 PM PST',
                'location' => 'Online',
                'price' => '$199',
                'is_free' => false,
                'registered' => 89,
                'capacity' => 150,
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ]
        ];

        // Recent events
        $recentEvents = [
            [
                'title' => 'Seed Pitch Competition',
                'slug' => 'seed-pitch-competition',
                'category' => 'Pitch Events',
                'category_color' => 'bg-gradient-to-r from-red-500 to-pink-500',
                'description' => 'Pitch your startup for a chance to win $50K in funding.',
                'excerpt' => 'Compete for seed funding.',
                'date' => 'Jan 30, 2024',
                'time' => '3:00 PM - 7:00 PM PST',
                'location' => 'Austin, TX',
                'price' => 'Free',
                'is_free' => true,
                'registered' => 45,
                'capacity' => 60,
                'image' => 'https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ],
            [
                'title' => 'Remote Team Management',
                'slug' => 'remote-team-management',
                'category' => 'Workshops',
                'category_color' => 'bg-gradient-to-r from-indigo-500 to-purple-500',
                'description' => 'Best practices for managing distributed teams.',
                'excerpt' => 'Learn remote management skills.',
                'date' => 'Jan 22, 2024',
                'time' => '11:00 AM - 2:00 PM PST',
                'location' => 'Online',
                'price' => '$99',
                'is_free' => false,
                'registered' => 112,
                'capacity' => 200,
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80'
            ]
        ];

        return view('events.index', compact('categories', 'featuredEvents', 'upcomingEvents', 'recentEvents'));
    }

    public function show($slug)
    {
        // Sample event data
        $event = [
            'title' => 'Startup Funding Summit 2024',
            'slug' => $slug,
            'category' => 'Conferences',
            'category_color' => 'bg-gradient-to-r from-purple-600 to-pink-500',
            'description' => 'Join 500+ founders and investors for the biggest funding event of the year. Learn from top VCs and successful founders about raising capital in 2024.',
            'full_description' => '<p>This premier event brings together the most innovative founders and forward-thinking investors. Over the course of the day, you will:</p>
            <ul class="mt-4 space-y-2">
                <li>• Hear from 20+ successful founders who raised $100M+</li>
                <li>• Participate in live pitch feedback sessions with VCs</li>
                <li>• Network with 500+ attendees including 100+ investors</li>
                <li>• Access exclusive workshops on term sheets and negotiations</li>
            </ul>',
            'date' => 'Mar 15, 2024',
            'time' => '9:00 AM - 6:00 PM PST',
            'location' => 'San Francisco, CA & Online',
            'price' => '$299',
            'is_free' => false,
            'registered' => 342,
            'capacity' => 500,
            'image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80',
            'speakers' => [
                [
                    'name' => 'Sarah Chen',
                    'title' => 'Partner at Neo VC',
                    'avatar' => 'S',
                    'bio' => 'Sarah has invested in over 50 startups with 10+ unicorns in her portfolio.'
                ],
                [
                    'name' => 'Michael Torres',
                    'title' => 'Founder of TechScale',
                    'avatar' => 'M',
                    'bio' => 'Michael built TechScale from 0 to $100M ARR in 5 years.'
                ]
            ],
            'agenda' => [
                ['time' => '9:00 AM', 'title' => 'Registration & Networking'],
                ['time' => '10:00 AM', 'title' => 'Keynote: The Future of Startup Funding'],
                ['time' => '11:30 AM', 'title' => 'VC Panel: What Investors Look For'],
                ['time' => '1:00 PM', 'title' => 'Lunch & Networking'],
                ['time' => '2:30 PM', 'title' => 'Workshop: Perfecting Your Pitch Deck'],
                ['time' => '4:00 PM', 'title' => 'Founder Stories: From Seed to Series C'],
                ['time' => '5:30 PM', 'title' => 'Closing Remarks & Cocktail Hour']
            ],
            'tags' => ['funding', 'investors', 'networking', 'pitching']
        ];

        return view('events.show', compact('event'));
    }

    public function category($category)
    {
        return view('events.category', ['category' => $category]);
    }
}
