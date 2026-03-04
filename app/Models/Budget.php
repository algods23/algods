<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category',
        'amount',
        'period',
        'start_date',
        'end_date',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the user that owns the budget
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the expenses spent against this budget
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class, 'category', 'category')
                    ->where('user_id', $this->user_id)
                    ->whereDate('date', '>=', $this->start_date)
                    ->when($this->end_date, function ($query) {
                        return $query->whereDate('date', '<=', $this->end_date);
                    });
    }

    /**
     * Get the total spent against this budget
     */
    public function getSpentAttribute()
    {
        return $this->expenses()->sum('amount') ?? 0;
    }

    /**
     * Get the remaining budget
     */
    public function getRemainingAttribute()
    {
        return $this->amount - $this->spent;
    }

    /**
     * Get the spent percentage
     */
    public function getSpentPercentAttribute()
    {
        return $this->amount > 0 ? ($this->spent / $this->amount) * 100 : 0;
    }
}
