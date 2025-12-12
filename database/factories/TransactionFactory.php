<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'amount' => fake()->numberBetween(10000, 500000),
            'date' => fake()->dateTimeBetween('-3 months', 'now'), 
            'description' => fake()->sentence(4),
            'recurring' => 'none',
        ];
    }
}
