@extends('layouts.app')

@section('title', 'Your Shopping Cart - ShopModern')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    <h1 class="text-xl font-extrabold text-gray-900 mb-4">Shopping Cart</h1>

    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-8 rounded-r-xl">
        <p class="text-green-700 font-medium">{{ session('success') }}</p>
    </div>
    @endif

    @if(count($cart) > 0)
    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Cart Items -->
        <div class="flex-1 space-y-6">
            @foreach($cart as $id => $details)
            <div class="flex items-center gap-6 bg-black/80 p-6 border border-gray-100 shadow-sm">
                <div class="h-24 w-24 bg-gray-50 border border-white/80 flex-shrink-0 flex items-center justify-center text-xs text-gray-300 italic">
                    <img src="{{ $details['image'] ? asset('storage/'.$details['image']) : asset('default.png') }}" class="h-full w-full opacity-80 object-cover" alt="">
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-white/80 mb-1">{{ $details['name'] }}</h3>
                    <p class="text-primary-600 text-sm font-bold mb-4">UGX {{ number_format($details['price']) }}</p>
                    <div class="flex items-center gap-4">
                        <div class="flex items-center bg-white/80  shadow-md  px-3 py-1">
                            <span class="text-sm font-medium text-black/90 mr-2">Qty:</span>
                            <span class="font-bold text-gray-900">{{ $details['quantity'] }}</span>
                        </div>
                        <form action="{{ route('cart.remove') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="id" value="{{ $id }}">
                            <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-600 transition-colors">Remove</button>
                        </form>
                    </div>
                </div>
                <div class="text-xl font-extrabold text-white/80">
                    UGX {{ number_format($details['price'] * $details['quantity']) }}
                </div>
            </div>
            @endforeach
        </div>

        <!-- Order Summary -->
        <div class="w-full lg:w-96">
            <div class="bg-gray-900 text-white p-8 sticky top-24 shadow-2xl shadow-primary-200">
                <h2 class="text-xl font-bold mb-3">Order Summary</h2>
                <div class="space-y-4 mb-4">
                    <div class="flex justify-between text-gray-400 font-medium">
                        <span>Subtotal</span>
                        <span>UGX {{ number_format($total) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-400 font-medium">
                        <span>Shipping</span>
                        <span class="text-green-400">Free</span>
                    </div>
                    <div class="h-px bg-gray-800 my-4"></div>
                    <div class="flex justify-between font-medium text-white/80">
                        <span>Total</span>
                        <span>UGX {{ number_format($total) }}</span>
                    </div>
                </div>
                <a href="{{ route('checkout.index') }}" class="block bg-white text-center text-black/80 px-5 py-2 transition-all duration-200 shadow-sm hover:shadow-md">
                    Proceed to Checkout
                </a>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-20 bg-black/5 p-8 border border-dashed border-black/30">
        <div class="mb-6 flex justify-center">
            <svg class="h-20 w-20 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
        </div>
        <h2 class="text-xl font-bold text-gray-900 mb-4">Your cart is empty</h2>
        <p class="text-gray-500 mb-10">Looks like you haven't added anything to your cart yet.</p>
        <a href="{{ route('products.index') }}" class="inline-block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md">
            Start Shopping
        </a>
    </div>
    @endif
</div>
@endsection
