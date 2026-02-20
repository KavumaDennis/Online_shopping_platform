@extends('admin.layouts.layout')

@section('title', 'Manage Categories - Admin')

@section('content')

<div class="flex justify-between items-center mb-5">
    <h1 class="text-xl font-bold text-gray-900">Manage Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="block w-fit bg-black/80 text-white px-7 py-2 hover:bg-black/60 transition-all hover:shadow-mdtransition-all duration-200 shadow-sm hover:shadow-md">
        Add New Category
    </a>
</div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($categories as $category)
        <div class="bg-black/80 border border-gray-100 flex flex-col justify-between p-8 shadow-sm hover:shadow-xl transition-all duration-300">
            <div>
                <div class="flex justify-between gap-3 items-start mb-3">
                    <h3 class="text-xl font-bold text-gray-900 leading-tight">{{ $category->name }}</h3>
                    <span class="text-[10px] font-extrabold text-gray-400 tracking-widest">/{{ $category->slug }}</span>
                </div>
                <p class="text-sm text-gray-500 line-clamp-3 h-15">{{ $category->description ?? 'No description provided.' }}</p>
            </div>
            <div class="flex justify-between items-center pt-4 border-t border-gray-50">
                <span class="text-xs font-medium text-gray-400">{{ $category->products_count ?? $category->products()->count() }} products</span>
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-sm font-bold text-primary-600 hover:underline">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="flex items-center" onsubmit="return confirm('Are you sure you want to delete this category?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm font-bold text-red-500 hover:underline">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

@endsection
