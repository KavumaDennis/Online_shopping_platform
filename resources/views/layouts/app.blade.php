<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Online Shopping')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased p-0.5 h-full relative">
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
                        <span class="absolute -top-2 -right-5 bg-primary-600/80 border border-white/80 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-md">{{ count(session('cart', [])) }}</span>
                        @endif
                    </a>
                    @auth
                    <a href="{{ route('wishlist.index') }}" class="relative text-white/80 font-bold hover:text-primary-400/75 transition-colors duration-200">
                        Wishlist
                        @if(auth()->user()->wishlistProducts()->count() > 0)
                        <span class="absolute -top-2 -right-5 bg-primary-600/80 border border-white/80 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-md">{{ auth()->user()->wishlistProducts()->count() }}</span>
                        @endif
                    </a>
                    @endauth
                    @auth
                    @if(auth()->user()->is_admin)
                        @if(request()->is('admin*'))
                        <a href="{{ route('home') }}" class="text-primary-600 font-bold">Storefront</a>
                        @else
                        <a href="{{ route('admin.dashboard') }}" class="text-white/80 font-bold hover:text-primary-400/75 transition-colors duration-200">Admin</a>
                        @endif
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-white/90 text-black px-5 py-2 hover:bg-black/60 ml-10 transition-all duration-200 shadow-sm hover:shadow-md">Logout</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="text-primary-400/75 mx-10 font-bold hover:text-primary-600 transition-colors duration-200">Login</a>
                    <a href="{{ route('register') }}" class="bg-white text-black px-5 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        <!-- Global Flash Notifications -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                     class="bg-black text-white p-4 mb-4 flex justify-between items-center shadow-2xl border-l-4 border-primary-500 transition-all">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle" class="w-5 h-5 text-primary-400"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" 
                     class="bg-red-600 text-white p-4 mb-4 flex justify-between items-center shadow-2xl border-l-4 border-white transition-all">
                    <div class="flex items-center gap-3">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                        <span class="text-[10px] font-black uppercase tracking-widest">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false"><i data-lucide="x" class="w-4 h-4"></i></button>
                </div>
            @endif

            @if($errors->any())
                <div x-data="{ show: true }" x-show="show" 
                     class="bg-zinc-900 text-white p-4 mb-4 shadow-2xl border-l-4 border-red-500 transition-all">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center gap-3">
                            <i data-lucide="file-warning" class="w-5 h-5 text-red-500"></i>
                            <span class="text-[10px] font-black uppercase tracking-widest">Validation Failure</span>
                        </div>
                        <button @click="show = false"><i data-lucide="x" class="w-4 h-4"></i></button>
                    </div>
                    <ul class="list-none space-y-1">
                        @foreach($errors->all() as $error)
                            <li class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @yield('content')
    </main>



    </footer>


    @include('partials.search-script')
    @auth
    <a href="{{ route('dashboard') }}" class="sticky bottom-0 border border-white w-fit h-fit">
        <div class="bg-black/80 ml-9.5  text-white w-fit px-5 py-2 hover:bg-black/60 transition-all duration-200 shadow-sm hover:shadow-md">
            Dashboard
        </div>
    </a>
    @endauth
    <script>
        lucide.createIcons();
    </script>
</body>

</html>
