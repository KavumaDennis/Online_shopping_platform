<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = array_reduce($cart, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        $addresses = auth()->user()->addresses()->latest()->get();

        return view('checkout.index', compact('cart', 'total', 'addresses'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);
        if (count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $request->validate([
            'address_id' => 'required_without:manual_address|nullable|exists:addresses,id',
            'manual_name' => 'required_without:address_id|nullable|string|max:255',
            'manual_phone' => 'required_without:address_id|nullable|string|max:30',
            'manual_address' => 'required_without:address_id|nullable|string|max:255',
            'manual_city' => 'required_without:address_id|nullable|string|max:255',
            'payment_method' => 'required|string',
        ]);

        $total = array_reduce($cart, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);

        $shippingAddress = "";
        
        if ($request->filled('address_id')) {
            $address = \App\Models\Address::find($request->address_id);
            if ($address->user_id !== auth()->id()) {
                abort(403);
            }
            $shippingAddress = "{$address->name}, {$address->phone} | {$address->address_line}, {$address->city}";
        } else {
            $shippingAddress = "{$request->manual_name}, {$request->manual_phone} | {$request->manual_address}, {$request->manual_city}";
            
            // Save to address book if requested
            if ($request->has('save_address')) {
                auth()->user()->addresses()->create([
                    'name' => $request->manual_name,
                    'phone' => $request->manual_phone,
                    'address_line' => $request->manual_address,
                    'city' => $request->manual_city,
                    'is_default' => auth()->user()->addresses()->count() === 0
                ]);
            }
        }

        try {
            if ($request->payment_method === 'card') {
                session(['checkout_data' => [
                    'shipping_address' => $shippingAddress,
                    'payment_method' => 'card',
                    'total' => $total,
                    'cart' => $cart,
                    'user_id' => auth()->id()
                ]]);
                return redirect()->route('flutterwave.pay');
            }

            DB::transaction(function () use ($request, $cart, $total, $shippingAddress) {
                $user = auth()->user();

                // Payment Logic
                if ($request->payment_method === 'wallet') {
                    if ($user->wallet_balance < $total) {
                        throw new \Exception('Insufficient wallet balance!');
                    }

                    $user->decrement('wallet_balance', $total);

                    $user->walletTransactions()->create([
                        'amount' => $total,
                        'type' => 'debit',
                        'description' => 'Payment for Order #' . strtoupper(uniqid('ORD-')),
                    ]);
                }

                $order = Order::create([
                    'user_id' => $user->id,
                    'total_amount' => $total,
                    'status' => 'pending',
                    'shipping_address' => $shippingAddress,
                    'payment_method' => $request->payment_method,
                    'tracking_number' => 'TRK-' . strtoupper(uniqid()),
                ]);

                $order->statusHistories()->create([
                    'status' => 'Order Placed',
                    'comment' => 'Your order has been successfully placed and is pending confirmation.',
                ]);

                foreach ($cart as $id => $details) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $id,
                        'quantity' => $details['quantity'],
                        'price' => $details['price'],
                    ]);

                    // Reduce stock
                    Product::find($id)->decrement('stock', $details['quantity']);
                }
            });

            session()->forget('cart');
            return view('checkout.success');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Checkout failed: ' . $e->getMessage());
        }
    }

    public function direct(Product $product)
    {
        $cart = [
            $product->id => [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image_url,
                "slug" => $product->slug
            ]
        ];

        session()->put('cart', $cart);
        
        return redirect()->route('checkout.index');
    }
}
