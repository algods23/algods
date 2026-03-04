<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\Models\Expense;
use App\Models\Saving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get last 12 months data
        $months = [];
        $monthlyIncomes = [];
        $monthlyExpenses = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('Y-m');
            $monthName = $date->format('M Y');
            
            $months[] = $monthName;
            
            $income = Income::where('user_id', $user->id)
                ->whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('amount');
            
            $expense = Expense::where('user_id', $user->id)
                ->whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('amount');
            
            $monthlyIncomes[] = $income;
            $monthlyExpenses[] = $expense;
        }
        
        // Current month summary
        $currentMonth = Carbon::now();
        $incomeThisMonth = Income::where('user_id', $user->id)
            ->whereYear('date', $currentMonth->year)
            ->whereMonth('date', $currentMonth->month)
            ->sum('amount');
        
        $expenseThisMonth = Expense::where('user_id', $user->id)
            ->whereYear('date', $currentMonth->year)
            ->whereMonth('date', $currentMonth->month)
            ->sum('amount');
        
        $savingsThisMonth = Saving::where('user_id', $user->id)
            ->whereYear('created_at', $currentMonth->year)
            ->whereMonth('created_at', $currentMonth->month)
            ->sum('current_amount');
        
        return view('reports.index', compact(
            'months',
            'monthlyIncomes',
            'monthlyExpenses',
            'incomeThisMonth',
            'expenseThisMonth',
            'savingsThisMonth'
        ));
    }

    public function monthly(Request $request)
    {
        $user = Auth::user();
        $month = $request->query('month', Carbon::now()->format('Y-m'));
        
        $date = Carbon::createFromFormat('Y-m', $month);
        
        $incomes = Income::where('user_id', $user->id)
            ->whereYear('date', $date->year)
            ->whereMonth('date', $date->month)
            ->get();
        
        $expenses = Expense::where('user_id', $user->id)
            ->whereYear('date', $date->year)
            ->whereMonth('date', $date->month)
            ->get();
        
        $totalIncome = $incomes->sum('amount');
        $totalExpense = $expenses->sum('amount');
        
        return view('reports.monthly', compact(
            'month',
            'incomes',
            'expenses',
            'totalIncome',
            'totalExpense'
        ));
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        $fromDate = $request->query('from_date', Carbon::now()->startOfMonth());
        $toDate = $request->query('to_date', Carbon::now()->endOfMonth());
        
        $incomes = Income::where('user_id', $user->id)
            ->whereBetween('date', [$fromDate, $toDate])
            ->get();
        
        $expenses = Expense::where('user_id', $user->id)
            ->whereBetween('date', [$fromDate, $toDate])
            ->get();
        
        $csv = "Date,Type,Category,Amount,Description\n";
        
        foreach ($incomes as $income) {
            $csv .= "{$income->date},Income,{$income->category},{$income->amount},\"{$income->description}\"\n";
        }
        
        foreach ($expenses as $expense) {
            $csv .= "{$expense->date},Expense,{$expense->category},{$expense->amount},\"{$expense->description}\"\n";
        }
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="financial-report.csv"');
    }
}
