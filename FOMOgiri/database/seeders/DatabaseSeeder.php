<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Event;
use App\Models\Follow;
use App\Models\Like;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Fixed users
        $admin = User::updateOrCreate(
            ['email' => 'admin@fomogiri.com'],
            [
                'name' => 'Admin User',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'bio' => 'Platform administrator',
                'location' => 'Mumbai, India',
                'latitude' => 19.0760,
                'longitude' => 72.8777,
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $demo = User::updateOrCreate(
            ['email' => 'demo@fomogiri.com'],
            [
                'name' => 'Demo User',
                'username' => 'demo',
                'password' => Hash::make('password'),
                'bio' => 'Just here for the vibes 🎉',
                'location' => 'Delhi, India',
                'latitude' => 28.6139,
                'longitude' => 77.2090,
                'email_verified_at' => now(),
            ]
        );

        // Categories
        $categories = collect([
            ['name' => 'Music', 'slug' => 'music', 'icon' => '🎵', 'color' => '#8b5cf6'],
            ['name' => 'Sports', 'slug' => 'sports', 'icon' => '⚽', 'color' => '#10b981'],
            ['name' => 'Food & Drink', 'slug' => 'food-drink', 'icon' => '🍕', 'color' => '#f59e0b'],
            ['name' => 'Arts', 'slug' => 'arts', 'icon' => '🎨', 'color' => '#ec4899'],
            ['name' => 'Technology', 'slug' => 'technology', 'icon' => '💻', 'color' => '#3b82f6'],
            ['name' => 'Outdoors', 'slug' => 'outdoors', 'icon' => '🌿', 'color' => '#22c55e'],
            ['name' => 'Networking', 'slug' => 'networking', 'icon' => '🤝', 'color' => '#06b6d4'],
            ['name' => 'Health', 'slug' => 'health', 'icon' => '💪', 'color' => '#ef4444'],
        ])->map(fn ($data) => Category::firstOrCreate(['slug' => $data['slug']], $data));

        // Extra users
        $users = User::factory(20)->create();
        $allUsers = $users->push($demo)->push($admin);

        // Events
        $events = collect();
        for ($i = 0; $i < 40; $i++) {
            $startsAt = now()->addDays(rand(1, 90))->addHours(rand(0, 23));
            $endsAt = (clone $startsAt)->modify('+'.rand(1, 8).' hours');

            $events->push(Event::create([
                'user_id' => $allUsers->random()->id,
                'category_id' => $categories->random()->id,
                'title' => fake()->sentence(rand(3, 6)),
                'description' => fake()->paragraphs(2, true),
                'location' => fake()->city().', India',
                'latitude' => fake()->latitude(8, 37),
                'longitude' => fake()->longitude(68, 97),
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'is_published' => true,
            ]));
        }

        // Likes & comments
        $events->each(function (Event $event) use ($allUsers) {
            $likers = $allUsers->random(rand(0, 8));
            foreach ($likers as $user) {
                Like::firstOrCreate(['event_id' => $event->id, 'user_id' => $user->id]);
            }
            $event->update(['likes_count' => $likers->count()]);

            $commenters = $allUsers->random(rand(0, 5));
            foreach ($commenters as $user) {
                Comment::create([
                    'event_id' => $event->id,
                    'user_id' => $user->id,
                    'body' => fake()->sentence(),
                ]);
            }
            $event->update(['comments_count' => $commenters->count()]);
        });

        // Follows
        $allUsers->each(function (User $user) use ($allUsers) {
            $toFollow = $allUsers->where('id', '!=', $user->id)->random(rand(2, 6));
            foreach ($toFollow as $target) {
                Follow::firstOrCreate([
                    'follower_id' => $user->id,
                    'following_id' => $target->id,
                ]);
            }
        });
    }
}
