@extends('layouts.app')

@section('title', 'Savings Goals')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold text-dark mb-0">
        <i class="fas fa-piggy-bank text-primary me-2"></i>Savings Goals
    </h1>
    <a href="{{ route('savings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>New Goal
    </a>
</div>

<div class="row">
    @forelse ($savings as $goal)
        <div class="col-md-6 col-xl-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $goal->goal_name }}</h5>
                    <p class="text-muted small mb-3">Target: {{ $goal->deadline->format('M d, Y') }}</p>
                    
                    <div class="mb-3">
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $goal->progress }}%;">
                                {{ round($goal->progress, 1) }}%
                            </div>
                        </div>
                    </div>
                    
                    <p class="mb-3">
                        <strong>${{ number_format($goal->current_amount, 2) }}</strong> / ${{ number_format($goal->target_amount, 2) }}
                    </p>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('savings.show', $goal) }}" class="btn btn-sm btn-info flex-grow-1">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="{{ route('savings.edit', $goal) }}" class="btn btn-sm btn-warning flex-grow-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('savings.destroy', $goal) }}" method="POST" class="flex-grow-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Delete this goal?')">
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
                <i class="fas fa-info-circle me-2"></i>No savings goals yet. <a href="{{ route('savings.create') }}">Create one now!</a>
            </div>
        </div>
    @endforelse
</div>
@endsection
