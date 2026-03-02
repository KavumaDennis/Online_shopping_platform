<?php

namespace App\Http\Controllers;

use App\Models\GiftCard;
use App\Mail\GiftCardSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class GiftCardController extends Controller
{
    public function purchase(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1000',
            'recipient_email' => 'required|email',
            'message' => 'nullable|string|max:500',
        ]);

        $user = auth()->user();
        $amount = $request->amount;

        if ($user->wallet_balance < $amount) {
            return redirect()->back()->with('error', 'Insufficient wallet balance to complete this gift purchase.');
        }

        try {
            DB::transaction(function () use ($user, $amount, $request) {
                // Deduct from wallet
                $user->decrement('wallet_balance', $amount);

                // Create transaction record
                $user->walletTransactions()->create([
                    'amount' => $amount,
                    'type' => 'debit',
                    'description' => "Gift Card Purchase for {$request->recipient_email}",
                ]);

                // Generate Gift Card
                $giftCard = GiftCard::create([
                    'code' => strtoupper(Str::random(16)),
                    'amount' => $amount,
                    'purchaser_id' => $user->id,
                    'recipient_email' => $request->recipient_email,
                    'message' => $request->message,
                    'is_purchased' => true,
                ]);

                // Send Email Notification
                Mail::to($request->recipient_email)->send(new GiftCardSent($giftCard, $request->message));
            });

            return redirect()->back()->with('success', "Success! Your gift card of UGX " . number_format($amount) . " has been sent to {$request->recipient_email}.");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Purchase failed. Please try again later.');
        }
    }

    public function redeem(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:16',
        ]);

        $code = strtoupper($request->code);
        $giftCard = GiftCard::where('code', $code)->first();

        if (!$giftCard) {
            return redirect()->back()->with('error', 'The provided gift card code is invalid or does not exist.');
        }

        if ($giftCard->is_redeemed) {
            return redirect()->back()->with('error', 'This gift card has already been redeemed.');
        }

        try {
            DB::transaction(function () use ($giftCard) {
                $user = auth()->user();
                $amount = $giftCard->amount;

                // Mark gift card as redeemed
                $giftCard->update([
                    'is_redeemed' => true,
                    'redeemer_id' => $user->id,
                    'redeemed_at' => now(),
                ]);

                // Increment user wallet balance
                $user->increment('wallet_balance', $amount);

                // Create a wallet transaction record
                $user->walletTransactions()->create([
                    'amount' => $amount,
                    'type' => 'credit',
                    'description' => "Gift Card Redemption: {$giftCard->code}",
                ]);
            });

            return redirect()->back()->with('success', "Success! UGX " . number_format($giftCard->amount) . " has been added to your wallet.");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Redemption failed. Please try again later.');
        }
    }

    public function claim($code)
    {
        $code = strtoupper($code);
        
        if (auth()->guest()) {
            session(['pending_gift_card' => $code]);
            return redirect()->route('login')->with('info', 'Secure synchronization sequence detected. Please authenticate to finalize the credit transfer.');
        }

        $giftCard = GiftCard::where('code', $code)->first();

        if (!$giftCard) {
            return redirect()->route('dashboard')->with('error', 'The provided synchronization sequence is invalid.');
        }

        if ($giftCard->is_redeemed) {
            return redirect()->route('dashboard')->with('error', 'This sequence has already been synchronized.');
        }

        // We can just re-use the redeem logic or redirect to redeem
        // For best UX, let's process it here and redirect to dashboard
        return $this->redeem(new Request(['code' => $code]));
    }
}
