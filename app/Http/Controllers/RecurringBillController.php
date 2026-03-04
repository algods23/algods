<?php

namespace App\Http\Controllers;

use App\Models\RecurringBill;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecurringBillController extends Controller
{
    protected $categories = [
        'Utilities' => 'Utilities (Water, Electricity, Gas)',
        'Internet' => 'Internet & Telecom',
        'Rent' => 'Rent & Housing',
        'Insurance' => 'Insurance',
        'Subscriptions' => 'Subscriptions (Netflix, etc)',
        'Loans' => 'Loan Payments',
        'Medical' => 'Medical & Healthcare',
        'Other' => 'Other Bills',
    ];

    protected $frequencies = [
        'daily' => 'Daily',
        'weekly' => 'Weekly',
        'bi-weekly' => 'Bi-Weekly (Every 2 weeks)',
        'monthly' => 'Monthly',
        'quarterly' => 'Quarterly (Every 3 months)',
        'yearly' => 'Yearly/Annually',
    ];

    /**
     * Display a listing of recurring bills
     */
    public function index()
    {
        $bills = RecurringBill::where('user_id', Auth::id())
                             ->orderBy('next_deduction_date', 'asc')
                             ->paginate(10);

        $upcomingBills = RecurringBill::where('user_id', Auth::id())
                                     ->where('status', 'active')
                                     ->where('next_deduction_date', '<=', now()->addDays(7))
                                     ->count();

        $totalMonthly = RecurringBill::where('user_id', Auth::id())
                                    ->where('status', 'active')
                                    ->sum('amount');

        return view('recurring-bills.index', compact('bills', 'upcomingBills', 'totalMonthly'));
    }

    /**
     * Show the form for creating a new recurring bill
     */
    public function create()
    {
        return view('recurring-bills.create', [
            'categories' => $this->categories,
            'frequencies' => $this->frequencies,
        ]);
    }

    /**
     * Store a newly created recurring bill
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'bill_name' => 'required|string|max:100',
            'category' => 'required|in:' . implode(',', array_keys($this->categories)),
            'amount' => 'required|numeric|min:0.01',
            'frequency' => 'required|in:daily,weekly,bi-weekly,monthly,quarterly,yearly',
            'due_date' => 'required|integer|min:1|max:31',
            'auto_deduct' => 'boolean',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = Auth::id();
        
        // Calculate next deduction date
        $startDate = Carbon::parse($validated['start_date']);
        $validated['next_deduction_date'] = $startDate;

        RecurringBill::create($validated);

        return redirect(route('recurring-bills.index'))->with('success', 'Recurring bill created successfully!');
    }

    /**
     * Display the specified recurring bill
     */
    public function show(RecurringBill $recurringBill)
    {
        $this->authorize($recurringBill);
        
        $expenses = $recurringBill->user->expenses()
                                 ->where('description', 'like', "%{$recurringBill->bill_name}%")
                                 ->orderBy('date', 'desc')
                                 ->limit(10)
                                 ->get();

        return view('recurring-bills.show', compact('recurringBill', 'expenses'));
    }

    /**
     * Show the form for editing the specified recurring bill
     */
    public function edit(RecurringBill $recurringBill)
    {
        $this->authorize($recurringBill);

        return view('recurring-bills.edit', [
            'bill' => $recurringBill,
            'categories' => $this->categories,
            'frequencies' => $this->frequencies,
        ]);
    }

    /**
     * Update the specified recurring bill
     */
    public function update(Request $request, RecurringBill $recurringBill)
    {
        $this->authorize($recurringBill);

        $validated = $request->validate([
            'bill_name' => 'required|string|max:100',
            'category' => 'required|in:' . implode(',', array_keys($this->categories)),
            'amount' => 'required|numeric|min:0.01',
            'frequency' => 'required|in:daily,weekly,bi-weekly,monthly,quarterly,yearly',
            'due_date' => 'required|integer|min:1|max:31',
            'auto_deduct' => 'boolean',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:active,paused,cancelled',
            'description' => 'nullable|string|max:1000',
        ]);

        $recurringBill->update($validated);

        return redirect(route('recurring-bills.show', $recurringBill))->with('success', 'Recurring bill updated successfully!');
    }

    /**
     * Remove the specified recurring bill
     */
    public function destroy(RecurringBill $recurringBill)
    {
        $this->authorize($recurringBill);

        $recurringBill->delete();

        return redirect(route('recurring-bills.index'))->with('success', 'Recurring bill deleted successfully!');
    }

    /**
     * Process deduction for a specific bill
     */
    public function processDeduction(RecurringBill $recurringBill)
    {
        $this->authorize($recurringBill);

        if ($recurringBill->processDeduction()) {
            return redirect()->back()->with('success', 'Bill deducted successfully!');
        }

        return redirect()->back()->with('error', 'Unable to process deduction.');
    }

    /**
     * Authorize the user action
     */
    protected function authorize(RecurringBill $bill)
    {
        if ($bill->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
    }
}
