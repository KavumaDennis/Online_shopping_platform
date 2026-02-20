<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class FlutterwaveController extends Controller
{
    public function pay()
    {
        $data = session('checkout_data');
        if (!$data) {
            return redirect()->route('checkout.index')->with('error', 'Session expired or invalid checkout data.');
        }

        $reference = 'FLW-' . strtoupper(uniqid());
        
        // Store reference in session for callback verification
        session(['flw_reference' => $reference]);

        $payload = [
            'tx_ref' => $reference,
            'amount' => $data['total'],
            'currency' => 'UGX',
            'redirect_url' => route('flutterwave.callback'),
            'customer' => [
                'email' => auth()->user()->email,
                'name' => auth()->user()->name,
                'phonenumber' => auth()->user()->phone ?? '0000000000',
            ],
            'customizations' => [
                'title' => 'ShopModern Payment',
                'description' => 'Payment for order items',
                'logo' => asset('logo.png'),
            ]
        ];

        $response = Http::withToken(config('services.flutterwave.secret_key') ?? env('FLW_SECRET_KEY'))
            ->post('https://api.flutterwave.com/v3/payments', $payload);

        if ($response->successful()) {
            return redirect($response->json()['data']['link']);
        }

        return redirect()->route('checkout.index')->with('error', 'Flutterwave initiation failed: ' . $response->json()['message']);
    }

    public function callback(Request $request)
    {
        $status = $request->status;
        $tx_ref = $request->tx_ref;
        $transaction_id = $request->transaction_id;

        if ($status == 'cancelled') {
            return redirect()->route('checkout.index')->with('error', 'Payment was cancelled.');
        }

        if ($status != 'successful') {
            return redirect()->route('checkout.index')->with('error', 'Payment was not successful.');
        }

        // Verify transaction
        $response = Http::withToken(config('services.flutterwave.secret_key') ?? env('FLW_SECRET_KEY'))
            ->get("https://api.flutterwave.com/v3/transactions/{$transaction_id}/verify");

        $verification = $response->json();

        if ($verification['status'] === 'success' && 
            $verification['data']['status'] === 'successful' && 
            $verification['data']['amount'] >= session('checkout_data')['total'] && 
            $verification['data']['currency'] === 'UGX') {
            
            return $this->finalizeOrder($transaction_id);
        }

        return redirect()->route('checkout.index')->with('error', 'Payment verification failed.');
    }

    protected function finalizeOrder($transactionId)
    {
        $data = session('checkout_data');
        
        try {
            DB::transaction(function () use ($data, $transactionId) {
                $user = auth()->user();
                
                $order = Order::create([
                    'user_id' => $user->id,
                    'total_amount' => $data['total'],
                    'status' => 'pending',
                    'shipping_address' => $data['shipping_address'],
                    'payment_method' => 'card',
                    'tracking_number' => 'TRK-' . strtoupper(uniqid()),
                    'payment_id' => $transactionId, // Store transaction ID
                ]);

                $order->statusHistories()->create([
                    'status' => 'Order Placed',
                    'comment' => 'Your order has been successfully placed via Flutterwave and is pending confirmation.',
                ]);

                foreach ($data['cart'] as $id => $details) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $id,
                        'quantity' => $details['quantity'],
                        'price' => $details['price'],
                    ]);

                    Product::find($id)->decrement('stock', $details['quantity']);
                }
            });

            session()->forget(['cart', 'checkout_data', 'flw_reference']);
            return view('checkout.success');

        } catch (\Exception $e) {
            return redirect()->route('checkout.index')->with('error', 'Failed to save order after payment: ' . $e->getMessage());
        }
    }
}
