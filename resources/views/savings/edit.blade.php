@extends('layouts.app')

@section('title', 'Edit Savings Goal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-edit text-primary me-2"></i>Edit Savings Goal
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('savings.update', $saving) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="goal_name" class="form-label fw-bold">Goal Name <span class="text-danger">*</span></label>
                        <input type="text" name="goal_name" id="goal_name" class="form-control @error('goal_name') is-invalid @enderror" 
                               placeholder="e.g. Vacation, New Car" required value="{{ old('goal_name', $saving->goal_name) }}">
                        @error('goal_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="target_amount" class="form-label fw-bold">Target Amount <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="target_amount" id="target_amount" class="form-control @error('target_amount') is-invalid @enderror" 
                                   step="0.01" min="0" required value="{{ old('target_amount', $saving->target_amount) }}">
                            @error('target_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="current_amount" class="form-label fw-bold">Current Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="current_amount" id="current_amount" class="form-control @error('current_amount') is-invalid @enderror" 
                                   step="0.01" min="0" value="{{ old('current_amount', $saving->current_amount) }}">
                            @error('current_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">Progress: {{ number_format($saving->current_amount, 2) }} / {{ number_format($saving->target_amount, 2) }} ({{ $saving->progress }}%)</small>
                    </div>

                    <div class="mb-3">
                        <label for="deadline" class="form-label fw-bold">Deadline <span class="text-danger">*</span></label>
                        <input type="date" name="deadline" id="deadline" class="form-control @error('deadline') is-invalid @enderror" 
                               required value="{{ old('deadline', $saving->deadline->format('Y-m-d')) }}">
                        @error('deadline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">Status</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ old('status', $saving->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ old('status', $saving->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Goal
                        </button>
                        <a href="{{ route('savings.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
