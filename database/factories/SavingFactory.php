<?php

namespace Database\Factories;

use App\Models\Saving;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SavingFactory extends Factory
{
    protected $model = Saving::class;

    public function definition(): array
    {
        $goalNames = ['Vacation', 'House Down Payment', 'Car', 'Emergency Fund', 'Education', 'Wedding', 'Retirement', 'Investment'];
        $target = $this->faker->numberBetween(1000, 10000);
        
        return [
            'user_id' => User::factory(),
            'goal_name' => $this->faker->randomElement($goalNames),
            'target_amount' => $target,
            'current_amount' => $this->faker->numberBetween(0, $target),
            'deadline' => $this->faker->dateTimeBetween('now', '+2 years'),
            'status' => $this->faker->randomElement(['active', 'active', 'active', 'completed']), // 75% active, 25% completed
        ];
    }
}
