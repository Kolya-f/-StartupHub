<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Models\ArticleSlide;
use Carbon\Carbon;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        // Створюємо категорії як на startups.com
        $categories = [
            ['name' => 'Funding', 'slug' => 'funding'],
            ['name' => 'Idea Validation', 'slug' => 'idea-validation'],
            ['name' => 'Pitch Deck', 'slug' => 'pitch-deck'],
            ['name' => 'Product/MVP', 'slug' => 'product-mvp'],
            ['name' => 'Featured', 'slug' => 'featured'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }

        // Отримуємо першого користувача як автора
        $user = User::first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
            ]);
        }

        // Створюємо 5 статей як на startups.com
        $articles = [
            [
                'title' => 'How Startups Actually Get Bought',
                'slug' => 'how-startups-actually-get-bought',
                'category_id' => Category::where('slug', 'featured')->first()->id,
                'is_featured' => true,
                'author_name' => 'Wil Schroter',
                'author_role' => 'Founder & CEO',
                'content' => $this->getArticleContent('How Startups Actually Get Bought'),
                'excerpt' => 'The real process behind startup acquisitions and what founders need to know.',
                'reading_time' => 8,
                'published_at' => Carbon::now()->subDays(5),
            ],
            [
                'title' => 'What if I\'m Building the Wrong Product?',
                'slug' => 'what-if-im-building-the-wrong-product',
                'category_id' => Category::where('slug', 'featured')->first()->id,
                'is_featured' => true,
                'author_name' => 'Ryan Rutan',
                'author_role' => 'Startup Advisor',
                'content' => $this->getArticleContent('What if I\'m Building the Wrong Product?'),
                'excerpt' => 'How to validate your product idea before spending months building it.',
                'reading_time' => 10,
                'published_at' => Carbon::now()->subDays(10),
            ],
            [
                'title' => 'Stop Listening to Investors',
                'slug' => 'stop-listening-to-investors',
                'category_id' => Category::where('slug', 'funding')->first()->id,
                'author_name' => 'Wil Schroter',
                'author_role' => 'Founder & CEO',
                'content' => $this->getArticleContent('Stop Listening to Investors'),
                'excerpt' => 'Why sometimes the best investment advice is to ignore investors.',
                'reading_time' => 7,
                'published_at' => Carbon::now()->subDays(15),
            ],
            [
                'title' => 'What Is an Entrepreneur? A 2023 Guide to Starting Your Own Business',
                'slug' => 'what-is-an-entrepreneur-2023-guide',
                'category_id' => Category::where('slug', 'idea-validation')->first()->id,
                'author_name' => 'Ryan Rutan',
                'author_role' => 'Startup Advisor',
                'content' => $this->getArticleContent('What Is an Entrepreneur?'),
                'excerpt' => 'A comprehensive guide to entrepreneurship in the modern business world.',
                'reading_time' => 12,
                'published_at' => Carbon::now()->subDays(20),
            ],
            [
                'title' => 'How Much Should I Budget For An MVP?',
                'slug' => 'how-much-should-i-budget-for-an-mvp',
                'category_id' => Category::where('slug', 'product-mvp')->first()->id,
                'author_name' => 'Wil Schroter',
                'author_role' => 'Founder & CEO',
                'content' => $this->getArticleContent('How Much Should I Budget For An MVP?'),
                'excerpt' => 'A realistic breakdown of MVP costs and how to budget effectively.',
                'reading_time' => 9,
                'published_at' => Carbon::now()->subDays(25),
            ],
        ];

        foreach ($articles as $articleData) {
            // Використовуємо `views` замість `views_count` для зворотної сумісності
            $article = Article::updateOrCreate(
                ['slug' => $articleData['slug']],
                array_merge($articleData, [
                    'user_id' => $user->id,
                    'status' => Article::STATUS_PUBLISHED,
                    'is_published' => true,
                    'views' => rand(100, 1000), // використовуємо існуючий стовпець views
                ])
            );

            // Додаємо слайди до кожної статті
            for ($i = 1; $i <= 3; $i++) {
                ArticleSlide::firstOrCreate(
                    [
                        'article_id' => $article->id,
                        'order' => $i,
                    ],
                    [
                        'image_path' => "articles/slides/slide{$i}.jpg",
                        'caption' => "Slide {$i}: Important point about " . $article->title,
                        'alt_text' => "Visual explanation for " . $article->title,
                    ]
                );
            }
        }
    }

    private function getArticleContent($title)
    {
        return <<<HTML
<h2>Introduction</h2>
<p>Building a startup is one of the most challenging yet rewarding endeavors an entrepreneur can undertake. In today's competitive landscape, understanding the fundamentals is more important than ever.</p>

<h2>Key Challenges</h2>
<p>Every founder faces unique challenges, from securing funding to finding product-market fit. The journey requires resilience, adaptability, and continuous learning.</p>

<h2>Practical Solutions</h2>
<p>Successful startups often share common strategies: validating ideas early, building strong teams, and staying focused on customer needs. Implementation is key.</p>

<h2>Conclusion</h2>
<p>The path to startup success is never linear, but with the right approach and mindset, founders can navigate the challenges and build thriving businesses.</p>

<div class="bg-blue-50 p-6 rounded-lg my-8">
    <h3 class="text-xl font-bold mb-3">Key Takeaway</h3>
    <p>The most successful founders are those who learn quickly, adapt constantly, and remain focused on solving real problems for their customers.</p>
</div>
HTML;
    }
}
