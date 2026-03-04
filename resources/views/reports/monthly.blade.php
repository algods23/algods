@extends('layouts.app')

@section('title', 'Monthly Report')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="fw-bold mb-3">
            <i class="fas fa-calendar text-primary me-2"></i>Monthly Report - {{ $month }}
        </h3>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Income</div>
                <h4 class="fw-bold text-success mb-0">${{ number_format($totalIncome, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Expenses</div>
                <h4 class="fw-bold text-danger mb-0">${{ number_format($totalExpenses, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small mb-1">Net Savings</div>
                <h4 class="fw-bold text-primary mb-0">${{ number_format($totalIncome - $totalExpenses, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="text-muted small mb-1">Savings Rate</div>
                @php
                    $rate = $totalIncome > 0 ? (($totalIncome - $totalExpenses) / $totalIncome) * 100 : 0;
                @endphp
                <h4 class="fw-bold text-info mb-0">{{ number_format($rate, 1) }}%</h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h6 class="mb-0 fw-bold">
                    <i class="fas fa-arrow-down text-success me-2"></i>Incomes
                </h6>
            </div>
            <div class="card-body">
                @if($incomes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($incomes as $income)
                                    <tr>
                                        <td>
                                            <small class="text-muted">{{ $income->date->format('M d') }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ $income->category }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-success">
                                            ${{ number_format($income->amount, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <small>No income records for this month</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h6 class="mb-0 fw-bold">
                    <i class="fas fa-arrow-up text-danger me-2"></i>Expenses
                </h6>
            </div>
            <div class="card-body">
                @if($expenses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($expenses as $expense)
                                    <tr>
                                        <td>
                                            <small class="text-muted">{{ $expense->date->format('M d') }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger">{{ $expense->category }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-danger">
                                            ${{ number_format($expense->amount, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <small>No expense records for this month</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Reports
        </a>
    </div>
</div>
@endsection
