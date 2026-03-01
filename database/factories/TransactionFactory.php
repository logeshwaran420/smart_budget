<?php

namespace Database\Factories;

use App\Models\Account;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::inRandomOrder()->first();

        // Pick a random account and category that belong to this user
        $account = Account::where('user_id', $user->id)->inRandomOrder()->first();
        $category = Category::where('user_id', $user->id)->inRandomOrder()->first();

        return [
            'user_id' => $user->id,
            'account_id' => $account?->id,   // null safe if no account exists
            'category_id' => $category?->id, // null safe if no category exists
            'amount' => $this->faker->randomFloat(2, 50, 5000),
            'note' => $this->faker->sentence(),
            'transaction_date' => $this->faker->date(),
        ];  
    }
}
