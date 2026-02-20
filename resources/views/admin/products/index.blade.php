@extends('admin.layouts.layout')

@section('title', 'Manage Products - Admin')

@section('content')

    <div class="flex justify-between items-center mb-5">
        <h1 class="text-xl font-bold text-gray-900">Manage Products</h1>
        <a href="{{ route('admin.products.create') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md">
            Add New Product
        </a>
    </div>

    <div class="overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Product</th>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Category</th>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Price</th>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Stock</th>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y-3 bg-black/80 text-white/90">
                @foreach($products as $product)
                    <tr>
                        <td class="px-8 py-3">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 bg-gray-50 rounded-xl flex-shrink-0 border border-gray-100"></div>
                                <span class="text-sm font-bold text-white/90">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-sm text-white/90">{{ $product->category->name }}</td>
                        <td class="px-8 py-6 text-sm font-bold text-white/90">UGX {{ number_format($product->price, 2) }}</td>
                        <td class="px-8 py-6">
                            <span class="text-xs font-bold px-2 py-1 rounded {{ $product->stock > 10 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->stock }} in stock
                            </span>
                        </td>
                        <td class="px-8 py-6 text-sm">
                            <div class="flex gap-4">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-primary-600 font-bold hover:underline">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 font-bold hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>

@endsection
