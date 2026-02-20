@extends('admin.layouts.layout')

@section('title', 'Manage Orders - Admin')

@section('content')

    <h1 class="text-xl font-bold text-gray-900 mb-5">Manage Orders</h1>

    <div class=" overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Order</th>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Customer</th>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Total</th>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Change Status</th>
                </tr>
            </thead>
            <tbody class="divide-y-3 divide-gray-100 bg-black/80">
                @foreach($orders as $order)
                    <tr>
                        <td class="px-8 py-3">
                            <p class="text-sm font-bold text-white/90">#ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                            <p class="text-xs text-gray-400">{{ $order->created_at->format('M d, Y') }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <p class="text-sm font-bold text-white/90">{{ $order->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $order->user->email }}</p>
                        </td>
                        <td class="px-8 py-6 text-sm font-bold text-white/90">UGX {{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-8 py-6">
                            <span class="text-xs font-bold px-2 py-1 rounded @if($order->status == 'delivered') bg-green-100 text-green-700 @elseif($order->status == 'pending') bg-yellow-100 text-yellow-700 @else bg-blue-100 text-blue-700 @endif uppercase">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex gap-4">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="text-xs border-gray-200 bg-gray-200 focus:ring-primary-500 focus:border-primary-500">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="bg-gray-950 shadow-md  text-white px-3 py-1 text-xs font-bold hover:bg-primary-600 transition-all">Update</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $orders->links() }}
    </div>

@endsection
