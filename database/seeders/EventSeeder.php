<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get the first user or create one
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'John Organizer',
                'email' => 'organizer@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);
        }

        // Create sample events
        $events = [
            [
                'title' => 'Tech Conference 2025',
                'description' => 'Join us for the biggest tech conference of the year! Learn about the latest trends in AI, machine learning, and web development from industry experts. Network with fellow developers and discover new opportunities.',
                'date' => Carbon::now()->addDays(30),
                'time' => Carbon::createFromTime(9, 0, 0),
                'location' => 'San Francisco Convention Center, CA',
                'capacity' => 500,
                'price' => 12500, // $125.00
            ],
            [
                'title' => 'Local Food Festival',
                'description' => 'Experience the best of local cuisine! Sample dishes from over 50 local restaurants, food trucks, and artisanal vendors. Live music, cooking demonstrations, and family-friendly activities.',
                'date' => Carbon::now()->addDays(15),
                'time' => Carbon::createFromTime(11, 0, 0),
                'location' => 'Central Park, New York',
                'capacity' => 1000,
                'price' => 2500, // $25.00
            ],
            [
                'title' => 'Free Yoga in the Park',
                'description' => 'Start your weekend right with a peaceful yoga session in the park. All levels welcome. Bring your own mat and water bottle. Join our community of wellness enthusiasts for this weekly gathering.',
                'date' => Carbon::now()->addDays(7),
                'time' => Carbon::createFromTime(8, 0, 0),
                'location' => 'Millennium Park, Chicago',
                'capacity' => 100,
                'price' => 0, // Free
            ],
            [
                'title' => 'Photography Workshop',
                'description' => 'Learn the fundamentals of digital photography with award-winning photographer Sarah Johnson. Covers composition, lighting, and post-processing techniques. Camera provided if needed.',
                'date' => Carbon::now()->addDays(21),
                'time' => Carbon::createFromTime(14, 0, 0),
                'location' => 'Art Institute of Seattle',
                'capacity' => 25,
                'price' => 7500, // $75.00
            ],
            [
                'title' => 'Startup Pitch Night',
                'description' => 'Watch innovative startups pitch their ideas to a panel of investors. Network with entrepreneurs, investors, and tech enthusiasts. Light refreshments provided.',
                'date' => Carbon::now()->addDays(10),
                'time' => Carbon::createFromTime(18, 30, 0),
                'location' => 'Innovation Hub, Austin, TX',
                'capacity' => 200,
                'price' => 1500, // $15.00
            ],
            [
                'title' => 'Children\'s Book Reading',
                'description' => 'Join us for story time with local author Maria Rodriguez as she reads from her new children\'s book "Adventures in Space". Perfect for kids ages 4-10. Free cookies and juice!',
                'date' => Carbon::now()->addDays(5),
                'time' => Carbon::createFromTime(15, 0, 0),
                'location' => 'Downtown Public Library',
                'capacity' => 50,
                'price' => 0, // Free
            ],
            [
                'title' => 'Wine Tasting Evening',
                'description' => 'Discover exceptional wines from renowned vineyards. Professional sommelier will guide you through tastings of 8 premium wines paired with artisanal cheeses and charcuterie.',
                'date' => Carbon::now()->addDays(45),
                'time' => Carbon::createFromTime(19, 0, 0),
                'location' => 'The Grand Hotel Ballroom',
                'capacity' => 80,
                'price' => 8500, // $85.00
            ],
            [
                'title' => 'Community Cleanup Day',
                'description' => 'Help make our neighborhood beautiful! Join fellow community members for a cleanup event in Riverside Park. Gloves, trash bags, and tools provided. Lunch included for all volunteers.',
                'date' => Carbon::now()->addDays(12),
                'time' => Carbon::createFromTime(9, 0, 0),
                'location' => 'Riverside Park',
                'capacity' => 150,
                'price' => 0, // Free
            ],
        ];

        foreach ($events as $eventData) {
            Event::create(array_merge($eventData, ['user_id' => $user->id]));
        }
    }
}
