@extends('layouts.app')

@section('title', 'Sell With Us - ShopModern')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden border border-gray-100">
        <div class="bg-black py-10 px-8 sm:px-12 text-center">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-2">Sell With Us</h1>
            <p class="text-gray-400 text-lg">List your product and reach thousands of buyers instantly.</p>
        </div>

        <form action="{{ route('products.store-vendor') }}" method="POST" enctype="multipart/form-data" class="p-8 sm:p-12 space-y-8">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Product Name -->
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Product Name</label>
                    <input type="text" name="name" id="name" required 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:border-transparent transition-all outline-none"
                        placeholder="e.g. Premium Wireless Headphones">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Category -->
                <div class="space-y-2">
                    <label for="category_id" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Category</label>
                    <select name="category_id" id="category_id" required
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:border-transparent transition-all outline-none appearance-none">
                        <option value="">Select a category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Price -->
                <div class="space-y-2">
                    <label for="price" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Price (UGX)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-bold">UGX</span>
                        <input type="number" name="price" id="price" step="0.01" required 
                            class="w-full pl-16 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:border-transparent transition-all outline-none"
                            placeholder="0.00">
                    </div>
                    @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Stock -->
                <div class="space-y-2">
                    <label for="stock" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Stock Quantity</label>
                    <input type="number" name="stock" id="stock" required 
                        class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:border-transparent transition-all outline-none"
                        placeholder="e.g. 10">
                    @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <label for="description" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Description</label>
                <textarea name="description" id="description" rows="5" required 
                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-black focus:border-transparent transition-all outline-none resize-none"
                    placeholder="Describe your product in detail..."></textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Image Upload -->
            <div class="space-y-4" x-data="{ 
                previews: [],
                handleFiles(files) {
                    this.previews = [];
                    Array.from(files).forEach(file => {
                        const reader = new FileReader();
                        reader.onload = (e) => {
                            this.previews.push(e.target.result);
                        };
                        reader.readAsDataURL(file);
                    });
                }
            }">
                <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Product Images</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-200 border-dashed rounded-2xl hover:border-black transition-colors group cursor-pointer relative bg-gray-50/30">
                    <input type="file" name="images[]" id="images" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" multiple accept="image/*"
                           @change="handleFiles($event.target.files)">
                    <div class="space-y-2 text-center" x-show="previews.length === 0">
                        <i data-lucide="upload-cloud" class="mx-auto h-12 w-12 text-gray-400 group-hover:text-black transition-colors"></i>
                        <div class="flex text-sm text-gray-600">
                            <span class="relative font-bold text-black hover:underline uppercase tracking-tight">Upload Images</span>
                        </div>
                        <p class="text-xs text-gray-400 font-medium tracking-wide">Select up to 5 images (Max 2MB each)</p>
                    </div>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 w-full" x-show="previews.length > 0">
                        <template x-for="(preview, index) in previews" :key="index">
                            <div class="relative aspect-square rounded-xl overflow-hidden shadow-sm border border-gray-100">
                                <img :src="preview" class="w-full h-full object-cover">
                            </div>
                        </template>
                        <div class="aspect-square rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center text-gray-400">
                            <i data-lucide="plus" class="w-6 h-6"></i>
                        </div>
                    </div>
                </div>
                @error('images') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Submit Button -->
            <div class="pt-6">
                <button type="submit" 
                    class="w-full bg-black text-white py-4 rounded-xl font-bold text-lg hover:bg-gray-900 transform transition-all active:scale-[0.98] shadow-lg hover:shadow-xl">
                    List Product Now
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
