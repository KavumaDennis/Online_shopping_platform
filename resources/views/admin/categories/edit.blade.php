@extends('admin.layouts.layout')

@section('title', 'Edit Category - Admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.categories') }}" class="text-black/80 font-medium hover:text-gray-700 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Categories
        </a>
    </div>

    <div class="bg-black/80 shadow-xl p-8 border border-gray-100 max-w-2xl mx-auto">
        <h1 class="text-xl font-medium text-white/80 mb-6">Edit Category</h1>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-white/90 mb-1">Category Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" required>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-white/90 mb-1">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none">{{ old('description', $category->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="submit" class="block w-full bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md">Update Category</button>
            </div>
        </form>
    </div>
@endsection
