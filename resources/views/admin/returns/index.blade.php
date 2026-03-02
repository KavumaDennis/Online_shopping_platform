@extends('admin.layouts.layout')

@section('title', 'Return Management - Admin Console')

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Return Management Center</h1>
            <p class="text-sm text-gray-500 mt-1 uppercase tracking-widest font-black">Processing of customer return inquiries</p>
        </div>
    </div>

    <div class="bg-black/5 border border-dashed border-black/30 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 border-b border-gray-50">
                    <tr>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Customer & Order</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Commodity</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Justification</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">State</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em]">Submitted On</th>
                        <th class="px-8 py-5 text-[10px] font-black text-gray-600 uppercase tracking-[0.2em] text-right">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($returns as $return)
                    <tr class="hover:bg-gray-50/50 transition-colors group">
                        <td class="px-8 py-6">
                            <div class="text-sm font-bold text-gray-900">{{ $return->user->name }}</div>
                            <a href="{{ route('admin.orders.show', $return->order_id) }}" class="text-[10px] text-primary-600 font-black tracking-widest hover:underline uppercase">ORD-{{ str_pad($return->order_id, 5, '0', STR_PAD_LEFT) }}</a>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-gray-50 border border-gray-100 flex-shrink-0 overflow-hidden rounded-sm">
                                    @if($return->product->image_url)
                                        <img src="{{ Storage::url($return->product->image_url) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <i data-lucide="image" class="w-4 h-4 text-gray-200"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="text-sm font-bold text-gray-900 line-clamp-1 truncate max-w-[150px]">{{ $return->product->name }}</div>
                            </div>
                        </td>
                        <td class="px-8 py-6 max-w-xs">
                            <div class="text-xs text-gray-500 line-clamp-2 leading-relaxed bg-gray-50 p-2 border border-gray-100 italic">{{ $return->reason }}</div>
                        </td>
                        <td class="px-8 py-6">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                    'approved' => 'bg-green-100 text-green-700 border-green-200',
                                    'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                ];
                                $color = $statusColors[strtolower($return->status)] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                            @endphp
                            <span class="text-[9px] font-black px-3 py-1 uppercase tracking-widest border {{ $color }}">{{ $return->status }}</span>
                        </td>
                        <td class="px-8 py-6 text-xs font-bold text-gray-500 tabular-nums">
                            {{ $return->created_at->format('M d, Y') }}
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                @if($return->status === 'pending')
                                <form action="{{ route('admin.returns.update-status', $return) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="text-[9px] font-black bg-green-600 text-white px-4 py-2 uppercase tracking-widest hover:bg-green-700 transition-all">
                                        Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.returns.update-status', $return) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="text-[9px] font-black bg-red-600 text-white px-4 py-2 uppercase tracking-widest hover:bg-red-700 transition-all">
                                        Reject
                                    </button>
                                </form>
                                @else
                                <span class="text-[9px] font-black text-gray-300 uppercase tracking-widest">Processed</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-20 text-center">
                            <div class="max-w-xs mx-auto">
                                <i data-lucide="package-check" class="w-12 h-12 text-gray-100 mx-auto mb-4"></i>
                                <p class="text-gray-400 font-black uppercase tracking-[0.2em] text-[11px]">No pending return requests</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($returns->hasPages())
        <div class="p-8 border-t border-gray-100 bg-gray-50/30">
            {{ $returns->links() }}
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
