<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function create(Request $request)
    {
        $user = Auth::user();
        $wallets = $user->wallets;
        $categories = $user->categories()->get(); 
        $type = $request->query('type', 'expense'); 
        if ($type === 'transfer') $type = 'expense';

        return view('transactions.create', compact('wallets', 'categories', 'type'));
    }

    public function createTransfer()
    {
        $user = Auth::user();
        $wallets = $user->wallets;
        return view('transactions.transfer', compact('wallets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'date' => 'required|date',
            'type' => 'required|in:income,expense,transfer',
            'wallet_id' => 'required|exists:wallets,id', 
            'category_id' => 'required_unless:type,transfer|nullable|exists:categories,id',
            
            'destination_wallet_id' => 'required_if:type,transfer|nullable|exists:wallets,id|different:wallet_id',
        ]);

        DB::transaction(function () use ($request) {
            $user = Auth::user();
            
            Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $request->wallet_id,
                'destination_wallet_id' => $request->type === 'transfer' ? $request->destination_wallet_id : null,
                'category_id' => $request->type === 'transfer' ? null : $request->category_id,
                'type' => $request->type,
                'amount' => $request->amount,
                'date' => $request->date,
                'description' => $request->description,
            ]);

            $wallet = Wallet::findOrFail($request->wallet_id);

            if ($request->type === 'income') {
                $wallet->increment('balance', $request->amount);
            
            } elseif ($request->type === 'expense') {
                $wallet->decrement('balance', $request->amount);
            
            } elseif ($request->type === 'transfer') {
                $destWallet = Wallet::findOrFail($request->destination_wallet_id);
                
                $wallet->decrement('balance', $request->amount);
                $destWallet->increment('balance', $request->amount);
            }
        });

        return redirect()->route('dashboard')->with('success', 'Transaction recorded successfully!');
    }
}
