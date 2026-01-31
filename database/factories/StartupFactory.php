<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StartupFactory extends Factory
{
    public function definition(): array
    {
        $stages = ['idea', 'mvp', 'growth', 'scaling'];
        $industries = ['Technology', 'Healthcare', 'Education', 'Finance', 'E-commerce', 'SaaS', 'Green Energy', 'Biotech'];

        return [
            'user_id' => User::factory(),
            'name' => $this->faker->company(),
            'slug' => $this->faker->slug(),
            'tagline' => $this->faker->catchPhrase(),
            'description' => $this->faker->paragraphs(3, true),
            'website' => $this->faker->url(),
            'stage' => $this->faker->randomElement($stages),
            'industry' => $this->faker->randomElement($industries),
            'location' => $this->faker->city() . ', ' . $this->faker->countryCode(),
            'team_size' => $this->faker->numberBetween(1, 100),
            'funding_amount' => $this->faker->randomFloat(2, 0, 10000000),
            'funding_round' => $this->faker->randomElement(['Seed', 'Series A', 'Series B', 'Series C', 'Bootstrapped']),
            'is_featured' => $this->faker->boolean(20),
            'is_verified' => $this->faker->boolean(70),
        ];
    }
}
