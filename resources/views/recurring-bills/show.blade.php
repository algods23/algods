@extends('layouts.app')

@section('title', $recurringBill->bill_name)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-calendar-check text-warning me-2"></i>{{ $recurringBill->bill_name }}
                </h5>
                <a href="{{ route('recurring-bills.index') }}" class="btn btn-sm btn-secondary">Back</a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted small">Bill Amount</p>
                        <h3 class="fw-bold text-danger">${{ number_format($recurringBill->amount, 2) }}</h3>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small">Category</p>
                        <p><span class="badge bg-warning">{{ $recurringBill->category }}</span></p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted small">Frequency</p>
                        <h5 class="fw-bold">{{ ucfirst($recurringBill->frequency) }}</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small">Due Day of Month</p>
                        <h5 class="fw-bold">Day {{ $recurringBill->due_date }}</h5>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted small">Status</p>
                        @if($recurringBill->status === 'active')
                            <span class="badge bg-success fs-6">Active</span>
                        @elseif($recurringBill->status === 'paused')
                            <span class="badge bg-info fs-6">Paused</span>
                        @else
                            <span class="badge bg-secondary fs-6">Cancelled</span>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small">Auto-deduct Enabled</p>
                        <p>{{ $recurringBill->auto_deduct ? '✅ Yes' : '❌ No' }}</p>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="text-muted small">Last Deducted</p>
                        <p class="fw-bold">{{ $recurringBill->last_deducted_date?->format('M d, Y') ?? 'Never' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted small">Next Due</p>
                        <p class="fw-bold text-warning">{{ $recurringBill->next_deduction_date->format('M d, Y') }}</p>
                        @if($recurringBill->isDue())
                            <span class="badge bg-danger">DUE NOW!</span>
                        @endif
                    </div>
                </div>

                @if($recurringBill->description)
                    <div class="mb-4">
                        <p class="text-muted small">Description</p>
                        <p>{{ $recurringBill->description }}</p>
                    </div>
                @endif

                <div class="alert alert-info">
                    <strong>Timeline:</strong><br>
                    Start Date: {{ $recurringBill->start_date->format('M d, Y') }}<br>
                    @if($recurringBill->end_date)
                        End Date: {{ $recurringBill->end_date->format('M d, Y') }}
                    @else
                        <em>No end date (ongoing)</em>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('recurring-bills.edit', $recurringBill) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i>Edit Bill
                    </a>
                    @if($recurringBill->auto_deduct && $recurringBill->status === 'active')
                        <form action="{{ route('recurring-bills.processDeduction', $recurringBill) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('Deduct the bill now?')">
                                <i class="fas fa-check me-1"></i>Process Deduction Now
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('recurring-bills.destroy', $recurringBill) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash me-1"></i>Delete Bill
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h6 class="mb-0 fw-bold">Bill Summary</h6>
            </div>
            <div class="card-body">
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="text-muted small mb-1">Monthly Cost</div>
                    <h5 class="fw-bold text-danger mb-0">${{ number_format($recurringBill->amount, 2) }}</h5>
                </div>
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="text-muted small mb-1">Annual Cost</div>
                    @php
                        $annualCost = 0;
                        switch($recurringBill->frequency) {
                            case 'daily': $annualCost = $recurringBill->amount * 365; break;
                            case 'weekly': $annualCost = $recurringBill->amount * 52; break;
                            case 'bi-weekly': $annualCost = $recurringBill->amount * 26; break;
                            case 'monthly': $annualCost = $recurringBill->amount * 12; break;
                            case 'quarterly': $annualCost = $recurringBill->amount * 4; break;
                            case 'yearly': $annualCost = $recurringBill->amount; break;
                        }
                    @endphp
                    <h5 class="fw-bold text-danger mb-0">${{ number_format($annualCost, 2) }}</h5>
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
                    <h6 class="mb-0 fw-bold">Recent Deductions</h6>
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
                                    <td>{{ $expense->description }}</td>
                                    <td class="text-end text-danger fw-bold">${{ number_format($expense->amount, 2) }}</td>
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
