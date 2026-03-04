<?php

namespace Database\Factories;

use App\Models\Income;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class IncomeFactory extends Factory
{
    protected $model = Income::class;

    public function definition(): array
    {
        $categories = ['Salary', 'Business', 'Investment', 'Freelance', 'Bonus', 'Gift', 'Other'];
        
        return [
            'user_id' => User::factory(),
            'category' => $this->faker->randomElement($categories),
            'amount' => $this->faker->numberBetween(500, 5000),
            'description' => $this->faker->sentence(),
            'date' => $this->faker->dateTimeBetween('-3 months', 'now'),
        ];
    }
}
