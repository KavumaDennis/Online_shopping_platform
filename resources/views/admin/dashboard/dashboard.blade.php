@extends('admin.layouts.layout')

@section('title', 'Admin Dashboard - ShopModern')

@section('content')

    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Main Content -->
        <div class="flex-1 space-y-5">
            <h1 class="text-xl font-bold text-gray-900">Admin Dashboard</h1>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-8 bg-black/80 text-white border border-gray-100 shadow-sm">
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Total Sales</p>
                    <p class="text-3xl font-extrabold text-primary-600/80">UGX {{ number_format($stats['total_sales'], 2) }}</p>
                </div>
                <div class="p-8 bg-black/80 text-white border border-gray-100 shadow-sm">
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Orders</p>
                    <p class="text-3xl font-extrabold text-primary-600/80">{{ $stats['total_orders'] }}</p>
                </div>
                <div class="p-8 bg-black/80 text-white border border-gray-100 shadow-sm">
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Products</p>
                    <p class="text-3xl font-extrabold text-primary-600/80">{{ $stats['total_products'] }}</p>
                </div>
                <div class="p-8 bg-black/80 text-white border border-gray-100 shadow-sm">
                    <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-2">Users</p>
                    <p class="text-3xl font-extrabold text-primary-600/80">{{ $stats['total_users'] }}</p>
                </div>
            </div>

            <!-- Recent Orders Section -->
            <section>
                <h2 class="text-xl font-bold text-gray-900 mb-6">Recent Orders</h2>
                <div class="bg-white shadow-sm overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 border-b border-gray-100">
                            <tr>
                                <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Order ID</th>
                                <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Customer</th>
                                <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Total</th>
                                <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-3 divide-white bg-black/80">
                            @foreach($recentOrders as $order)
                            <tr>
                                <td class="px-8 py-4 text-sm font-bold text-white/80">#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-8 py-4 text-sm text-white/80">{{ $order->user->name }}</td>
                                <td class="px-8 py-4 text-sm font-bold text-white/80">UGX {{ number_format($order->total_amount, 2) }}</td>
                                <td class="px-8 py-4">
                                    <span class="text-xs font-bold px-2 py-1 rounded bg-yellow-100 text-yellow-700 uppercase">{{ $order->status }}</span>
                                </td>
                                <td class="px-8 py-4 text-sm text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

@endsection
