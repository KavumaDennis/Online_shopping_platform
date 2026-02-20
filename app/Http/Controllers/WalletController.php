<?php

namespace App\Http\Controllers;

use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ]);

        $user = auth()->user();
        $amount = $request->amount;

        $user->increment('wallet_balance', $amount);

        $user->walletTransactions()->create([
            'amount' => $amount,
            'type' => 'credit',
            'description' => 'Wallet Top-up',
        ]);

        return redirect()->back()->with('success', 'UGX ' . number_format($amount) . ' added to your wallet!');
    }
}
