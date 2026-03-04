@extends('layouts.app')

@section('title', 'Edit Recurring Bill')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-light border-bottom">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-edit text-warning me-2"></i>Edit Recurring Bill
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('recurring-bills.update', $bill) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="bill_name" class="form-label fw-bold">Bill Name <span class="text-danger">*</span></label>
                        <input type="text" name="bill_name" id="bill_name" class="form-control @error('bill_name') is-invalid @enderror" 
                               required value="{{ old('bill_name', $bill->bill_name) }}">
                        @error('bill_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                        <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                            @foreach($categories as $key => $label)
                                <option value="{{ $key }}" {{ old('category', $bill->category) === $key ? 'selected' : '' }}>{{ $label }}</option>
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
                                   step="0.01" min="0" required value="{{ old('amount', $bill->amount) }}">
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="frequency" class="form-label fw-bold">Frequency <span class="text-danger">*</span></label>
                            <select name="frequency" id="frequency" class="form-select @error('frequency') is-invalid @enderror" required>
                                @foreach($frequencies as $key => $label)
                                    <option value="{{ $key }}" {{ old('frequency', $bill->frequency) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('frequency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label fw-bold">Due Day of Month <span class="text-danger">*</span></label>
                            <input type="number" name="due_date" id="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                                   min="1" max="31" required value="{{ old('due_date', $bill->due_date) }}">
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label fw-bold">Start Date <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                                   required value="{{ old('start_date', $bill->start_date->format('Y-m-d')) }}">
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label fw-bold">End Date (Optional)</label>
                            <input type="date" name="end_date" id="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                                   value="{{ old('end_date', $bill->end_date?->format('Y-m-d')) }}">
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-bold">Status</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" {{ old('status', $bill->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="paused" {{ old('status', $bill->status) === 'paused' ? 'selected' : '' }}>Paused</option>
                                <option value="cancelled" {{ old('status', $bill->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="auto_deduct" class="form-label fw-bold">Auto-deduct</label>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="auto_deduct" id="auto_deduct" 
                                       value="1" {{ old('auto_deduct', $bill->auto_deduct) ? 'checked' : '' }}>
                                <label class="form-check-label" for="auto_deduct">
                                    Automatically deduct from savings
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Description (Optional)</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3">{{ old('description', $bill->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-calendar me-2"></i>
                        <strong>Last deducted:</strong> {{ $bill->last_deducted_date?->format('M d, Y') ?? 'Never' }}<br>
                        <strong>Next deduction:</strong> {{ $bill->next_deduction_date->format('M d, Y') }}
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i>Update Bill
                        </button>
                        <a href="{{ route('recurring-bills.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
