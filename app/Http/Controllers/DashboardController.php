<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Saving;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get summary data
        $totalIncome = Income::where('user_id', $user->id)->sum('amount');
        $totalExpenses = Expense::where('user_id', $user->id)->sum('amount');
        $totalSavings = Saving::where('user_id', $user->id)->sum('current_amount');
        $totalBalance = $totalIncome - $totalExpenses;
        
        // Get recent transactions
        $recentIncomes = Income::where('user_id', $user->id)->latest('date')->take(5)->get();
        $recentExpenses = Expense::where('user_id', $user->id)->latest('date')->take(5)->get();
        
        // Get savings goals
        $savingsGoals = Saving::where('user_id', $user->id)->where('status', 'active')->get();
        
        // Monthly data for chart
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $monthlyIncomes = Income::where('user_id', $user->id)
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->groupBy(DB::raw('DAY(date)'))
            ->selectRaw('DAY(date) as day, SUM(amount) as total')
            ->orderBy('day')
            ->get();
        
        $monthlyExpenses = Expense::where('user_id', $user->id)
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->groupBy(DB::raw('DAY(date)'))
            ->selectRaw('DAY(date) as day, SUM(amount) as total')
            ->orderBy('day')
            ->get();
        
        // Category breakdown
        $expensesByCategory = Expense::where('user_id', $user->id)
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->groupBy('category')
            ->selectRaw('category, SUM(amount) as total')
            ->get();
        
        return view('dashboard', compact(
            'totalIncome',
            'totalExpenses',
            'totalSavings',
            'totalBalance',
            'recentIncomes',
            'recentExpenses',
            'savingsGoals',
            'monthlyIncomes',
            'monthlyExpenses',
            'expensesByCategory'
        ));
    }
}
