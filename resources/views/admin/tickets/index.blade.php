@extends('admin.layouts.layout')

@section('title', 'Support Tickets - Admin Console')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Support Infrastructure</h1>
            <p class="text-sm text-gray-500 mt-1 uppercase tracking-widest font-black">Management of customer technical inquiries</p>
        </div>
    </div>

    <div class="bg-black/5 border border-dashed border-black/30 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class=" border-b border-gray-50 bg-gray-50/50">
                    <tr>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Customer</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Subject & Message</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Order Ref</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">State</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Logged On</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em] text-right">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($tickets as $ticket)
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-gray-900">{{ $ticket->user->name }}</div>
                            <div class="text-[10px] text-gray-400 font-black tracking-widest">{{ $ticket->user->email }}</div>
                        </td>
                        <td class="px-8 py-6 max-w-xs">
                            <div class="text-sm font-black text-gray-900 uppercase tracking-tight mb-1">{{ $ticket->subject }}</div>
                            <div class="text-xs text-gray-500 line-clamp-2 leading-relaxed">{{ $ticket->message }}</div>
                        </td>
                        <td class="px-8 py-6">
                            @if($ticket->order_id)
                                <a href="{{ route('admin.orders.show', $ticket->order_id) }}" class="text-[10px] font-black bg-black text-white px-3 py-1 uppercase tracking-widest hover:bg-primary-600 transition-all">
                                    #{{ $ticket->order_id }}
                                </a>
                            @else
                                <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest">General</span>
                            @endif
                        </td>
                        <td class="px-8 py-6">
                            @if($ticket->status === 'open')
                                <span class="text-[9px] font-black px-3 py-1 bg-green-100 text-green-700 uppercase tracking-widest border border-green-200">Processing</span>
                            @else
                                <span class="text-[9px] font-black px-3 py-1 bg-gray-100 text-gray-500 uppercase tracking-widest border border-gray-200">Terminal</span>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-xs font-bold text-gray-500 tabular-nums">
                            {{ $ticket->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-3">
                                @if($ticket->status === 'open')
                                <form action="{{ route('admin.tickets.update-status', $ticket) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="closed">
                                    <button type="submit" class="text-[10px] font-black bg-black text-white px-5 py-2.5 uppercase tracking-widest hover:bg-gray-800 transition-all">
                                        Mark Resolved
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.tickets.update-status', $ticket) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="open">
                                    <button type="submit" class="text-[10px] font-black border border-black text-black px-5 py-2.5 uppercase tracking-widest hover:bg-black hover:text-white transition-all">
                                        Reactivate
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center">
                            <div class="max-w-xs mx-auto">
                                <i data-lucide="shield-check" class="w-12 h-12 text-gray-100 mx-auto mb-4"></i>
                                <p class="text-gray-400 font-black uppercase tracking-[0.2em] text-[11px]">Inquiry buffer is empty</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tickets->hasPages())
        <div class="p-8 border-t border-gray-100 bg-gray-50/30">
            {{ $tickets->links() }}
        </div>
        @endif
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection
