<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{

    public function index()
    {
       $userId = Auth::id();

        $accounts = Account::where('user_id',$userId)->get();

        return view('accounts.index', compact('accounts'));
    }

    public function store(Request $request)
    {
          $request->validate([
                'name' => 'required|string|max:255',
                'balance' => 'nullable|numeric|min:0',
            ]);

        $account = new Account();
        $account->user_id = Auth::id();
        $account->name = $request->name;
        $account->balance = $request->balance ?? 0.00;
        $account->save();

           return redirect()
        ->route('accounts.index')
        ->with('success', 'Account created successfully!');


    }

    public function update(Request $request)
    {
        $account = Account::findOrFail($request->id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'balance' => 'nullable|numeric|min:0',
        ]);

        $account->name = $request->name;
        $account->balance = $request->balance;
        $account->save();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account updated successfully');
    }


    public function destroy($id)
    {
        $account = Account::findOrFail($id);

        $account->delete();

        return redirect()
            ->route('accounts.index')
            ->with('success', 'Account deleted successfully');
    }
}
