@extends('layouts.app')

@section('title', 'Dashboard - SmartFinance Tracker')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 fw-bold text-dark mb-1">
            <i class="fas fa-chart-pie me-2"></i>Dashboard
        </h1>
        <p class="text-muted">Welcome back, {{ Auth::user()->name }}!</p>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card income">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-2">Total Income</small>
                        <h4 class="mb-0" style="color: #10b981;">
                            ${{ number_format($totalIncome, 2) }}
                        </h4>
                    </div>
                    <i class="fas fa-arrow-alt-circle-down fa-2x" style="color: #d1fae5;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card expense">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-2">Total Expenses</small>
                        <h4 class="mb-0" style="color: #ef4444;">
                            ${{ number_format($totalExpenses, 2) }}
                        </h4>
                    </div>
                    <i class="fas fa-arrow-alt-circle-up fa-2x" style="color: #fee2e2;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card stat-card savings">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-2">Total Savings</small>
                        <h4 class="mb-0" style="color: #4f46e5;">
                            ${{ number_format($totalSavings, 2) }}
                        </h4>
                    </div>
                    <i class="fas fa-piggy-bank fa-2x" style="color: #dbeafe;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3 mb-3">
        <div class="card" style="border-left: 4px solid #8b5cf6;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted d-block mb-2">Balance</small>
                        <h4 class="mb-0" style="color: {{ $totalBalance >= 0 ? '#10b981' : '#ef4444' }};">
                            ${{ number_format($totalBalance, 2) }}
                        </h4>
                    </div>
                    <i class="fas fa-wallet fa-2x" style="color: #ede9fe;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Recent Income</h5>
                <a href="{{ route('incomes.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus me-1"></i>Add
                </a>
            </div>
            <div class="card-body p-0">
                @forelse ($recentIncomes as $income)
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                        <div>
                            <strong>{{ $income->category }}</strong>
                            <small class="d-block text-muted">{{ $income->date->format('M d, Y') }}</small>
                        </div>
                        <span class="badge badge-income">+${{ number_format($income->amount, 2) }}</span>
                    </div>
                @empty
                    <p class="text-center text-muted py-4 mb-0">No income recorded yet</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Recent Expenses</h5>
                <a href="{{ route('expenses.create') }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-plus me-1"></i>Add
                </a>
            </div>
            <div class="card-body p-0">
                @forelse ($recentExpenses as $expense)
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                        <div>
                            <strong>{{ $expense->category }}</strong>
                            <small class="d-block text-muted">{{ $expense->date->format('M d, Y') }}</small>
                        </div>
                        <span class="badge badge-expense">-${{ number_format($expense->amount, 2) }}</span>
                    </div>
                @empty
                    <p class="text-center text-muted py-4 mb-0">No expenses recorded yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

