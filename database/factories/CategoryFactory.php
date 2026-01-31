<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->word();
        return [
            'name' => ucfirst($name),
            'slug' => \Str::slug($name),
            'description' => $this->faker->paragraph(),
            'icon' => $this->faker->randomElement(['💻', '💼', '📈', '💰', '💡', '🚀', '🎯', '🌟']),
            'order' => $this->faker->numberBetween(1, 100),
            'is_active' => true,
        ];
    }
}
