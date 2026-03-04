@extends('layouts.app')

@section('title', 'Income Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-arrow-down text-success me-2"></i>Income Details
                </h5>
                <a href="{{ route('incomes.index') }}" class="btn btn-sm btn-secondary">Back</a>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Amount</label>
                            <p class="fs-2 fw-bold text-success">${{ number_format($income->amount, 2) }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Date</label>
                            <p class="fs-5 fw-bold">{{ $income->date->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Category</label>
                            <p><span class="badge bg-success">{{ $income->category }}</span></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="text-muted small">Added On</label>
                            <p class="text-muted small">{{ $income->created_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                </div>

                @if($income->description)
                    <div class="mb-4">
                        <label class="text-muted small">Description</label>
                        <p>{{ $income->description }}</p>
                    </div>
                @endif

                <div class="d-flex gap-2">
                    <a href="{{ route('incomes.edit', $income) }}" class="btn btn-primary">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <form action="{{ route('incomes.destroy', $income) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
