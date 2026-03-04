<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recurring_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('bill_name'); // e.g., "Internet Bill", "Electricity"
            $table->string('category'); // e.g., "Utilities", "Services"
            $table->decimal('amount', 12, 2); // Bill amount
            $table->enum('frequency', ['daily', 'weekly', 'bi-weekly', 'monthly', 'quarterly', 'yearly']);
            $table->integer('due_date'); // Day of month (1-31) or specific date
            $table->boolean('auto_deduct')->default(true); // Automatically create expense
            $table->date('last_deducted_date')->nullable(); // Last automated deduction
            $table->date('next_deduction_date'); // When next deduction will occur
            $table->date('start_date'); // When recurring bill starts
            $table->date('end_date')->nullable(); // When recurring bill ends (if ever)
            $table->enum('status', ['active', 'paused', 'cancelled'])->default('active');
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'status']);
            $table->index('next_deduction_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recurring_bills');
    }
};
