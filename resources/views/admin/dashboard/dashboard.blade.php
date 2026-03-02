@extends('admin.layouts.layout')

@section('title', 'Admin Dashboard - ShopModern')

@section('content')

    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Main Content -->
        <div class="flex-1 space-y-8">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Admin Dashboard Overview</h1>
                <div class="text-sm text-gray-500">Last updated: {{ now()->format('M d, Y H:i') }}</div>
            </div>

            <!-- Stats Grid - Primary -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-8 bg-black/90 text-white border-l-4 border-primary-500 shadow-lg">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Total Revenue</p>
                    <p class="text-3xl font-black text-white">UGX {{ number_format($stats['total_sales'], 0) }}</p>
                    <p class="text-xs text-green-400 mt-2 flex items-center">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                        All time
                    </p>
                </div>
                <div class="p-8 bg-black/90 text-white border-l-4 border-blue-500 shadow-lg">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Monthly Sales</p>
                    <p class="text-3xl font-black text-white">UGX {{ number_format($stats['monthly_sales'], 0) }}</p>
                    <p class="text-xs text-blue-400 mt-2">{{ now()->format('F Y') }}</p>
                </div>
                <div class="p-8 bg-black/90 text-white border-l-4 border-yellow-500 shadow-lg">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Pending Orders</p>
                    <p class="text-3xl font-black text-white">{{ $stats['pending_orders'] }}</p>
                    <p class="text-xs text-yellow-400 mt-2">Requires notification</p>
                </div>
                <div class="p-8 bg-black/90 text-white border-l-4 border-purple-500 shadow-lg">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Total Customers</p>
                    <p class="text-3xl font-black text-white">{{ $stats['total_users'] }}</p>
                    <p class="text-xs text-purple-400 mt-2">Registered accounts</p>
                </div>
            </div>

            <!-- Stats Grid - Inquiries/Secondary -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-6 bg-white border border border-black/20 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Product Catalog</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_products'] }} items</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-full">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                </div>
                <div class="p-6 bg-white border border-black/20 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Orders</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-full">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                </div>
                <div class="p-6 bg-white border border-black/20 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-red-600 uppercase tracking-wider">Support Tickets</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_tickets'] }} Open</p>
                    </div>
                    <div class="p-3 bg-red-50 rounded-full">
                        <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                </div>
                <div class="p-6 bg-white border border-black/20 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-orange-600 uppercase tracking-wider">Return Requests</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_returns'] }} New</p>
                    </div>
                    <div class="p-3 bg-orange-50 rounded-full">
                        <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-12">
                <!-- Recent Orders Section -->
                <section class="bg-black/5 border border-dashed border-black/30 shadow-sm ">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h2 class="text-lg font-bold text-gray-900">Recent Transactions</h2>
                        <a href="{{ route('admin.orders') }}" class="text-sm font-semibold text-primary-600 hover:text-black transition-colors">View All</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50 border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Order</th>
                                    <th class="px-6 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($recentOrders as $order)
                                <tr class="hover:bg-gray-50/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-gray-900">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        <div class="text-xs text-gray-500">{{ $order->user->name }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'delivered' => 'bg-green-100 text-green-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                                'processing' => 'bg-blue-100 text-blue-700',
                                            ];
                                            $color = $statusColors[strtolower($order->status)] ?? 'bg-gray-100 text-gray-700';
                                        @endphp
                                        <span class="text-[10px] font-black px-2 py-0.5 rounded-full {{ $color }} uppercase tracking-tighter">{{ $order->status }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-bold text-gray-900 text-right">
                                        UGX {{ number_format($order->total_amount, 0) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Top Products Section -->
                <section class="bg-black/5 border border-dashed border-black/30 shadow-sm ">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Top Selling Products</h2>
                    </div>
                    <div class="p-6 space-y-6">
                        @foreach($topProducts as $product)
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                @if($product->image_url)
                                    <img src="{{ Storage::url($product->image_url) }}" alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded-lg border border-gray-100">
                                @else
                                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                                <div>
                                    <div class="text-sm font-bold text-gray-900 line-clamp-1">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $product->category->name }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-black text-gray-900">{{ $product->sales_count ?? 0 }} sold</div>
                                <div class="text-xs text-primary-600 font-bold">UGX {{ number_format($product->price, 0) }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </div>

@endsection
