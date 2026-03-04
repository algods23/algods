@extends('layouts.app')

@section('title', 'Financial Reports')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="fw-bold mb-3">
            <i class="fas fa-chart-line text-primary me-2"></i>Financial Reports
        </h3>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 fw-bold">12-Month Overview</h5>
            </div>
            <div class="card-body">
                <canvas id="incomeExpenseChart" height="80"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h6 class="mb-0 fw-bold">Monthly Summary</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Month</th>
                                <th class="text-success">Income</th>
                                <th class="text-danger">Expense</th>
                                <th class="text-primary">Net</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($months as $index => $month)
                                @php
                                    $income = $monthlyIncomes[$index] ?? 0;
                                    $expense = $monthlyExpenses[$index] ?? 0;
                                    $net = $income - $expense;
                                @endphp
                                <tr>
                                    <td>{{ $month }}</td>
                                    <td class="text-success fw-bold">${{ number_format($income, 2) }}</td>
                                    <td class="text-danger fw-bold">${{ number_format($expense, 2) }}</td>
                                    <td class="text-primary fw-bold">${{ number_format($net, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No data available</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h6 class="mb-0 fw-bold">Quick Stats</h6>
            </div>
            <div class="card-body">
                @php
                    $totalIncome = array_sum($monthlyIncomes);
                    $totalExpense = array_sum($monthlyExpenses);
                    $netSavings = $totalIncome - $totalExpense;
                    $savingsRate = $totalIncome > 0 ? ($netSavings / $totalIncome) * 100 : 0;
                @endphp
                <div class="row text-center mb-3">
                    <div class="col-6">
                        <div class="stat-item p-3 border-start border-success border-3">
                            <div class="text-muted small">Total Income</div>
                            <div class="fw-bold text-success fs-5">${{ number_format($totalIncome, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-item p-3 border-start border-danger border-3">
                            <div class="text-muted small">Total Expenses</div>
                            <div class="fw-bold text-danger fs-5">${{ number_format($totalExpense, 2) }}</div>
                        </div>
                    </div>
                </div>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="stat-item p-3 border-start border-primary border-3">
                            <div class="text-muted small">Net Savings</div>
                            <div class="fw-bold text-primary fs-5">${{ number_format($netSavings, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-item p-3 border-start border-info border-3">
                            <div class="text-muted small">Savings Rate</div>
                            <div class="fw-bold text-info fs-5">{{ number_format($savingsRate, 1) }}%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Export Options</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('reports.export') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">From Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" 
                               value="{{ date('Y-m-01') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">To Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" 
                               value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="fas fa-download me-1"></i>Download CSV
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('incomeExpenseChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [
                {
                    label: 'Income',
                    data: {!! json_encode($monthlyIncomes) !!},
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#28a745'
                },
                {
                    label: 'Expenses',
                    data: {!! json_encode($monthlyExpenses) !!},
                    borderColor: '#dc3545',
                    backgroundColor: 'rgba(220, 53, 69, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#dc3545'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { usePointStyle: true, padding: 15 }
                },
                tooltip: {
                    backgroundColor: '#333',
                    padding: 12,
                    borderColor: '#ddd',
                    borderWidth: 1,
                    cornerRadius: 4
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
