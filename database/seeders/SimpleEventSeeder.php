<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventSpeaker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class SimpleEventSeeder extends Seeder
{
    public function run(): void
    {
        // Створимо кілька тестових подій вручну
        $events = [
            [
                'title' => 'Startup Funding Masterclass 2024',
                'slug' => 'startup-funding-masterclass-2024',
                'description' => 'Learn how to raise capital for your startup from experienced investors. This workshop will cover everything from creating your pitch deck to negotiating with VCs.',
                'short_description' => 'Master the art of fundraising for your startup',
                'type' => 'online',
                'meeting_link' => 'https://meet.google.com/abc-defg-hij',
                'start_date' => Carbon::now()->addDays(7),
                'end_date' => Carbon::now()->addDays(7)->addHours(3),
                'timezone' => 'UTC',
                'cover_image' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87',
                'status' => 'upcoming',
                'capacity' => 100,
                'price' => 0,
                'currency' => 'USD',
                'organizer_name' => 'StartupHub Events',
                'organizer_email' => 'events@startuphub.com',
                'agenda' => json_encode([
                    ['time' => '10:00 AM', 'title' => 'Welcome & Introduction', 'speaker' => 'John Smith'],
                    ['time' => '10:30 AM', 'title' => 'VC Funding Strategies', 'speaker' => 'Sarah Johnson'],
                    ['time' => '11:30 AM', 'title' => 'Pitch Deck Workshop', 'speaker' => 'Mike Chen'],
                    ['time' => '12:30 PM', 'title' => 'Q&A Session', 'speaker' => 'All Speakers'],
                ]),
                'featured' => true,
                'views_count' => 150,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Founder Networking Mixer',
                'slug' => 'founder-networking-mixer',
                'description' => 'Connect with fellow entrepreneurs, investors, and industry experts in an informal setting. Perfect for expanding your network and finding potential collaborators.',
                'short_description' => 'Network with startup founders and investors',
                'type' => 'in_person',
                'location' => '123 Startup Street, San Francisco, CA 94107',
                'start_date' => Carbon::now()->addDays(14),
                'end_date' => Carbon::now()->addDays(14)->addHours(4),
                'timezone' => 'America/Los_Angeles',
                'cover_image' => 'https://images.unsplash.com/photo-1492684223066-e9e4aab4d25e',
                'status' => 'upcoming',
                'capacity' => 50,
                'price' => 49,
                'currency' => 'USD',
                'organizer_name' => 'StartupHub Community',
                'organizer_email' => 'community@startuphub.com',
                'agenda' => json_encode([
                    ['time' => '6:00 PM', 'title' => 'Registration & Welcome Drinks', 'speaker' => null],
                    ['time' => '6:30 PM', 'title' => 'Opening Remarks', 'speaker' => 'Event Host'],
                    ['time' => '7:00 PM', 'title' => 'Speed Networking', 'speaker' => null],
                    ['time' => '8:00 PM', 'title' => 'Open Networking', 'speaker' => null],
                ]),
                'featured' => true,
                'views_count' => 230,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Product-Market Fit Workshop',
                'slug' => 'product-market-fit-workshop-2024',
                'description' => 'Learn how to find and validate product-market fit for your startup. This hands-on workshop will give you practical tools and frameworks.',
                'short_description' => 'Master product-market fit validation',
                'type' => 'hybrid',
                'location' => '456 Innovation Ave, New York, NY 10001',
                'meeting_link' => 'https://zoom.us/j/123456789',
                'start_date' => Carbon::now()->addDays(21),
                'end_date' => Carbon::now()->addDays(21)->addHours(5),
                'timezone' => 'America/New_York',
                'cover_image' => 'https://images.unsplash.com/photo-1511578314322-379afb476865',
                'status' => 'upcoming',
                'capacity' => 200,
                'price' => 99,
                'currency' => 'USD',
                'organizer_name' => 'StartupHub Academy',
                'organizer_email' => 'academy@startuphub.com',
                'agenda' => json_encode([
                    ['time' => '9:00 AM', 'title' => 'Registration & Breakfast', 'speaker' => null],
                    ['time' => '9:30 AM', 'title' => 'Introduction to PMF', 'speaker' => 'Alex Rodriguez'],
                    ['time' => '11:00 AM', 'title' => 'Validation Techniques', 'speaker' => 'Lisa Thompson'],
                    ['time' => '1:00 PM', 'title' => 'Case Studies', 'speaker' => 'David Park'],
                ]),
                'featured' => false,
                'views_count' => 85,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($events as $eventData) {
            $event = Event::create($eventData);
            
            // Додамо спікерів для кожної події
            $speakers = [
                [
                    'name' => 'John Smith',
                    'title' => 'VC Partner',
                    'company' => 'Sequoia Capital',
                    'bio' => 'John has invested in over 50 startups and specializes in early-stage tech companies.',
                    'order_column' => 1,
                ],
                [
                    'name' => 'Sarah Johnson',
                    'title' => 'Startup Advisor',
                    'company' => 'TechStars',
                    'bio' => 'Sarah has helped hundreds of founders raise funding and scale their businesses.',
                    'order_column' => 2,
                ],
                [
                    'name' => 'Mike Chen',
                    'company' => 'Airbnb',
                    'bio' => 'Mike led Airbnb\'s Series A round and has extensive experience in pitch deck creation.',
                    'order_column' => 3,
                ],
            ];
            
            foreach ($speakers as $speakerData) {
                EventSpeaker::create(array_merge($speakerData, ['event_id' => $event->id]));
            }
        }
        
        $this->command->info('Created 3 test events with speakers!');
    }
}
