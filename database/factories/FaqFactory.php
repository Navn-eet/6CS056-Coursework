<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(['general', 'registration', 'subscription', 'properties', 'rent', 'maintenance', 'security']),
            'question' => fake()->unique()->sentence(6),
            'answer' => fake()->paragraph(),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
