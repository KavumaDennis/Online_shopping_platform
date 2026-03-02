<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Online Shopping')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased p-0.5">
    <nav class=" border-b mx-auto max-w-7xl  border-gray-100 sticky top-0 z-50">
        <div class="sm:px-6 lg:px-8 bg-black/80">
            <div class="flex justify-between h-16 ">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-primary-400/75 tracking-tight">SHOP<span class="text-gray-900">MODERN</span></a>
                </div>
                @include('partials.search-bar')
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-white/80 font-bold hover:text-primary-400/75 transition-colors duration-200">Home</a>
                    <a href="{{ route('products.index') }}" class="text-white/80 font-bold hover:text-primary-400/75 transition-colors duration-200">Shop</a>
                    <a href="{{ route('cart.index') }}" class="relative text-white/80 font-bold hover:text-primary-400/75 transition-colors duration-200">
                        Cart
                        @if(count(session('cart', [])) > 0)
                        <span class="absolute -top-2 -right-4 bg-white/80 text-black text-[10px] font-bold px-1.5 py-0.5 rounded">{{ count(session('cart', [])) }}</span>
                        @endif
                    </a>
                    @auth
                    <a href="{{ route('dashboard') }}" class="text-white/80 font-bold hover:text-primary-400/75 transition-colors duration-200">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-white/90 text-black px-5 py-2 hover:bg-black/60 ml-10 transition-all duration-200 shadow-sm hover:shadow-md">Logout</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="text-black/80 font-bold hover:text-primary-400/75 transition-colors duration-200">Login</a>
                    <a href="{{ route('register') }}" class="bg-white text-black px-5 py-2 hover:bg-black/60 ml-10 transition-all duration-200 shadow-sm hover:shadow-md">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>


    <div class="max-w-7xl mx-auto py-12">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar Navigation -->
            <aside class="w-full lg:w-64 flex-shrink-0">
                <div class="sticky top-24">
                        <p class="text-xl font-bold text-gray-900 pb-3">
                            Dashboard
                        </p>
                  
                    <nav class="space-y-2 border-t border-black pt-4">
                        <a href="{{ route('admin.dashboard') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md {{ request()->routeIs('admin.dashboard') ? 'ml-3' : '' }}">Dashboard</a>
                        <a href="{{ route('admin.products') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md {{ request()->routeIs('admin.products') ? 'ml-3' : '' }}">Products</a>
                        <a href="{{ route('admin.categories') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md {{ request()->routeIs('admin.categories') ? 'ml-3' : '' }}">Categories</a>
                        <a href="{{ route('admin.orders') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md {{ request()->routeIs('admin.orders') ? 'ml-3' : '' }}">Orders</a>
                        <a href="{{ route('admin.tickets') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md {{ request()->routeIs('admin.tickets') ? 'ml-3' : '' }}">Tickets</a>
                        <a href="{{ route('admin.returns') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md {{ request()->routeIs('admin.returns') ? 'ml-3' : '' }}">Returns</a>
                        <a href="{{ route('admin.users') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md {{ request()->routeIs('admin.users') ? 'ml-3' : '' }}">Users</a>
                        <a href="{{ route('admin.gift-cards.index') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md {{ request()->routeIs('admin.gift-cards.index') ? 'ml-3' : '' }}">Gift Cards</a>
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 max-w-7xl mx-auto py-0">
                <main>
                    @yield('content')
                </main>
            </div>
        </div>
    </div>



    </footer>
    @include('partials.search-script')
</body>
</html>
