<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventSpeaker;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // Створюємо 20 подій
        $events = Event::factory()->count(20)->create();
        
        // Для кожної події додаємо 2-5 спікерів
        foreach ($events as $event) {
            $speakerCount = rand(2, 5);
            EventSpeaker::factory()->count($speakerCount)->create([
                'event_id' => $event->id,
            ]);
            
            // Додаємо випадкову кількість реєстрацій
            $users = User::inRandomOrder()->take(rand(5, 50))->get();
            foreach ($users as $user) {
                DB::table('event_registrations')->insert([
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'company' => $this->faker()->company(),
                    'job_title' => $this->faker()->jobTitle(),
                    'questions' => rand(0, 1) ? $this->faker()->sentence() : null,
                    'status' => $this->faker()->randomElement(['pending', 'confirmed', 'confirmed', 'attended']),
                    'ticket_number' => 'TICKET-' . strtoupper(bin2hex(random_bytes(4))) . '-' . date('Ymd'),
                    'confirmed_at' => now()->subDays(rand(0, 30)),
                    'attended_at' => $event->start_date < now() ? now()->subDays(rand(0, 10)) : null,
                    'created_at' => now()->subDays(rand(0, 60)),
                    'updated_at' => now(),
                ]);
            }
            
            // Оновлюємо кількість переглядів
            $event->update([
                'views_count' => rand(50, 1000),
            ]);
        }
        
        // Створюємо декілька особливих подій
        $specialEvents = [
            [
                'title' => 'Global Startup Summit 2024',
                'type' => 'hybrid',
                'featured' => true,
                'capacity' => 1000,
                'price' => 299,
            ],
            [
                'title' => 'Free VC Pitch Workshop',
                'type' => 'online',
                'featured' => true,
                'capacity' => 500,
                'price' => 0,
            ],
            [
                'title' => 'Silicon Valley Networking Mixer',
                'type' => 'in_person',
                'featured' => true,
                'capacity' => 200,
                'price' => 149,
            ],
        ];
        
        foreach ($specialEvents as $specialEvent) {
            $event = Event::factory()->create(array_merge($specialEvent, [
                'slug' => \Illuminate\Support\Str::slug($specialEvent['title']),
            ]));
            
            // Додаємо спікерів для особливих подій
            EventSpeaker::factory()->count(3)->create([
                'event_id' => $event->id,
            ]);
        }
    }
    
    private function faker()
    {
        return \Faker\Factory::create();
    }
}
