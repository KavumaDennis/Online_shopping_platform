<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $orders = $user->orders()->with('items.product')->latest()->get();
        $addresses = $user->addresses()->latest()->get();
        $tickets = $user->supportTickets()->latest()->get();
        $transactions = $user->walletTransactions()->latest()->get();
        $products = $user->products()->with('category')->latest()->get();
        $redeemedGiftCards = $user->redeemedGiftCards()->latest()->get();
        $incomingGiftCards = \App\Models\GiftCard::where('recipient_email', $user->email)
            ->where('is_redeemed', false)
            ->latest()
            ->get();
        $categories = Category::all();

        return view('dashboard', compact('orders', 'addresses', 'tickets', 'transactions', 'products', 'redeemedGiftCards', 'incomingGiftCards', 'categories'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
}
