@extends('layouts.app')

@section('title', 'Budget Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold text-dark mb-0">
        <i class="fas fa-chart-pie text-info me-2"></i>Budget Management
    </h1>
    <a href="{{ route('budgets.create') }}" class="btn btn-info">
        <i class="fas fa-plus me-1"></i>New Budget
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    @forelse ($budgets as $budget)
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title mb-1">{{ $budget->category }}</h5>
                            <small class="text-muted">
                                <i class="fas fa-history me-1"></i>{{ ucfirst($budget->period) }}
                            </small>
                        </div>
                        <span class="badge bg-success">{{ $budget->period }}</span>
                    </div>
                    
                    <div class="mb-3">
                        <div class="progress" style="height: 25px;">
                            @php
                                $spent = $budget->spent;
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
                    </div>
                    
                    <div class="mb-3">
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted d-block">Spent</small>
                                <strong>${{ number_format($spent, 2) }}</strong>
                            </div>
                            <div class="col-6 text-end">
                                <small class="text-muted d-block">Budget</small>
                                <strong>${{ number_format($budget->amount, 2) }}</strong>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-muted small mb-3">
                        Remaining: <strong>${{ number_format(max(0, $budget->amount - $spent), 2) }}</strong>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('budgets.show', $budget) }}" class="btn btn-sm btn-info flex-grow-1">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('budgets.edit', $budget) }}" class="btn btn-sm btn-warning flex-grow-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('budgets.destroy', $budget) }}" method="POST" class="flex-grow-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Delete this budget?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle me-2"></i>No budgets yet. <a href="{{ route('budgets.create') }}">Create one now!</a>
            </div>
        </div>
    @endforelse
</div>

@if($budgets->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $budgets->links() }}
    </div>
@endif
@endsection
