<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $userId = Auth::id();

    $query = Budget::where('user_id', $userId)
                    ->with('category');

    /*
    |--------------------------------------------------------------------------
    | Filters
    |--------------------------------------------------------------------------
    */

    // Category filter
    if ($request->filled('category_id')) {
        $query->where('category_id', $request->category_id);
    }

    // Month filter
    if ($request->filled('month')) {
        $query->where('month', $request->month);
    }

    // Year filter
    if ($request->filled('year')) {
        $query->where('year', $request->year);
    }

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    $budgets = $query->latest()
                     ->paginate(10)
                     ->withQueryString();

    $categories = Category::where('user_id', $userId)->get();

    /*
    |--------------------------------------------------------------------------
    | Calculate Spending
    |--------------------------------------------------------------------------
    */
    foreach ($budgets as $budget) {

        $spent = Transaction::where('user_id', $userId)
            ->where('category_id', $budget->category_id)
            ->whereMonth('transaction_date', $budget->month)
            ->whereYear('transaction_date', $budget->year)
            ->sum('amount');

        $budget->spent = $spent;

        $budget->remaining = max(
            $budget->amount_limit - $spent,
            0
        );

        $budget->percent_used = $budget->amount_limit > 0
            ? min(100, ($spent / $budget->amount_limit) * 100)
            : 0;
    }

    return view('budgets.index', compact('budgets', 'categories'));
}

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'amount_limit' => 'required|numeric|min:0',
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $exists = Budget::where('user_id', Auth::id())
            ->where('category_id', $request->category_id)
            ->where('month', $request->month)
            ->where('year', $request->year)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Budget already exists for this category and period.');
        }

        Budget::create([
            'user_id'      => Auth::id(),
            'category_id'  => $request->category_id,
            'amount_limit' => $request->amount_limit,
            'month'        => $request->month,
            'year'         => $request->year,
        ]);

        return redirect()
            ->route('budgets.index')
            ->with('success', 'Budget created successfully.');
    }

    public function update(Request $request)
{
    $request->validate([
        'category_id'  => 'required|exists:categories,id',
        'amount_limit' => 'required|numeric|min:0',
        'month'        => 'required|integer|min:1|max:12',
        'year'         => 'required|integer|min:2000|max:2100',
    ]);

    $budget = Budget::where('id', $request->id)
                ->where('user_id', Auth::id()) // security check
                ->firstOrFail();

    $budget->update([
        'category_id'  => $request->category_id,
        'amount_limit' => $request->amount_limit,
        'month'        => $request->month,
        'year'         => $request->year,
    ]);

    return redirect()
            ->route('budgets.index')
            ->with('success', 'Budget updated successfully.');
}

  public function destroy( $id)
{
    $budget = Budget::where('user_id', auth()->id())
                    ->findOrFail($id);

    $budget->delete();

    return redirect()
            ->route('budgets.index')
            ->with('success', 'Budget deleted successfully');
}
}
