@extends('layouts.app')

@section('title', 'Expenses - SmartFinance Tracker')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold text-dark mb-0">
        <i class="fas fa-arrow-alt-circle-up text-danger me-2"></i>Expense Management
    </h1>
    <a href="{{ route('expenses.create') }}" class="btn btn-danger">
        <i class="fas fa-plus me-1"></i>Add Expense
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Amount</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($expenses as $expense)
                    <tr>
                        <td>{{ $expense->date->format('M d, Y') }}</td>
                        <td><span class="badge bg-light text-dark">{{ $expense->category }}</span></td>
                        <td><strong class="text-danger">-${{ number_format($expense->amount, 2) }}</strong></td>
                        <td>{{ $expense->description ?? '-' }}</td>
                        <td>
                            <a href="{{ route('expenses.show', $expense) }}" class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this expense?')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No expense records found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($expenses->hasPages())
    <nav class="mt-4">
        {{ $expenses->links() }}
    </nav>
@endif
@endsection
