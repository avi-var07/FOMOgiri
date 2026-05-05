<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('+1 day', '+3 months');
        $endsAt = (clone $startsAt)->modify('+'.rand(1, 8).' hours');

        return [
            'user_id' => User::factory(),
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraphs(2, true),
            'location' => fake()->city().', '.fake()->country(),
            'latitude' => fake()->latitude(8, 37),
            'longitude' => fake()->longitude(68, 97),
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'image' => null,
            'likes_count' => fake()->numberBetween(0, 200),
            'comments_count' => fake()->numberBetween(0, 50),
            'attendees_count' => fake()->numberBetween(0, 100),
            'is_published' => true,
        ];
    }
}
