<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition(): array
    {
        $categories = ['Food', 'Bills', 'Transportation', 'Rent', 'Entertainment', 'Healthcare', 'Education', 'Shopping', 'Other'];
        
        return [
            'user_id' => User::factory(),
            'category' => $this->faker->randomElement($categories),
            'amount' => $this->faker->numberBetween(10, 1000),
            'description' => $this->faker->sentence(),
            'date' => $this->faker->dateTimeBetween('-3 months', 'now'),
        ];
    }
}
