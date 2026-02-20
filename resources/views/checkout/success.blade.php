@extends('layouts.app')

@section('title', 'Order Successful - ShopModern')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center p-6 text-center">
    <div class="max-w-md">
        <div class="mb-8 flex justify-center">
            <div class="h-24 w-24 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="h-12 w-12 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>
        <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Order Successful!</h1>
        <p class="text-lg text-gray-600 mb-10">Thank you for your purchase. We've received your order and are currently processing it.</p>
        
        <div class="space-y-4">
            <a href="{{ route('dashboard') }}" class="block w-full bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md">
                View My Orders
            </a>
            <a href="{{ route('home') }}" class="block w-full text-primary-600 font-bold py-4 rounded-2xl hover:bg-gray-50 transition-all active:scale-[0.98]">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endsection
