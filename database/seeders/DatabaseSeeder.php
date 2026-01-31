<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Article;
use App\Models\Startup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
        $this->call(SimpleEventSeeder::class);
        $this->call(EventSeeder::class);
    {
        // Создаем администратора
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@startups.com',
            'password' => bcrypt('password'),
            'bio' => 'Founder of Startups Platform. Passionate about helping entrepreneurs succeed.',
            'location' => 'San Francisco, CA',
            'website' => 'https://startupsplatform.com',
        ]);

        // Создаем обычного пользователя
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@startups.com',
            'password' => bcrypt('password'),
            'bio' => 'Entrepreneur and startup enthusiast. Building the future one idea at a time.',
            'location' => 'New York, NY',
        ]);

        // Создаем категории
        $categories = [
            ['name' => 'Technology', 'slug' => 'technology', 'icon' => '💻', 'description' => 'Tech startups and innovation'],
            ['name' => 'Business', 'slug' => 'business', 'icon' => '💼', 'description' => 'Business strategy and operations'],
            ['name' => 'Marketing', 'slug' => 'marketing', 'icon' => '📈', 'description' => 'Marketing and growth hacking'],
            ['name' => 'Funding', 'slug' => 'funding', 'icon' => '💰', 'description' => 'Investment and fundraising'],
            ['name' => 'Startup Tips', 'slug' => 'startup-tips', 'icon' => '💡', 'description' => 'Advice for entrepreneurs'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Создаем статьи
        $articles = [
            [
                'title' => 'How to Validate Your Startup Idea',
                'excerpt' => 'Learn the essential steps to validate your business idea before investing time and money.',
                'content' => '# How to Validate Your Startup Idea

Validating your startup idea is crucial to avoid building something nobody wants. Here are the key steps:

## 1. Define Your Target Audience
Identify who your customers are and understand their pain points.

## 2. Create a Problem-Solution Fit
Make sure your product actually solves a real problem for your target audience.

## 3. Build a Minimum Viable Product (MVP)
Create the simplest version of your product that delivers value.

## 4. Get Early Feedback
Share your MVP with potential customers and gather feedback.

## 5. Iterate Based on Feedback
Use the feedback to improve your product and validate assumptions.

Remember: Validation is an ongoing process, not a one-time event.',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'The Ultimate Guide to Startup Funding',
                'excerpt' => 'Explore different funding options for your startup, from bootstrapping to venture capital.',
                'content' => '# The Ultimate Guide to Startup Funding

## Bootstrapping
Using personal savings or revenue from the business to fund growth.

## Angel Investors
Wealthy individuals who provide capital in exchange for equity.

## Venture Capital
Professional firms that invest in high-growth startups.

## Crowdfunding
Raising small amounts of money from a large number of people.

## Grants and Competitions
Non-dilutive funding from governments or organizations.

Choose the right funding strategy based on your growth stage and goals.',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Building a Strong Company Culture',
                'excerpt' => 'Tips for creating a positive and productive work environment from day one.',
                'content' => '# Building a Strong Company Culture

## 1. Define Your Core Values
What principles guide your company\'s decisions and behavior?

## 2. Lead by Example
Founders and leaders must embody the culture they want to create.

## 3. Hire for Cultural Fit
Skills can be taught, but cultural alignment is harder to change.

## 4. Communicate Transparently
Keep everyone informed and encourage open dialogue.

## 5. Recognize and Reward
Acknowledge employees who exemplify your culture.

A strong culture attracts top talent and drives long-term success.',
                'user_id' => $user->id,
            ],
        ];

        foreach ($articles as $articleData) {
            $article = Article::create(array_merge($articleData, [
                'slug' => Str::slug($articleData['title']),
                'published_at' => now(),
                'likes_count' => rand(5, 50),
                'views' => rand(100, 1000),
            ]));
            
            // Привязываем случайные категории
            $article->categories()->attach(
                Category::inRandomOrder()->limit(2)->pluck('id')
            );
        }

        // Создаем стартапы
        $startups = [
            [
                'name' => 'EcoTech Solutions',
                'tagline' => 'Sustainable technology for a greener future',
                'description' => 'Developing innovative solutions for environmental challenges, including renewable energy systems, waste reduction technologies, and sustainable agriculture tools.',
                'user_id' => $admin->id,
                'stage' => 'growth',
                'industry' => 'Clean Technology',
                'location' => 'San Francisco, CA',
                'team_size' => 15,
                'funding_amount' => 2500000,
                'funding_round' => 'Series A',
                'is_verified' => true,
                'is_featured' => true,
            ],
            [
                'name' => 'HealthAI',
                'tagline' => 'AI-powered healthcare diagnostics',
                'description' => 'Revolutionizing medical diagnostics with artificial intelligence, providing faster and more accurate analysis of medical images and patient data.',
                'user_id' => $user->id,
                'stage' => 'mvp',
                'industry' => 'Healthcare Technology',
                'location' => 'New York, NY',
                'team_size' => 8,
                'funding_amount' => 500000,
                'funding_round' => 'Seed',
                'is_verified' => true,
            ],
            [
                'name' => 'EdTech Pro',
                'tagline' => 'Personalized learning platforms',
                'description' => 'Creating adaptive learning experiences for students worldwide using AI to customize educational content based on individual learning styles and progress.',
                'user_id' => $user->id,
                'stage' => 'idea',
                'industry' => 'Education Technology',
                'location' => 'Austin, TX',
                'team_size' => 5,
                'funding_amount' => 100000,
                'funding_round' => 'Pre-seed',
            ],
        ];

        foreach ($startups as $startupData) {
            Startup::create(array_merge($startupData, [
                'slug' => Str::slug($startupData['name']),
            ]));
        }

        echo "Database seeded successfully!\n";
        echo "Admin: admin@startups.com / password\n";
        echo "User: user@startups.com / password\n";
    }
}
