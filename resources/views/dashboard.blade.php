@extends('layouts.app')

@section('title', 'Your Dashboard - ShopModern')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <div class="flex flex-col lg:flex-row gap-8" 
         x-data="{ activeTab: '{{ request('tab', 'overview') }}', mobileMenuOpen: false, returnModalOpen: false, returnOrderId: null, returnProducts: [] }"
         @open-return-modal.window="returnModalOpen = true; returnOrderId = $event.detail.orderId; returnProducts = $event.detail.products">
        
        @include('partials.dashboard-sidebar', ['activeTab' => request('tab', 'overview')])

        <!-- Main Content Area -->
        <main class="flex-1 min-w-0">
            
            <!-- Welcome Header (Only on Overview) -->
            <div x-show="activeTab === 'overview'" class="mb-8">
                <h1 class="text-xl font-bold text-gray-900 tracking-tight">Hello, {{ auth()->user()->name }}</h1>
                <p class="text-gray-500 mt-1 font-medium">Welcome back to your ShopModern dashboard.</p>
            </div>

            <!-- Overview Section -->
            <div x-show="activeTab === 'overview'" class="space-y-8" x-cloak>
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-black/80 p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow cursor-pointer group" @click="activeTab = 'orders'">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="p-3 bg-primary-100 text-primary-600 rounded-sm group-hover:bg-primary-600 group-hover:text-white transition-colors duration-300">
                                <i data-lucide="package" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Recent Orders</p>
                                <p class="text-2xl font-bold text-white/80 mt-0.5">{{ $orders->count() }}</p>
                            </div>
                        </div>
                        <p class="text-xs text-primary-600 font-bold flex items-center gap-1 uppercase tracking-wider">View History <i data-lucide="arrow-right" class="w-3 h-3"></i></p>
                    </div>
                    
                    <div class="bg-black/80 p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow group">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="p-3 bg-yellow-100 text-yellow-600 rounded-sm group-hover:bg-yellow-500 group-hover:text-white transition-colors duration-300">
                                <i data-lucide="alert-circle" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Pending Actions</p>
                                <p class="text-2xl font-bold text-white/80 mt-0.5">0</p>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">All Clear</p>
                    </div>

                    <div class="bg-black/80 p-6 border border-gray-100 shadow-sm hover:shadow-md transition-shadow cursor-pointer group" @click="activeTab = 'account'">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="p-3 bg-green-100 text-green-600 rounded-sm group-hover:bg-green-600 group-hover:text-white transition-colors duration-300">
                                <i data-lucide="shield-check" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Security Status</p>
                                <p class="text-2xl font-bold text-green-600 mt-0.5">Secure</p>
                            </div>
                        </div>
                        <p class="text-xs text-primary-600 font-bold flex items-center gap-1 uppercase tracking-wider">Edit Profile <i data-lucide="arrow-right" class="w-3 h-3"></i></p>
                    </div>
                </div>

                <!-- Recent Order Preview -->
                <section>
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-sm font-black text-gray-900 uppercase tracking-[0.1em]">Recently Placed Order</h2>
                        <button @click="activeTab = 'orders'" class="h-fit bg-primary-600/80 border border-white/80 text-white text-[10px] font-bold px-2 py-1 shadow-lg tracking-wider cursor-pointer">See All Activity</button>
                    </div>
                    @if($orders->isNotEmpty())
                        @php $lastOrder = $orders->first(); @endphp
                        <div class="bg-black/5 border border-dashed border-black/30 shadow-sm overflow-hidden group">
                            <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                                <div>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Order #ORD-{{ str_pad($lastOrder->id, 5, '0', STR_PAD_LEFT) }}</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $lastOrder->created_at->format('F d, Y') }}</p>
                                </div>
                                <span class="px-3 py-1 text-[10px] font-black uppercase rounded-sm bg-yellow-500 text-white">
                                    {{ $lastOrder->status }}
                                </span>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center gap-6">
                                    <div class="h-14 w-14 bg-gray-100 rounded-sm flex items-center justify-center border border-gray-200">
                                        <i data-lucide="package" class="w-6 h-6 text-gray-400"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-gray-900">{{ $lastOrder->items->count() }} @if($lastOrder->items->count() > 1) Items @else Item @endif</p>
                                        <p class="text-xs text-gray-500 font-medium">Order Total: <span class="text-primary-600 font-bold">UGX {{ number_format($lastOrder->total_amount) }}</span></p>
                                        @if($lastOrder->tracking_number)
                                        <p class="text-[9px] text-gray-400 font-black uppercase tracking-[0.2em] mt-1">Tracking ID: <span class="text-black">{{ $lastOrder->tracking_number }}</span></p>
                                        @endif
                                    </div>
                                    <button @click="activeTab = 'orders'" class="bg-black/90 text-white px-6 py-2.5 text-[10px] font-black uppercase tracking-[0.2em] hover:bg-black/70 transition-all">Track Progress</button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-white border border-gray-100 border-dashed p-12 text-center">
                            <i data-lucide="shopping-basket" class="w-12 h-12 text-gray-200 mx-auto mb-4"></i>
                            <p class="text-gray-500 font-bold uppercase text-[11px] tracking-widest">No Recent activity</p>
                            <a href="{{ route('products.index') }}" class="text-primary-600 text-[10px] font-black uppercase tracking-widest mt-3 inline-block border-b-2 border-primary-600 hover:text-primary-700 hover:border-primary-700 transition-all">Start Shopping Now</a>
                        </div>
                    @endif
                </section>
            </div>

            <!-- Orders Section -->
            <div x-show="activeTab === 'orders'" class="space-y-6" x-cloak>
                <h2 class="text-xl font-bold text-gray-900 mb-8 tracking-tight">Order Repository</h2>
                @forelse($orders as $order)
                    <div class="bg-black/5 border border-dashed border-black/30 mb-6">
                        <div class="px-6 py-5 flex flex-wrap justify-between items-center border-b border-gray-50 bg-gray-50/20 gap-6">
                            <div class="flex gap-10 flex-wrap">
                                <div class="flex flex-col justify-between">
                                    <p class="text-[10px] font-extrabold text-gray-600 uppercase tracking-wider mb-1">Placed On</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="flex flex-col justify-between">
                                    <p class="text-[10px] font-extrabold text-gray-600 uppercase tracking-wider mb-1">Reference</p>
                                    <p class="text-sm font-bold text-gray-900">ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</p>
                                </div>
                                <div class="flex flex-col justify-between">
                                    <p class="text-[10px] font-extrabold text-gray-600 uppercase tracking-wider mb-1">Shipment Status</p>
                                    @php
                                        $statusClasses = match(strtolower($order->status)) {
                                            'delivered' => 'bg-green-500 text-white',
                                            'processing' => 'bg-yellow-500 text-white',
                                            'shipped' => 'bg-blue-500 text-white',
                                            'cancelled' => 'bg-red-500 text-white',
                                            default => 'bg-gray-500 text-white'
                                        };
                                    @endphp
                                    <span class="text-[10px] font-black px-2 py-0.5 rounded uppercase tracking-wider text-center {{ $statusClasses }}">{{ $order->status }}</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-extrabold text-gray-600 uppercase tracking-wider mb-1">Financial Commitment</p>
                                <p class="text-lg font-black text-primary-600">UGX {{ number_format($order->total_amount) }}</p>
                            </div>
                        </div>
                        <div class="p-8">
                                @foreach($order->items as $item)
                                    <div class="flex items-center gap-8 mb-8 last:mb-0">
                                        <div class="h-20 w-20 bg-gray-50 flex-shrink-0 border border-gray-200 overflow-hidden rounded-sm">
                                            @if($item->product->image_url)
                                                <img src="{{ asset('storage/' . $item->product->image_url) }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <i data-lucide="image" class="w-8 h-8 text-gray-200"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="text-base font-bold text-gray-900">{{ $item->product->name }}</h4>
                                            <p class="text-xs font-extrabold text-gray-600 uppercase tracking-wider mt-1">Quantity: {{ $item->quantity }} • Price: UGX {{ number_format($item->price) }}</p>
                                        </div>
                                        <div class="hidden sm:block">
                                            <a href="{{ route('products.show', $item->product->slug) }}" class="text-[10px] font-black bg-black text-white px-5 py-2.5 uppercase tracking-widest hover:bg-gray-800 transition-all">Reorder Item</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <!-- Separated x-data for tracking to avoid nesting issues -->
                            <div class="px-8 pb-8" x-data="{ showTracking: false }">
                                <div class="flex justify-between items-end border-t border-gray-50 pt-8">
                                    <div class="flex-1">
                                        <div class="flex gap-10">
                                            @if($order->tracking_number)
                                            <div class="flex flex-col">
                                                <p class="text-[9px] font-extrabold text-gray-600 uppercase tracking-wider mb-2">Tracking Identification</p>
                                                <div class="bg-black/5 px-4 py-2 border border-black/10 flex items-center gap-3">
                                                    <i data-lucide="hash" class="w-3 h-3 text-primary-600"></i>
                                                    <span class="text-[10px] font-extrabold text-gray-900 uppercase tracking-widest">{{ $order->tracking_number }}</span>
                                                </div>
                                            </div>
                                            @endif
                                            <div class="flex flex-col">
                                                <p class="text-[9px] font-extrabold text-gray-600 uppercase tracking-wider mb-2">Logistics Pipeline</p>
                                                <div class="flex gap-1 h-3 mt-1.5">
                                                    <div class="w-8 h-full bg-primary-600"></div>
                                                    <div class="w-8 h-full {{ in_array(strtolower($order->status), ['processing', 'shipped', 'delivered']) ? 'bg-primary-600' : 'bg-gray-100 border border-black/40' }}"></div>
                                                    <div class="w-8 h-full {{ in_array(strtolower($order->status), ['shipped', 'delivered']) ? 'bg-primary-600' : 'bg-gray-100 border border-black/40' }}"></div>
                                                    <div class="w-8 h-full {{ strtolower($order->status) === 'delivered' ? 'bg-primary-600' : 'bg-gray-100 border border-black/40' }}"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex gap-4">
                                        <button @click="showTracking = !showTracking"    
                                                class="px-6 py-3 text-[10px] font-extrabold uppercase tracking-widest border-2 border-black hover:bg-black hover:text-white transition-all"
                                                :class="showTracking ? 'bg-black text-white' : ''">
                                            Track Shipment
                                        </button>
                                        @if(strtolower($order->status) === 'delivered')
                                            <button @click="$dispatch('open-return-modal', { orderId: {{ $order->id }}, products: {{ $order->items->map(fn($item) => ['id' => $item->product->id, 'name' => $item->product->name])->toJson() }} })" 
                                                    class="px-6 py-3 text-[10px] font-extrabold uppercase tracking-widest border-2 border-red-500 text-red-600 hover:bg-red-500 hover:text-white transition-all focus:outline-none">
                                                Submit Return Inquiry
                                            </button>
                                        @endif
                                    </div>
                                </div>
                                <div x-show="showTracking" x-transition class="mt-8 bg-gray-50 border border-gray-100 p-6">
                                    <h5 class="text-[10px] font-extrabold text-gray-900 uppercase tracking-widest mb-6 flex items-center gap-2">
                                        <i data-lucide="truck" class="w-4 h-4 text-primary-600"></i>
                                        Detailed Logistics Timeline
                                    </h5>
                                    <div class="space-y-8">
                                        @forelse($order->statusHistories()->latest()->get() as $history)
                                            <div class="flex gap-6 relative">
                                                @if(!$loop->last)
                                                    <div class="absolute left-[5px] top-6 bottom-[-24px] w-0.5 bg-primary-600/20"></div>
                                                @endif
                                                <div class="flex flex-col items-center relative z-10">
                                                    <div class="w-3 h-3 rounded-full bg-primary-600 shadow-[0_0_0_4px_rgba(14,165,233,0.1)]"></div>
                                                </div>
                                                <div class="pb-2">
                                                    <div class="flex items-center gap-3">
                                                        <p class="text-xs font-extrabold text-gray-900 uppercase tracking-widest">{{ $history->status }}</p>
                                                        <span class="text-[9px] font-bold text-gray-400 tabular-nums">{{ $history->created_at->format('M d, Y • H:i') }}</span>
                                                    </div>
                                                    <p class="text-[11px] text-gray-500 mt-1.5 leading-relaxed font-medium max-w-md">{{ $history->comment }}</p>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="flex gap-4">
                                                <div class="flex flex-col items-center">
                                                    <div class="w-2.5 h-2.5 rounded-full bg-primary-600"></div>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-gray-900 uppercase tracking-tight">Order Placed</p>
                                                    <p class="text-[10px] text-gray-500 mt-1 uppercase">{{ $order->created_at->format('M d, Y - H:i') }} • System Acknowledged</p>
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-gray-100 border-dashed p-20 text-center">
                        <i data-lucide="alert-triangle" class="w-16 h-16 text-gray-100 mx-auto mb-6"></i>
                        <p class="text-gray-400 font-bold uppercase tracking-widest text-sm mb-3">No purchase history found</p>
                        <a href="{{ route('products.index') }}" class="h-fit bg-primary-600/80 border border-white/80 text-white text-[10px] font-bold px-2 py-1 shadow-lg tracking-wider">Explore Collections</a>
                    </div>
                @endforelse
            </div>
           

            <!-- Account Settings Section -->
            <div x-show="activeTab === 'account'" class="space-y-6" x-cloak>
                <h2 class="text-xl font-bold text-gray-900 mb-8 tracking-tight">Profile Configuration</h2>
                <div class="bg-black/5 p-8 border border-dashed border-black/30 shadow-sm">
                    @if(session('success'))
                        <div class="bg-primary-600 text-white p-5 mb-10 font-black text-[10px] uppercase tracking-[0.2em] shadow-lg shadow-primary-500/20">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('profile.update') }}" method="POST" class="max-w-3xl space-y-12">
                        @csrf
                        <div>
                            <div class="flex items-center gap-2 mb-6">
                                <span class="bg-black text-white w-5 h-5 flex items-center justify-center text-[10px] font-bold">01</span>
                                <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Contact Metadata</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                <div class="relative group">
                                    <label class="absolute -top-2.5 left-4 bg-primary-600/80 border border-white/80 text-white px-2 text-[9px] font-black uppercase tracking-widest group-focus-within:text-primary-600 transition-colors">Legal Identity</label>
                                    <input type="text" name="name" value="{{ auth()->user()->name }}" class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:border-primary-600 outline-none transition-all font-bold text-gray-900">
                                </div>
                                <div class="relative group">
                                    <label class="absolute -top-2.5 left-4 bg-primary-600/80 border border-white/80 text-white px-2 text-[9px] font-black uppercase tracking-widest group-focus-within:text-primary-600 transition-colors">Electronic Mail</label>
                                    <input type="email" name="email" value="{{ auth()->user()->email }}" class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:border-primary-600 outline-none transition-all font-bold text-gray-900">
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center gap-2 mb-6">
                                <span class="bg-black text-white w-5 h-5 flex items-center justify-center text-[10px] font-bold">02</span>
                                <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Credential Management</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                <div class="relative group">
                                    <label class="absolute -top-2.5 left-4 bg-primary-600/80 border border-white/80 text-white px-2 text-[9px] font-black uppercase tracking-widest group-focus-within:text-primary-600 transition-colors">New Password Entry</label>
                                    <input type="password" name="password" placeholder="••••••••••••" class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:border-primary-600 outline-none transition-all font-bold text-gray-900">
                                </div>
                                <div class="relative group">
                                    <label class="absolute -top-2.5 left-4 bg-primary-600/80 border border-white/80 text-white px-2 text-[9px] font-black uppercase tracking-widest group-focus-within:text-primary-600 transition-colors">Verification Entry</label>
                                    <input type="password" name="password_confirmation" placeholder="••••••••••••" class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:border-primary-600 outline-none transition-all font-bold text-gray-900">
                                </div>
                            </div>
                            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-4 ml-1">Input strictly required only for credential rotation.</p>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="bg-black text-white px-8 py-3 font-bold hover:bg-black/80 transition-all">Update Security Dossier</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Addresses Section -->
            <div x-show="activeTab === 'addresses'" class="space-y-6" x-cloak>
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-10 gap-4">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Geographic Endpoints</h2>
                    <button @click="$dispatch('open-address-modal')" class="bg-black text-white px-8 py-3 text-[10px] font-black uppercase tracking-widest hover:bg-gray-800 transition-all flex items-center gap-3">
                        <i data-lucide="plus" class="w-4 h-4"></i> Add New Destination
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @forelse($addresses as $address)
                    <div class="bg-white border-2 {{ $address->is_default ? 'border-primary-600' : 'border-gray-100' }} p-8 relative shadow-lg">
                        @if($address->is_default)
                        <div class="absolute -top-3 left-6 bg-primary-600 text-white text-[9px] font-black px-3 py-1 uppercase tracking-widest rounded-sm">Primary Logistic Endpoint</div>
                        @endif
                        <h4 class="text-lg font-black text-gray-900 mb-4">{{ $address->name }}</h4>
                        <div class="space-y-1 mb-6">
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">{{ $address->address_line }}</p>
                            <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">{{ $address->city }}</p>
                        </div>
                        <p class="text-xs font-black text-gray-900 tracking-widest">{{ $address->phone }}</p>
                        <div class="mt-8 flex gap-6 border-t border-gray-50 pt-6">
                            @if(!$address->is_default)
                            <form action="{{ route('addresses.default', $address) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-[9px] font-black uppercase tracking-[0.2em] text-primary-600 hover:text-primary-800 transition-all">Make Primary</button>
                            </form>
                            @endif
                            <form action="{{ route('addresses.destroy', $address) }}" method="POST" onsubmit="return confirm('Archive this endpoint?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-[9px] font-black uppercase tracking-[0.2em] text-gray-300 hover:text-red-500 transition-all">Decommission</button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-2 bg-white border border-gray-100 border-dashed p-12 text-center text-gray-400 font-bold uppercase tracking-widest">
                        Zero address records found.
                    </div>
                    @endforelse
                </div>

                <!-- Add Address Modal (Simple inline for now) -->
                <div x-data="{ open: {{ $errors->any() ? 'true' : 'false' }} }" @open-address-modal.window="open = true" x-show="open" class="fixed left-[20%]  top-0 z-[100] flex items-center justify-center bg-black/50 p-4" x-cloak>
                    <div class="bg-white p-10 max-w-lg w-full shadow-2xl">
                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-[0.3em] mb-8">Add New Logistic Endpoint</h3>
                        <form action="{{ route('addresses.store') }}" method="POST" class="space-y-6">
                            @csrf
                            <input type="text" name="name" placeholder="Contact Name" required class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:border-black outline-none transition-all font-bold text-gray-900 text-xs tracking-widest">
                            <input type="text" name="phone" placeholder="Phone Number" required class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:border-black outline-none transition-all font-bold text-gray-900 text-xs tracking-widest">
                            <input type="text" name="address_line" placeholder="Street Address" required class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:border-black outline-none transition-all font-bold text-gray-900 text-xs tracking-widest">
                            <input type="text" name="city" placeholder="City" required class="w-full px-5 py-4 bg-gray-50 border-2 border-transparent focus:border-black outline-none transition-all font-bold text-gray-900 text-xs tracking-widest">
                            <div class="flex gap-4 pt-4">
                                <button type="button" @click="open = false" class="flex-1 px-8 py-4 text-[10px] font-black uppercase tracking-widest border-2 border-gray-100 text-gray-400 hover:text-gray-900">Cancel</button>
                                <button type="submit" class="flex-1 bg-black text-white px-8 py-4 text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800">Save Endpoint</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Payments Section -->
            <div x-show="activeTab === 'payments'" class="space-y-10" x-cloak>
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight mb-8">Financial Operations</h2>
                
                <!-- Advanced Wallet UI -->
                <div class="bg-gradient-to-br from-black to-zinc-800 text-white p-12 overflow-hidden relative shadow-2xl shadow-black/20">
                    <div class="relative z-10">
                        <p class="text-[10px] font-black text-zinc-500 uppercase tracking-[0.3em] mb-2">Aggregate Liquidity</p>
                        <p class="text-6xl font-black mb-10 tracking-tighter tabular-nums">UGX {{ number_format(auth()->user()->wallet_balance) }}</p>
                        <div class="flex flex-wrap gap-4" x-data="{ showDeposit: false }">
                            <button @click="showDeposit = true" class="bg-primary-600 text-white px-10 py-3.5 text-[10px] font-black uppercase tracking-[0.2em] transition-all hover:bg-primary-700">Financial Injection</button>
                            
                            <div x-show="showDeposit" class="absolute inset-0 bg-black/90 p-8 flex items-center gap-4 z-20">
                                <form action="{{ route('wallet.deposit') }}" method="POST" class="flex-1 flex gap-4">
                                    @csrf
                                    <input type="number" name="amount" placeholder="Enter Amount (UGX)" required class="flex-1 bg-white text-black px-5 py-3 font-bold">
                                    <button type="submit" class="bg-primary-600 px-8 font-black uppercase text-[10px]">Execute</button>
                                </form>
                                <button @click="showDeposit = false" class="text-white font-black uppercase text-[10px]">Abort</button>
                            </div>
                        </div>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-1/2 flex justify-center items-center opacity-10">
                        <i data-lucide="shield-check" class="w-64 h-64 -mr-20 -mb-20 rotate-12"></i>
                    </div>
                </div>

                <!-- Refund Audit Trail -->
                <section>
                    <div class="flex items-center gap-3 mb-6">
                        <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Transaction Audit Trail</h3>
                        <div class="h-px flex-1 bg-gray-100"></div>
                    </div>
                    <div class="bg-white border border-gray-100 shadow-sm overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50/50 border-b border-gray-100">
                                <tr>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600 uppercase tracking-wider">Transaction Date</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600 uppercase tracking-wider">Description</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600 uppercase tracking-wider">Amount</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600 uppercase tracking-wider">State</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-3 divide-gray-100 bg-black/80">
                                @forelse($transactions as $transaction)
                                <tr class="hover:bg-black/60 transition-colors">
                                    <td class="px-8 py-6 text-xs text-gray-500 font-medium text-white/90">{{ $transaction->created_at->format('M d, Y') }}</td>
                                    <td class="px-8 py-6 text-xs font-bold text-white/90 uppercase tracking-widest">{{ $transaction->description }}</td>
                                    <td class="px-8 py-6 text-xs font-black {{ $transaction->type === 'credit' ? 'text-green-600' : 'text-red-500' }}">
                                        {{ $transaction->type === 'credit' ? '+' : '-' }}UGX {{ number_format($transaction->amount) }}
                                    </td>
                                    <td class="px-8 py-6">
                                        <span class="text-[10px] font-extrabold px-3 py-1 bg-green-100 text-green-700 uppercase tracking-widest rounded-sm">Confirmed</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-10 text-center text-gray-400 font-bold uppercase tracking-widest">No financial history detected.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <!-- Gift Cards & Exchanges Section -->
            <div x-show="activeTab === 'gift-cards'" class="space-y-12" x-cloak>
                <div class="bg-black/80 p-12 border border-gray-100 shadow-2xl relative overflow-hidden group">
                    <div class="relative z-10 max-w-xl">
                        <h2 class="text-3xl font-black text-white tracking-tighter mb-4 uppercase">Redeem Gift Logic</h2>
                        <p class="text-white/60 font-medium text-sm leading-relaxed uppercase tracking-widest mb-8">Inject unique 16-character sequence to synchronize credits with your secure wallet endpoint.</p>
                        
                        <form action="{{ route('gift-cards.redeem') }}" method="POST" class="space-y-6">
                            @csrf
                            <div class="flex flex-col sm:flex-row gap-4">
                                <input type="text" name="code" maxlength="16" placeholder="XXXX-XXXX-XXXX-XXXX" required 
                                       class="flex-1 bg-white/10 border border-white/20 text-white px-6 py-4 font-black tracking-[0.3em] uppercase focus:border-primary-500 outline-none transition-all placeholder:text-white/20">
                                <button type="submit" class="bg-white text-black px-10 py-4 font-black uppercase text-[10px] tracking-widest hover:bg-primary-600 hover:text-white transition-all">Synchronize Credits</button>
                            </div>
                        </form>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-1/2 flex justify-center items-center opacity-5 pointer-events-none">
                        <i data-lucide="ticket" class="w-64 h-64 rotate-12 -mr-20"></i>
                    </div>
                </div>

                <div class="bg-zinc-100 p-12 border border-gray-100 shadow-sm relative overflow-hidden group">
                    <div class="relative z-10 max-w-xl">
                        <h2 class="text-3xl font-black text-gray-900 tracking-tighter mb-4 uppercase">Initialize Gift Protocol</h2>
                        <p class="text-gray-500 font-medium text-sm leading-relaxed uppercase tracking-widest mb-8">Deallocate credits from your wallet to a new 16-character sequence for a remote recipient.</p>
                        
                        <form action="{{ route('gift-cards.purchase') }}" method="POST" class="space-y-6">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Target Email</label>
                                    <input type="email" name="recipient_email" required placeholder="recipient@example.com" 
                                           class="w-full bg-white border border-gray-200 text-black px-6 py-4 font-bold outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Credit Value (UGX)</label>
                                    <input type="number" name="amount" min="1000" step="500" required placeholder="10000" 
                                           class="w-full bg-white border border-gray-200 text-black px-6 py-4 font-bold outline-none transition-all">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Personalized Transmission Message</label>
                                <textarea name="message" rows="2" placeholder="Enjoy this digital credit..." 
                                          class="w-full bg-white border border-gray-200 text-black px-6 py-4 font-bold outline-none transition-all"></textarea>
                            </div>
                            <button type="submit" class="w-full bg-black text-white px-10 py-4 font-black uppercase text-[10px] tracking-widest hover:bg-primary-600 transition-all">Authorize Deallocation & Send</button>
                        </form>
                    </div>
                </div>

                <!-- Redemption History -->
                <section>
                    <div class="flex items-center gap-3 mb-6">
                        <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Synchronization Audit Trail</h3>
                        <div class="h-px flex-1 bg-gray-100"></div>
                    </div>
                    <div class="bg-white border border-gray-100 shadow-sm overflow-x-auto">
                        <table class="w-full text-left font-bold uppercase tracking-widest mb-0">
                            <thead class="bg-gray-50/50 border-b border-gray-100">
                                <tr>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600">Sync Date</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600">Sequence Code</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600">Value (UGX)</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y-3 divide-gray-100 bg-black/80">
                                @forelse($redeemedGiftCards as $card)
                                <tr class="hover:bg-black/60 transition-colors">
                                    <td class="px-8 py-6 text-[10px] text-white/70">{{ $card->redeemed_at->format('M d, Y') }}</td>
                                    <td class="px-8 py-6 text-[11px] text-white">XXXX-XXXX-XXXX-{{ substr($card->code, -4) }}</td>
                                    <td class="px-8 py-6 text-[11px] text-green-500">+{{ number_format($card->amount) }}</td>
                                    <td class="px-8 py-6">
                                        <span class="text-[9px] font-black px-2 py-1 bg-green-500 text-white rounded-sm">SYNCCONFIRMED</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-10 text-center text-gray-400 text-[10px]">Zero synchronization records detected.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <!-- Support Section -->
            <div x-show="activeTab === 'support'" class="space-y-12" x-cloak>
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <h2 class="text-3xl font-black text-gray-900 tracking-tighter mb-4 uppercase">Support Infrastructure</h2>
                    <p class="text-gray-500 font-medium text-sm leading-relaxed uppercase tracking-wider">Access our global network of assistance protocols and resolving mechanisms.</p>
                </div>
                
                <div class="bg-black/5 p-8 border border-dashed border-black/30 p-12 shadow-sm">
                    <div class="flex items-center gap-3 mb-10">
                        <h3 class="text-xl font-bold text-gray-900">Submit Technical Inquiry</h3>
                        <div class="h-0.5 flex-1 bg-gray-50"></div>
                    </div>
                    <form action="{{ route('support.tickets.store') }}" method="POST" class="space-y-10">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                            <div class="group">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Inquiry Subject</label>
                                <input type="text" name="subject" required placeholder="Subject of your inquiry" class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:ring-2 focus:ring-black outline-none transition-all">
                            </div>
                            <div class="group">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Order Identifier (Optional)</label>
                                <input type="text" name="order_id" placeholder="ORD-00000" class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:ring-2 focus:ring-black outline-none transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Detailed Description</label>
                            <textarea name="message" rows="5" required class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:ring-2 focus:ring-black outline-none transition-all" placeholder="Elaborate on your inquiry..."></textarea>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-black text-white px-8 py-3 font-bold hover:bg-black/80 transition-all">Transmit Inquiry</button>
                        </div>
                    </form>
                </div>

                <!-- Existing Tickets -->
                <section>
                    <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em] mb-6">Active Inquiry Logs</h3>
                    <div class="space-y-4">
                        @forelse($tickets as $ticket)
                        <div class="bg-black/5 p-8 border border-dashed border-black/30 p-6 flex justify-between items-center group">
                            <div>
                                <h4 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-1">{{ $ticket->subject }}</h4>
                                <p class="text-xs text-gray-400 font-medium">Logged on {{ $ticket->created_at->format('M d, Y') }} • State: <span class="text-primary-600">{{ strtoupper($ticket->status) }}</span></p>
                            </div>
                            <i data-lucide="chevron-right" class="w-5 h-5 text-gray-200 group-hover:text-black transition-colors"></i>
                        </div>
                        @empty
                        <p class="text-gray-400 font-bold uppercase tracking-widest text-[10px] text-center py-8">Zero active inquiry logs found.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            <!-- My Products Section -->
            <div x-show="activeTab === 'my-products'" class="space-y-6" x-cloak>
                <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Active Listings</h2>
                        <p class="text-gray-500 mt-1 font-medium italic">Your marketplace inventory management</p>
                    </div>
                    <button @click="activeTab = 'sell'" class="bg-black text-white px-8 py-3 text-[10px] font-black uppercase tracking-widest hover:bg-gray-800 transition-all flex items-center gap-3">
                        <i data-lucide="plus" class="w-4 h-4"></i> New Entry
                    </button>
                </div>

                @if($products->count() > 0)
                <div class="bg-black/5 p-8 border border-dashed border-black/30">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50/50 border-b border-gray-100">
                                <tr>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600 uppercase tracking-wider">Metadata</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600 uppercase tracking-wider">Classification</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600 uppercase tracking-wider">Valuation</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600 uppercase tracking-wider">Availability</th>
                                    <th class="px-8 py-5 text-[10px] font-extrabold text-gray-600 uppercase tracking-wider text-right">Operations</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($products as $product)
                                <tr class="hover:bg-gray-50/50 transition-colors group">
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-16 bg-gray-50 border border-gray-100 flex-shrink-0 overflow-hidden rounded-sm">
                                                <img src="{{ $product->image_url ? asset('storage/'.$product->image_url) : asset('default.png') }}" 
                                                     class="w-full h-full object-cover">
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-gray-900 line-clamp-1">{{ $product->name }}</div>
                                                <div class="text-[9px] text-gray-400 font-black uppercase tracking-widest mt-0.5">ID: #{{ str_pad($product->id, 5, '0', STR_PAD_LEFT) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <span class="text-[9px] font-black px-3 py-1 bg-black/5 text-gray-600 uppercase tracking-widest rounded-sm border border-black/5">
                                            {{ $product->category->name }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm font-black text-primary-600 tabular-nums">UGX {{ number_format($product->price, 0) }}</div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-2">
                                            <div class="w-1.5 h-1.5 rounded-full {{ $product->stock > 0 ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                            <span class="text-[10px] font-bold text-gray-700 tabular-nums">{{ $product->stock }} UNITS</span>
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <a href="{{ route('products.show', $product->slug) }}" class="text-[9px] font-black bg-black text-white px-4 py-2 uppercase tracking-widest hover:bg-gray-800 transition-all">Inspect</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @else
                <div class="bg-black/5 border border-dashed border-black/30 p-20 text-center">
                    <i data-lucide="package" class="w-16 h-16 text-black mx-auto mb-6"></i>
                    <p class="text-gray-400 font-bold uppercase tracking-widest text-sm mb-3">Zero listings detected</p>
                    <button @click="activeTab = 'sell'" class="h-fit bg-primary-600/80 border border-white/80 text-white text-[10px] font-bold px-2 py-1 shadow-lg tracking-wider uppercase">Initiate Listing</button>
                </div>
                @endif
            </div>

            <!-- Sell Section -->
            <div x-show="activeTab === 'sell'" class="space-y-6" x-cloak>
                <div class="mb-10">
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Marketplace Injection</h2>
                    <p class="text-gray-500 mt-1 font-medium italic">Register new assets for public acquisition</p>
                </div>

                <div class="bg-black/5 p-8 border border-dashed border-black/30 shadow-sm">
                    <form action="{{ route('products.store-vendor') }}" method="POST" enctype="multipart/form-data" class="space-y-12">
                        @csrf
                        
                        <div>
                            <div class="flex items-center gap-2 mb-6">
                                <span class="bg-black text-white w-5 h-5 flex items-center justify-center text-[10px] font-bold">01</span>
                                <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Asset Specifications</h3>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                <div class="relative group">
                                    <label class="absolute -top-2.5 left-4 bg-primary-600/80 border border-white/80 text-white px-2 text-[9px] font-black uppercase tracking-widest transition-colors">Nomenclature</label>
                                    <input type="text" name="name" required class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:border-primary-600 outline-none transition-all font-bold text-gray-900">
                                </div>
                                <div class="relative group">
                                    <label class="absolute -top-2.5 left-4 bg-primary-600/80 border border-white/80 text-white px-2 text-[9px] font-black uppercase tracking-widest transition-colors">Asset Category</label>
                                    <select name="category_id" required class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:border-primary-600 outline-none transition-all font-bold text-gray-900 appearance-none rounded-none">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="relative group">
                                    <label class="absolute -top-2.5 left-4 bg-primary-600/80 border border-white/80 text-white px-2 text-[9px] font-black uppercase tracking-widest transition-colors">Financial Value (UGX)</label>
                                    <input type="number" name="price" step="0.01" required class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:border-primary-600 outline-none transition-all font-bold text-gray-900">
                                </div>
                                <div class="relative group">
                                    <label class="absolute -top-2.5 left-4 bg-primary-600/80 border border-white/80 text-white px-2 text-[9px] font-black uppercase tracking-widest transition-colors">Inventory Count</label>
                                    <input type="number" name="stock" required class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:border-primary-600 outline-none transition-all font-bold text-gray-900">
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center gap-2 mb-6">
                                <span class="bg-black text-white w-5 h-5 flex items-center justify-center text-[10px] font-bold">02</span>
                                <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Contextual Data</h3>
                            </div>
                            <div class="relative group">
                                <label class="absolute -top-2.5 left-4 bg-primary-600/80 border border-white/80 text-white px-2 text-[9px] font-black uppercase tracking-widest transition-colors">Technical Narrative</label>
                                <textarea name="description" rows="5" required class="w-full px-4 py-3 bg-white/80 border border-black/50 focus:border-primary-600 outline-none transition-all font-bold text-gray-900"></textarea>
                            </div>
                        </div>

                        <div x-data="{ 
                            files: [], 
                            previews: [], 
                            handleFiles(event) { 
                                const newFiles = Array.from(event.target.files);
                                newFiles.forEach(file => {
                                    this.files.push(file);
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        this.previews.push({ url: e.target.result, name: file.name });
                                        this.$nextTick(() => { if (typeof lucide !== 'undefined') lucide.createIcons(); });
                                    };
                                    reader.readAsDataURL(file);
                                });
                                this.syncInput();
                            },
                            removeImage(index) {
                                this.files.splice(index, 1);
                                this.previews.splice(index, 1);
                                this.syncInput();
                            },
                            syncInput() {
                                const dt = new DataTransfer();
                                this.files.forEach(file => dt.items.add(file));
                                this.$refs.fileInput.files = dt.files;
                            }
                        }">
                            <div class="flex items-center gap-2 mb-6">
                                <span class="bg-black text-white w-5 h-5 flex items-center justify-center text-[10px] font-bold">03</span>
                                <h3 class="text-xs font-black text-gray-900 uppercase tracking-[0.2em]">Visual Reference Artifacts</h3>
                            </div>
                            <div class="border-2 border-dashed border-black/20 p-8 text-center relative hover:border-black/40 transition-colors cursor-pointer min-h-[200px] flex items-center justify-center" @click="$refs.fileInput.click()">
                                <input type="file" x-ref="fileInput" name="images[]" multiple accept="image/*" class="hidden" @change="handleFiles($event)">
                                
                                <div x-show="previews.length === 0" class="space-y-3">
                                    <i data-lucide="camera" class="w-10 h-10 mx-auto text-gray-200"></i>
                                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Transmit Photographic Data</p>
                                </div>
                                
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 w-full" x-show="previews.length > 0" @click.stop>
                                    <template x-for="(preview, index) in previews" :key="index">
                                        <div class="relative aspect-square bg-gray-50 border border-gray-100 overflow-hidden rounded-sm group/item">
                                            <img :src="preview.url" class="w-full h-full object-cover">
                                            <button type="button" @click.stop="removeImage(index)" class="absolute top-1 right-1 bg-red-500 text-white p-1 rounded-sm opacity-0 group-hover/item:opacity-100 transition-opacity">
                                                <i data-lucide="x" class="w-3 h-3"></i>
                                            </button>
                                        </div>
                                    </template>
                                    <div @click="$refs.fileInput.click()" class="aspect-square border-2 border-dashed border-black/10 flex items-center justify-center hover:bg-black/5 transition-colors cursor-pointer">
                                        <i data-lucide="plus" class="w-6 h-6 text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6">
                            <button type="submit" class="bg-black text-white px-10 py-4 font-bold hover:bg-black/80 transition-all shadow-xl shadow-black/10">Execute Injection</button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
        <!-- Return Inquiry Modal -->
        <div x-show="returnModalOpen" 
             class="fixed inset-0 z-[150] flex items-center justify-center bg-black/60 p-4" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-cloak>
            <div class="bg-white p-10 max-w-lg w-full shadow-2xl relative border border-gray-100" @click.away="returnModalOpen = false">
                <button @click="returnModalOpen = false" class="absolute top-4 right-4 text-gray-400 hover:text-black transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
                
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-[0.3em] mb-8 flex items-center gap-2">
                    <i data-lucide="corner-up-left" class="w-4 h-4 text-red-600"></i>
                    Initiate Return Protocol
                </h3>
                
                <form action="{{ route('return-inquiries.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="order_id" :value="returnOrderId">
                    
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Target Product Cluster</label>
                        <select name="product_id" required class="w-full px-4 py-3 bg-gray-50 border border-black/10 focus:border-red-500 outline-none transition-all font-bold text-xs uppercase tracking-wider">
                            <option value="" disabled selected>Identify Commodity</option>
                            <template x-for="product in returnProducts" :key="product.id">
                                <option :value="product.id" x-text="product.name"></option>
                            </template>
                        </select>
                    </div>
         
                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Justification Narrative</label>
                        <textarea name="reason" rows="4" required 
                                  class="w-full px-4 py-3 bg-gray-50 border border-black/10 focus:border-red-500 outline-none transition-all font-bold text-xs leading-relaxed" 
                                  placeholder="Detail the technical or aesthetic failure..."></textarea>
                        <p class="mt-2 text-[9px] text-gray-400 italic">Minimum 10 characters required for validation.</p>
                    </div>
         
                    <div class="pt-4">
                        <button type="submit" class="w-full bg-red-600 text-white px-8 py-4 text-[11px] font-black uppercase tracking-[0.2em] hover:bg-red-700 transition-all shadow-xl shadow-red-600/10">
                            Transmit Inquiry
                        </button>
                        <button type="button" @click="returnModalOpen = false" class="w-full mt-3 text-[9px] font-black text-gray-400 uppercase tracking-widest hover:text-gray-900 transition-colors">
                            Abort Operation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts for Icons and Alpine.js -->
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    // Handle Alpine dynamic content and re-render icons if needed
    document.addEventListener('alpine:init', () => {
        // Alpine is initialized
    });
</script>

<style>
    [x-cloak] { display: none !important; }
    
    /* Advanced Typography & Aesthetics */
    body {
        background-color: #fafafa;
    }
    
    /* Custom Selection Color */
    ::selection {
        background: #0ea5e9;
        color: white;
    }

    /* Custom scrollbar for better look */
    ::-webkit-scrollbar {
        width: 6px;
    }
    ::-webkit-scrollbar-track {
        background: #f8fafc;
    }
    ::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }
    
    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    main [x-show] {
        animation: fadeIn 0.3s ease-out forwards;
    }
</style>
@endsection
