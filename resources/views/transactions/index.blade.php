@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Finance Tracker</h1>
        
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <div class="text-blue-600 text-sm font-semibold">Total Income</div>
                <div class="text-2xl font-bold text-blue-900">${{ number_format($totalIncome, 2) }}</div>
            </div>
            
            <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                <div class="text-red-600 text-sm font-semibold">Total Expenses</div>
                <div class="text-2xl font-bold text-red-900">${{ number_format($totalExpenses, 2) }}</div>
            </div>
            
            <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                <div class="text-green-600 text-sm font-semibold">Total Savings</div>
                <div class="text-2xl font-bold text-green-900">${{ number_format($totalSavings, 2) }}</div>
            </div>
        </div>

        <a href="{{ route('transactions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-6 inline-block">
            + Add Transaction
        </a>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Date</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Type</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Category</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Description</th>
                    <th class="px-6 py-3 text-right text-sm font-semibold text-gray-700">Amount</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $transaction->date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                                @if($transaction->type === 'income') bg-blue-100 text-blue-800
                                @elseif($transaction->type === 'expense') bg-red-100 text-red-800
                                @else bg-green-100 text-green-800
                                @endif
                            ">
                                {{ ucfirst($transaction->type) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $transaction->category }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->description ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-right font-semibold
                            @if($transaction->type === 'expense') text-red-600
                            @elseif($transaction->type === 'income') text-blue-600
                            @else text-green-600
                            @endif
                        ">
                            {{ $transaction->type === 'expense' ? '-' : '+' }}${{ number_format($transaction->amount, 2) }}
                        </td>
                        <td class="px-6 py-4 text-sm text-center">
                            <a href="{{ route('transactions.edit', $transaction) }}" class="text-blue-600 hover:text-blue-800 mr-3">Edit</a>
                            <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            No transactions yet. <a href="{{ route('transactions.create') }}" class="text-blue-600 hover:text-blue-800">Create one</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
