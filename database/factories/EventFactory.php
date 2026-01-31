<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $types = ['online', 'in_person', 'hybrid'];
        $type = $this->faker->randomElement($types);
        
        $startDate = $this->faker->dateTimeBetween('now', '+3 months');
        $endDate = clone $startDate;
        $endDate->modify('+' . $this->faker->numberBetween(1, 8) . ' hours');
        
        $eventTitles = [
            'Startup Funding Masterclass',
            'Product-Market Fit Workshop',
            'Founder Networking Mixer',
            'Pitch Deck Perfect Bootcamp',
            'SaaS Growth Strategies Webinar',
            'AI Startup Trends 2024',
            'VC Office Hours: Get Funded',
            'Remote Team Building Summit',
            'Marketing for Early-Stage Startups',
            'Exit Strategy Planning Workshop'
        ];
        
        $title = $this->faker->randomElement($eventTitles);
        
        return [
            'title' => $title,
            'slug' => \Illuminate\Support\Str::slug($title),
            'description' => $this->faker->paragraphs(5, true),
            'short_description' => $this->faker->sentence(12),
            'type' => $type,
            'location' => $type === 'in_person' ? $this->faker->address() : null,
            'meeting_link' => $type === 'online' ? 'https://meet.google.com/' . $this->faker->lexify('???-????-???') : null,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'timezone' => $this->faker->randomElement(['UTC', 'America/New_York', 'Europe/London', 'Asia/Singapore']),
            'cover_image' => $this->faker->randomElement([
                'https://images.unsplash.com/photo-1540575467063-178a50c2df87',
                'https://images.unsplash.com/photo-1492684223066-e9e4aab4d25e',
                'https://images.unsplash.com/photo-1511578314322-379afb476865',
                'https://images.unsplash.com/photo-1505373877841-8d25f7d46678',
                'https://images.unsplash.com/photo-1559136555-9303baea8ebd'
            ]),
            'status' => 'upcoming',
            'capacity' => $this->faker->randomElement([null, 50, 100, 200, 500]),
            'price' => $this->faker->randomElement([0, 0, 0, 49, 99, 199]), // Mostly free
            'currency' => 'USD',
            'organizer_name' => $this->faker->company(),
            'organizer_email' => $this->faker->companyEmail(),
            'agenda' => $this->generateAgenda(),
            'featured' => $this->faker->boolean(30),
            'views_count' => $this->faker->numberBetween(0, 1000),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    private function generateAgenda(): array
    {
        return [
            ['time' => '9:00 AM', 'title' => 'Registration & Breakfast', 'speaker' => null],
            ['time' => '10:00 AM', 'title' => 'Welcome & Opening Remarks', 'speaker' => 'Event Host'],
            ['time' => '10:30 AM', 'title' => 'Keynote: Future of Startups', 'speaker' => 'John Doe'],
            ['time' => '11:30 AM', 'title' => 'Panel Discussion', 'speaker' => 'Multiple Speakers'],
            ['time' => '12:30 PM', 'title' => 'Lunch Break & Networking', 'speaker' => null],
            ['time' => '2:00 PM', 'title' => 'Workshop Session', 'speaker' => 'Jane Smith'],
            ['time' => '3:30 PM', 'title' => 'Pitch Session', 'speaker' => 'Startup Founders'],
            ['time' => '5:00 PM', 'title' => 'Closing Remarks', 'speaker' => 'Event Host'],
        ];
    }
}
