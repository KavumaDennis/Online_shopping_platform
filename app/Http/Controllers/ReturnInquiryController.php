<?php

namespace App\Http\Controllers;

use App\Models\ReturnInquiry;
use Illuminate\Http\Request;

class ReturnInquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'reason' => 'required|string|min:10',
        ]);

        ReturnInquiry::create([
            'user_id' => auth()->id(),
            'order_id' => $request->order_id,
            'product_id' => $request->product_id,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        // Send Email Notification
        try {
            \Illuminate\Support\Facades\Mail::to(config('mail.from.address'))
                ->send(new \App\Mail\InquirySubmitted(
                    auth()->user(),
                    'Return Inquiry',
                    'Return Inquiry for Order #' . $request->order_id,
                    $request->reason,
                    $request->order_id
                ));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Inquiry Email Failed: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Your return inquiry has been submitted successfully.');
    }
}
