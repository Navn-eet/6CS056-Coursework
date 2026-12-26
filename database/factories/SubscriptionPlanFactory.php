<?php

namespace Database\Factories;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SubscriptionPlan>
 */
class SubscriptionPlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'slug' => fake()->unique()->slug(2),
            'description' => fake()->sentence(),
            'monthly_price_npr' => fake()->numberBetween(500, 5000),
            'yearly_price_npr' => fake()->numberBetween(5000, 50000),
            'stripe_monthly_price_id' => null,
            'stripe_yearly_price_id' => null,
            'max_properties' => fake()->numberBetween(1, 20),
            'max_units' => fake()->numberBetween(1, 50),
            'max_managers' => fake()->numberBetween(1, 5),
            'included_units' => null,
            'extra_unit_monthly_price_npr' => null,
            'extra_unit_yearly_price_npr' => null,
            'stripe_extra_unit_monthly_price_id' => null,
            'stripe_extra_unit_yearly_price_id' => null,
            'max_storage_mb' => 500,
            'features' => [fake()->sentence(3), fake()->sentence(3)],
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
