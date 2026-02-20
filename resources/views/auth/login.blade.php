@extends('layouts.app')

@section('title', 'Login - ShopModern')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="bg-black/80 shadow-xl p-8 border border-gray-100">
            <h2 class="text-xl font-medium text-center text-white/80 mb-8">Welcome Back</h2>
            
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-white/90 mb-1">Email Address</label>
                    <input type="email" name="email" id="email" required class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-white/90 mb-1">Password</label>
                    <input type="password" name="password" id="password" required class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none">
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-white/80">Remember me</label>
                    </div>
                </div>

                <button type="submit" class="block w-full bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md">
                    Sign In
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-semibold text-primary-600 hover:text-primary-700">Create one</a>
            </p>
        </div>
    </div>
</div>
@endsection
