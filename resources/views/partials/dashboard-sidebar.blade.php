<!-- Sidebar Navigation -->
<aside class="w-full lg:w-72 flex-shrink-0">
    <!-- Mobile Menu Button -->
    <div class="lg:hidden mb-4">
        <button @click="mobileMenuOpen = !mobileMenuOpen" class="flex items-center gap-2 bg-black/80 text-white px-4 py-2 w-full justify-between focus:outline-none">
            <span class="font-bold uppercase tracking-wider text-sm">Dashboard Menu</span>
            <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            <svg x-show="mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <nav class="space-y-2" x-show="window.innerWidth >= 1024 || mobileMenuOpen" x-transition>
        <a href="{{ route('dashboard') }}?tab=overview" 
           @click.prevent="activeTab = 'overview'; window.history.pushState({}, '', '?tab=overview')"
           class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md"
           :class="activeTab === 'overview' ? 'ml-3' : ''">
            <span class="">Overview</span>
        </a>
        <a href="{{ route('dashboard') }}?tab=orders" 
           @click.prevent="activeTab = 'orders'; window.history.pushState({}, '', '?tab=orders')"
           class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md"
           :class="activeTab === 'orders' ? 'ml-3' : ''">
            <span class="">Orders</span>
        </a>

        <a href="{{ route('dashboard') }}?tab=account" 
           @click.prevent="activeTab = 'account'; window.history.pushState({}, '', '?tab=account')"
           class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md"
           :class="activeTab === 'account' ? 'ml-3' : ''">
            <span class="">Account Settings</span>
        </a>
        <a href="{{ route('dashboard') }}?tab=addresses" 
           @click.prevent="activeTab = 'addresses'; window.history.pushState({}, '', '?tab=addresses')"
           class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md"
           :class="activeTab === 'addresses' ? 'ml-3' : ''">
            <span class="">Addresses</span>
        </a>
        <a href="{{ route('dashboard') }}?tab=payments" 
           @click.prevent="activeTab = 'payments'; window.history.pushState({}, '', '?tab=payments')"
           class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md"
           :class="activeTab === 'payments' ? 'ml-3' : ''">
            <span class="">Payments</span>
        </a>
        <a href="{{ route('dashboard') }}?tab=gift-cards" 
           @click.prevent="activeTab = 'gift-cards'; window.history.pushState({}, '', '?tab=gift-cards')"
           class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md"
           :class="activeTab === 'gift-cards' ? 'ml-3' : ''">
            <span class="">Exchanges & Gift Cards</span>
        </a>
        <a href="{{ route('dashboard') }}?tab=support" 
           @click.prevent="activeTab = 'support'; window.history.pushState({}, '', '?tab=support')"
           class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md"
           :class="activeTab === 'support' ? 'ml-3' : ''">
            <span class="">Support</span>
        </a>
        <a href="{{ route('dashboard') }}?tab=my-products" 
           @click.prevent="activeTab = 'my-products'; window.history.pushState({}, '', '?tab=my-products')"
           class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md"
           :class="activeTab === 'my-products' ? 'ml-3' : ''">
            <span class="">My Products</span>
        </a>
        
        
        <div class="pt-4 mt-4 border-t border-gray-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="block w-full bg-black/80 px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md text-red-500 font-bold ">
                    <span class="font-semibold text-sm uppercase tracking-wider">Logout</span>
                </button>
            </form>
        </div>
    </nav>
</aside>
