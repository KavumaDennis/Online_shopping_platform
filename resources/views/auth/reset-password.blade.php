@extends('layouts.app')

@section('title', 'Reset Password - ShopModern')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="bg-black/80 shadow-xl p-8 border border-gray-100">
            <h2 class="text-xl font-medium text-center text-white/80 mb-8">Reset Password</h2>
            
            <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-white/90 mb-1">Email Address</label>
                    <input type="email" name="email" id="email" required autocomplete="email" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" value="{{ old('email') }}">
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-white/90 mb-1">New Password</label>
                    <input type="password" name="password" id="password" required autocomplete="new-password" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-white/90 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none">
                </div>

                <button type="submit" class="block w-full bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-md transition-all duration-200 shadow-sm hover:shadow-md">
                    Reset Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
