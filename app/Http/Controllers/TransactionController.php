<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
{
    $userId = Auth::id();

    // Base query with filters
    $transactions = Transaction::where('user_id', $userId)
        ->when($request->from_date, function ($query, $fromDate) {
            $query->whereDate('transaction_date', '>=', $fromDate);
        })
        ->when($request->to_date, function ($query, $toDate) {
            $query->whereDate('transaction_date', '<=', $toDate);
        })
        ->when($request->account_id, function ($query, $accountId) {
            $query->where('account_id', $accountId);
        })
        ->when($request->category_id, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->latest()
        ->paginate(10) // 10 transactions per page
        ->withQueryString(); // preserve filter query params

    $accounts = Account::where('user_id', $userId)->latest()->get();
    $categories = Category::where('user_id', $userId)->latest()->get();

    return view('transactions.index', compact('transactions','accounts','categories'));
}

    public function store(Request $request)
    {
         $request->validate([
                'transaction_date' => 'required|date',
                'account_id'       => 'required|exists:accounts,id',
                'category_id'      => 'required|exists:categories,id',
                'amount'           => 'required|numeric|min:0.01',
                'note'             => 'nullable|string|max:500',
            ]);

        $category = Category::findOrFail($request->category_id);

            $transaction = new Transaction();
            $transaction->user_id = Auth::id();
            $transaction->account_id = $request->account_id;
            $transaction->category_id = $request->category_id;
            $transaction->transaction_date = $request->transaction_date;
            $transaction->amount = $request->amount;
            $transaction->note = $request->note;
            $transaction->save();
          

        $account = Account::findOrFail($request->account_id);

        if ($category->type === 'income') {
            $account->balance += $request->amount;
        } else {
            $account->balance -= $request->amount;
        }

        $account->save();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaction added successfully');
    }


    public function update(Request $request)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
