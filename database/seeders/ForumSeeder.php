<?php

namespace Database\Seeders;

use App\Models\Channel;
use App\Models\Discussion;
use App\Models\Reply;
use App\Models\User;
use Illuminate\Database\Seeder;

class ForumSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем каналы
        $channels = [
            ['name' => 'General Discussion', 'slug' => 'general', 'description' => 'Talk about anything startup-related', 'order' => 1],
            ['name' => 'Funding & Investment', 'slug' => 'funding', 'description' => 'Discuss funding options, investors, and fundraising', 'order' => 2],
            ['name' => 'Marketing & Growth', 'slug' => 'marketing', 'description' => 'Share marketing strategies and growth hacks', 'order' => 3],
            ['name' => 'Product Development', 'slug' => 'product', 'description' => 'Discuss product design, development, and management', 'order' => 4],
            ['name' => 'Legal & Finance', 'slug' => 'legal', 'description' => 'Legal and financial advice for startups', 'order' => 5],
            ['name' => 'Startup Stories', 'slug' => 'stories', 'description' => 'Share your startup journey and experiences', 'order' => 6],
        ];

        foreach ($channels as $channel) {
            Channel::create($channel);
        }

        // Получаем пользователей
        $admin = User::where('email', 'admin@startups.com')->first();
        $user = User::where('email', 'user@startups.com')->first();

        // Создаем обсуждения
        $discussions = [
            [
                'user_id' => $admin->id,
                'channel_id' => Channel::where('slug', 'general')->first()->id,
                'title' => 'Welcome to the Startup Forum!',
                'content' => 'Hello everyone! Welcome to our community forum. Feel free to introduce yourself and share what you\'re working on.',
                'is_pinned' => true,
            ],
            [
                'user_id' => $user->id,
                'channel_id' => Channel::where('slug', 'funding')->first()->id,
                'title' => 'Best practices for pitching to investors?',
                'content' => 'I\'m preparing to pitch my startup to investors next month. What are some best practices you\'ve found effective? What should I include in my pitch deck?',
            ],
            [
                'user_id' => $admin->id,
                'channel_id' => Channel::where('slug', 'marketing')->first()->id,
                'title' => 'Growth hacking strategies for early-stage startups',
                'content' => 'Let\'s share effective growth hacking strategies that work for startups with limited budgets. What low-cost marketing tactics have worked for you?',
            ],
            [
                'user_id' => $user->id,
                'channel_id' => Channel::where('slug', 'product')->first()->id,
                'title' => 'How do you prioritize features for MVP?',
                'content' => 'We have a long list of features we want to build, but need to focus on the MVP. How do you decide what features are essential for version 1.0?',
            ],
        ];

        foreach ($discussions as $discussionData) {
            $discussion = Discussion::create(array_merge($discussionData, [
                'slug' => \Illuminate\Support\Str::slug($discussionData['title']) . '-' . \Illuminate\Support\Str::random(6),
            ]));

            // Добавляем ответы к некоторым обсуждениям
            if ($discussion->title === 'Welcome to the Startup Forum!') {
                Reply::create([
                    'user_id' => $user->id,
                    'discussion_id' => $discussion->id,
                    'content' => 'Thanks for the welcome! I\'m working on an EdTech platform for personalized learning. Excited to be part of this community!',
                ]);

                Reply::create([
                    'user_id' => $admin->id,
                    'discussion_id' => $discussion->id,
                    'content' => 'Great to have you here! Feel free to ask any questions or share updates about your startup journey.',
                ]);

                $discussion->update([
                    'replies_count' => 2,
                    'last_reply_at' => now(),
                ]);
            }

            if ($discussion->title === 'Best practices for pitching to investors?') {
                Reply::create([
                    'user_id' => $admin->id,
                    'discussion_id' => $discussion->id,
                    'content' => 'Focus on three things: 1) The problem you\'re solving 2) Your solution and traction 3) The market opportunity. Keep it under 10 minutes.',
                    'is_best' => true,
                ]);

                $discussion->update([
                    'replies_count' => 1,
                    'last_reply_at' => now(),
                    'best_reply_id' => Reply::where('discussion_id', $discussion->id)->first()->id,
                ]);
            }
        }

        echo "Forum seeded successfully!\n";
    }
}
