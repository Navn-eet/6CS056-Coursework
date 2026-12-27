<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->sentence(4),
            'body' => fake()->paragraph(),
            'type' => fake()->randomElement(['general', 'service_status', 'maintenance', 'feature', 'policy']),
            'audience' => 'public',
            'is_active' => true,
            'published_at' => now()->subDay(),
            'expires_at' => null,
            'created_by' => null,
        ];
    }
}
