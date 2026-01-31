<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(),
            'slug' => $this->faker->slug(),
            'excerpt' => $this->faker->paragraph(),
            'content' => $this->faker->paragraphs(10, true),
            'views' => $this->faker->numberBetween(0, 10000),
            'likes' => $this->faker->numberBetween(0, 500),
            'shares' => $this->faker->numberBetween(0, 100),
            'is_published' => true,
            'is_featured' => $this->faker->boolean(10),
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
