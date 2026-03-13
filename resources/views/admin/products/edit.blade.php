@extends('admin.layouts.layout')

@section('title', 'Edit Product - Admin')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.products') }}" class="text-black/90 hover:text-gray-700 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Products
        </a>
    </div>

    <div class="bg-black/80 shadow-xl p-8 border border-gray-100 max-w-2xl mx-auto">
        <h1 class="text-xl font-medium text-white/90 mb-6">Edit Product</h1>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-white/90 mb-1">Product Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" required>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Category -->
            <div>
                <label for="category_id" class="block text-sm font-medium text-white/90 mb-1">Category</label>
                <select name="category_id" id="category_id" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-6">
                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-medium text-white/90 mb-1">Price (UGX)</label>
                    <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" required>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Stock -->
                <div>
                    <label for="stock" class="block text-sm font-medium text-white/90 mb-1">Stock Quantity</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" required>
                    @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-medium text-white/90 mb-1">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-3 bg-white/80 border border-gray-200 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all outline-none" required>{{ old('description', $product->description) }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Image -->
            <div>
                <label for="image" class="block text-sm font-medium text-white/90 mb-1">Product Image</label>
                @if($product->image_url)
                    <div class="mb-2">
                        <img src="{{ Storage::url($product->image_url) }}" alt="Current Image" class="h-20 w-20 object-cover rounded-md border border-gray-200">
                    </div>
                @endif
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-black transition-colors">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600 justify-center">
                            <label for="image-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-black hover:text-gray-700 focus-within:outline-none">
                                <span>Upload a new file</span>
                                <input id="image-upload" name="image" type="file" class="sr-only" accept="image/*">
                            </label>
                            <p class="pl-1">or drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                    </div>
                </div>
                @error('image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md">Update Product</button>
            </div>
        </form>
    </div>
@endsection
