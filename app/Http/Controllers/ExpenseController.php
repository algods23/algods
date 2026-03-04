<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    private $categories = ['Food', 'Bills', 'Transportation', 'Rent', 'Entertainment', 'Healthcare', 'Education', 'Shopping', 'Other'];

    public function index()
    {
        $expenses = Expense::where('user_id', Auth::id())
            ->latest('date')
            ->paginate(15);
        
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('expenses.create', ['categories' => $this->categories]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', $this->categories),
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);

        $validated['user_id'] = Auth::id();

        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded successfully!');
    }

    public function show(Expense $expense)
    {
        $this->authorize($expense);
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        $this->authorize($expense);
        return view('expenses.edit', compact('expense'), ['categories' => $this->categories]);
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorize($expense);

        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', $this->categories),
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully!');
    }

    public function destroy(Expense $expense)
    {
        $this->authorize($expense);
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully!');
    }

    private function authorize(Expense $expense)
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
