<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GoalFactory extends Factory
{
    public function definition(): array
    {
        $target = fake()->numberBetween(1000000, 50000000);
        return [
            'name' => fake()->sentence(3),
            'description' => fake()->sentence(),
            'target_amount' => $target,
            'current_amount' => fake()->numberBetween(0, $target),
            'deadline_date' => fake()->dateTimeBetween('now', '+1 year'),
            'status' => 'active',
        ];
    }
}
