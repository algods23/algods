<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    protected $categories = [
        'Food' => 'Food & Groceries',
        'Bills' => 'Bills & Utilities',
        'Transportation' => 'Transportation',
        'Rent' => 'Rent & Housing',
        'Entertainment' => 'Entertainment',
        'Healthcare' => 'Healthcare',
        'Education' => 'Education',
        'Shopping' => 'Shopping',
        'Other' => 'Other'
    ];

    /**
     * Display a listing of the budgets
     */
    public function index()
    {
        $budgets = Budget::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);

        return view('budgets.index', compact('budgets'));
    }

    /**
     * Show the form for creating a new budget
     */
    public function create()
    {
        return view('budgets.create', [
            'categories' => $this->categories,
            'periods' => ['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'yearly' => 'Yearly'],
        ]);
    }

    /**
     * Store a newly created budget in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', array_keys($this->categories)),
            'amount' => 'required|numeric|min:0.01',
            'period' => 'required|in:daily,weekly,monthly,yearly',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = Auth::id();

        Budget::create($validated);

        return redirect(route('budgets.index'))->with('success', 'Budget created successfully.');
    }

    /**
     * Display the specified budget
     */
    public function show(Budget $budget)
    {
        $this->authorize($budget);
        
        $expenses = $budget->expenses()->get();
        $spent = $budget->spent;

        return view('budgets.show', compact('budget', 'expenses', 'spent'));
    }

    /**
     * Show the form for editing the specified budget
     */
    public function edit(Budget $budget)
    {
        $this->authorize($budget);

        return view('budgets.edit', [
            'budget' => $budget,
            'categories' => $this->categories,
            'periods' => ['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly', 'yearly' => 'Yearly'],
        ]);
    }

    /**
     * Update the specified budget in storage
     */
    public function update(Request $request, Budget $budget)
    {
        $this->authorize($budget);

        $validated = $request->validate([
            'category' => 'required|in:' . implode(',', array_keys($this->categories)),
            'amount' => 'required|numeric|min:0.01',
            'period' => 'required|in:daily,weekly,monthly,yearly',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string|max:1000',
        ]);

        $budget->update($validated);

        return redirect(route('budgets.show', $budget))->with('success', 'Budget updated successfully.');
    }

    /**
     * Remove the specified budget from storage
     */
    public function destroy(Budget $budget)
    {
        $this->authorize($budget);

        $budget->delete();

        return redirect(route('budgets.index'))->with('success', 'Budget deleted successfully.');
    }

    /**
     * Authorize the user action
     */
    protected function authorize(Budget $budget)
    {
        if ($budget->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
