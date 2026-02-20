<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $orders = \App\Models\Order::all();
        
        foreach ($orders as $order) {
            // Check if order has no history
            if ($order->statusHistories()->count() === 0) {
                // 1. Create Order Placed entry
                $order->statusHistories()->create([
                    'status' => 'Order Placed',
                    'comment' => 'Your order has been successfully placed and is pending confirmation.',
                    'created_at' => $order->created_at,
                    'updated_at' => $order->created_at
                ]);

                // 2. If status is not pending, create another entry for the current status
                if (strtolower($order->status) !== 'pending') {
                    $comments = [
                        'processing' => 'Your order is being prepared and packed in our warehouse.',
                        'shipped' => 'Great news! Your order has been handed over to our delivery partner and is on its way.',
                        'delivered' => 'Package successfully delivered. We hope you enjoy your purchase!',
                        'cancelled' => 'Unfortunately, this order has been cancelled and returned to the seller.',
                        'failed' => 'Despite our attempt(s), our delivery agent was unable to deliver the item/order. Therefore, we have cancelled the item/order and returned it to the seller.'
                    ];

                    $comment = $comments[strtolower($order->status)] ?? "Order status updated to {$order->status}.";

                    $order->statusHistories()->create([
                        'status' => ucfirst($order->status),
                        'comment' => $comment,
                        'created_at' => $order->updated_at,
                        'updated_at' => $order->updated_at
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No easy way to reverse this without deleting history entries we just added
    }
};
