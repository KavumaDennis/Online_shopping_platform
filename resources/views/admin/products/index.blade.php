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
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider text-center">Featured</th>
                    <th class="px-8 py-4 text-xs font-extrabold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y-3 bg-black/80 text-white/90">
                @foreach($products as $product)
                    <tr>
                        <td class="px-8 py-3">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 bg-gray-50 rounded-xl flex-shrink-0 border border-gray-100 overflow-hidden">
                                    @if($product->image_url)
                                        <img src="{{ Storage::url($product->image_url) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center">
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                <span class="text-sm font-bold text-white/90">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-sm text-white/90">{{ $product->category->name }}</td>
                        <td class="px-8 py-6 text-sm font-bold text-white/90">UGX {{ number_format($product->price, 0) }}</td>
                        <td class="px-8 py-6">
                            <span class="text-xs font-bold px-2 py-1 rounded {{ $product->stock > 10 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->stock }} in stock
                            </span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <form action="{{ route('admin.products.toggle-featured', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="focus:outline-none">
                                    @if($product->is_featured)
                                        <span class="text-yellow-400">
                                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                        </span>
                                    @else
                                        <span class="text-gray-600 hover:text-yellow-400 transition-colors">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.382-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                                        </span>
                                    @endif
                                </button>
                            </form>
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
