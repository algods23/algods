<?php

namespace App\Http\Controllers;

use App\Models\Saving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingsController extends Controller
{
    public function index()
    {
        $savings = Saving::where('user_id', Auth::id())
            ->latest('created_at')
            ->paginate(15);
        
        return view('savings.index', compact('savings'));
    }

    public function create()
    {
        return view('savings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'goal_name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:0.01',
            'deadline' => 'required|date|after:today',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['current_amount'] = 0;
        $validated['status'] = 'active';

        Saving::create($validated);

        return redirect()->route('savings.index')->with('success', 'Savings goal created successfully!');
    }

    public function show(Saving $saving)
    {
        $this->authorize($saving);
        return view('savings.show', compact('saving'));
    }

    public function edit(Saving $saving)
    {
        $this->authorize($saving);
        return view('savings.edit', compact('saving'));
    }

    public function update(Request $request, Saving $saving)
    {
        $this->authorize($saving);

        $validated = $request->validate([
            'goal_name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:0.01',
            'current_amount' => 'required|numeric|min:0',
            'deadline' => 'required|date',
            'status' => 'required|in:active,completed',
        ]);

        $saving->update($validated);

        return redirect()->route('savings.index')->with('success', 'Savings goal updated successfully!');
    }

    public function destroy(Saving $saving)
    {
        $this->authorize($saving);
        $saving->delete();

        return redirect()->route('savings.index')->with('success', 'Savings goal deleted successfully!');
    }

    public function complete(Saving $saving)
    {
        $this->authorize($saving);
        
        $saving->update([
            'status' => 'completed',
            'current_amount' => $saving->target_amount,
        ]);

        return redirect()->route('savings.index')->with('success', 'Savings goal marked as completed!');
    }

    private function authorize(Saving $saving)
    {
        if ($saving->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
