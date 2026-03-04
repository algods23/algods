@extends('layouts.app')

@section('title', 'Recurring Bills & Automated Deductions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold text-dark mb-0">
        <i class="fas fa-calendar-check text-warning me-2"></i>Recurring Bills
    </h1>
    <a href="{{ route('recurring-bills.create') }}" class="btn btn-warning">
        <i class="fas fa-plus me-1"></i>Add Recurring Bill
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-left-warning">
            <div class="card-body">
                <div class="text-muted small">Total Monthly Bills</div>
                <h3 class="fw-bold text-warning">${{ number_format($totalMonthly, 2) }}</h3>
                <small class="text-muted">Based on active bills</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-left-danger">
            <div class="card-body">
                <div class="text-muted small">Due This Week</div>
                <h3 class="fw-bold text-danger">{{ $upcomingBills }}</h3>
                <small class="text-muted">Bills due in next 7 days</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-left-success">
            <div class="card-body">
                <div class="text-muted small">Total Bills</div>
                <h3 class="fw-bold text-success">{{ count($bills) }}</h3>
                <small class="text-muted">Active & inactive</small>
            </div>
        </div>
    </div>
</div>

<!-- Bills Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Bill Name</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Frequency</th>
                    <th>Next Due</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bills as $bill)
                    <tr>
                        <td class="fw-bold">{{ $bill->bill_name }}</td>
                        <td><span class="badge bg-light text-dark">{{ $bill->category }}</span></td>
                        <td class="text-danger">${{ number_format($bill->amount, 2) }}</td>
                        <td>{{ ucfirst($bill->frequency) }}</td>
                        <td>
                            {{ $bill->next_deduction_date->format('M d, Y') }}
                            @if($bill->isDue())
                                <span class="badge bg-danger ms-2">Due Now!</span>
                            @elseif($bill->days_until_due <= 3 && $bill->days_until_due > 0)
                                <span class="badge bg-warning ms-2">{{ $bill->days_until_due }} day(s)</span>
                            @endif
                        </td>
                        <td>
                            @if($bill->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($bill->status === 'paused')
                                <span class="badge bg-info">Paused</span>
                            @else
                                <span class="badge bg-secondary">Cancelled</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('recurring-bills.show', $bill) }}" class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('recurring-bills.edit', $bill) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($bill->auto_deduct && $bill->status === 'active')
                                <form action="{{ route('recurring-bills.processDeduction', $bill) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Process Now" onclick="return confirm('Deduct now?')">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('recurring-bills.destroy', $bill) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this bill?')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No recurring bills yet. <a href="{{ route('recurring-bills.create') }}">Create one now!</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($bills->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $bills->links() }}
    </div>
@endif
@endsection
