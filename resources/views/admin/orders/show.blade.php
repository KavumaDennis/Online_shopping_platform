@extends('admin.layouts.layout')

@section('title', 'Order detail - ORD-' . str_pad($order->id, 5, '0', STR_PAD_LEFT))

@section('content')
<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Order #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</h1>
            <p class="text-sm text-gray-500 mt-1">Placed on {{ $order->created_at->format('M d, Y \a\t H:i') }}</p>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('admin.orders') }}" class="px-6 py-2.5 text-xs font-bold uppercase tracking-widest border border-gray-200 hover:bg-gray-50 transition-all">Back to List</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Details & Items -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-sm font-black text-gray-900 uppercase tracking-widest">Order Commodities</h2>
                </div>
                <div class="p-0">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-6 py-4 text-[10px] font-black text-gray-600 uppercase tracking-widest">Product</th>
                                <th class="px-6 py-4 text-[10px] font-black text-gray-600 uppercase tracking-widest text-center">Quantity</th>
                                <th class="px-6 py-4 text-[10px] font-black text-gray-600 uppercase tracking-widest text-right">Price</th>
                                <th class="px-6 py-4 text-[10px] font-black text-gray-600 uppercase tracking-widest text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                            <tr>
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-gray-50 border border-gray-100 flex-shrink-0 overflow-hidden rounded-sm">
                                            @if($item->product->image_url)
                                                <img src="{{ Storage::url($item->product->image_url) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <i data-lucide="image" class="w-5 h-5 text-gray-300"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-gray-900 line-clamp-1">{{ $item->product->name }}</p>
                                            <p class="text-[10px] text-gray-400 font-black uppercase tracking-widest">SKU: PROD-{{ $item->product->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 text-sm font-bold text-gray-900 text-center">{{ $item->quantity }}</td>
                                <td class="px-6 py-5 text-sm font-medium text-gray-500 text-right">UGX {{ number_format($item->price) }}</td>
                                <td class="px-6 py-5 text-sm font-black text-gray-900 text-right">UGX {{ number_format($item->price * $item->quantity) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50/50">
                            <tr>
                                <td colspan="3" class="px-6 py-5 text-xs font-black text-gray-600 uppercase tracking-widest text-right">Aggregate Amount</td>
                                <td class="px-6 py-5 text-lg font-black text-primary-600 text-right">UGX {{ number_format($order->total_amount) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Status Timeline -->
            <div class="bg-white border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="text-sm font-black text-gray-900 uppercase tracking-widest">Logistics Timeline</h2>
                </div>
                <div class="p-8">
                    <div class="space-y-8">
                        @foreach($order->statusHistories as $history)
                        <div class="flex gap-6 relative">
                            @if(!$loop->last)
                                <div class="absolute left-[5px] top-6 bottom-[-24px] w-0.5 bg-primary-600/20"></div>
                            @endif
                            <div class="flex flex-col items-center relative z-10">
                                <div class="w-3 h-3 rounded-full bg-primary-600 shadow-[0_0_0_4px_rgba(14,165,233,0.1)]"></div>
                            </div>
                            <div class="pb-2">
                                <div class="flex items-center gap-3">
                                    <p class="text-xs font-extrabold text-gray-900 uppercase tracking-widest">{{ $history->status }}</p>
                                    <span class="text-[9px] font-bold text-gray-400 tabular-nums">{{ $history->created_at->format('M d, Y • H:i') }}</span>
                                </div>
                                <p class="text-[11px] text-gray-500 mt-1.5 leading-relaxed font-medium max-w-md">{{ $history->comment }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions & Customer Info -->
        <div class="space-y-8">
            <!-- Update Status -->
            <div class="bg-black/95 text-white p-8 shadow-xl">
                <h3 class="text-xs font-black uppercase tracking-[0.2em] mb-6 text-primary-500">Operation Command</h3>
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Update Pipeline State</label>
                        <select name="status" class="w-full bg-white/10 border border-white/20 text-white px-4 py-3 text-xs font-bold uppercase tracking-widest outline-none focus:border-primary-500 appearance-none rounded-none">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }} class="bg-black">Pending</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }} class="bg-black">Processing</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }} class="bg-black">Shipped</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }} class="bg-black">Delivered</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }} class="bg-black">Cancelled</option>
                            <option value="failed" {{ $order->status === 'failed' ? 'selected' : '' }} class="bg-black">Failed</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white py-4 text-[10px] font-black uppercase tracking-[0.2em] transition-all">Submit Protocol Update</button>
                </form>
            </div>

            <!-- Customer Data -->
            <div class="bg-white border border-gray-100 shadow-sm p-8">
                <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                    <i data-lucide="user" class="w-4 h-4 text-primary-600"></i>
                    Customer Profile
                </h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Identity</p>
                        <p class="text-sm font-bold text-gray-900">{{ $order->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">Communication Channel</p>
                        <p class="text-sm font-bold text-gray-900">{{ $order->user->email }}</p>
                    </div>
                </div>

                <hr class="my-8 border-gray-50">

                <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-4 h-4 text-primary-600"></i>
                    Logistic Destination
                </h3>
                <div class="space-y-4">
                    <p class="text-xs text-gray-600 leading-relaxed font-medium uppercase tracking-wider">
                        {{ $order->shipping_address }}
                    </p>
                </div>

                <hr class="my-8 border-gray-50">

                <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                    <i data-lucide="credit-card" class="w-4 h-4 text-primary-600"></i>
                    Financial Method
                </h3>
                <div class="bg-gray-50 p-4 border border-gray-100 italic text-[11px] font-bold text-gray-600 uppercase tracking-widest">
                    {{ str_replace('_', ' ', $order->payment_method) }}
                </div>
            </div>
        </div>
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
