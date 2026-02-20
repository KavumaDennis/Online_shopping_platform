<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'order_id' => 'nullable|string|max:255',
        ]);

        auth()->user()->supportTickets()->create([
            'subject' => $request->subject,
            'message' => $request->message,
            'order_id' => $request->order_id,
            'status' => 'open',
        ]);

        return redirect()->back()->with('success', 'Support ticket submitted successfully!');
    }
}
