@extends('layouts.app')

@section('title', 'Welcome to ShopModern')

@section('content')
<div class="relative max-w-7xl grid grid-cols-2 gap-5 mx-auto overflow-hidden mt-3">

    <div class="relative z-10 pb-8 bg-white py-6 lg:max-w-2xl lg:w-full">
        <main class="mt-10 mx-auto max-w-7xl sm:mt-12 md:mt-16 lg:mt-10">
            <div class="sm:text-center lg:text-left">
                <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl text-balance">
                    <span class="block xl:inline">Premium products for</span>
                    <span class="block text-primary-700/60 xl:inline">your modern lifestyle</span>
                </h1>
                <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                    Discover our curated collection of electronics, fashion, and home essentials designed with you in mind.
                </p>
                <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start items-center">
                    <div class="]">
                        <a href="{{ route('products.index') }}" class="w-full flex items-center bg-black/80 text-white px-8 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md">
                            Shop Now
                        </a>
                    </div>
                    <div class="mt-3 sm:mt-0 sm:ml-3">
                        <a href="{{ route('products.sell') }}" class="w-full flex items-center bg-primary-600/10 border border-primary-600/40 text-primary-700 px-8 py-2 hover:bg-primary-600 hover:text-white transition-all duration-200 shadow-sm hover:shadow-md font-bold">
                            Sell With Us
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="col-span-1" x-data="{ activeSlide: 1, slides: [1, 2, 3, 4, 5], timer: null }" x-init="timer = setInterval(() => { activeSlide = activeSlide === 5 ? 1 : activeSlide + 1 }, 5000)">
        <div class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full bg-black/60 relative overflow-hidden" x-cloak>
            <template x-for="i in slides" :key="i">
                <div x-show="activeSlide === i" 
                     x-transition:enter="transition ease-out duration-1000"
                     x-transition:enter-start="opacity-0 scale-110"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-1000"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-90"
                     class="absolute inset-0">
                    <img :src="'/carousel/' + i + '.png'" class="h-full w-full opacity-80 object-cover" alt="Hero Image">
                </div>
            </template>

            <!-- Navigation Buttons -->
            <button @click="activeSlide = activeSlide === 1 ? 5 : activeSlide - 1; clearInterval(timer)" 
                    class="absolute left-4 top-1/2 -translate-y-1/2 z-20 bg-white/30 border border-white/50 hover:bg-black/40 text-white p-2 rounded-full transition-colors focus:outline-none group">
                <i data-lucide="chevron-left" class="w-6 h-6 group-hover:scale-110 transition-transform"></i>
            </button>
            <button @click="activeSlide = activeSlide === 5 ? 1 : activeSlide + 1; clearInterval(timer)" 
                    class="absolute right-4 top-1/2 -translate-y-1/2 z-20 bg-white/30 border border-white/50 hover:bg-black/40 text-white p-2 rounded-full transition-colors focus:outline-none group">
                <i data-lucide="chevron-right" class="w-6 h-6 group-hover:scale-110 transition-transform"></i>
            </button>
            
            <!-- Indicators -->
            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-3 z-20">
                <template x-for="i in slides" :key="i">
                    <button @click="activeSlide = i; clearInterval(timer)" 
                            :class="activeSlide === i ? 'w-8 bg-white' : 'w-2 bg-white/30'" 
                            class="h-1 rounded-full transition-all duration-500"></button>
                </template>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto py-10">
    <div class="flex justify-between items-end mb-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Featured Products</h2>
            <p class="text-gray-500 mt-2">The best of our collection</p>
        </div>
        <a href="{{ route('products.index') }}" class="h-fit bg-primary-600/80 border border-white/80 text-white text-[10px] font-bold px-2 py-1 shadow-lg tracking-wider">View All</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
        @foreach($featuredProducts ?? [] as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
</div>

<div class="max-w-7xl mx-auto py-10">
    <div class="flex justify-between items-end mb-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Most Liked Products</h2>
            <p class="text-gray-500 mt-2">Ranked by our community</p>
        </div>
        <a href="{{ route('products.index') }}" class="h-fit bg-primary-600/80 border border-white/80 text-white text-[10px] font-bold px-2 py-1 shadow-lg tracking-wider">View All</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
        @foreach($mostLikedProducts ?? [] as $product)
            @include('partials.product-card', ['product' => $product, 'isMostLiked' => true])
        @endforeach
    </div>
</div>
@endsection
