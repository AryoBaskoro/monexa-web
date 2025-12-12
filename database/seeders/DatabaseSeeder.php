<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Goal;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Monexa Admin',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
        ]);

        $categories = [
            ['name' => 'Gaji', 'type' => 'income', 'slug' => 'gaji', 'icon' => '💵'],
            ['name' => 'Bonus', 'type' => 'income', 'slug' => 'bonus', 'icon' => '🎁'],
            ['name' => 'Makan & Minum', 'type' => 'expense', 'slug' => 'makan', 'icon' => '🍔'],
            ['name' => 'Transportasi', 'type' => 'expense', 'slug' => 'transport', 'icon' => '🚌'],
            ['name' => 'Belanja', 'type' => 'expense', 'slug' => 'belanja', 'icon' => '🛍️'],
            ['name' => 'Hiburan', 'type' => 'expense', 'slug' => 'hiburan', 'icon' => '🎬'],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'user_id' => $user->id,
                'name' => $cat['name'],
                'type' => $cat['type'],
                'slug' => $cat['slug'],
                'icon' => $cat['icon'],
                'color' => fake()->hexColor(),
            ]);
        }

        $incomeCategories = Category::where('user_id', $user->id)->where('type', 'income')->get();
        $expenseCategories = Category::where('user_id', $user->id)->where('type', 'expense')->get();

        $wallets = Wallet::factory(3)->create([
            'user_id' => $user->id
        ]);

        Goal::factory(2)->create([
            'user_id' => $user->id
        ]);

        foreach ($wallets as $wallet) {

            Transaction::factory(10)->create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'category_id' => $incomeCategories->random()->id,
                'type' => 'income',
            ]);

            Transaction::factory(20)->create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'category_id' => $expenseCategories->random()->id,
                'type' => 'expense',
            ]);
        }
    }
}
