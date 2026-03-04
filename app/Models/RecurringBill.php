<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecurringBill extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bill_name',
        'category',
        'amount',
        'frequency',
        'due_date',
        'auto_deduct',
        'last_deducted_date',
        'next_deduction_date',
        'start_date',
        'end_date',
        'status',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'auto_deduct' => 'boolean',
        'last_deducted_date' => 'date',
        'next_deduction_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the user that owns this recurring bill
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Calculate the next deduction date based on frequency
     */
    public function calculateNextDeductionDate($fromDate = null)
    {
        $fromDate = $fromDate ? Carbon::parse($fromDate) : now();

        switch ($this->frequency) {
            case 'daily':
                return $fromDate->addDay();
            case 'weekly':
                return $fromDate->addWeek();
            case 'bi-weekly':
                return $fromDate->addWeeks(2);
            case 'monthly':
                return $fromDate->addMonthNoOverflow();
            case 'quarterly':
                return $fromDate->addQuarters(1);
            case 'yearly':
                return $fromDate->addYear();
            default:
                return $fromDate->addMonth();
        }
    }

    /**
     * Get days until next deduction
     */
    public function getDaysUntilDueAttribute()
    {
        return now()->diffInDays($this->next_deduction_date, false);
    }

    /**
     * Check if bill is due
     */
    public function isDue()
    {
        return $this->next_deduction_date->lte(now()) && $this->status === 'active';
    }

    /**
     * Process automatic deduction (create expense)
     */
    public function processDeduction()
    {
        if (!$this->auto_deduct || $this->status !== 'active') {
            return null;
        }

        // Create an expense record
        $expense = Expense::create([
            'user_id' => $this->user_id,
            'category' => $this->category,
            'amount' => $this->amount,
            'description' => "Auto-deducted: {$this->bill_name}",
            'date' => now(),
        ]);

        // Update last deducted date and next deduction date
        $this->update([
            'last_deducted_date' => now(),
            'next_deduction_date' => $this->calculateNextDeductionDate(now()),
        ]);

        return $expense;
    }
}
