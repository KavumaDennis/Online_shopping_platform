@extends('layouts.app')

@section('title', 'Shop All Products - ShopModern')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    <div class="flex flex-col md:flex-row gap-12">
        <!-- Sidebar Filters -->
        <aside class="w-full md:w-64 flex-shrink-0">
            <div class="sticky top-24">
                <h2 class="text-xl font-bold text-gray-900 mb-3">Categories</h2>
                <nav class="space-y-2 border-t border-black pt-3">
                    <a href="{{ route('products.index') }}" class="block {{ !request('category') ? 'text-black font-semibold' : 'text-gray-600 hover:bg-gray-100' }} transition-all">
                        All Products
                    </a>
                    @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="block bg-black/80 text-white px-5 py-2 hover:bg-black/60 w-fit  transition-all duration-200{{ request('category') == $category->slug ? ' ml-3' : 'text-gray-600 ' }} transition-all">
                        {{ $category->name }}
                    </a>
                    @endforeach
                </nav>

                <div class="mt-10">
                    <h2 class="text-xs font-black text-gray-900 mb-6 uppercase tracking-[0.2em]">Price Boundary</h2>
                    <form action="{{ route('products.index') }}" method="GET" class="space-y-6">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5 block">Minimum</label>
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="UGX 0" 
                                       class="w-full bg-white border border-gray-100 px-3 py-2 text-xs font-bold focus:outline-none focus:border-primary-600 transition-colors">
                            </div>
                            <div>
                                <label class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5 block">Maximum</label>
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="UGX 1M+" 
                                       class="w-full bg-white border border-gray-100 px-3 py-2 text-xs font-bold focus:outline-none focus:border-primary-600 transition-colors">
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-black text-white px-5 py-3 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-zinc-800 transition-all shadow-lg shadow-black/5 active:scale-[0.98]">
                            Apply Refinement
                        </button>

                        @if(request('min_price') || request('max_price'))
                            <a href="{{ route('products.index', request()->only(['category', 'search'])) }}" 
                               class="block text-center text-[9px] font-black text-primary-600 uppercase tracking-widest mt-4 hover:text-primary-700 transition-all border-b border-primary-600 w-fit mx-auto">
                                Reset Bounds
                            </a>
                        @endif
                    </form>
                </div>
            </div>
        </aside>

        <!-- Product Grid -->
        <div class="flex-1">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-xl font-bold text-gray-900">
                    {{ request('category') ? ucfirst(request('category')) : 'All Products' }}
                </h1>
                <div class="text-sm text-gray-500">
                    Showing {{ $products->firstItem() }}-{{ $products->lastItem() }} of {{ $products->total() }} results
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                <div class="col-span-full py-20 text-center">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
                    <p class="text-gray-500">Try adjusting your filters or search criteria.</p>
                </div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
