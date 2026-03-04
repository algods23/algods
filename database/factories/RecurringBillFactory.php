<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RecurringBill>
 */
class RecurringBillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Utilities', 'Internet', 'Rent', 'Insurance', 'Subscriptions', 'Loans', 'Medical', 'Other'];
        $frequencies = ['daily', 'weekly', 'bi-weekly', 'monthly', 'quarterly', 'yearly'];
        
        // Select a random frequency
        $frequency = $this->faker->randomElement($frequencies);
        
        // Set appropriate amount based on category
        $categoryBillAmounts = [
            'Utilities' => $this->faker->numberBetween(80, 150),
            'Internet' => $this->faker->numberBetween(40, 100),
            'Rent' => $this->faker->numberBetween(500, 1500),
            'Insurance' => $this->faker->numberBetween(100, 300),
            'Subscriptions' => $this->faker->numberBetween(10, 50),
            'Loans' => $this->faker->numberBetween(200, 800),
            'Medical' => $this->faker->numberBetween(50, 200),
            'Other' => $this->faker->numberBetween(25, 200),
        ];
        
        $category = $this->faker->randomElement($categories);
        
        $startDate = Carbon::instance($this->faker->dateTimeBetween('-2 months', 'now'));
        
        return [
            'bill_name' => match($category) {
                'Utilities' => $this->faker->randomElement(['Electricity Bill', 'Water Bill', 'Gas Bill']),
                'Internet' => 'Internet Service',
                'Rent' => 'Monthly Rent',
                'Insurance' => $this->faker->randomElement(['Health Insurance', 'Auto Insurance', 'Home Insurance']),
                'Subscriptions' => $this->faker->randomElement(['Netflix', 'Spotify', 'Gym Membership', 'Cloud Storage']),
                'Loans' => $this->faker->randomElement(['Student Loan', 'Car Loan', 'Personal Loan']),
                'Medical' => $this->faker->randomElement(['Medication', 'Therapy Sessions', 'Dental Care']),
                default => $this->faker->words(2, true),
            },
            'category' => $category,
            'amount' => $categoryBillAmounts[$category],
            'frequency' => $frequency,
            'due_date' => $this->faker->numberBetween(1, 28),
            'auto_deduct' => $this->faker->boolean(80), // 80% chance of being true
            'start_date' => $startDate,
            'next_deduction_date' => $startDate->addDays($this->faker->numberBetween(1, 7)), // Next deduction within a week
            'end_date' => $this->faker->boolean(30) ? $this->faker->dateTimeBetween($startDate, '+2 years') : null,
            'status' => $this->faker->randomElement(['active', 'active', 'active', 'paused', 'cancelled']), // More active than others
            'description' => $this->faker->sentence(),
        ];
    }
}
