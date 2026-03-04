@extends('layouts.app')

@section('title', 'Add Recurring Bill')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-calendar-check text-warning me-2"></i>Create Recurring Bill
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('recurring-bills.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="bill_name" class="form-label fw-bold">Bill Name <span class="text-danger">*</span></label>
                        <input type="text" name="bill_name" id="bill_name" class="form-control @error('bill_name') is-invalid @enderror" 
                               placeholder="e.g., Internet Bill, Electric Bill" required value="{{ old('bill_name') }}">
                        @error('bill_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                        <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="amount" class="form-label fw-bold">Amount <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="amount" id="amount" class="form-control @error('amount') is-invalid @enderror" 
                                   step="0.01" min="0" placeholder="0.00" required value="{{ old('amount') }}">
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="frequency" class="form-label fw-bold">Frequency <span class="text-danger">*</span></label>
                            <select name="frequency" id="frequency" class="form-select @error('frequency') is-invalid @enderror" required>
                                <option value="">Select frequency</option>
                                @foreach($frequencies as $key => $label)
                                    <option value="{{ $key }}" {{ old('frequency') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('frequency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label fw-bold">Due Day of Month <span class="text-danger">*</span></label>
                            <input type="number" name="due_date" id="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                                   min="1" max="31" placeholder="e.g., 1, 15, 30" required value="{{ old('due_date') }}">
                            <small class="text-muted">Day of month (1-31)</small>
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-bold">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                                   required value="{{ old('start_date', date('Y-m-d')) }}">
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-bold">End Date (Optional)</label>
                            <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                                   value="{{ old('end_date') }}">
                            <small class="text-muted">Leave empty if ongoing</small>
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="auto_deduct" id="auto_deduct" 
                                   value="1" {{ old('auto_deduct', 1) ? 'checked' : '' }}>
                            <label class="form-check-label" for="auto_deduct">
                                <strong>Auto-deduct from savings</strong>
                                <small class="text-muted d-block">Automatically create an expense on the due date</small>
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Description (Optional)</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3" placeholder="Add notes about this bill">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>How it works:</strong> This bill will automatically deduct from your savings on the scheduled date.
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i>Create Recurring Bill
                        </button>
                        <a href="{{ route('recurring-bills.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
