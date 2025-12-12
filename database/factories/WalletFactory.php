<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class WalletFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['BCA', 'Mandiri', 'Gopay', 'OVO', 'Tunai', 'Tabungan']),
            'type' => fake()->randomElement(['Bank', 'E-Wallet', 'Cash']),
            'color' => fake()->hexColor(),
            'balance' => fake()->numberBetween(100000, 10000000), 
        ];
    }
}
