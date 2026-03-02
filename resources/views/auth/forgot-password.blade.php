@extends('layouts.app')

@section('title', 'Forgot Password - ShopModern')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="bg-black/80 shadow-xl p-8 border border-gray-100">
            <h2 class="text-xl font-medium text-center text-white/80 mb-4">Forgot Password?</h2>
            <p class="text-sm text-gray-400 text-center mb-8">No problem. Just let us know your email address and we will email you a password reset link.</p>
            
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-3">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-white/90 mb-1">Email Address</label>
                    <input type="email" name="email" id="email" required autocomplete="email" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="block w-full bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-md transition-all duration-200 shadow-sm hover:shadow-md">
                    Email Password Reset Link
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-primary-600 hover:text-primary-700">Back to Login</a>
            </div>
        </div>
    </div>
</div>
@endsection
