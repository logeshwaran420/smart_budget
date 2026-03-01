<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

            $user = User::factory()->create([
                 'name' => 'jhon',
                'email' => 'jhon@test.com',
                'password' => bcrypt('12345678'),
            ]);

            Account::factory(2)->create([
                'user_id' => $user->id
            ]);

             Category::factory(6)->create([
                'user_id' => $user->id
            ]);

            Transaction::factory(20)->create([
                'user_id' => $user->id
            ]);

            Budget::factory(4)->create([
                'user_id' => $user->id
            ]);
    }
}
