@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-md">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Transaction</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('transactions.update', $transaction) }}" method="POST" class="bg-white rounded-lg shadow-lg p-6">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="type" class="block text-gray-700 font-semibold mb-2">Type *</label>
            <select name="type" id="type" class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('type') border-red-500 @enderror" required>
                <option value="">Select Type</option>
                <option value="income" {{ old('type', $transaction->type) === 'income' ? 'selected' : '' }}>Income</option>
                <option value="expense" {{ old('type', $transaction->type) === 'expense' ? 'selected' : '' }}>Expense</option>
                <option value="saving" {{ old('type', $transaction->type) === 'saving' ? 'selected' : '' }}>Saving</option>
            </select>
            @error('type')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="category" class="block text-gray-700 font-semibold mb-2">Category *</label>
            <input type="text" name="category" id="category" placeholder="e.g., Groceries, Salary, Bonus" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('category') border-red-500 @enderror" 
                   value="{{ old('category', $transaction->category) }}" required>
            @error('category')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="amount" class="block text-gray-700 font-semibold mb-2">Amount *</label>
            <div class="flex items-center">
                <span class="text-gray-500 mr-2">$</span>
                <input type="number" name="amount" id="amount" placeholder="0.00" step="0.01" min="0" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('amount') border-red-500 @enderror" 
                       value="{{ old('amount', $transaction->amount) }}" required>
            </div>
            @error('amount')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea name="description" id="description" placeholder="Optional notes about this transaction" 
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('description') border-red-500 @enderror" 
                      rows="3">{{ old('description', $transaction->description) }}</textarea>
            @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-6">
            <label for="date" class="block text-gray-700 font-semibold mb-2">Date *</label>
            <input type="date" name="date" id="date" 
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg @error('date') border-red-500 @enderror" 
                   value="{{ old('date', $transaction->date->format('Y-m-d')) }}" required>
            @error('date')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Update Transaction
            </button>
            <a href="{{ route('transactions.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-center">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
