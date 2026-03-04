@extends('layouts.app')

@section('title', 'New Savings Goal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-piggy-bank text-primary me-2"></i>Create Savings Goal
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('savings.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="goal_name" class="form-label fw-bold">Goal Name <span class="text-danger">*</span></label>
                        <input type="text" name="goal_name" id="goal_name" class="form-control @error('goal_name') is-invalid @enderror" 
                               placeholder="e.g. Vacation, New Car" required value="{{ old('goal_name') }}">
                        @error('goal_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="target_amount" class="form-label fw-bold">Target Amount <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="target_amount" id="target_amount" class="form-control @error('target_amount') is-invalid @enderror" 
                                   step="0.01" min="0" required value="{{ old('target_amount') }}">
                            @error('target_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deadline" class="form-label fw-bold">Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" id="deadline" class="form-control @error('deadline') is-invalid @enderror" 
                               required value="{{ old('deadline') }}">
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Create Goal
                        </button>
                        <a href="{{ route('savings.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
