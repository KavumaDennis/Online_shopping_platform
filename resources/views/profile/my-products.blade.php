@extends('layouts.app')

@section('title', 'My Products - ShopModern')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <div class="flex flex-col lg:flex-row gap-8" x-data="{ mobileMenuOpen: false }">
        
        @include('partials.dashboard-sidebar', ['activeTab' => 'my-products'])

        <!-- Main Content Area -->
        <main class="flex-1 min-w-0">
            <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">My Products</h1>
                    <p class="text-gray-500 mt-1 font-medium">Manage and track your products listed on the platform.</p>
                </div>
                <a href="{{ route('products.sell') }}" 
                   class="bg-black text-white px-8 py-3 rounded-xl font-bold hover:bg-gray-800 transition-all shadow-md hover:shadow-lg active:scale-95">
                    + List New Product
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-600 text-white p-4 rounded-xl mb-6 font-bold">
                    {{ session('success') }}
                </div>
            @endif

            @if($products->count() > 0)
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="px-8 py-5 text-sm font-bold text-gray-700 uppercase tracking-wider">Product</th>
                                <th class="px-8 py-5 text-sm font-bold text-gray-700 uppercase tracking-wider">Category</th>
                                <th class="px-8 py-5 text-sm font-bold text-gray-700 uppercase tracking-wider">Price</th>
                                <th class="px-8 py-5 text-sm font-bold text-gray-700 uppercase tracking-wider">Stock</th>
                                <th class="px-8 py-5 text-sm font-bold text-gray-700 uppercase tracking-wider text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($products as $product)
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-gray-100 border border-gray-100 flex-shrink-0">
                                            <img src="{{ $product->image_url ? asset('storage/'.$product->image_url) : asset('default.png') }}" 
                                                 class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900 group-hover:text-black transition-colors">{{ $product->name }}</div>
                                            <div class="text-xs text-gray-400 font-medium mt-0.5">ID: #{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-bold uppercase tracking-wide">
                                        {{ $product->category->name }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="font-bold text-gray-900">UGX {{ number_format($product->price, 0) }}</div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full {{ $product->stock > 0 ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                        <span class="font-bold text-gray-700">{{ $product->stock }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('products.show', $product->slug) }}" class="p-2 text-gray-400 hover:text-black transition-colors" title="View">
                                            <i data-lucide="eye" class="w-5 h-5"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($products->hasPages())
                <div class="px-8 py-6 bg-gray-50 border-t border-gray-100">
                    {{ $products->links() }}
                </div>
                @endif
            </div>
            @else
            <div class="bg-white rounded-3xl shadow-xl p-16 text-center border border-gray-100">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="package" class="w-12 h-12 text-gray-300"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">No products listed yet</h3>
                <p class="text-gray-500 mb-8 max-w-sm mx-auto">Start selling your products on ShopModern and reach thousands of potential buyers.</p>
                <a href="{{ route('products.sell') }}" class="inline-block bg-black text-white px-10 py-4 rounded-xl font-bold hover:bg-gray-800 transition-all shadow-lg active:scale-95">
                    List Your First Product
                </a>
            </div>
            @endif
        </main>
    </div>
</div>
@endsection
