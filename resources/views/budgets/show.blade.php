@extends('layouts.app')

@section('title', 'Budget Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-chart-pie text-info me-2"></i>{{ $budget->category }} Budget
                </h5>
                <a href="{{ route('budgets.index') }}" class="btn btn-sm btn-secondary">Back</a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted small">Budget Amount</p>
                        <h3 class="fw-bold text-info">${{ number_format($budget->amount, 2) }}</h3>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small">Period</p>
                        <h4 class="fw-bold">{{ ucfirst($budget->period) }}</h4>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="text-muted small">Spending Progress</p>
                    <div class="progress" style="height: 30px;">
                        @php
                            $percent = $budget->amount > 0 ? ($spent / $budget->amount) * 100 : 0;
                            $percent = min($percent, 100);
                            $class = $percent >= 100 ? 'bg-danger' : ($percent >= 75 ? 'bg-warning' : 'bg-success');
                        @endphp
                        <div class="progress-bar {{ $class }}" role="progressbar" 
                             style="width: {{ $percent }}%;" 
                             aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                            {{ round($percent, 1) }}%
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-6">
                            <small class="text-muted">Spent: <strong>${{ number_format($spent, 2) }}</strong></small>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted">Remaining: <strong>${{ number_format(max(0, $budget->amount - $spent), 2) }}</strong></small>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted small">Start Date</p>
                        <p class="fw-bold">{{ $budget->start_date->format('M d, Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small">End Date</p>
                        <p class="fw-bold">{{ $budget->end_date ? $budget->end_date->format('M d, Y') : 'No End Date' }}</p>
                    </div>
                </div>

                @if($budget->description)
                    <div class="mb-4">
                        <p class="text-muted small">Description</p>
                        <p>{{ $budget->description }}</p>
                    </div>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>Edit Budget
                    </a>
                    <form action="{{ route('budgets.destroy', $budget) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash me-1"></i>Delete Budget
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h6 class="mb-0 fw-bold">Budget Summary</h6>
            </div>
            <div class="card-body">
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="text-muted small mb-1">Total Budget</div>
                    <h5 class="fw-bold text-info mb-0">${{ number_format($budget->amount, 2) }}</h5>
                </div>
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="text-muted small mb-1">Total Spent</div>
                    <h5 class="fw-bold text-danger mb-0">${{ number_format($spent, 2) }}</h5>
                </div>
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="text-muted small mb-1">Remaining</div>
                    @php $remaining = max(0, $budget->amount - $spent); @endphp
                    <h5 class="fw-bold {{ $remaining >= 0 ? 'text-success' : 'text-danger' }} mb-0">
                        ${{ number_format($remaining, 2) }}
                    </h5>
                </div>
                <div class="p-3 bg-light rounded">
                    <div class="text-muted small mb-1">Spent Percentage</div>
                    <h5 class="fw-bold mb-0">{{ round($percent, 1) }}%</h5>
                </div>
            </div>
        </div>
    </div>
</div>

@if($expenses->count() > 0)
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light border-bottom">
                    <h6 class="mb-0 fw-bold">Related Expenses</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Description</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expenses as $expense)
                                <tr>
                                    <td>{{ $expense->date->format('M d, Y') }}</td>
                                    <td>{{ $expense->description ?? '-' }}</td>
                                    <td class="text-end text-danger fw-bold">-${{ number_format($expense->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
