@extends('admin.layouts.layout')

@section('content')
<div class="space-y-10">
    <div class="flex justify-between items-end">
        <div>
            <h2 class="text-3xl font-black text-gray-900 tracking-tighter uppercase">Gift Card </h2>
            <p class="text-gray-500 font-bold text-[10px] uppercase tracking-[0.2em] mt-2">Generate and manage unique credit synchronization sequences.</p>
        </div>
        <button onclick="document.getElementById('generateModal').classList.remove('hidden')" class="bg-black text-white px-8 py-3 font-black text-[10px] uppercase tracking-widest hover:bg-zinc-800 transition-all">
            Generate Sequences
        </button>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-8 border border-black/20 shadow-sm">
            <p class="text-[10px] font-black text-gray-400  uppercase tracking-widest mb-2">Total Generated</p>
            <p class="text-3xl font-black text-gray-900">{{ \App\Models\GiftCard::count() }}</p>
        </div>
        <div class="bg-green-50 p-8 border border-black/20 shadow-sm">
            <p class="text-[10px] font-black text-green-600 uppercase tracking-widest mb-2">Total Redeemed</p>
            <p class="text-3xl font-black text-green-700">{{ \App\Models\GiftCard::where('is_redeemed', true)->count() }}</p>
        </div>
        <div class="bg-zinc-900 p-8 border border-zinc-800 shadow-sm">
            <p class="text-[10px] font-black text-zinc-500 uppercase tracking-widest mb-2">Available Value</p>
            <p class="text-3xl font-black text-white">UGX {{ number_format(\App\Models\GiftCard::where('is_redeemed', false)->sum('amount')) }}</p>
        </div>
    </div>

    <!-- Search & Filter (Simplified) -->
    <div class="bg-black/5 border border-dashed border-black/30 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50/50 border-b border-gray-50">
                <tr>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-widest">Sequence Code</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-widest">Amount</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-widest">State</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-widest">Origins / Target</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-widest">Redeemer</th>
                    <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-widest">Sync Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($giftCards as $card)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-6">
                        <span class="font-mono font-black text-gray-900 tracking-widest">{{ $card->code }}</span>
                    </td>
                    <td class="px-8 py-6 font-bold text-gray-900">UGX {{ number_format($card->amount) }}</td>
                    <td class="px-8 py-6">
                        <div class="flex flex-col gap-1">
                            @if($card->is_redeemed)
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-[9px] font-black uppercase tracking-widest rounded-sm w-fit">Redeemed</span>
                            @else
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-[9px] font-black uppercase tracking-widest rounded-sm w-fit">Active</span>
                            @endif
                            @if($card->is_purchased)
                                <span class="px-2 py-0.5 bg-zinc-900 text-white text-[8px] font-black uppercase tracking-tighter rounded-sm w-fit">Purchased</span>
                            @else
                                <span class="px-2 py-0.5 bg-gray-100 text-gray-400 text-[8px] font-black uppercase tracking-tighter rounded-sm w-fit">Admin Gen</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        @if($card->is_purchased)
                            <div class="flex flex-col">
                                <span class="text-[9px] font-black text-gray-400 uppercase tracking-tighter">From: {{ $card->purchaser->name }}</span>
                                <span class="text-[9px] font-black text-primary-600 uppercase tracking-tighter">To: {{ $card->recipient_email }}</span>
                            </div>
                        @else
                            <span class="text-gray-300 font-bold uppercase text-[9px]">Direct Issuance</span>
                        @endif
                    </td>
                    <td class="px-8 py-6">
                        @if($card->redeemer)
                            <div class="flex flex-col">
                                <span class="text-xs font-black text-gray-900 capitalize">{{ $card->redeemer->name }}</span>
                                <span class="text-[10px] text-gray-400 font-medium">{{ $card->redeemer->email }}</span>
                            </div>
                        @else
                            <span class="text-gray-300 font-bold uppercase text-[10px]">Pending...</span>
                        @endif
                    </td>
                    <td class="px-8 py-6 text-xs text-gray-500 font-medium uppercase">
                        {{ $card->redeemed_at ? $card->redeemed_at->format('M d, Y H:i') : '--' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-12 text-center text-gray-400 font-bold uppercase tracking-widest text-xs">No synchronization sequences found in database.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-8 py-6 border-t border-gray-100 uppercase tracking-widest font-black text-[10px]">
            {{ $giftCards->links() }}
        </div>
    </div>
</div>

<!-- Generate Modal -->
<div id="generateModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white max-w-md w-full p-10 shadow-2xl">
        <h3 class="text-sm font-black text-gray-900 uppercase tracking-[0.3em] mb-8 text-center">Batch Sequence Generation</h3>
        <form action="{{ route('admin.gift-cards.generate') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Sequence Count (Qty)</label>
                <input type="number" name="count" min="1" max="100" value="10" required 
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-black outline-none transition-all font-bold">
            </div>
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Face Value (UGX)</label>
                <input type="number" name="amount" min="100" step="500" placeholder="e.g. 50000" required 
                       class="w-full px-4 py-3 bg-gray-50 border border-gray-200 focus:border-black outline-none transition-all font-bold">
            </div>
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('generateModal').classList.add('hidden')" 
                        class="flex-1 px-6 py-3 border border-gray-200 text-[10px] font-black uppercase tracking-widest text-gray-400 hover:text-gray-900 transition-colors">Abort</button>
                <button type="submit" 
                        class="flex-1 px-6 py-3 bg-black text-white text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800 transition-colors">Execute Batch</button>
            </div>
        </form>
    </div>
</div>
@endsection
