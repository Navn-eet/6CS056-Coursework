<?php

namespace Database\Factories;

use App\Models\SupportTicket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SupportTicket>
 */
class SupportTicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference_code' => SupportTicket::generateReferenceCode(),
            'user_id' => null,
            'assigned_to' => null,
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'category' => fake()->randomElement(['general', 'onboarding', 'billing', 'technical', 'complaint', 'other']),
            'subject' => fake()->sentence(5),
            'message' => fake()->paragraph(),
            'status' => 'open',
            'internal_notes' => null,
            'resolved_at' => null,
        ];
    }
}
