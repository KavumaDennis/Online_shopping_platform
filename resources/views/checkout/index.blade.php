@extends('layouts.app')

@section('title', 'Checkout - ShopModern')

@section('content')
<div class="max-w-7xl mx-auto  py-6">
    <h1 class="text-xl font-extrabold text-gray-900 mb-3">Checkout</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Shipping Info -->
            <div class="flex-1 space-y-10" x-data="{ 
                addressMode: '{{ $addresses->count() > 0 ? 'saved' : 'manual' }}',
                selectedAddress: '{{ $addresses->where('is_default', true)->first()?->id ?? ($addresses->first()?->id ?? '') }}'
            }">
                <div class="bg-black/80 p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-white/90">Shipping Information</h2>
                        @if($addresses->count() > 0)
                            <div class="flex gap-4">
                                <button type="button" @click="addressMode = 'saved'" :class="addressMode === 'saved' ? 'text-primary-400 border-b-2 border-primary-400' : 'text-white/50'" class="text-[10px] font-black uppercase tracking-widest pb-1 transition-all">Saved Endpoints</button>
                                <button type="button" @click="addressMode = 'manual'" :class="addressMode === 'manual' ? 'text-primary-400 border-b-2 border-primary-400' : 'text-white/50'" class="text-[10px] font-black uppercase tracking-widest pb-1 transition-all">Manual Entry</button>
                            </div>
                        @endif
                    </div>

                    <div class="space-y-6">
                        <!-- Saved Addresses Grid -->
                        <div x-show="addressMode === 'saved'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($addresses as $address)
                                <label class="relative bg-white/10 border border-white/10 p-5 cursor-pointer transition-all hover:bg-white/5 group" 
                                       :class="selectedAddress == {{ $address->id }} ? 'ring-2 ring-primary-500 bg-white/5' : ''">
                                    <input type="radio" name="address_id" value="{{ $address->id }}" x-model="selectedAddress" :disabled="addressMode === 'manual'" class="hidden">
                                    <div class="flex justify-between items-start mb-3">
                                        <span class="text-xs font-black text-white/90 uppercase tracking-widest">{{ $address->name }}</span>
                                        @if($address->is_default)
                                            <span class="text-[8px] bg-primary-600 text-white px-2 py-0.5 font-bold uppercase tracking-tighter">Default</span>
                                        @endif
                                    </div>
                                    <p class="text-[10px] text-white/60 font-medium leading-relaxed mb-1">{{ $address->address_line }}</p>
                                    <p class="text-[10px] text-white/60 font-medium">{{ $address->city }} • {{ $address->phone }}</p>
                                </label>
                            @endforeach
                        </div>

                        <!-- Manual Entry -->
                        <div x-show="addressMode === 'manual'" x-transition class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-black text-white/50 uppercase tracking-widest mb-2">Recipient Name</label>
                                    <input type="text" name="manual_name" :required="addressMode === 'manual'" :disabled="addressMode === 'saved'" 
                                           class="w-full px-4 py-3 bg-white/10 border border-white/10 focus:border-primary-500 outline-none transition-all font-bold text-white text-xs tracking-widest" placeholder="Full Legal Name">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-white/50 uppercase tracking-widest mb-2">Contact Number</label>
                                    <input type="text" name="manual_phone" :required="addressMode === 'manual'" :disabled="addressMode === 'saved'" 
                                           class="w-full px-4 py-3 bg-white/10 border border-white/10 focus:border-primary-500 outline-none transition-all font-bold text-white text-xs tracking-widest" placeholder="+256 ...">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-white/50 uppercase tracking-widest mb-2">Logistic Endpoint (Street/House)</label>
                                <input type="text" name="manual_address" :required="addressMode === 'manual'" :disabled="addressMode === 'saved'" 
                                       class="w-full px-4 py-3 bg-white/10 border border-white/10 focus:border-primary-500 outline-none transition-all font-bold text-white text-xs tracking-widest" placeholder="Plot, Street, Building">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-white/50 uppercase tracking-widest mb-2">Target City/Region</label>
                                <input type="text" name="manual_city" :required="addressMode === 'manual'" :disabled="addressMode === 'saved'" 
                                       class="w-full px-4 py-3 bg-white/10 border border-white/10 focus:border-primary-500 outline-none transition-all font-bold text-white text-xs tracking-widest" placeholder="City Name">
                            </div>
                            
                            <div class="pt-2 flex items-center gap-3">
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <div class="relative flex items-center justify-center h-4 w-4 bg-white/10 border border-white/20 group-hover:border-primary-500 transition-colors shadow-inner">
                                        <input type="checkbox" name="save_address" value="1" class="peer absolute inset-0 opacity-0 cursor-pointer">
                                        <i data-lucide="check" class="w-3 h-3 text-primary-500 opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                                    </div>
                                    <span class="text-[10px] font-black text-white/70 uppercase tracking-widest group-hover:text-primary-400 transition-colors">Persist to Address Book</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-black/80 p-8">
                    <h2 class="text-xl font-bold text-white/90 mb-6">Payment Method</h2>
                    @if(session('error'))
                        <div class="bg-red-500 text-white p-4 mb-6 font-bold text-xs uppercase tracking-widest">
                            {{ session('error') }}
                        </div>
                    @endif
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="relative bg-white/90 flex items-center p-4 cursor-pointer transition-all hover:bg-white group">
                            <input type="radio" name="payment_method" value="card" checked class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                            <span class="ml-3 font-semibold text-gray-900">Card Payment (Flutterwave)</span>
                        </label>
                        <label class="relative bg-white/90 flex items-center p-4 cursor-pointer transition-all hover:bg-white group">
                            <input type="radio" name="payment_method" value="wallet" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                            <div class="ml-3 flex flex-col">
                                <span class="font-semibold text-gray-900">Store Wallet</span>
                                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Balance: UGX {{ number_format(auth()->user()->wallet_balance) }}</span>
                            </div>
                        </label>
                        <label class="relative bg-white/90 flex items-center p-4 cursor-pointer transition-all hover:bg-white group">
                            <input type="radio" name="payment_method" value="cod" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300">
                            <span class="ml-3 font-semibold text-gray-900">Cash on Delivery</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="w-full lg:w-96">
                <div class="bg-gray-900 p-8 border border-gray-100 shadow-sm sticky top-24">
                    <h2 class="text-xl font-bold text-white/90 mb-4">Summary</h2>
                    <div class="space-y-4 mb-4">
                        @foreach($cart as $id => $details)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500">{{ $details['name'] }} x{{ $details['quantity'] }}</span>
                                <span class="font-bold text-gray-300">UGX {{ number_format($details['price'] * $details['quantity']) }}</span>
                            </div>
                        @endforeach
                        <div class="h-px bg-gray-100 my-4"></div>
                        <div class="flex justify-between font-medium text-white/80">
                            <span>Total</span>
                            <span>UGX {{ number_format($total) }}</span>
                        </div>
                    </div>
                    <button type="submit" class="block w-full bg-white text-center text-black/80 px-5 py-2 transition-all duration-200 shadow-sm hover:shadow-md">
                        Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
