@extends('layouts.app')

@section('title', 'Income - SmartFinance Tracker')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold text-dark mb-0">
        <i class="fas fa-arrow-alt-circle-down text-success me-2"></i>Income Management
    </h1>
    <a href="{{ route('incomes.create') }}" class="btn btn-success">
        <i class="fas fa-plus me-1"></i>Add Income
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
                @forelse ($incomes as $income)
                    <tr>
                        <td>{{ $income->date->format('M d, Y') }}</td>
                        <td><span class="badge bg-light text-dark">{{ $income->category }}</span></td>
                        <td><strong class="text-success">+${{ number_format($income->amount, 2) }}</strong></td>
                        <td>{{ $income->description ?? '-' }}</td>
                        <td>
                            <a href="{{ route('incomes.show', $income) }}" class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('incomes.edit', $income) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('incomes.destroy', $income) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this income?')" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No income records found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
@if ($incomes->hasPages())
    <nav class="mt-4">
        {{ $incomes->links() }}
    </nav>
@endif
@endsection
