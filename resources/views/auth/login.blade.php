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
                    <input type="email" name="email" id="email" required autocomplete="email" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-white/90 mb-1">Password</label>
                    <input type="password" name="password" id="password" required autocomplete="current-password" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none">
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                        <label for="remember" class="ml-2 block text-sm text-white/80">Remember me</label>
                    </div>
                    <a href="{{ route('password.request') }}" class="text-sm font-semibold text-primary-600 hover:text-primary-700">Forgot Password?</a>
                </div>

                <button type="submit" class="block w-full bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md">
                    Sign In
                </button>

                <div class="relative flex items-center justify-center my-6">
                    <div class="border-t border-gray-400 w-full"></div>
                    <span class="bg-black/80 px-4 text-sm text-gray-400 absolute">Or continue with</span>
                </div>

                <a href="{{ route('auth.google') }}" class="flex items-center justify-center w-full bg-white border border-gray-300 px-7 py-2 text-gray-700 hover:bg-gray-50 transition-all shadow-sm">
                    <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.1c-.22-.66-.35-1.36-.35-2.1s.13-1.44.35-2.1V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l3.66-2.84z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    Google
                </a>
            </form>

            <p class="mt-4 text-center text-sm text-gray-600">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-semibold text-primary-600 hover:text-primary-700">Create one</a>
            </p>
        </div>
    </div>
</div>
@endsection
