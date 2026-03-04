<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncomeController extends Controller
{
    private $categories = ['Salary', 'Business', 'Investment', 'Freelance', 'Bonus', 'Gift', 'Other'];

    public function index()
    {
        $incomes = Income::where('user_id', Auth::id())
            ->latest('date')
            ->paginate(15);
        
        return view('incomes.index', compact('incomes'));
    }

    public function create()
    {
        return view('incomes.create', ['categories' => $this->categories]);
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

        Income::create($validated);

        return redirect()->route('incomes.index')->with('success', 'Income added successfully!');
    }

    public function show(Income $income)
    {
        $this->authorize($income);
        return view('incomes.show', compact('income'));
    }

    public function edit(Income $income)
    {
        $this->authorize($income);
        return view('incomes.edit', compact('income'), ['categories' => $this->categories]);
    }

    public function update(Request $request, Income $income)
    {
        $this->authorize($income);

        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', $this->categories),
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);

        $income->update($validated);

        return redirect()->route('incomes.index')->with('success', 'Income updated successfully!');
    }

    public function destroy(Income $income)
    {
        $this->authorize($income);
        $income->delete();

        return redirect()->route('incomes.index')->with('success', 'Income deleted successfully!');
    }

    private function authorize(Income $income)
    {
        if ($income->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
