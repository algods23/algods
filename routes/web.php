<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\SavingsController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\RecurringBillController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Landing page
Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Income management
    Route::resource('incomes', IncomeController::class);
    
    // Expense management
    Route::resource('expenses', ExpenseController::class);
    
    // Savings goals
    Route::resource('savings', SavingsController::class);
    Route::post('savings/{saving}/complete', [SavingsController::class, 'complete'])->name('savings.complete');
    
    // Budget management
    Route::resource('budgets', BudgetController::class);
    
    // Recurring bills
    Route::resource('recurring-bills', RecurringBillController::class);
    Route::post('recurring-bills/{recurringBill}/process-deduction', [RecurringBillController::class, 'processDeduction'])->name('recurring-bills.processDeduction');
    
    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/monthly', [ReportController::class, 'monthly'])->name('reports.monthly');
    Route::post('reports/export', [ReportController::class, 'export'])->name('reports.export');
});

require __DIR__.'/auth.php';

