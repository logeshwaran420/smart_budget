<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index()
{
    $userId = auth()->id();

    $totalIncome = Transaction::where('user_id', $userId)
        ->whereHas('category', function ($q) {
            $q->where('type', 'income');
        })
        ->sum('amount');

    // TOTAL EXPENSE
    $totalExpense = Transaction::where('user_id', $userId)
        ->whereHas('category', function ($q) {
            $q->where('type', 'expense');
        })
        ->sum('amount');

    $totalBalance = $totalIncome - $totalExpense;

    $budgetCount = Budget::where('user_id',$userId)->count();

    $transactions = Transaction::with('category')
        ->where('user_id',$userId)
        ->latest()
        ->take(5)
        ->get();

    $budgets = Budget::with('category')
        ->where('user_id',$userId)
        ->get();

    return view('dashboard', compact(
        'totalIncome',
        'totalExpense',
        'totalBalance',
        'budgetCount',
        'transactions',
        'budgets'
    ));
}

    
}
