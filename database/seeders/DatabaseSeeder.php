<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Saving;
use App\Models\RecurringBill;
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
        // Create test user
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@finance.local',
            'password' => bcrypt('password123'),
        ]);

        // Create sample incomes for the user
        Income::factory(25)->create(['user_id' => $user->id]);

        // Create sample expenses for the user
        Expense::factory(50)->create(['user_id' => $user->id]);

        // Create sample savings goals for the user
        Saving::factory(6)->create(['user_id' => $user->id]);

        // Create sample recurring bills for the user
        RecurringBill::factory(4)->create(['user_id' => $user->id]);

        // Create additional users with their own data
        User::factory(3)->create()->each(function ($user) {
            Income::factory(15)->create(['user_id' => $user->id]);
            Expense::factory(30)->create(['user_id' => $user->id]);
            Saving::factory(4)->create(['user_id' => $user->id]);
            RecurringBill::factory(3)->create(['user_id' => $user->id]);
        });
    }
}
