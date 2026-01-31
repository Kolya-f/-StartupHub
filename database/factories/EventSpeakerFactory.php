<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\EventSpeaker;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventSpeakerFactory extends Factory
{
    protected $model = EventSpeaker::class;

    public function definition(): array
    {
        $titles = [
            'CEO & Founder',
            'VC Partner',
            'Product Lead',
            'Growth Expert',
            'Marketing Director',
            'Startup Advisor',
            'Tech Evangelist',
            'Serial Entrepreneur',
        ];
        
        $companies = [
            'TechCrunch',
            'Y Combinator',
            'Sequoia Capital',
            'Andreessen Horowitz',
            'Google',
            'Stripe',
            'Airbnb',
            'Tesla',
            'SpaceX',
            'Microsoft',
        ];
        
        return [
            'event_id' => Event::factory(),
            'name' => $this->faker->name(),
            'title' => $this->faker->randomElement($titles),
            'company' => $this->faker->randomElement($companies),
            'bio' => $this->faker->paragraphs(2, true),
            'photo' => $this->faker->imageUrl(400, 400, 'people'),
            'linkedin' => 'https://linkedin.com/in/' . $this->faker->userName(),
            'twitter' => 'https://twitter.com/' . $this->faker->userName(),
            'order' => $this->faker->numberBetween(0, 10),
        ];
    }
}
