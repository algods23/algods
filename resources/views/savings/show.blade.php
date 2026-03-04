@extends('layouts.app')

@section('title', 'Savings Goal Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-piggy-bank text-primary me-2"></i>{{ $saving->goal_name }}
                </h5>
                <a href="{{ route('savings.index') }}" class="btn btn-sm btn-secondary">Back</a>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="text-muted small">Progress</label>
                        <span class="fw-bold">{{ $saving->progress }}%</span>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $saving->progress }}%;" 
                             aria-valuenow="{{ $saving->progress }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $saving->progress }}%
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-light border-0">
                            <div class="card-body text-center">
                                <div class="text-muted small mb-1">Current Amount</div>
                                <h4 class="fw-bold text-success">${{ number_format($saving->current_amount, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light border-0">
                            <div class="card-body text-center">
                                <div class="text-muted small mb-1">Target Amount</div>
                                <h4 class="fw-bold text-primary">${{ number_format($saving->target_amount, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Deadline</label>
                            <p class="fs-5 fw-bold">{{ $saving->deadline->format('M d, Y') }}</p>
                            <small class="text-muted">
                                @php
                                    $daysLeft = now()->diffInDays($saving->deadline, false);
                                @endphp
                                @if($daysLeft > 0)
                                    {{ $daysLeft }} days left
                                @elseif($daysLeft == 0)
                                    Due today
                                @else
                                    {{ abs($daysLeft) }} days overdue
                                @endif
                            </small>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Status</label>
                            <p>
                                @if($saving->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Completed</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('savings.edit', $saving) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    @if($saving->status === 'active' && $saving->current_amount >= $saving->target_amount)
                        <form action="{{ route('savings.destroy', $saving) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
