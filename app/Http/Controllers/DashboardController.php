<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $wallets = $user->wallets;
        $totalBalance = $wallets->sum('balance');
        $recentTransactions = $user->transactions()
            ->with(['category', 'wallet']) 
            ->latest('date') 
            ->take(5)        
            ->get();

        return view('dashboard', compact('user', 'wallets', 'totalBalance', 'recentTransactions'));
    }
}
